<?php

namespace App\Observers;

use App\Models\SparePartIssue;
use App\Services\InventorySyncService;

class SparePartIssueObserver
{
    protected $inventorySyncService;

    public function __construct(InventorySyncService $inventorySyncService)
    {
        $this->inventorySyncService = $inventorySyncService;
    }

    /**
     * Handle the SparePartIssue "created" event.
     */
    public function created(SparePartIssue $sparePartIssue): void
    {
        // مزامنة المخزون تلقائياً عند إنشاء صرف جديد
        $this->inventorySyncService->syncInventoryFromIssue($sparePartIssue);
    }

    /**
     * Handle the SparePartIssue "updated" event.
     */
    public function updated(SparePartIssue $sparePartIssue): void
    {
        // الحصول على البيانات القديمة قبل التحديث
        $oldData = $sparePartIssue->getOriginal();

        // مزامنة المخزون تلقائياً عند تحديث صرف
        $this->inventorySyncService->updateInventoryFromIssue($sparePartIssue, $oldData);
    }

    /**
     * Handle the SparePartIssue "deleted" event.
     */
    public function deleted(SparePartIssue $sparePartIssue): void
    {
        // حذف حركة المخزون تلقائياً عند حذف صرف
        $this->inventorySyncService->removeInventoryFromIssue($sparePartIssue);
    }

    /**
     * Handle the SparePartIssue "restored" event.
     */
    public function restored(SparePartIssue $sparePartIssue): void
    {
        // مزامنة المخزون تلقائياً عند استعادة صرف محذوف
        $this->inventorySyncService->syncInventoryFromIssue($sparePartIssue);
    }

    /**
     * Handle the SparePartIssue "force deleted" event.
     */
    public function forceDeleted(SparePartIssue $sparePartIssue): void
    {
        // حذف حركة المخزون تلقائياً عند الحذف النهائي
        $this->inventorySyncService->removeInventoryFromIssue($sparePartIssue);
    }
}

