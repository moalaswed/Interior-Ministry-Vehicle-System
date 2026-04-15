<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Traits\Auditable;

use Illuminate\Database\Eloquent\Model;

/**
 * Class AccidentRelation
 * 
 * @property int $id
 * @property int $accident_id
 * @property int $vehicle_id
 * @property int|null $driver_id
 * @property int|null $movement_request_id
 * @property int|null $created_by
 *
 * @package App\Models
 */
class AccidentRelation extends Model
{
	use Auditable;
	protected $table = 'accident_relations';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'id' => 'int',
		'accident_id' => 'int',
		'vehicle_id' => 'int',
		'driver_id' => 'int',
		'movement_request_id' => 'int',
		'created_by' => 'int'
	];

	protected $fillable = [
		'accident_id',
		'vehicle_id',
		'driver_id',
		'movement_request_id',
		'created_by'
	];

	public function accident()
	{
		return $this->belongsTo(Accident::class, 'accident_id');
	}

	public function vehicle()
	{
		return $this->belongsTo(Vehicle::class);
	}

	public function driver()
	{
		return $this->belongsTo(Driver::class);
	}
}
