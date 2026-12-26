<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Helper\Reply;
use App\Http\Requests\SuperAdmin\Register\StoreRequest;
use App\Models\Company;
use App\Models\EmployeeDetails;
use App\Models\GlobalSetting;
use App\Models\Role;
use App\Models\SuperAdmin\SeoDetail;
use App\Models\SuperAdmin\SignUpSetting;
use App\Models\SuperAdmin\TrFrontDetail;
use App\Models\UniversalSearch;
use App\Models\User;
use App\Models\UserAuth;
use App\Notifications\NewUser;
use App\Scopes\ActiveScope;
use App\Scopes\CompanyScope;
use App\Support\SaasLayoutProps;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Symfony\Component\Mailer\Exception\TransportException;

class CompanyRegisterController extends FrontBaseController
{
    public function index()
    {
        $this->global = GlobalSetting::first();

        $user = user();

        if ($user) {
            if (! is_null($user->company_id)) {
                return redirect(getDomainSpecificUrl(route('login'), $user->company));
            }

            // Redirect superadmin
            return redirect(getDomainSpecificUrl(route('login')));
        }

        $this->seoDetail = SeoDetail::where('page_name', 'home')->first();
        $this->pageTitle = __('app.signup');

        $view = 'super-admin.saas.register';

        if ($this->global->frontend_disable || $this->global->setup_homepage == 'custom') {
            $view = 'super-admin.register';
        }

        $this->trFrontDetail = TrFrontDetail::where('language_setting_id', $this->localeLanguage->id)->first();
        $this->trFrontDetail = $this->trFrontDetail ?: TrFrontDetail::where('language_setting_id', $this->enLocaleLanguage->id)->first();

        $signUpCount = SignUpSetting::select('id', 'language_setting_id')->where('language_setting_id', $this->localeLanguage ? $this->localeLanguage->id : null)->count();
        $this->signUpMessage = SignUpSetting::where('language_setting_id', $signUpCount > 0 ? ($this->localeLanguage ? $this->localeLanguage->id : null) : null)->first();

        $this->registrationStatus = $this->global;

        if ($view === 'super-admin.saas.register') {
            Inertia::setRootView('layouts.saas-vue');

            $closedMsg = $this->signUpMessage?->message
                ? (string) preg_replace('~^<p>(.*?)</p>$~', '$1', $this->signUpMessage->message)
                : '';

            return Inertia::render('Saas/Register', [
                'pageTitle' => (string) __('app.signup'),
                'saas' => SaasLayoutProps::build(
                    $this->setting,
                    $this->frontDetail,
                    $this->trFrontDetail,
                    $this->frontMenu,
                    $this->footerSettings ?? [],
                    $this->languages ?? [],
                    $this->locale
                ),
                'registerPage' => [
                    'submitUrl' => route('front.signup.store'),
                    'registrationOpen' => (int) ($this->global->registration_open ?? 0) === 1 && (bool) ($this->global->enable_register ?? false),
                    'approvalPendingMessage' => session('company_approval_pending') ? __('superadmin.signUpApprovalPending') : '',
                    'closedMessage' => $closedMsg,
                    'subdomainEnabled' => module_enabled('Subdomain'),
                    'domain' => function_exists('getDomain') ? getDomain() : request()->getHost(),
                    'showPhone' => ($this->global->sign_up_phone_field ?? 'no') === 'yes',
                    'phoneRequired' => ($this->global->sign_up_phone_required ?? 'no') === 'yes',
                    'showTerms' => ($this->global->sign_up_terms ?? 'no') === 'yes',
                    'termsLink' => $this->global->terms_link ?? '',
                    'labels' => [
                        'signUp' => __('app.signUp'),
                        'companyName' => __('modules.client.companyName'),
                        'subdomain' => __('subdomain::app.core.subdomain'),
                        'yourName' => __('modules.profile.yourName'),
                        'namePlaceholder' => __('placeholders.name'),
                        'yourEmail' => __('modules.profile.yourEmail'),
                        'emailPlaceholder' => __('placeholders.email'),
                        'phone' => __('app.phone'),
                        'phonePlaceholder' => __('placeholders.phone'),
                        'password' => __('modules.client.password'),
                        'confirmPassword' => __('app.confirmPassword'),
                        'acceptTerms' => __('superadmin.superadmin.acceptTerms'),
                        'termsAndCondition' => __('superadmin.superadmin.termsAndCondition'),
                    ],
                ],
            ]);
        }

        return view($view, $this->data);
    }

    public function store(StoreRequest $request)
    {

        $global = GlobalSetting::first();

        if (! $global->registration_open) {
            abort_403('Registration Disabled');
        }

        if (! $global->enable_register) {
            abort_403('Registration Disabled');
        }

        if ($global->google_recaptcha_status == 'active' && ! $this->recaptchaValidate($request)) {
            return Reply::error('Recaptcha not validated.');
        }

        DB::beginTransaction();

        try {
            $company = new Company;
            $company->company_name = $request->company_name;
            $company->company_email = $request->email;
            $company->address = $request->company_name;
            $company->app_name = $request->company_name;

            // Add phone number to company if provided
            if ($global->sign_up_phone_field == 'yes' && $request->has('phone')) {
                $company->company_phone = $request->phone;
            }

            if (module_enabled('Subdomain')) {
                $company->sub_domain = strtolower($request->sub_domain);
            }

            $company->save();

            $user = $this->addUser($company, $request, $global);

            DB::commit();

            if (! $global->company_need_approval) {
                if (! module_enabled('Subdomain')) {
                    Auth::loginUsingId($user->user_auth_id);
                }
            } else {
                session()->flash('company_approval_pending', __('auth.failedCompanyUnapproved'));

                return Reply::redirect(route('front.signup.index'));
            }
        } catch (TransportException $e) {
            DB::rollback();

            return Reply::error('Please contact administrator to set SMTP details to add company.<br>'.$e->getMessage(), 'smtp_error');
        } catch (\Exception $e) {
            DB::rollback();

            return Reply::error('Some error occurred when inserting the data. Please try again or contact support: '.$e->getMessage());
        }

        return Reply::redirect(getDomainSpecificUrl(route('login'), $company), __('superadmin.signUpThankYou'));
    }

    public function getEmailVerification($code)
    {
        $this->pageTitle = 'modules.accountSettings.emailVerification';
        $this->message = User::emailVerify($code);

        return view('auth.email-verification', $this->data);
    }

    public function addUser($company, $request, $global)
    {
        // Save Admin
        $user = User::withoutGlobalScopes([CompanyScope::class, ActiveScope::class])
            ->where('company_id', $company->id)
            ->where('email', $request->email)
            ->first();

        if (is_null($user)) {
            $user = new User;
        }

        $userAuth = UserAuth::createUserAuthCredentials($request->email);

        $countryId = User::firstSuperAdmin()?->country_id ?? null;
        $user->company_id = $company->id;
        $user->name = $request->name;
        $user->email = $request->email;
        $user->status = 'active';
        $user->user_auth_id = $userAuth->id;
        $user->locale = $company->locale;
        $user->country_id = $countryId;

        // Add phone if provided
        if ($global->sign_up_phone_field == 'yes' && $request->has('phone')) {
            $user->mobile = $request->phone;
        }

        $user->save();

        if ($global->email_verification && ! $global->company_need_approval && ! module_enabled('Subdomain')) {
            $userAuth->sendEmailVerificationNotification();
        }

        if ($request->password != '') {
            if ($userAuth->wasRecentlyCreated) {
                UserAuth::where('id', $user->user_auth_id)->update(['password' => bcrypt($request->password)]);
                $user->notify(new NewUser($user, $request->password, signup: true));
            } else {
                $user->notify(new NewUser($user, '', signup: true));
            }
        }

        if (! $user->hasRole('admin')) {

            // Attach Admin Role
            $adminRole = Role::withoutGlobalScope(CompanyScope::class)->where('name', 'admin')->where('company_id', $company->id)->first();

            $employeeRole = Role::withoutGlobalScope(CompanyScope::class)->where('name', 'employee')->where('company_id', $company->id)->first();

            $user->roles()->attach($adminRole->id);
            $this->addEmployeeDetails($user, $employeeRole, $company->id);

            $user->assignUserRolePermission($adminRole->id);
        }

        return $user;
    }

    private function addEmployeeDetails($user, $employeeRole, $companyId)
    {
        $employee = new EmployeeDetails;
        $employee->user_id = $user->id;
        $employee->company_id = $companyId;
        /* @phpstan-ignore-line */
        $employee->employee_id = 'EMP-1';
        /* @phpstan-ignore-line */
        $employee->save();

        $search = new UniversalSearch;
        $search->searchable_id = $user->id;
        $search->company_id = $companyId;
        $search->title = $user->name;
        $search->route_name = 'employees.show';
        $search->save();

        // Assign Role
        $user->roles()->attach($employeeRole->id);
        /* @phpstan-ignore-line */
    }

    public function recaptchaValidate($request)
    {
        $global = global_setting();

        if ($global->google_recaptcha_status == 'active') {

            $gRecaptchaResponseInput = global_setting()->google_recaptcha_v3_status == 'active' ? 'g_recaptcha' : 'g-recaptcha-response';
            $gRecaptchaResponse = $request[$gRecaptchaResponseInput];

            $validateRecaptcha = GlobalSetting::validateGoogleRecaptcha($gRecaptchaResponse);

            if (! $validateRecaptcha) {
                return $this->googleRecaptchaMessage();
            }
        }

        return true;
    }

    /**
     * @throws ValidationException
     */
    public function googleRecaptchaMessage()
    {
        throw ValidationException::withMessages([
            'g-recaptcha-response' => [__('auth.recaptchaFailed')],
        ]);
    }
}
