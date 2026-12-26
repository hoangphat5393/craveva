<?php

declare(strict_types=1);

namespace App\Support;

use App\Models\GlobalSetting;
use App\Models\LanguageSetting;
use App\Models\SuperAdmin\FooterMenu;
use App\Models\SuperAdmin\FrontDetail;
use App\Models\SuperAdmin\FrontMenu;
use App\Models\SuperAdmin\TrFrontDetail;
use App\Providers\RouteServiceProvider;
use Illuminate\Support\Facades\App;

class SaasLayoutProps
{
    /**
     * Build shared props for Public SaaS Inertia SPA pages (Navbar, CTA, Footer).
     *
     * @return array<string, mixed>
     */
    public static function build(
        ?GlobalSetting $setting = null,
        ?FrontDetail $frontDetail = null,
        ?TrFrontDetail $trFrontDetail = null,
        ?FrontMenu $frontMenu = null,
        iterable $footerSettings = [],
        iterable $languages = [],
        ?string $locale = null
    ): array {
        $setting = $setting ?: global_setting();
        $frontDetail = $frontDetail ?: FrontDetail::first();
        $locale = $locale ?: App::getLocale();
        $localeLanguage = LanguageSetting::where('language_code', $locale)->first();

        if (! $frontMenu) {
            $frontMenuCount = FrontMenu::where('language_setting_id', $localeLanguage?->id)->count();
            $frontMenu = FrontMenu::where('language_setting_id', $frontMenuCount > 0 ? $localeLanguage?->id : null)->first();
        }

        if (! $trFrontDetail) {
            $trFrontDetail = TrFrontDetail::where('language_setting_id', $localeLanguage?->id)->first()
                ?: TrFrontDetail::first();
        }

        if ($footerSettings === []) {
            $footerMenuCount = FooterMenu::where('language_setting_id', $localeLanguage?->id)->count();
            $footerSettings = FooterMenu::whereNotNull('slug')
                ->where('language_setting_id', $footerMenuCount > 0 ? $localeLanguage?->id : null)
                ->get();
        }

        if ($languages === []) {
            $languages = language_setting();
        }

        $loggedInUser = user();
        $loginUrl = module_enabled('Subdomain') ? route('front.workspace') : route('login');
        $spaLogin = (int) ($setting->front_design ?? 0) === 1
            && (int) ($setting->login_ui ?? 0) === 1
            && ! module_enabled('Subdomain')
            && ! ($setting->frontend_disable ?? false);

        $accountUrl = $loggedInUser
            ? (module_enabled('Subdomain')
                ? ($loggedInUser->is_superadmin ? RouteServiceProvider::SUPER_ADMIN_HOME : RouteServiceProvider::HOME)
                : route('login'))
            : $loginUrl;

        $socialLinks = [];
        if (! empty($frontDetail?->social_links)) {
            foreach ((array) json_decode($frontDetail->social_links, true) as $link) {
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
        foreach ($footerSettings as $footerSetting) {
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

        $langList = [];
        $currentLanguageUrl = '';
        foreach ($languages as $language) {
            $url = route('front.language.lang', $language->language_code);
            $langList[] = [
                'code' => $language->language_code,
                'name' => $language->language_name,
                'url' => $url,
            ];
            if ($locale === $language->language_code) {
                $currentLanguageUrl = $url;
            }
        }

        return [
            'appName' => (string) ($setting->global_app_name ?? 'Craveva'),
            'logoUrl' => (string) $setting->logo_front_url,
            'enableRegister' => (bool) ($setting->enable_register ?? false),
            'menu' => [
                'home' => (string) ($frontMenu->home ?? __('app.menu.home')),
                'feature' => (string) ($frontMenu->feature ?? __('superadmin.menu.features')),
                'price' => (string) ($frontMenu->price ?? __('app.menu.pricing')),
                'contact' => (string) ($frontMenu->contact ?? __('app.menu.contact')),
                'login' => (string) ($frontMenu->login ?? __('app.login')),
                'getStart' => (string) ($frontMenu->get_start ?? __('app.signup')),
            ],
            'labels' => [
                'main' => __('superadmin.main'),
                'others' => __('app.others'),
            ],
            'auth' => [
                'loggedIn' => (bool) $loggedInUser,
                'spaLogin' => $spaLogin,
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
                'email' => $frontDetail->email ?? '',
                'phone' => $frontDetail->phone ?? '',
                'address' => $frontDetail->address ?? '',
            ],
            'cta' => [
                'title' => $trFrontDetail->cta_title ?? '',
                'detail' => $trFrontDetail->cta_detail ?? '',
            ],
            'copyright' => (string) ($trFrontDetail->footer_copyright_text ?? ''),
            'languages' => $langList,
            'currentLanguageUrl' => $currentLanguageUrl,
        ];
    }
}
