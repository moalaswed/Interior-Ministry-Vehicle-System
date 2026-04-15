<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Traits\Auditable;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class MovementTrip
 * 
 * @property int $id
 * @property int $movement_request_id
 * @property Carbon|null $depart_at
 * @property Carbon|null $return_at
 * @property int|null $depart_odometer
 * @property int|null $return_odometer
 * @property string|null $actual_notes
 *
 * @package App\Models
 */
class MovementTrip extends Model
{
	use Auditable;
	protected $table = 'movement_trips';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'id' => 'int',
		'movement_request_id' => 'int',
		'depart_at' => 'datetime',
		'return_at' => 'datetime',
		'depart_odometer' => 'int',
		'return_odometer' => 'int'
	];

	protected $fillable = [
		'movement_request_id',
		'depart_at',
		'return_at',
		'depart_odometer',
		'return_odometer',
		'actual_notes'
	];
}
