<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Traits\Auditable;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class VehicleDecommission
 * 
 * @property int $id
 * @property int $vehicle_id
 * @property Carbon $decommission_at
 * @property string $reason
 * @property string|null $committee_notes
 * @property string|null $document_no
 * @property string $status
 * @property int $created_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @package App\Models
 */
class VehicleDecommission extends Model
{
	use Auditable;
	protected $table = 'vehicle_decommission';
	public $incrementing = false;

	protected $casts = [
		'id' => 'int',
		'vehicle_id' => 'int',
		'decommission_at' => 'datetime',
		'created_by' => 'int'
	];

	protected $fillable = [
		'id',
		'vehicle_id',
		'agency_id',
		'decommission_at',
		'reason',
		'committee_notes',
		'document_no',
		'status',
		'created_by'
	];
	public function vehicle()
	{
		return $this->belongsTo(Vehicle::class);
	}

	public function agency()
	{
		return $this->belongsTo(Agency::class, 'agency_id');
	}

	public function creator()
	{
		return $this->belongsTo(User::class, 'created_by');
	}
}
