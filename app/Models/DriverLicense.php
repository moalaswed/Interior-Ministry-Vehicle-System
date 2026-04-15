<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Traits\Auditable;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class DriverLicense
 * 
 * @property int $id
 * @property int $driver_id
 * @property string $license_no
 * @property string|null $category
 * @property Carbon|null $issued_at
 * @property Carbon|null $expires_at
 *
 * @package App\Models
 */
class DriverLicense extends Model
{
	use Auditable;
	protected $table = 'driver_license';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'id' => 'int',
		'driver_id' => 'int',
		'issued_at' => 'datetime',
		'expires_at' => 'datetime'
	];

	protected $fillable = [
		'driver_id',
		'license_no',
		'category',
		'issued_at',
		'expires_at'
	];
}
