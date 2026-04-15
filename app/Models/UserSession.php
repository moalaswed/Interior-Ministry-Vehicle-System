<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Traits\Auditable;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class UserSession
 * 
 * @property int $id
 * @property int $user_id
 * @property Carbon $login_at
 * @property Carbon|null $logout_at
 * @property string|null $ip_address
 *
 * @package App\Models
 */
class UserSession extends Model
{
	use Auditable;
	protected $table = 'user_sessions';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'id' => 'int',
		'user_id' => 'int',
		'login_at' => 'datetime',
		'logout_at' => 'datetime'
	];

	protected $fillable = [
		'user_id',
		'login_at',
		'logout_at',
		'ip_address'
	];
}
