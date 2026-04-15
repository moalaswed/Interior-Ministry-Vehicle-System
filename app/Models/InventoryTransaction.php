<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Traits\Auditable;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class InventoryTransaction
 * 
 * @property int $id
 * @property int $warehouse_id
 * @property int $spare_part_id
 * @property string $tx_type
 * @property float $qty
 * @property string|null $ref_type
 * @property int|null $ref_id
 * @property string|null $notes
 * @property int $created_by
 * @property Carbon $created_at
 *
 * @package App\Models
 */
class InventoryTransaction extends Model
{
	use Auditable;
	protected $table = 'inventory_transactions';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'id' => 'int',
		'warehouse_id' => 'int',
		'spare_part_id' => 'int',
		'qty' => 'float',
		'ref_id' => 'int',
		'spare_part_issue_id' => 'int',
		'created_by' => 'int'
	];

	protected $fillable = [
		'warehouse_id',
		'spare_part_id',
		'tx_type',
		'qty',
		'ref_type',
		'ref_id',
		'spare_part_issue_id',
		'notes',
		'created_by'
	];

	/**
	 * العلاقة مع SparePartIssue
	 */
	public function sparePartIssue(): BelongsTo
	{
		return $this->belongsTo(SparePartIssue::class, 'spare_part_issue_id');
	}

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
}
