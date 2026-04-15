<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class AuditLog
 * 
 * @property int $id
 * @property int|null $user_id
 * @property string $action
 * @property string|null $entity_type
 * @property int|null $entity_id
 * @property string|null $ip_address
 * @property string|null $user_agent
 * @property string|null $details
 * @property Carbon $created_at
 *
 * @package App\Models
 */
class AuditLog extends Model
{
	protected $table = 'audit_logs';

	// Timestamps are managed manually or via database default for created_at
	public $timestamps = false; // logic handles created_at via DB or service

	protected $casts = [
		// 'id' => 'int', // Standard ID doesn't need explicit cast usually
		'user_id' => 'int',
		'entity_id' => 'int',
		'details' => 'array',
	];

	protected $fillable = [
		'user_id',
		'action',
		'entity_type',
		'entity_id',
		'ip_address',
		'user_agent',
		'details'
	];

	public function user()
	{
		return $this->belongsTo(\App\Models\User::class);
	}
}
