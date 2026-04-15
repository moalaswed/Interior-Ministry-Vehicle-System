<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Traits\Auditable;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class DriverAssignment
 * 
 * @property int $id
 * @property int|null $movement_request_id
 * @property string|null $permit_no
 * @property string|null $reference_no
 * @property int|null $vehicle_id
 * @property int|null $driver_id
 * @property string|null $driver_rank
 * @property string|null $destination
 * @property Carbon|null $assignment_date
 * @property Carbon|null $departure_date
 * @property Carbon|null $expected_return_date
 * @property Carbon|null $actual_return_date
 * @property string $status
 * @property string|null $notes
 * @property string $assignment_type
 * @property int|null $assigned_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property User|null $user
 * @property Driver|null $driver
 * @property MovementRequest|null $movement_request
 * @property Vehicle|null $vehicle
 *
 * @package App\Models
 */
class DriverAssignment extends Model
{
	use Auditable;
	protected $table = 'driver_assignments';

	protected $casts = [
		'movement_request_id' => 'int',
		'vehicle_id' => 'int',
		'driver_id' => 'int',
		'assignment_date' => 'datetime',
		'departure_date' => 'datetime',
		'expected_return_date' => 'datetime',
		'actual_return_date' => 'datetime',
		'assigned_by' => 'int'
	];

	protected $fillable = [
		'movement_request_id',
		'permit_no',
		'reference_no',
		'vehicle_id',
		'driver_id',
		'driver_rank',
		'destination',
		'assignment_date',
		'departure_date',
		'expected_return_date',
		'actual_return_date',
		'status',
		'notes',
		'assignment_type',
		'assigned_by'
	];

	public function user()
	{
		return $this->belongsTo(User::class, 'assigned_by');
	}

	public function driver()
	{
		return $this->belongsTo(Driver::class);
	}

	public function movement_request()
	{
		return $this->belongsTo(MovementRequest::class);
	}

	public function vehicle()
	{
		return $this->belongsTo(Vehicle::class);
	}
}
