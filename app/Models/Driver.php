<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Traits\Auditable;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Driver
 * 
 * @property int $id
 * @property string $full_name
 * @property string $rank
 * @property int $military_no
 * @property int $national_no
 * @property int|null $agency_id
 * @property int|null $phone
 * @property string|null $notes
 * @property bool $is_active
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Collection|DriverAssignment[] $driver_assignments
 * @property Collection|Tamleek[] $tamleeks
 *
 * @package App\Models
 */
class Driver extends Model
{
	use Auditable;
	protected $table = 'drivers';

	protected $casts = [
		'military_no' => 'int',
		'national_no' => 'int',
		'agency_id' => 'int',
		'is_active' => 'bool'
	];

	protected $fillable = [
		'full_name',
		'driver_type',
		'rank',
		'military_no',
		'national_no',
		'agency_id',
		'phone',
		'notes',
		'is_active'
	];

	public function driver_assignments()
	{
		return $this->hasMany(DriverAssignment::class);
	}

	// Alias for camelCase access
	public function driverAssignments()
	{
		return $this->driver_assignments();
	}

	public function agency()
	{
		return $this->belongsTo(Agency::class);
	}

	public function tamleeks()
	{
		return $this->hasMany(Tamleek::class);
	}

	public function driverLicense()
	{
		return $this->hasOne(DriverLicense::class, 'driver_id');
	}
}
