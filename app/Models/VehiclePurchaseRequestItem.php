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
 * Class VehiclePurchaseRequestItem
 * 
 * @property int $id
 * @property int $purchase_request_id
 * @property string $vehicle_type
 * @property string|null $model
 * @property string|null $design_type
 * @property int|null $manufacture_year
 * @property string|null $manufacture_country
 * @property int|null $horsepower
 * @property int|null $payload_kg
 * @property string|null $color
 * @property float $qty
 * @property float|null $estimated_unit_price
 * @property string $currency
 * @property string|null $notes
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property VehiclePurchaseRequest $vehicle_purchase_request
 * @property Collection|VehiclePurchase[] $vehicle_purchases
 *
 * @package App\Models
 */
class VehiclePurchaseRequestItem extends Model
{
	use Auditable;
	protected $table = 'vehicle_purchase_request_items';

	protected $casts = [
		'purchase_request_id' => 'int',
		'manufacture_year' => 'int',
		'horsepower' => 'int',
		'payload_kg' => 'int',
		'qty' => 'float',
		'estimated_unit_price' => 'float'
	];

	protected $fillable = [
		'purchase_request_id',
		'vehicle_type',
		'model',
		'design_type',
		'manufacture_year',
		'manufacture_country',
		'horsepower',
		'payload_kg',
		'color',
		'qty',
		'estimated_unit_price',
		'currency',
		'notes'
	];

	public function vehicle_purchase_request()
	{
		return $this->belongsTo(VehiclePurchaseRequest::class, 'purchase_request_id');
	}

	public function vehicle_purchases()
	{
		return $this->hasMany(VehiclePurchase::class, 'purchase_request_item_id');
	}
}
