<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Traits\Auditable;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class DriverVehicleAssignment
 * 
 * @property int $id
 * @property int $driver_id
 * @property int $vehicle_id
 * @property Carbon $assigned_at
 * @property Carbon|null $unassigned_at
 * @property int|null $assigned_by
 * @property string|null $notes
 *
 * @package App\Models
 */
class DriverVehicleAssignment extends Model
{
	use Auditable;
	protected $table = 'driver_vehicle_assignments';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'id' => 'int',
		'driver_id' => 'int',
		'vehicle_id' => 'int',
		'assigned_at' => 'datetime',
		'unassigned_at' => 'datetime',
		'assigned_by' => 'int'
	];

	protected $fillable = [
		'driver_id',
		'vehicle_id',
		'assigned_at',
		'unassigned_at',
		'assigned_by',
		'notes'
	];
}
