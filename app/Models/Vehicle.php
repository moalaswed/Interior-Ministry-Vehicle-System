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
 * Class Vehicle
 * 
 * @property int $id
 * @property int $military_no
 * @property int $civil_plate_no
 * @property string $chassis_no
 * @property string $engine_no
 * @property string $vehicle_type
 * @property string|null $model
 * @property string|null $design_type
 * @property int|null $manufacture_year
 * @property string|null $manufacture_country
 * @property int|null $horsepower
 * @property float|null $purchase_price
 * @property int|null $payload_kg
 * @property string|null $color
 * @property string|null $odometer_state
 * @property int|null $odometer_value
 * @property string $current_status
 * @property int|null $agency_id
 * @property int|null $current_location_id
 * @property string|null $notes
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Collection|DriverAssignment[] $driver_assignments
 * @property Collection|Tamleek[] $tamleeks
 *
 * @package App\Models
 */
class Vehicle extends Model
{
	use Auditable;
	protected $table = 'vehicles';

	protected $casts = [
		'military_no' => 'int',
		'civil_plate_no' => 'int',
		'manufacture_year' => 'int',
		'horsepower' => 'int',
		'purchase_price' => 'float',
		'payload_kg' => 'int',
		'odometer_value' => 'int',
		'agency_id' => 'int',
		'current_location_id' => 'int'
	];

	protected $fillable = [
		'military_no',
		'civil_plate_no',
		'chassis_no',
		'engine_no',
		'vehicle_type',
		'model',
		'design_type',
		'manufacture_year',
		'manufacture_country',
		'horsepower',
		'purchase_price',
		'payload_kg',
		'color',
		'odometer_state',
		'odometer_value',
		'current_status',
		'agency_id',
		'current_location_id',
		'notes'
	];

	public function agency()
	{
		return $this->belongsTo(Agency::class);
	}

	public function currentLocation()
	{
		return $this->belongsTo(Location::class, 'current_location_id');
	}

	public function driver_assignments()
	{
		return $this->hasMany(DriverAssignment::class);
	}

	public function tamleeks()
	{
		return $this->hasMany(Tamleek::class);
	}

	public function movementRequests()
	{
		return $this->hasMany(MovementRequest::class);
	}

	public function maintenanceWorkOrders()
	{
		return $this->hasMany(MaintenanceWorkOrder::class);
	}
}
