<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Traits\Auditable;

use Illuminate\Database\Eloquent\Model;

/**
 * Class StockLevel
 * 
 * @property int $warehouse_id
 * @property int $spare_part_id
 * @property float $qty
 *
 * @package App\Models
 */
class StockLevel extends Model
{
	use Auditable;
	protected $table = 'stock_levels';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'warehouse_id' => 'int',
		'spare_part_id' => 'int',
		'qty' => 'float'
	];

	protected $fillable = [
		'qty'
	];
}
