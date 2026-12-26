<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Laravel\Sanctum\HasApiTokens;
/**
 * Class User
 * 
 * @property int $id
 * @property string $name
 * @property string|null $username
 * @property string $email
 * @property string|null $mobile
 * @property string|null $photos
 * @property string $status
 * @property bool $is_active
 * @property float $balance
 * @property float $over_due
 * @property string $currency
 * @property string|null $otp
 * @property bool $otp_enabled
 * @property Carbon|null $otp_expired_at
 * @property string|null $reset_code
 * @property Carbon|null $reset_code_expired_at
 * @property bool $google2fa_enabled
 * @property string|null $google2fa_secret
 * @property string|null $merchant_trade_no
 * @property bool $api_allow
 * @property string|null $api_key
 * @property string|null $api_ip
 * @property string|null $theme_mode
 * @property string|null $hwid
 * @property Carbon|null $purchase_at
 * @property Carbon|null $expired_at
 * @property string $license
 * @property string $password
 * @property int $active
 * @property string|null $confirmation_code
 * @property bool $confirmed
 * @property string|null $remember_token
 * @property Carbon|null $email_verified_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property Carbon|null $last_login
 * @property bool $email_is_placeholder
 * @property array|null $completed_tours
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property Carbon|null $two_factor_confirmed_at
 * @property Carbon|null $terms_accepted_at
 * @property string $role
 *
 * @package App\Models
 */
class User extends Authenticatable
{
	 use HasApiTokens, HasFactory, Notifiable, HasRoles;
	use SoftDeletes;
	protected $table = 'users';

	protected $casts = [
		'is_active' => 'bool',
		'balance' => 'float',
		'over_due' => 'float',
		'otp_enabled' => 'bool',
		'otp_expired_at' => 'datetime',
		'reset_code_expired_at' => 'datetime',
		'google2fa_enabled' => 'bool',
		'api_allow' => 'bool',
		'purchase_at' => 'datetime',
		'expired_at' => 'datetime',
		'active' => 'int',
		'confirmed' => 'bool',
		'email_verified_at' => 'datetime',
		'last_login' => 'datetime',
		'email_is_placeholder' => 'bool',
		'completed_tours' => 'json',
		'two_factor_confirmed_at' => 'datetime',
		'terms_accepted_at' => 'datetime'
	];

	protected $hidden = [
		'google2fa_secret',
		'password',
		'remember_token',
		'two_factor_secret'
	];

	protected $fillable = [
		'name',
		'username',
		'email',
		'mobile',
		'photos',
		'status',
		'is_active',
		'balance',
		'over_due',
		'currency',
		'otp',
		'otp_enabled',
		'otp_expired_at',
		'reset_code',
		'reset_code_expired_at',
		'google2fa_enabled',
		'google2fa_secret',
		'merchant_trade_no',
		'api_allow',
		'api_key',
		'api_ip',
		'theme_mode',
		'hwid',
		'purchase_at',
		'expired_at',
		'license',
		'password',
		'active',
		'confirmation_code',
		'confirmed',
		'remember_token',
		'email_verified_at',
		'last_login',
		'email_is_placeholder',
		'completed_tours',
		'two_factor_secret',
		'two_factor_recovery_codes',
		'two_factor_confirmed_at',
		'terms_accepted_at',
		'role'
	];
	/**
     * Why this user may not sign in, or null when they may. Every way of
     * signing in has to ask. The message may contain a link, for the sign-in pages.
     */
    public function signInRefusal(): ?string
    {
        if (! $this->active) {
            return __('auth.active');
        }

        if (config('auth.users.confirm_email') && ! $this->confirmed) {
            return __('auth.notconfirmed', ['url' => route('confirm.send', [$this->email])]);
        }

        return null;
    }
	  /** The most guided tours remembered for one user. */
    public const MAX_TOURS = 50;

    public function hasCompletedTour(string $tour): bool
    {
        return in_array($tour, $this->completed_tours ?? [], true);
    }
	 /**
     * Whether the user may enter the admin area: with any permission of it, which
     * is every permission except those that open an area of the application
     * (config/permissions.php). Each screen still asks for its own permission;
     * "admin.access" opens the dashboard.
     */
    public function mayEnterAdminArea(): bool
    {
        $administration = array_diff(array_keys((array) config('permissions.list')), (array) config('permissions.areas', []));

        return $this->hasRole('admin')
            || $this->roles->contains(fn (Role $role) => array_intersect($administration, $role->permissions ?? []) !== []);
    }
	  /**
     * Whether a role of the user grants the permission (config/permissions.php).
     * admins have all of them.
     */
    public function hasPermission(string $permission): bool
    {
        return $this->hasRole('admin')
            || $this->roles->contains(fn (Role $role) => in_array($permission, $role->permission ?? [], true));
    }
}
