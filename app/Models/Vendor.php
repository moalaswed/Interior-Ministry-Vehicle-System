<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Traits\Auditable;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Vendor
 * 
 * @property int $id
 * @property string $name
 * @property string|null $phone
 * @property string|null $address
 * 
 * @property Collection|VehiclePurchase[] $vehicle_purchases
 *
 * @package App\Models
 */
class Vendor extends Model
{
	use Auditable;
	protected $table = 'vendors';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'id' => 'int'
	];

	protected $fillable = [
		'name',
		'phone',
		'address'
	];

	public function vehicle_purchases()
	{
		return $this->hasMany(VehiclePurchase::class);
	}
}
