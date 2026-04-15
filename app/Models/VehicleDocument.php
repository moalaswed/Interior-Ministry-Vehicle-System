<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Traits\Auditable;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class VehicleDocument
 * 
 * @property int $id
 * @property int $vehicle_id
 * @property string $doc_type
 * @property string $file_path
 * @property Carbon|null $issued_at
 * @property Carbon|null $expires_at
 * @property int|null $created_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @package App\Models
 */
class VehicleDocument extends Model
{
	use Auditable;
	protected $table = 'vehicle_documents';
	public $incrementing = false;

	protected $casts = [
		'id' => 'int',
		'vehicle_id' => 'int',
		'issued_at' => 'datetime',
		'expires_at' => 'datetime',
		'created_by' => 'int'
	];

	protected $fillable = [
		'id',
		'vehicle_id',
		'doc_type',
		'file_path',
		'issued_at',
		'expires_at',
		'created_by'
	];
}
