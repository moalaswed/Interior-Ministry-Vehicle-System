<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Traits\Auditable;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Location
 * 
 * @property int $id
 * @property string $name
 * @property int|null $agency_id
 * @property string|null $address
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @package App\Models
 */
class Location extends Model
{
	use Auditable;
	protected $table = 'locations';
	public $incrementing = false;

	protected $casts = [
		'id' => 'int',
		'agency_id' => 'int'
	];

	protected $fillable = [
		'name',
		'agency_id',
		'address'
	];
}
