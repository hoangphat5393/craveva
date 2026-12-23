<?php

namespace App\Models;

use App\Notifications\ResetPassword;
use App\Notifications\VerifyEmail;
use App\Scopes\ActiveScope;
use App\Scopes\CompanyScope;
use Illuminate\Auth\Authenticatable;
use Illuminate\Auth\MustVerifyEmail as AuthMustVerifyEmail;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Contracts\Auth\Access\Authorizable as AuthorizableContract;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\Access\Authorizable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use IvanoMatteo\LaravelDeviceTracking\Traits\UseDevices;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Fortify\TwoFactorAuthenticationProvider;

/**
 * App\Models\UserAuth
 *
 * @property string $name
 * @property string $email
 * @property string $password
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @mixin \Eloquent
 *
 * @property int $two_factor_confirmed
 * @property int $two_factor_email_confirmed
 * @property string|null $salutation
 * @property string|null $two_fa_verify_via
 * @property string|null $two_factor_code when authenticator is email
 * @property Carbon|null $two_factor_expires_at
 * @property-read User|null $user
 * @property-read User|null $userWithoutCompany
 * @property-read Collection|User[] $users
 * @property-read int|null $users_count
 *
 * @method static \Illuminate\Database\Eloquent\Builder|UserAuth newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UserAuth newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|UserAuth query()
 */
class UserAuth extends BaseModel implements AuthenticatableContract, AuthorizableContract, CanResetPasswordContract, MustVerifyEmail
{
    use Authenticatable, AuthMustVerifyEmail, Authorizable, CanResetPassword, HasFactory, Notifiable, TwoFactorAuthenticatable;
    use UseDevices;

    protected $fillable = ['email', 'password', 'remember_token', 'email_verification_code', 'email_verified_at', 'email_code_expires_at'];

    protected $hidden = ['password'];

    public $dates = ['two_factor_expires_at', 'email_code_expires_at'];

    public function setPasswordAttribute(mixed $value): void
    {
        if ($value === null || $value === '') {
            $this->attributes['password'] = $value;

            return;
        }

        $this->attributes['password'] = Hash::needsRehash($value) ? Hash::make($value) : $value;
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'user_auth_id')->withoutGlobalScope(ActiveScope::class);
    }

    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'user_auth_id')->withoutGlobalScope(ActiveScope::class);
    }

    public function userWithoutCompany(): HasOne
    {
        return $this->hasOne(User::class, 'user_auth_id')->withoutGlobalScope(CompanyScope::class);
    }

    public function generateTwoFactorCode()
    {
        $this->timestamps = false;
        $this->two_factor_code = rand(100000, 999999);
        $this->two_factor_expires_at = now()->addMinutes(10);
        $this->save();
    }

    public function resetTwoFactorCode()
    {
        $this->timestamps = false;
        $this->two_factor_code = null;
        $this->two_factor_expires_at = null;
        $this->save();
    }

    public function confirmTwoFactorAuth($code)
    {
        $codeIsValid = app(TwoFactorAuthenticationProvider::class)
            ->verify(decrypt($this->two_factor_secret), $code);

        if ($codeIsValid) {
            $this->two_factor_confirmed = true;
            $this->save();

            return true;
        }

        return false;
    }

    public static function createUserAuthCredentials($email, $password = null, $oldEmail = null)
    {
        $checkAuth = UserAuth::where('email', $email)->first();

        if (is_null($checkAuth)) {
            if (is_null($password)) {
                $string = '1234567890ABCDEFGHIJKLMNOPQRSTUVWXYZabcefghijklmnopqrstuvwxyz';
                $password = substr(str_shuffle($string), 0, 8);
            }

            if (! is_null($oldEmail)) {
                UserAuth::where('email', $oldEmail)->update(['email' => $email]);

                return $checkAuth;
            }

            $verifiedAt = user() ? now() : null;
            $checkAuth = UserAuth::create(['email' => $email, 'password' => bcrypt($password), 'email_verified_at' => $verifiedAt]);
            session(['auth_pass' => $password]);
        }

        return $checkAuth;
    }

    /**
     * @throws ValidationException
     */
    public static function validateLoginActiveDisabled($userAuth)
    {

        self::restrictUserLoginFromOtherSubdomain($userAuth);

        $globalSetting = GlobalSetting::first();
        $userCompaniesCount = DB::table('companies')
            ->leftJoin('users', 'users.company_id', '=', 'companies.id')
            ->where('users.email', $userAuth->email)
            ->count('companies.id');
        $userInactiveCompaniesCount = DB::table('companies')
            ->leftJoin('users', 'users.company_id', '=', 'companies.id')
            ->where('users.email', $userAuth->email)
            ->where('companies.status', 'inactive')
            ->count('companies.id');

        if ($globalSetting->company_need_approval) {
            $userUnapprovedCompaniesCount = DB::table('companies')
                ->leftJoin('users', 'users.company_id', '=', 'companies.id')
                ->where('users.email', $userAuth->email)
                ->where('companies.approved', 0)
                ->count('companies.id');

            // Check count of all user companies and match with total unapproved companies
            if ($userCompaniesCount > 0 && $userCompaniesCount == $userUnapprovedCompaniesCount) {
                throw ValidationException::withMessages([
                    'email' => __('auth.failedCompanyUnapproved'),
                ]);
            }
        }

        // Check count of all user companies and match with total inactive companies
        if ($userCompaniesCount > 0 && $userCompaniesCount == $userInactiveCompaniesCount) {
            throw ValidationException::withMessages([
                'email' => __('auth.companyAccountDisabled'),
            ]);
        }

        // Check count of all user status and match with total user
        if ($userAuth->users->where('status', 'deactive')->count() == $userAuth->users->count()) {
            throw ValidationException::withMessages([
                'email' => __('auth.failedBlocked'),
            ]);
        }

        // Check count of all user login and match with total user
        if ($userAuth->users->where('login', 'disable')->count() == $userAuth->users->count()) {
            throw ValidationException::withMessages([
                'email' => __('auth.failedLoginDisabled'),
            ]);
        }
    }

    public function sendEmailVerificationNotification()
    {
        $id = (user() ? user()->user_auth_id : $this->id);

        UserAuth::where('id', $id)
            ->update([
                'email_verification_code' => random_int(100000, 999999),
                'email_code_expires_at' => now()->addMinutes(30),
                'email_verified_at' => null,
            ]);
        $this->notify(new VerifyEmail); // my notification
    }

    private static function restrictUserLoginFromOtherSubdomain($userAuth)
    {
        if (! module_enabled('Subdomain')) {
            return true;
        }

        $company = getCompanyBySubDomain();

        // Check if superadmin is trying to login. Make sure the database do not have main domain as subdomain
        if (! $company) {
            $userCount = $userAuth->users->whereNull('company_id')->count();
        } else {
            $userCount = $userAuth->users->where('company_id', $company->id)->count();
        }

        if (! $userCount) {
            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        return true;
    }

    public static function multipleUserLoginSubdomain()
    {
        $company = getCompanyBySubDomain();

        if ($company) {
            $user = DB::table('users')
                ->where('email', user()->email)
                ->where('company_id', $company->id)
                ->first();

            session(['company' => $company]);
            session(['user' => $user]);
            session()->forget('user_roles');
            session()->forget('sidebar_user_perms');

            flushCompanySpecificSessions();
            Auth::loginUsingId($user->user_auth_id);
        }
    }

    /**
     * Send the password reset notification.
     *
     * @param  string  $token
     * @return void
     */
    public function sendPasswordResetNotification($token)
    {
        $this->notify(new ResetPassword($token));
    }
}
