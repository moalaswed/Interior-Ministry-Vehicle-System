<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Traits\Auditable;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class PurchaseOrder
 * 
 * @property int $id
 * @property string $po_no
 * @property int $vendor_id
 * @property Carbon $ordered_at
 * @property string $status
 * @property float|null $total_amount
 * @property int $created_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Collection|VehiclePurchase[] $vehicle_purchases
 *
 * @package App\Models
 */
class PurchaseOrder extends Model
{
	use Auditable;
	protected $table = 'purchase_orders';
	public $incrementing = false;

	protected $casts = [
		'id' => 'int',
		'vendor_id' => 'int',
		'ordered_at' => 'datetime',
		'total_amount' => 'float',
		'created_by' => 'int'
	];

	protected $fillable = [
		'po_no',
		'vendor_id',
		'ordered_at',
		'status',
		'total_amount',
		'created_by'
	];

	public function vehicle_purchases()
	{
		return $this->hasMany(VehiclePurchase::class);
	}
}
