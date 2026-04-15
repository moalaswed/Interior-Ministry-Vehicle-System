<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Traits\Auditable;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class VehicleStatusHistory
 * 
 * @property int $id
 * @property int $vehicle_id
 * @property string $from_status
 * @property string $to_status
 * @property string|null $reason
 * @property int|null $changed_by
 * @property Carbon $changed_at
 *
 * @package App\Models
 */
class VehicleStatusHistory extends Model
{
	use Auditable;
	protected $table = 'vehicle_status_history';
	public $timestamps = false;

	protected $casts = [
		'vehicle_id' => 'int',
		'changed_by' => 'int',
		'changed_at' => 'datetime'
	];

	protected $fillable = [
		'vehicle_id',
		'from_status',
		'to_status',
		'reason',
		'changed_by',
		'changed_at'
	];

	public function vehicle()
	{
		return $this->belongsTo(Vehicle::class);
	}

	public function changedByUser()
	{
		return $this->belongsTo(User::class, 'changed_by');
	}
}
