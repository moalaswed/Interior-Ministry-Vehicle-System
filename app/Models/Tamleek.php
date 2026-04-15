<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Traits\Auditable;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Tamleek
 * 
 * @property int $id
 * @property int $vehicle_id
 * @property string $owner_type
 * @property int|null $driver_id
 * @property string|null $owner_full_name
 * @property int|null $owner_national_no
 * @property int|null $owner_military_no
 * @property int|null $owner_phone
 * @property float|null $ownership_price
 * @property string $currency
 * @property Carbon $ownership_start_at
 * @property Carbon|null $ownership_end_at
 * @property string $status
 * @property int|null $document_no
 * @property string|null $notes
 * @property int|null $created_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property User|null $user
 * @property Driver|null $driver
 * @property Vehicle $vehicle
 *
 * @package App\Models
 */
class Tamleek extends Model
{
	use Auditable;
	protected $table = 'tamleek';

	protected $casts = [
		'vehicle_id' => 'int',
		'driver_id' => 'int',
		'owner_national_no' => 'int',
		'owner_military_no' => 'int',
		'ownership_price' => 'float',
		'ownership_start_at' => 'datetime',
		'ownership_end_at' => 'datetime',
		'created_by' => 'int'
	];

	protected $fillable = [
		'vehicle_id',
		'owner_type',
		'driver_id',
		'owner_full_name',
		'owner_national_no',
		'owner_military_no',
		'owner_phone',
		'ownership_price',
		'currency',
		'ownership_start_at',
		'ownership_end_at',
		'status',
		'document_no',
		'notes',
		'created_by'
	];

	public function user()
	{
		return $this->belongsTo(User::class, 'created_by');
	}

	public function driver()
	{
		return $this->belongsTo(Driver::class);
	}

	public function vehicle()
	{
		return $this->belongsTo(Vehicle::class);
	}
}
