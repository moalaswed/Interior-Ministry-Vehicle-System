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
 * Class MovementRequest
 * 
 * @property int $id
 * @property string $request_type
 * @property string|null $permit_no
 * @property string|null $reference_no
 * @property int|null $requesting_agency_id
 * @property string|null $delivered_by_doc
 * @property string|null $recipient_name
 * @property string|null $recipient_rank
 * @property string|null $destination
 * @property int $vehicle_id
 * @property int|null $driver_id
 * @property Carbon $request_date
 * @property Carbon|null $expected_return_at
 * @property string $status
 * @property int $created_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Collection|DriverAssignment[] $driver_assignments
 *
 * @package App\Models
 */
class MovementRequest extends Model
{
	use Auditable;
	protected $table = 'movement_requests';

	protected $casts = [
		'requesting_agency_id' => 'int',
		'vehicle_id' => 'int',
		'driver_id' => 'int',
		'request_date' => 'datetime',
		'expected_return_at' => 'datetime',
		'created_by' => 'int'
	];

	protected $fillable = [
		'request_type',
		'permit_no',
		'reference_no',
		'requesting_agency_id',
		'delivered_by_doc',
		'recipient_name',
		'recipient_rank',
		'destination',
		'vehicle_id',
		'driver_id',
		'request_date',
		'expected_return_at',
		'status',
		'created_by'
	];

	public function driver_assignments()
	{
		return $this->hasMany(DriverAssignment::class);
	}

	public function vehicle()
	{
		return $this->belongsTo(Vehicle::class);
	}

	public function requestingAgency()
	{
		return $this->belongsTo(Agency::class, 'requesting_agency_id');
	}

	public function driver()
	{
		return $this->belongsTo(Driver::class);
	}
}
