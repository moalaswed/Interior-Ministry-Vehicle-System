<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Traits\Auditable;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class MaintenanceSchedule
 * 
 * @property int $id
 * @property int $vehicle_id
 * @property string $schedule_type
 * @property int|null $interval_km
 * @property Carbon|null $last_done_at
 * @property Carbon|null $next_due_at
 * @property bool $is_active
 *
 * @package App\Models
 */
class MaintenanceSchedule extends Model
{
	use Auditable;
	protected $table = 'maintenance_schedule';
	public $timestamps = false;

	protected $casts = [
		'vehicle_id' => 'int',
		'interval_km' => 'int',
		'last_done_at' => 'datetime',
		'next_due_at' => 'datetime',
		'is_active' => 'bool'
	];

	protected $fillable = [
		'vehicle_id',
		'schedule_type',
		'interval_km',
		'last_done_at',
		'next_due_at',
		'is_active'
	];

	public function vehicle()
	{
		return $this->belongsTo(Vehicle::class);
	}
}
