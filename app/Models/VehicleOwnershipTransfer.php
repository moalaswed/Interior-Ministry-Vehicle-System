<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Traits\Auditable;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class VehicleOwnershipTransfer
 * 
 * @property int $id
 * @property int $vehicle_id
 * @property int|null $from_agency_id
 * @property int $to_agency_id
 * @property Carbon $transfer_at
 * @property string|null $transfer_reason
 * @property string|null $document_no
 * @property int $created_by
 *
 * @package App\Models
 */
class VehicleOwnershipTransfer extends Model
{
	use Auditable;
	protected $table = 'vehicle_ownership_transfers';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'id' => 'int',
		'vehicle_id' => 'int',
		'from_agency_id' => 'int',
		'to_agency_id' => 'int',
		'transfer_at' => 'datetime',
		'created_by' => 'int'
	];

	protected $fillable = [
		'id',
		'vehicle_id',
		'from_agency_id',
		'to_agency_id',
		'transfer_at',
		'transfer_reason',
		'document_no',
		'created_by'
	];
}
