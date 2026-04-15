<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Traits\Auditable;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Accident
 * 
 * @property int $id
 * @property Carbon $accident_date
 * @property string $accident_place
 * @property string $driver_name
 * @property int|null $military_no
 * @property int|null $national_no
 * @property string|null $accident_type
 * @property string|null $severity
 * @property int|null $casualties_count
 * @property string|null $damages_description
 * @property string|null $police_report_no
 * @property string|null $notes
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @package App\Models
 */
class Accident extends Model
{
	use Auditable;
	protected $table = 'accidents';
	public $incrementing = false;

	protected $casts = [
		'images' => 'array',
		'id' => 'int',
		'accident_date' => 'datetime',
		'military_no' => 'int',
		'national_no' => 'int',
		'casualties_count' => 'int'
	];

	protected $fillable = [
		'accident_date',
		'accident_place',
		'driver_name',
		'vehicle',
		'license_plate',
		'agency_id',
		'belongs_to',
		'military_no',
		'national_no',
		'accident_type',
		'severity',
		'casualties_count',
		'damages_description',
		'police_report_no',
		'notes',
		'images'
	];

	public function accidentRelation()
	{
		return $this->hasOne(AccidentRelation::class, 'accident_id');
	}

	public function agency()
	{
		return $this->belongsTo(Agency::class, 'agency_id');
	}
}
