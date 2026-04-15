<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Traits\Auditable;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class VehicleAcquisition
 * 
 * @property int $id
 * @property int $vehicle_id
 * @property int|null $purchase_order_id
 * @property Carbon|null $acquired_at
 * @property string $acquisition_type
 * @property string|null $document_no
 * @property string|null $notes
 *
 * @package App\Models
 */
class VehicleAcquisition extends Model
{
	use Auditable;
	protected $table = 'vehicle_acquisitions';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'id' => 'int',
		'vehicle_id' => 'int',
		'purchase_order_id' => 'int',
		'acquired_at' => 'datetime'
	];

	protected $fillable = [
		'id',
		'vehicle_id',
		'purchase_order_id',
		'acquired_at',
		'acquisition_type',
		'document_no',
		'notes'
	];
}
