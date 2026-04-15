<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Traits\Auditable;

use Carbon\Carbon;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Class User
 * 
 * @property int $id
 * @property string $name
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property Carbon|null $password_changed_at
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Collection|DriverAssignment[] $driver_assignments
 * @property Collection|Tamleek[] $tamleeks
 * @property Collection|VehiclePurchaseRequest[] $vehicle_purchase_requests
 *
 * @package App\Models
 */
class User extends Authenticatable implements FilamentUser
{
	use HasFactory, Notifiable;

	protected $table = 'users';

	protected $casts = [
		'email_verified_at' => 'datetime',
		'password_changed_at' => 'datetime',
		'password' => 'hashed',
	];

	protected $hidden = [
		'password',
		'remember_token'
	];

	protected $fillable = [
		'name',
		'email',
		'email_verified_at',
		'password',
		'password_changed_at',
		'remember_token',
		'role'
	];

	public function driver_assignments()
	{
		return $this->hasMany(DriverAssignment::class, 'assigned_by');
	}

	public function tamleeks()
	{
		return $this->hasMany(Tamleek::class, 'created_by');
	}

	public function vehicle_purchase_requests()
	{
		return $this->hasMany(VehiclePurchaseRequest::class, 'requested_by');
	}

	public function hasRole($role): bool
	{
		return $this->role === $role;
	}

	public function isSuperAdmin(): bool
	{
		return $this->hasRole('SuperAdmin');
	}

	public function isManager(): bool
	{
		return $this->hasRole('Manager');
	}

	public function isUser(): bool
	{
		return $this->hasRole('User');
	}

	public function canAccessPanel(Panel $panel): bool
	{
		return true;
	}

	/**
	 * Check if the user needs to change their password.
	 * Returns true if password_changed_at is null (never changed password after initial setup).
	 */
	public function needsPasswordChange(): bool
	{
		return is_null($this->password_changed_at);
	}

	/**
	 * Default panel URL path after login (matches LoginController and Filament login response).
	 */
	public function defaultPanelPath(): string
	{
		if ($this->isSuperAdmin()) {
			return '/admin';
		}

		if ($this->isManager()) {
			return '/manager';
		}

		return '/user';
	}
}
