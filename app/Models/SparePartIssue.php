<?php

namespace App\Models;

use App\Traits\Auditable;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SparePartIssue extends Model
{
	use Auditable;
    protected $table = 'spare_part_issues';
    public $incrementing = false;

    protected $casts = [
        'id' => 'int',
        'warehouse_id' => 'int',
        'spare_part_id' => 'int',
        'qty' => 'int',
        'issued_by' => 'int',
        'issue_date' => 'date',
    ];

    protected $fillable = [
        'warehouse_id',
        'spare_part_id',
        'qty',
        'issued_by',
        'issue_date',
        'status',
        'notes',
    ];

    /**
     * العلاقة مع Warehouse
     */
    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }

    /**
     * العلاقة مع SparePart
     */
    public function sparePart(): BelongsTo
    {
        return $this->belongsTo(SparePart::class, 'spare_part_id');
    }

    /**
     * العلاقة مع User (المستخدم الذي قام بالصرف)
     */
    public function issuedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    /**
     * العلاقة مع InventoryTransaction
     */
    public function inventoryTransactions(): HasMany
    {
        return $this->hasMany(InventoryTransaction::class, 'spare_part_issue_id');
    }
}
