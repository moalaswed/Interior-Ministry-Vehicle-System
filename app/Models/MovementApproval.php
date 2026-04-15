<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Traits\Auditable;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class MovementApproval
 * 
 * @property int $id
 * @property int $movement_request_id
 * @property int $approver_user_id
 * @property string $approver_role
 * @property string $decision
 * @property string|null $comment
 * @property Carbon $decided_at
 *
 * @package App\Models
 */
class MovementApproval extends Model
{
	use Auditable;
	protected $table = 'movement_approvals';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'id' => 'int',
		'movement_request_id' => 'int',
		'approver_user_id' => 'int',
		'decided_at' => 'datetime'
	];

	protected $fillable = [
		'movement_request_id',
		'approver_user_id',
		'approver_role',
		'decision',
		'comment',
		'decided_at'
	];
}
