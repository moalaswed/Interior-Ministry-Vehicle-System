<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Traits\Auditable;

use Illuminate\Database\Eloquent\Model;

/**
 * Class MaintenanceItem
 * 
 * @property int $id
 * @property int $work_order_id
 * @property int|null $spare_part_id
 * @property float|null $qty
 * @property float|null $labor_cost
 * @property float|null $part_cost
 * @property string|null $line_notes
 *
 * @package App\Models
 */
class MaintenanceItem extends Model
{
	use Auditable;
	protected $table = 'maintenance_items';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'id' => 'int',
		'work_order_id' => 'int',
		'spare_part_id' => 'int',
		'qty' => 'float',
		'labor_cost' => 'float',
		'part_cost' => 'float'
	];

	protected $fillable = [
		'work_order_id',
		'spare_part_id',
		'qty',
		'labor_cost',
		'part_cost',
		'line_notes'
	];
}
