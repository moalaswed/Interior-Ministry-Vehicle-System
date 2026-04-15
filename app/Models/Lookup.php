<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Traits\Auditable;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Lookup
 * 
 * @property int $id
 * @property string $type
 * @property string|null $key
 * @property string $value
 * @property int $sort_order
 * @property bool $is_active
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @package App\Models
 */
class Lookup extends Model
{
	use Auditable;
	// Lookup type constants
	public const DESIGN_TYPE = 'design_type';
	public const VEHICLE_TYPE = 'vehicle_type';
	public const VEHICLE_MODEL = 'vehicle_model';
	public const MANUFACTURE_COUNTRY = 'manufacture_country';
	public const COLOR = 'color';
	public const PURCHASE_SOURCE = 'purchase_source';
	public const MAINTENANCE_TYPE = 'maintenance_type';
	public const INSURANCE_COMPANY = 'insurance_companies';

	protected $table = 'lookups';

	protected $casts = [
		'sort_order' => 'int',
		'is_active' => 'bool'
	];

	protected $fillable = [
		'type',
		'key',
		'value',
		'sort_order',
		'is_active'
	];
}
