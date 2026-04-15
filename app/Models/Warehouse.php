<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Traits\Auditable;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Class Warehouse
 * 
 * @property int $id
 * @property string $name
 * @property int|null $location_id
 *
 * @package App\Models
 */
class Warehouse extends Model
{
	use Auditable;
	protected $table = 'warehouses';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'id' => 'int',
		'location_id' => 'int'
	];

	protected $fillable = [
		'id',
		'name',
		'location_id'
	];

	/**
	 * العلاقة مع Location
	 */
	public function location(): BelongsTo
	{
		return $this->belongsTo(Location::class, 'location_id');
	}

	/**
	 * العلاقة مع SparePartIssue
	 */
	public function sparePartIssues(): HasMany
	{
		return $this->hasMany(SparePartIssue::class, 'warehouse_id');
	}

	/**
	 * العلاقة مع InventoryTransaction
	 */
	public function inventoryTransactions(): HasMany
	{
		return $this->hasMany(InventoryTransaction::class, 'warehouse_id');
	}

	/**
	 * العلاقة مع StockLevel
	 */
	public function stockLevels(): HasMany
	{
		return $this->hasMany(StockLevel::class, 'warehouse_id');
	}
}
