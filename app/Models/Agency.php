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
 * Class Agency
 * 
 * @property int $id
 * @property string $agency_name
 * @property int|null $parent_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Collection|VehiclePurchaseRequest[] $vehicle_purchase_requests
 *
 * @package App\Models
 */
class Agency extends Model
{
	use Auditable;
	protected $table = 'agencies';

	protected $casts = [
		'parent_id' => 'int'
	];

	protected $fillable = [
		'agency_name',
		'parent_id'
	];

	public function vehicle_purchase_requests()
	{
		return $this->hasMany(VehiclePurchaseRequest::class, 'requesting_agency_id');
	}
}
