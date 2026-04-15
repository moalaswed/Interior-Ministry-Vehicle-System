<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Traits\Auditable;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class VehicleInsurance
 * 
 * @property int $id
 * @property int $vehicle_id
 * @property string $policy_no
 * @property string|null $provider
 * @property Carbon|null $issued_at
 * @property Carbon $expires_at
 * @property string $status
 * @property string|null $notes
 * @property int $created_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @package App\Models
 */
class VehicleInsurance extends Model
{
	use Auditable;
	protected $table = 'vehicle_insurances';

	protected $casts = [
		'id' => 'int',
		'vehicle_id' => 'int',
		'issued_at' => 'datetime',
		'expires_at' => 'datetime',
		'created_by' => 'int'
	];

	protected $fillable = [
		'vehicle_id',
		'policy_no',
		'provider',
		'issued_at',
		'expires_at',
		'status',
		'notes',
		'created_by'
	];

	public function vehicle()
	{
		return $this->belongsTo(Vehicle::class);
	}

	public function user()
	{
		return $this->belongsTo(User::class, 'created_by');
	}
}
