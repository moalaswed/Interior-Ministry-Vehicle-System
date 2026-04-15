<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Traits\Auditable;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class MaintenanceWorkOrder
 * 
 * @property int $id
 * @property int $vehicle_id
 * @property string $wo_type
 * @property Carbon $opened_at
 * @property Carbon|null $closed_at
 * @property string $status
 * @property string|null $description
 * @property string|null $notes
 * @property Carbon|null $next_due_at
 * @property int $created_by
 *
 * @package App\Models
 */
class MaintenanceWorkOrder extends Model
{
	use Auditable;
	protected $table = 'maintenance_work_orders';
	public $timestamps = false;

	protected $casts = [
		'vehicle_id' => 'int',
		'opened_at' => 'datetime',
		'closed_at' => 'datetime',
		'next_due_at' => 'datetime',
		'created_by' => 'int'
	];

	protected $fillable = [
		'vehicle_id',
		'wo_type',
		'opened_at',
		'closed_at',
		'status',
		'description',
		'notes',
		'next_due_at',
		'created_by'
	];

	public function vehicle()
	{
		return $this->belongsTo(Vehicle::class);
	}
}
