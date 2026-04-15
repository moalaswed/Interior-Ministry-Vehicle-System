<?php

namespace App\Services;

use App\Models\InventoryTransaction;
use App\Models\SparePartIssue;
use App\Models\StockLevel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class InventorySyncService
{
    /**
     * مزامنة المخزون عند إنشاء أو تحديث صرف قطع الغيار
     * 
     * @param SparePartIssue $sparePartIssue
     * @return bool
     */
    public function syncInventoryFromIssue(SparePartIssue $sparePartIssue): bool
    {
        try {
            DB::beginTransaction();

            // إنشاء حركة OUT في inventory_transactions
            $this->createOutTransaction($sparePartIssue);

            // تحديث مستوى المخزون في stock_levels
            $this->updateStockLevel($sparePartIssue);

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('فشل مزامنة المخزون: ' . $e->getMessage(), [
                'spare_part_issue_id' => $sparePartIssue->id,
                'exception' => $e
            ]);
            return false;
        }
    }

    /**
     * حذف حركة المخزون عند حذف صرف قطع الغيار
     * 
     * @param SparePartIssue $sparePartIssue
     * @return bool
     */
    public function removeInventoryFromIssue(SparePartIssue $sparePartIssue): bool
    {
        try {
            DB::beginTransaction();

            // حذف حركة OUT من inventory_transactions
            $this->deleteOutTransaction($sparePartIssue);

            // تحديث مستوى المخزون (إرجاع الكمية)
            $this->restoreStockLevel($sparePartIssue);

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('فشل حذف حركة المخزون: ' . $e->getMessage(), [
                'spare_part_issue_id' => $sparePartIssue->id,
                'exception' => $e
            ]);
            return false;
        }
    }

    /**
     * تحديث حركة المخزون عند تحديث صرف قطع الغيار
     * 
     * @param SparePartIssue $sparePartIssue
     * @param array $oldData البيانات القديمة قبل التحديث
     * @return bool
     */
    public function updateInventoryFromIssue(SparePartIssue $sparePartIssue, array $oldData): bool
    {
        try {
            DB::beginTransaction();

            // التحقق من وجود تغييرات في الحقول المهمة
            $hasChanges = false;
            $oldWarehouseId = $oldData['warehouse_id'] ?? null;
            $oldSparePartId = $oldData['spare_part_id'] ?? null;
            $oldQty = $oldData['qty'] ?? null;

            if ($oldWarehouseId && $oldSparePartId && $oldQty !== null) {
                // التحقق من وجود تغييرات
                if ($oldWarehouseId != $sparePartIssue->warehouse_id ||
                    $oldSparePartId != $sparePartIssue->spare_part_id ||
                    $oldQty != $sparePartIssue->qty) {
                    $hasChanges = true;
                }
            }

            // إذا كانت هناك تغييرات، حذف الحركة القديمة وإرجاع المخزون
            if ($hasChanges) {
                // حذف الحركة القديمة المرتبطة بهذا الصرف
                $this->deleteOutTransaction($sparePartIssue);
                
                // إرجاع المخزون للبيانات القديمة
                if ($oldWarehouseId && $oldSparePartId && $oldQty !== null) {
                    $this->restoreStockLevelByData([
                        'warehouse_id' => $oldWarehouseId,
                        'spare_part_id' => $oldSparePartId,
                        'qty' => $oldQty,
                    ]);
                }
            }

            // إنشاء/تحديث الحركة الجديدة
            $this->createOutTransaction($sparePartIssue);
            $this->updateStockLevel($sparePartIssue);

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('فشل تحديث حركة المخزون: ' . $e->getMessage(), [
                'spare_part_issue_id' => $sparePartIssue->id,
                'exception' => $e
            ]);
            return false;
        }
    }

    /**
     * إنشاء حركة OUT في inventory_transactions
     * 
     * @param SparePartIssue $sparePartIssue
     * @return InventoryTransaction
     */
    protected function createOutTransaction(SparePartIssue $sparePartIssue): InventoryTransaction
    {
        // التحقق من عدم وجود حركة مسبقة
        $existingTransaction = InventoryTransaction::where('spare_part_issue_id', $sparePartIssue->id)->first();
        
        if ($existingTransaction) {
            // تحديث الحركة الموجودة
            $existingTransaction->update([
                'warehouse_id' => $sparePartIssue->warehouse_id,
                'spare_part_id' => $sparePartIssue->spare_part_id,
                'qty' => $sparePartIssue->qty,
                'notes' => $sparePartIssue->notes ?? null,
            ]);
            return $existingTransaction;
        }

        // إنشاء حركة جديدة
        $transaction = InventoryTransaction::create([
            'id' => $this->generateTransactionId(),
            'warehouse_id' => $sparePartIssue->warehouse_id,
            'spare_part_id' => $sparePartIssue->spare_part_id,
            'tx_type' => 'OUT',
            'qty' => $sparePartIssue->qty,
            'ref_type' => 'SPARE_PART_ISSUE',
            'ref_id' => $sparePartIssue->id,
            'spare_part_issue_id' => $sparePartIssue->id,
            'notes' => $sparePartIssue->notes ?? null,
            'created_by' => $sparePartIssue->issued_by ?? auth()->id() ?? 1,
            'created_at' => $sparePartIssue->created_at ?? now(),
        ]);

        return $transaction;
    }

    /**
     * حذف حركة OUT من inventory_transactions
     * 
     * @param SparePartIssue $sparePartIssue
     * @return void
     */
    protected function deleteOutTransaction(SparePartIssue $sparePartIssue): void
    {
        InventoryTransaction::where('spare_part_issue_id', $sparePartIssue->id)->delete();
    }

    /**
     * حذف حركة OUT بناءً على البيانات
     * 
     * @param array $data
     * @return void
     */
    protected function deleteOutTransactionByData(array $data): void
    {
        InventoryTransaction::where('ref_type', 'SPARE_PART_ISSUE')
            ->where('ref_id', $data['id'] ?? null)
            ->delete();
    }

    /**
     * تحديث مستوى المخزون في stock_levels
     * 
     * @param SparePartIssue $sparePartIssue
     * @return void
     */
    protected function updateStockLevel(SparePartIssue $sparePartIssue): void
    {
        $stockLevel = StockLevel::firstOrNew([
            'warehouse_id' => $sparePartIssue->warehouse_id,
            'spare_part_id' => $sparePartIssue->spare_part_id,
        ]);

        // خصم الكمية من المخزون
        $stockLevel->qty = max(0, ($stockLevel->qty ?? 0) - $sparePartIssue->qty);
        $stockLevel->save();
    }

    /**
     * إرجاع الكمية إلى المخزون
     * 
     * @param SparePartIssue $sparePartIssue
     * @return void
     */
    protected function restoreStockLevel(SparePartIssue $sparePartIssue): void
    {
        $stockLevel = StockLevel::firstOrNew([
            'warehouse_id' => $sparePartIssue->warehouse_id,
            'spare_part_id' => $sparePartIssue->spare_part_id,
        ]);

        // إرجاع الكمية إلى المخزون
        $stockLevel->qty = ($stockLevel->qty ?? 0) + $sparePartIssue->qty;
        $stockLevel->save();
    }

    /**
     * إرجاع الكمية بناءً على البيانات
     * 
     * @param array $data
     * @return void
     */
    protected function restoreStockLevelByData(array $data): void
    {
        if (!isset($data['warehouse_id']) || !isset($data['spare_part_id']) || !isset($data['qty'])) {
            return;
        }

        $stockLevel = StockLevel::firstOrNew([
            'warehouse_id' => $data['warehouse_id'],
            'spare_part_id' => $data['spare_part_id'],
        ]);

        $stockLevel->qty = ($stockLevel->qty ?? 0) + $data['qty'];
        $stockLevel->save();
    }

    /**
     * توليد معرف فريد لحركة المخزون
     * 
     * @return int
     */
    protected function generateTransactionId(): int
    {
        $lastId = InventoryTransaction::max('id') ?? 0;
        return $lastId + 1;
    }
}

