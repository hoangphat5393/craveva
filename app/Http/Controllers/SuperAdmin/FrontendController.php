<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Helper\Reply;
use App\Http\Controllers\AccountBaseController;
use App\Http\Requests\SuperAdmin\ContactUs\ContactUsRequest;
use App\Http\Requests\SuperAdmin\Register\StoreClientRequest;
use App\Models\Company;
use App\Models\GlobalSetting;
use App\Models\LanguageSetting;
use App\Models\Module;
use App\Models\Role;
use App\Models\SuperAdmin\Feature;
use App\Models\SuperAdmin\FooterMenu;
use App\Models\SuperAdmin\FrontClients;
use App\Models\SuperAdmin\FrontDetail;
use App\Models\SuperAdmin\FrontFaq;
use App\Models\SuperAdmin\FrontFeature;
use App\Models\SuperAdmin\GlobalCurrency;
use App\Models\SuperAdmin\Package;
use App\Models\SuperAdmin\PackageSetting;
use App\Models\SuperAdmin\SeoDetail;
use App\Models\SuperAdmin\SignUpSetting;
use App\Models\SuperAdmin\Testimonials;
use App\Models\SuperAdmin\TrFrontDetail;
use App\Models\User;
use App\Models\UserAuth;
use App\Notifications\NewCustomer;
use App\Notifications\SuperAdmin\ContactUsMail;
use App\Providers\RouteServiceProvider;
use GuzzleHttp\Client;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;

class FrontendController extends FrontBaseController
{
    public function index($slug = null)
    {

        if ($this->global->setup_homepage == 'custom') {
            return response(file_get_contents($this->global->custom_homepage_url));
        }

        if ($this->global->setup_homepage == 'signup') {
            return $this->loadSignUpPage();
        }

        if ($this->global->setup_homepage == 'login') {
            return $this->loadLoginPage();
        }

        $this->seoDetail = SeoDetail::where('page_name', 'home')->where('language_setting_id', $this->localeLanguage?->id)->first() ?: SeoDetail::where('page_name', 'home')->first();

        $this->pageTitle = $this->seoDetail ? $this->seoDetail->seo_title : __('app.menu.home');
        $packageCurrencyId = $this->frontendPricingCurrencyId();
        $this->currencies = $this->frontendPricingCurrencies($packageCurrencyId);
        $this->packages = Package::where('default', 'no')
            ->where('currency_id', $packageCurrencyId)
            ->where('is_private', 0)
            ->orderBy('sort', 'ASC')
            ->get();

        $localeLanguageId = optional($this->localeLanguage)->id;
        $counts = Feature::select(
            DB::raw("count(case when type = 'image' then 1 end) as image_features_count"),
            DB::raw("count(case when type = 'icon' then 1 end) as icon_features_count")
        )
            ->where('language_setting_id', $localeLanguageId)
            ->groupBy('language_setting_id')
            ->first();

        $imageFeaturesCount = $counts->image_features_count ?? 0;
        $iconFeaturesCount = $counts->icon_features_count ?? 0;

        $frontClientsCount = FrontClients::select('id', 'language_setting_id')->where('language_setting_id', $localeLanguageId)->count();
        $testimonialsCount = Testimonials::select('id', 'language_setting_id')->where('language_setting_id', $localeLanguageId)->count();

        $this->featureWithImages = Feature::where([
            'language_setting_id' => $imageFeaturesCount > 0 ? ($localeLanguageId) : null,
            'type' => 'image',
        ])->whereNull('front_feature_id')->get();

        $this->featureWithIcons = Feature::where([
            'language_setting_id' => $iconFeaturesCount > 0 ? ($localeLanguageId) : null,
            'type' => 'icon',
        ])->whereNull('front_feature_id')->get();

        $this->frontClients = FrontClients::where('language_setting_id', $frontClientsCount > 0 ? ($localeLanguageId) : null)->get();
        $this->testimonials = Testimonials::where('language_setting_id', $testimonialsCount > 0 ? ($localeLanguageId) : null)->get();

        $this->trialPackage = Package::where('default', 'trial')->first();

        // Check if trail is active
        $this->packageSetting = PackageSetting::where('status', 'active')->first();

        // Multi-Page SaaS SPA (Vue 3 + Inertia, preserving exact SaaS CSS)
        if ($slug) {
            $this->slugData = FooterMenu::where('slug', $slug)->firstOrFail();
            $this->pageTitle = $this->slugData->name;

            return $this->renderSaasFooterPage();
        }

        return $this->renderSaasHome();
    }

    public function feature()
    {
        App::setLocale($this->locale);
        $this->seoDetail = SeoDetail::where('page_name', 'feature')->where('language_setting_id', $this->localeLanguage?->id)->first() ?: SeoDetail::where('page_name', 'feature')->first();

        $this->pageTitle = isset($this->seoDetail) ? $this->seoDetail->seo_title : __('superadmin.menu.features');
        $types = ['task', 'bills', 'team', 'apps'];

        foreach ($types as $type) {
            $featureCount = Feature::select('id', 'language_setting_id', 'type')->where(['language_setting_id' => $this->localeLanguage ? $this->localeLanguage->id : null, 'type' => $type])->count();
            $this->data['feature'.ucfirst(str_plural($type))] = Feature::where([
                'language_setting_id' => $featureCount > 0 ? ($this->localeLanguage ? $this->localeLanguage->id : null) : null,
                'type' => $type,
            ])->get();
        }

        $frontClientsCount = FrontClients::select('id', 'language_setting_id')->where('language_setting_id', $this->localeLanguage ? $this->localeLanguage->id : null)->count();
        $this->frontClients = FrontClients::where('language_setting_id', $frontClientsCount > 0 ? ($this->localeLanguage ? $this->localeLanguage->id : null) : null)->get();
        $iconFeaturesCount = Feature::select('id', 'language_setting_id', 'type')->where(['language_setting_id' => $this->localeLanguage ? $this->localeLanguage->id : null, 'type' => 'icon'])->count();

        $this->frontFeatures = FrontFeature::with('features')->where([
            'language_setting_id' => $iconFeaturesCount > 0 ? ($this->localeLanguage ? $this->localeLanguage->id : null) : null,
        ])->get();

        abort_if($this->setting->front_design != 1, 403);

        return $this->renderSaasFeatures();
    }

    public function pricing()
    {
        abort_403($this->setting->front_design != 1);

        App::setLocale($this->locale);
        $this->seoDetail = SeoDetail::where('page_name', 'pricing')->where('language_setting_id', $this->localeLanguage?->id)->first() ?: SeoDetail::where('page_name', 'pricing')->first();
        $this->pageTitle = isset($this->seoDetail) ? $this->seoDetail->seo_title : __('app.menu.pricing');

        $packageCurrencyId = $this->frontendPricingCurrencyId();

        $this->packages = Package::where(function ($query) use ($packageCurrencyId) {
            $query->where(function ($q) use ($packageCurrencyId) {
                $q->where('default', 'no')
                    ->where('currency_id', $packageCurrencyId);
            })
                ->orWhere(function ($q) use ($packageCurrencyId) {
                    $q->where('default', 'lifetime')
                        ->where('currency_id', $packageCurrencyId);
                })
                ->orWhere(function ($q) use ($packageCurrencyId) {
                    $q->where('is_free', 1)
                        ->where('currency_id', $packageCurrencyId);
                });
        })
            ->where('is_private', 0)
            ->orderBy('sort', 'ASC')
            ->get();
        $this->packageFeaturesModuleData = Module::where('module_name', '<>', 'settings')
            ->where('module_name', '<>', 'dashboards')
            ->where('module_name', '<>', 'restApi')
            ->where('module_name', '<>', 'discount')
            ->whereNotIn('module_name', Module::disabledModuleArray())
            ->get();

        $this->packageFeatures = $this->packageFeaturesModuleData->pluck('module_name')->toArray();
        $this->packageModuleData = $this->packageFeaturesModuleData->pluck('module_name', 'id')->all();

        $this->annualPlan = $this->packages->filter(function ($value) {
            return $value->annual_status == 1;
        })->count();

        $this->monthlyPlan = $this->packages->filter(function ($value) {
            return $value->monthly_status == 1;
        })->count();

        $this->activeModule = $this->packageFeatures;

        if (request()->ajax() && ! request()->header('X-Inertia')) {
            return Reply::dataOnly(
                [
                    'view' => view('super-admin.saas.pricing-plan', $this->data)->render(),
                ]
            );
        }

        $frontFaqsCount = FrontFaq::select('id', 'language_setting_id')->where('language_setting_id', $this->localeLanguage ? $this->localeLanguage->id : null)->count();

        $this->frontFaqs = FrontFaq::where('language_setting_id', $frontFaqsCount > 0 ? ($this->localeLanguage ? $this->localeLanguage->id : null) : null)->get();

        // Check if trail is active
        $this->packageSetting = PackageSetting::where('status', 'active')->first();
        $this->trialPackage = Package::where('default', 'trial')->first();

        $this->currencies = $this->frontendPricingCurrencies($packageCurrencyId);

        return $this->renderSaasPricing();
    }

    public function pricingPlan()
    {
        if (request()->ajax()) {
            $packageCurrencyId = $this->frontendPricingCurrencyId();
            $this->packages = Package::where(function ($query) use ($packageCurrencyId) {
                $query->where(function ($q) use ($packageCurrencyId) {
                    $q->where('default', 'no')
                        ->where('currency_id', $packageCurrencyId);
                })
                    ->orWhere(function ($q) use ($packageCurrencyId) {
                        $q->where('default', 'lifetime')
                            ->where('currency_id', $packageCurrencyId);
                    })
                    ->orWhere(function ($q) use ($packageCurrencyId) {
                        $q->where('is_free', 1)
                            ->where('currency_id', $packageCurrencyId);
                    });
            })
                ->where('is_private', 0)
                ->orderBy('sort', 'ASC')
                ->get();

            $this->packageFeaturesModuleData = Module::where('module_name', '<>', 'settings')
                ->where('module_name', '<>', 'dashboards')
                ->where('module_name', '<>', 'restApi')
                ->where('module_name', '<>', 'discount')
                ->whereNotIn('module_name', Module::disabledModuleArray())
                ->get();

            $this->packageFeatures = $this->packageFeaturesModuleData->pluck('module_name')->toArray();
            $this->packageModuleData = $this->packageFeaturesModuleData->pluck('module_name', 'id')->all();

            $this->activeModule = $this->packageFeatures;

            return Reply::dataOnly(
                [
                    'view' => view('super-admin.saas.pricing-plan', $this->data)->render(),
                ]
            );
        }
    }

    private function frontendPricingCurrencyId(): int
    {
        $usdCurrencyId = GlobalCurrency::query()
            ->where('currency_code', 'USD')
            ->value('id');

        if ($usdCurrencyId) {
            return (int) $usdCurrencyId;
        }

        return (int) global_setting()->currency_id;
    }

    private function frontendPricingCurrencies(int $currencyId): Collection
    {
        return GlobalCurrency::query()
            ->where('id', $currencyId)
            ->get();
    }

    public function contact()
    {
        App::setLocale($this->locale);
        $this->seoDetail = SeoDetail::where('page_name', 'contact')->where('language_setting_id', $this->localeLanguage?->id)->first() ?: SeoDetail::where('page_name', 'contact')->first();
        $this->pageTitle = $this->seoDetail ? $this->seoDetail->seo_title : __('app.menu.contact');

        abort_if($this->setting->front_design != 1, 403);

        return $this->renderSaasContact();
    }

    public function page($slug = null)
    {
        App::setLocale($this->locale);
        $this->slugData = FooterMenu::where('slug', $slug)->where('language_setting_id', $this->localeLanguage->id)->firstOrFail();

        $this->seoDetail = SeoDetail::where('page_name', $this->slugData->slug)->where('language_setting_id', $this->localeLanguage?->id)->first() ?: SeoDetail::where('page_name', $this->slugData->slug)->first();
        $this->pageTitle = $this->slugData->name;

        return $this->renderSaasFooterPage();
    }

    /**
     * Shared layout props for all Public SaaS SPA pages (Navbar, CTA, Footer).
     *
     * @return array<string, mixed>
     */
    private function saasLayoutProps(): array
    {
        $loggedInUser = user();
        $loginUrl = module_enabled('Subdomain') ? route('front.workspace') : route('login');
        $accountUrl = $loggedInUser
            ? (module_enabled('Subdomain')
                ? ($loggedInUser->is_superadmin ? RouteServiceProvider::SUPER_ADMIN_HOME : RouteServiceProvider::HOME)
                : route('login'))
            : $loginUrl;

        $socialLinks = [];
        if (! empty($this->frontDetail->social_links)) {
            foreach ((array) json_decode($this->frontDetail->social_links, true) as $link) {
                if (! empty($link['link'])) {
                    $socialLinks[] = [
                        'name' => $link['name'] ?? '',
                        'link' => $link['link'],
                    ];
                }
            }
        }

        $headerPages = [];
        $footerPages = [];
        foreach ($this->footerSettings ?? [] as $footerSetting) {
            $item = [
                'slug' => $footerSetting->slug,
                'name' => $footerSetting->name,
                'external' => ! is_null($footerSetting->external_link),
                'href' => ! is_null($footerSetting->external_link)
                    ? $footerSetting->external_link
                    : route('front.page', $footerSetting->slug),
            ];
            if ($footerSetting->type !== 'footer') {
                $headerPages[] = $item;
            }
            if ($footerSetting->type !== 'header') {
                $footerPages[] = $item;
            }
        }

        $languages = [];
        $currentLanguageUrl = '';
        foreach ($this->languages ?? [] as $language) {
            $url = route('front.language.lang', $language->language_code);
            $languages[] = [
                'code' => $language->language_code,
                'name' => $language->language_name,
                'url' => $url,
            ];
            if ($this->locale === $language->language_code) {
                $currentLanguageUrl = $url;
            }
        }

        return [
            'appName' => (string) ($this->setting->global_app_name ?? 'Craveva'),
            'logoUrl' => (string) global_setting()->logo_front_url,
            'enableRegister' => (bool) ($this->setting->enable_register ?? false),
            'menu' => [
                'home' => (string) ($this->frontMenu->home ?? __('app.menu.home')),
                'feature' => (string) ($this->frontMenu->feature ?? __('superadmin.menu.features')),
                'price' => (string) ($this->frontMenu->price ?? __('app.menu.pricing')),
                'contact' => (string) ($this->frontMenu->contact ?? __('app.menu.contact')),
                'login' => (string) ($this->frontMenu->login ?? __('app.login')),
                'getStart' => (string) ($this->frontMenu->get_start ?? __('app.signup')),
            ],
            'labels' => [
                'main' => __('superadmin.main'),
                'others' => __('app.others'),
            ],
            'auth' => [
                'loggedIn' => (bool) $loggedInUser,
                'loginUrl' => $loginUrl,
                'signupUrl' => route('front.signup.index'),
                'accountUrl' => $accountUrl,
                'avatarUrl' => $loggedInUser?->image_url ?? null,
                'myAccountLabel' => __('superadmin.myAccount'),
            ],
            'headerPages' => $headerPages,
            'footerPages' => $footerPages,
            'socialLinks' => $socialLinks,
            'contact' => [
                'email' => $this->frontDetail->email ?? '',
                'phone' => $this->frontDetail->phone ?? '',
                'address' => $this->frontDetail->address ?? '',
            ],
            'cta' => [
                'title' => $this->trFrontDetail->cta_title ?? '',
                'detail' => $this->trFrontDetail->cta_detail ?? '',
            ],
            'copyright' => (string) ($this->trFrontDetail->footer_copyright_text ?? ''),
            'languages' => $languages,
            'currentLanguageUrl' => $currentLanguageUrl,
        ];
    }

    private function renderSaasHome(): InertiaResponse
    {
        Inertia::setRootView('layouts.saas-vue');
        $isTrialCta = isset($this->packageSetting, $this->trialPackage) && $this->packageSetting && ! is_null($this->trialPackage);

        return Inertia::render('Saas/Home', [
            'pageTitle' => (string) __($this->seoDetail->seo_title ?? $this->pageTitle ?? 'Home'),
            'saas' => $this->saasLayoutProps(),
            'header' => [
                'title' => $this->trFrontDetail->header_title ?? '',
                'description' => $this->trFrontDetail->header_description ?? '',
                'imageUrl' => $this->trFrontDetail->image_url ?? '',
                'enableRegister' => (bool) ($this->setting->enable_register ?? false),
                'isTrial' => $isTrialCta,
                'ctaUrl' => route('front.signup.index'),
                'ctaLabel' => $isTrialCta
                    ? ($this->packageSetting->trial_message ?? '')
                    : ($this->frontMenu->get_start ?? ''),
            ],
            'clientsSection' => [
                'title' => $this->trFrontDetail->client_title ?? '',
                'detail' => $this->trFrontDetail->client_detail ?? '',
                'items' => collect($this->frontClients ?? [])->map(fn ($c) => [
                    'id' => $c->id ?? null,
                    'imageUrl' => $c->image_url ?? '',
                ])->values()->all(),
            ],
            'featureWithImages' => collect($this->featureWithImages ?? [])->map(fn ($f) => [
                'id' => $f->id ?? null,
                'title' => $f->title ?? '',
                'description' => $f->description ?? '',
                'imageUrl' => $f->image_url ?? '',
            ])->values()->all(),
            'featureWithIconsSection' => [
                'title' => $this->trFrontDetail->feature_title ?? '',
                'description' => $this->trFrontDetail->feature_description ?? '',
                'items' => collect($this->featureWithIcons ?? [])->map(fn ($f) => [
                    'id' => $f->id ?? null,
                    'icon' => $f->icon ?? '',
                    'title' => $f->title ?? '',
                    'description' => $f->description ?? '',
                ])->values()->all(),
            ],
            'testimonialsSection' => [
                'title' => $this->trFrontDetail->testimonial_title ?? '',
                'items' => collect($this->testimonials ?? [])->map(fn ($t) => [
                    'id' => $t->id ?? null,
                    'name' => $t->name ?? '',
                    'comment' => $t->comment ?? '',
                    'rating' => (int) ($t->rating ?? 5),
                ])->values()->all(),
            ],
        ]);
    }

    private function renderSaasFeatures(): InertiaResponse
    {
        Inertia::setRootView('layouts.saas-vue');

        return Inertia::render('Saas/Features', [
            'pageTitle' => (string) __($this->seoDetail->seo_title ?? $this->pageTitle ?? 'Features'),
            'saas' => $this->saasLayoutProps(),
            'frontFeatures' => collect($this->frontFeatures ?? [])->map(fn ($group) => [
                'id' => $group->id,
                'title' => $group->title ?? '',
                'description' => $group->description ?? '',
                'features' => collect($group->features ?? [])->map(fn ($f) => [
                    'id' => $f->id,
                    'type' => $f->type ?? 'icon',
                    'icon' => $f->icon ?? '',
                    'title' => $f->title ?? '',
                    'description' => $f->description ?? '',
                    'imageUrl' => $f->image_url ?? '',
                ])->values()->all(),
            ])->values()->all(),
            'clientsSection' => [
                'title' => $this->trFrontDetail->client_title ?? '',
                'detail' => $this->trFrontDetail->client_detail ?? '',
                'items' => collect($this->frontClients ?? [])->map(fn ($c) => [
                    'id' => $c->id ?? null,
                    'imageUrl' => $c->image_url ?? '',
                ])->values()->all(),
            ],
            'appsSection' => [
                'title' => $this->trFrontDetail->favourite_apps_title ?? '',
                'detail' => $this->trFrontDetail->favourite_apps_detail ?? '',
                'items' => collect($this->featureApps ?? [])->map(fn ($a) => [
                    'id' => $a->id ?? null,
                    'title' => $a->title ?? '',
                    'imageUrl' => $a->image_url ?? '',
                ])->values()->all(),
            ],
        ]);
    }

    private function renderSaasPricing(): InertiaResponse
    {
        Inertia::setRootView('layouts.saas-vue');

        $featureRows = [];
        foreach ($this->packageFeatures ?? [] as $feat) {
            if (in_array($feat, $this->activeModule ?? [], true)) {
                $featureRows[] = [
                    'key' => $feat,
                    'label' => __('modules.module.'.$feat),
                ];
            }
        }

        $packages = collect($this->packages ?? [])->map(function ($item) {
            $isLifetime = ($item->default ?? '') === 'lifetime' || ($item->package ?? '') === 'lifetime';
            $storageLabel = ((int) $item->max_storage_size === -1)
                ? __('superadmin.unlimited')
                : ($item->max_storage_size.' '.($item->storage_unit === 'mb' ? __('superadmin.mb') : __('superadmin.gb')));

            return [
                'id' => $item->id,
                'name' => $item->name,
                'isRecommended' => (int) ($item->is_recommended ?? 0) === 1,
                'isFree' => (bool) ($item->is_free ?? false),
                'isLifetime' => $isLifetime,
                'monthlyStatus' => (string) ($item->monthly_status ?? '0') === '1',
                'annualStatus' => (string) ($item->annual_status ?? '0') === '1',
                'monthlyFormatted' => global_currency_format($isLifetime ? $item->price : $item->monthly_price, $item->currency_id),
                'annualFormatted' => global_currency_format($isLifetime ? $item->price : $item->annual_price, $item->currency_id),
                'maxEmployees' => $item->max_employees,
                'storageLabel' => $storageLabel,
                'modules' => array_values((array) json_decode($item->module_in_package ?? '[]', true)),
            ];
        })->values()->all();

        return Inertia::render('Saas/Pricing', [
            'pageTitle' => (string) __($this->seoDetail->seo_title ?? $this->pageTitle ?? 'Pricing'),
            'saas' => $this->saasLayoutProps(),
            'pricing' => [
                'title' => $this->trFrontDetail->price_title ?? '',
                'description' => $this->trFrontDetail->price_description ?? '',
                'faqTitle' => $this->trFrontDetail->faq_title ?? '',
                'monthlyCount' => (int) ($this->monthlyPlan ?? 0),
                'annualCount' => (int) ($this->annualPlan ?? 0),
                'featureRows' => $featureRows,
                'packages' => $packages,
                'labels' => [
                    'monthly' => __('app.monthly'),
                    'annually' => __('app.annually'),
                    'pickUp' => __('superadmin.pickUp'),
                    'yourPlan' => __('superadmin.yourPlan'),
                    'maxEmployees' => __('superadmin.max').' '.__('app.active').' '.__('app.menu.employees'),
                    'fileStorage' => __('superadmin.fileStorage'),
                    'billedMonthly' => __('superadmin.billedMonthly'),
                    'billedAnnually' => __('superadmin.billedAnnually'),
                    'lifetimeInfo' => __('superadmin.packages.lifeTimepackgeInfo'),
                    'free' => __('superadmin.packages.free'),
                    'freeForever' => __('superadmin.packages.freeForever'),
                ],
            ],
            'faqs' => collect($this->frontFaqs ?? [])->map(fn ($faq) => [
                'id' => $faq->id,
                'question' => $faq->question ?? '',
                'answer' => $faq->answer ?? '',
            ])->values()->all(),
        ]);
    }

    private function renderSaasContact(): InertiaResponse
    {
        Inertia::setRootView('layouts.saas-vue');

        return Inertia::render('Saas/Contact', [
            'pageTitle' => (string) __($this->seoDetail->seo_title ?? $this->pageTitle ?? 'Contact'),
            'saas' => $this->saasLayoutProps(),
            'contactPage' => [
                'contactHtml' => $this->frontDetail->contact_html ?? null,
                'submitUrl' => route('front.contact-us'),
                'labels' => [
                    'address' => __('app.address'),
                    'email' => __('app.email'),
                    'phone' => __('app.phone'),
                    'yourName' => __('modules.profile.yourName'),
                    'yourEmail' => __('modules.profile.yourEmail'),
                    'message' => __('modules.messages.message'),
                    'submit' => (string) ($this->frontMenu->contact_submit ?? __('app.submit')),
                ],
            ],
        ]);
    }

    private function renderSaasFooterPage(): InertiaResponse
    {
        Inertia::setRootView('layouts.saas-vue');

        $videoUrl = null;
        if (! empty($this->slugData->video_link)) {
            $videoUrl = $this->slugData->video_link;
        } elseif (! empty($this->slugData->file_name)) {
            $videoUrl = asset_url('footer-files/'.$this->slugData->id.'/'.$this->slugData->file_name);
        }

        return Inertia::render('Saas/FooterPage', [
            'pageTitle' => (string) ($this->slugData->name ?? $this->pageTitle ?? 'Page'),
            'saas' => $this->saasLayoutProps(),
            'footerPage' => [
                'videoEmbed' => $this->slugData->video_embed ?? null,
                'videoUrl' => $videoUrl,
                'descriptionHtml' => nl2br((string) ($this->slugData->description ?? '')),
            ],
        ]);
    }

    public function contactUs(ContactUsRequest $request)
    {
        $this->recaptchaValidate($request);
        $this->pageTitle = 'superadmin.menu.contact';
        $generatedBys = User::allSuperAdmin();
        $frontDetails = FrontDetail::first();
        $this->table = '<table><tbody style="color:#0000009c;">
        <tr>
            <td><p>Name : </p></td>
            <td><p>'.$request->name.'</p></td>
        </tr>
        <tr>
            <td><p>Email : </p></td>
            <td><p>'.$request->email.'</p></td>
        </tr>
        <tr>
            <td style="font-family: Avenir, Helvetica, sans-serif;box-sizing: border-box;min-width: 98px;vertical-align: super;"><p style="font-family: Avenir, Helvetica, sans-serif; box-sizing: border-box; color: #74787E; font-size: 16px; line-height: 1.5em; margin-top: 0; text-align: left;">'.__('app.message').' : </p></td>
            <td><p>'.$request->message.'</p></td>
        </tr>
</tbody>

</table><br>';

        if ($frontDetails->email) {
            Notification::route('mail', $frontDetails->email)
                ->notify(new ContactUsMail($this->data));
        } else {
            Notification::route('mail', $generatedBys)
                ->notify(new ContactUsMail($this->data));
        }

        return Reply::success(__('superadmin.contactUsMessage'));
    }

    public function recaptchaValidate($request)
    {
        $global = global_setting();

        if ($global->google_recaptcha_status == 'active') {
            $gRecaptchaResponseInput = 'g-recaptcha-response';

            $gRecaptchaResponse = $global->google_captcha_version == 'v2' ? $request->{$gRecaptchaResponseInput} : $request->get('recaptcha_token');
            $validateRecaptcha = $this->validateGoogleRecaptcha($gRecaptchaResponse);

            if (! $validateRecaptcha) {
                return false;
            }
        }

        return true;
    }

    public function validateGoogleRecaptcha($googleRecaptchaResponse)
    {
        $setting = GlobalSetting::first();

        $client = new Client;
        $response = $client->post(
            'https://www.google.com/recaptcha/api/siteverify',
            [
                'form_params' => [
                    'secret' => $setting->google_recaptcha_secret,
                    'response' => $googleRecaptchaResponse,
                    'remoteip' => $_SERVER['REMOTE_ADDR'],
                ],
            ]
        );

        $body = json_decode((string) $response->getBody());

        return $body->success;
    }

    public function changeLanguage($lang)
    {
        // set the language session and redirect back
        session(['language' => $lang]);
        $lang = LanguageSetting::where('language_code', $lang)->first()->is_rtl;
        session()->forget('changedRtl');
        session(['changedRtl' => $lang == true ? true : false]);

        return redirect()->back();
    }

    public function loadSignUpPage()
    {
        if (\user()) {
            $user = \user();
            $company = ($user instanceof User) ? $user->company : Company::find($user->company_id);

            return redirect(getDomainSpecificUrl(route('login'), $company));
        }

        $this->seoDetail = SeoDetail::where('page_name', 'home')->where('language_setting_id', $this->localeLanguage?->id)->first() ?: SeoDetail::where('page_name', 'home')->first();
        $this->pageTitle = __('app.signup');

        $view = 'super-admin.saas.register';

        if ($this->global->frontend_disable) {
            $view = 'auth.register';
        }

        $signUpCount = SignUpSetting::select('id', 'language_setting_id')->where('language_setting_id', $this->localeLanguage ? $this->localeLanguage->id : null)->count();
        $this->signUpMessage = SignUpSetting::where('language_setting_id', $signUpCount > 0 ? ($this->localeLanguage ? $this->localeLanguage->id : null) : null)->first();

        $this->trFrontDetail = TrFrontDetail::where('language_setting_id', $this->localeLanguage->id)->first();
        $this->trFrontDetail = $this->trFrontDetail ?: TrFrontDetail::where('language_setting_id', $this->enLocaleLanguage->id)->first();

        $this->registrationStatus = $this->global;

        return view($view, $this->data);
    }

    public function loadLoginPage()
    {
        if (\user()) {
            $user = \user();
            $company = ($user instanceof User) ? $user->company : Company::find($user->company_id);

            return redirect(getDomainSpecificUrl(route('login'), $company));
        }

        if ($this->global->frontend_disable) {
            return view('auth.login', $this->data);
        }

        if (module_enabled('Subdomain')) {
            $this->pageTitle = __('subdomain::app.core.workspaceTitle');

            $view = ($this->setting->front_design == 1) ? 'subdomain::saas.workspace' : 'subdomain::workspace';

            return view($view, $this->data);
        }

        if ($this->setting->front_design == 1 && $this->setting->login_ui == 1) {
            return view('super-admin.saas.login', $this->data);
        }

        $this->pageTitle = 'Login Page';

        return view('auth.login', $this->data);
    }

    public function clientSignup(Company $company)
    {
        $this->company = $company;

        return view('super-admin.saas.client-signup', $this->data);
    }

    public function clientRegister(StoreClientRequest $request, Company $company)
    {
        if (! $company->allow_client_signup) {
            return abort(403, __('messages.clientSignUpDisabledByAdmin'));
        }

        DB::beginTransaction();

        $userAuth = UserAuth::createUserAuthCredentials($request->email, $request->password);

        if (global_setting()->company_need_approval === 1 || global_setting()->email_verification === 1) {
            $approval = 0;
        } else {
            $approval = 1;
        }

        $user = User::create([
            'company_id' => $company->id,
            'name' => $request->name,
            'email' => $request->email,
            'admin_approval' => $approval,
            'user_auth_id' => $userAuth->id,
        ]);

        $user->clientDetails()->create(['company_name' => $request->company_name]);

        $role = Role::where('company_id', $company->id)->where('name', 'client')->select('id')->first();
        $user->attachRole($role->id);

        $user->assignUserRolePermission($role->id);

        $log = new AccountBaseController;

        // Log search
        $log->logSearchEntry($user->id, $user->name, 'clients.show', 'client');

        if (! is_null($user->email)) {
            $log->logSearchEntry($user->id, $user->email, 'clients.show', 'client');
        }

        if (! is_null($user->clientDetails->company_name)) {
            $log->logSearchEntry($user->id, $user->clientDetails->company_name, 'clients.show', 'client');
        }

        Notification::send(User::allAdmins($user->company->id), new NewCustomer($user));

        session(['company' => $company]);
        session(['user' => $user]);

        // login user
        Auth::login($userAuth, true);
        DB::commit();

        return Reply::redirect(route('dashboard'), __('superadmin.clientRegistrationSuccess'));
    }
}
