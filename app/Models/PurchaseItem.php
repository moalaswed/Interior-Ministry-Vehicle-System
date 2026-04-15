<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Traits\Auditable;

use Illuminate\Database\Eloquent\Model;

/**
 * Class PurchaseItem
 * 
 * @property int $id
 * @property int $purchase_order_id
 * @property string $item_type
 * @property int|null $spare_part_id
 * @property string|null $description
 * @property float $qty
 * @property float $unit_price
 *
 * @package App\Models
 */
class PurchaseItem extends Model
{
	use Auditable;
	protected $table = 'purchase_items';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'id' => 'int',
		'purchase_order_id' => 'int',
		'spare_part_id' => 'int',
		'qty' => 'float',
		'unit_price' => 'float'
	];

	protected $fillable = [
		'purchase_order_id',
		'item_type',
		'spare_part_id',
		'description',
		'qty',
		'unit_price'
	];
}
