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
 * Class VehiclePurchaseRequest
 * 
 * @property int $id
 * @property string $pr_no
 * @property int|null $requesting_agency_id
 * @property int $requested_by
 * @property Carbon $requested_at
 * @property string $status
 * @property int|null $approved_by
 * @property Carbon|null $approved_at
 * @property string|null $rejection_reason
 * @property string|null $notes
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Agency|null $agency
 * @property User $user
 * @property Collection|VehiclePurchaseRequestItem[] $vehicle_purchase_request_items
 * @property Collection|VehiclePurchase[] $vehicle_purchases
 *
 * @package App\Models
 */
class VehiclePurchaseRequest extends Model
{
	use Auditable;
	protected $table = 'vehicle_purchase_requests';

	protected $casts = [
		'requesting_agency_id' => 'int',
		'requested_by' => 'int',
		'requested_at' => 'datetime',
		'approved_by' => 'int',
		'approved_at' => 'datetime'
	];

	protected $fillable = [
		'pr_no',
		'requesting_agency_id',
		'requested_by',
		'requested_at',
		'status',
		'approved_by',
		'approved_at',
		'rejection_reason',
		'notes'
	];

	public function agency()
	{
		return $this->belongsTo(Agency::class, 'requesting_agency_id');
	}

	public function user()
	{
		return $this->belongsTo(User::class, 'requested_by');
	}

	public function vehicle_purchase_request_items()
	{
		return $this->hasMany(VehiclePurchaseRequestItem::class, 'purchase_request_id');
	}

	public function vehicle_purchases()
	{
		return $this->hasMany(VehiclePurchase::class, 'purchase_request_id');
	}
}
