<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Traits\Auditable;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class VehiclePurchase
 * 
 * @property int $id
 * @property string $vp_no
 * @property int|null $purchase_request_id
 * @property int|null $purchase_request_item_id
 * @property string|null $purchase_order_id
 * @property int|null $vendor_id
 * @property int|null $vehicle_id
 * @property Carbon|null $ordered_at
 * @property Carbon|null $purchased_at
 * @property Carbon|null $received_at
 * @property float $qty
 * @property float $unit_price
 * @property float|null $total_amount
 * @property string $currency
 * @property string|null $invoice_no
 * @property string|null $document_no
 * @property string $status
 * @property string|null $notes
 * @property int $created_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property PurchaseOrder|null $purchase_order
 * @property VehiclePurchaseRequest $vehicle_purchase_request
 * @property VehiclePurchaseRequestItem $vehicle_purchase_request_item
 * @property Vendor|null $vendor
 *
 * @package App\Models
 */
class VehiclePurchase extends Model
{
	use Auditable;
	protected $table = 'vehicle_purchases';

	protected $casts = [
		'purchase_request_id' => 'int',
		'purchase_request_item_id' => 'int',
		'vendor_id' => 'int',
		'vehicle_id' => 'int',
		'ordered_at' => 'datetime',
		'purchased_at' => 'datetime',
		'received_at' => 'datetime',
		'qty' => 'float',
		'unit_price' => 'float',
		'total_amount' => 'float',
		'created_by' => 'int'
	];

	protected $fillable = [
		'vp_no',
		'purchase_request_id',
		'purchase_request_item_id',
		'purchase_order_id',
		'vendor_id',
		'vehicle_id',
		'vehicle_model',
		'ordered_at',
		'purchased_at',
		'received_at',
		'qty',
		'unit_price',
		'total_amount',
		'currency',
		'invoice_no',
		'document_no',
		'status',
		'notes',
		'created_by'
	];

	public function purchase_order()
	{
		return $this->belongsTo(PurchaseOrder::class);
	}

	public function vehicle_purchase_request()
	{
		return $this->belongsTo(VehiclePurchaseRequest::class, 'purchase_request_id');
	}

	public function vehicle_purchase_request_item()
	{
		return $this->belongsTo(VehiclePurchaseRequestItem::class, 'purchase_request_item_id');
	}

	public function vendor()
	{
		return $this->belongsTo(Vendor::class);
	}
}
