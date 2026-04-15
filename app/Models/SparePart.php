<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Traits\Auditable;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class SparePart
 * 
 * @property int $id
 * @property string $sku
 * @property string $name
 * @property string|null $unit
 * @property int|null $min_level
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @package App\Models
 */
class SparePart extends Model
{
	use Auditable;
	protected $table = 'spare_parts';
	public $incrementing = false;

	protected $casts = [
		'id' => 'int',
		'min_level' => 'int'
	];

	protected $fillable = [
		'sku',
		'name',
		'unit',
		'min_level'
	];
}
