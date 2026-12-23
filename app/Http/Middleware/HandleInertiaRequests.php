<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     */
    protected $rootView = 'layouts.vue';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $user = $request->user();
        $activeCompany = function_exists('company') ? company() : null;
        $modules = ($user && function_exists('user_modules')) ? array_values((array) user_modules()) : [];

        return [
            ...parent::share($request),
            'auth' => [
                'user' => $user ? [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'company_id' => $user->company_id ?? null,
                ] : null,
            ],
            'company' => $activeCompany ? [
                'name' => $activeCompany->company_name ?? 'Craveva ERP',
                'logo_url' => $activeCompany->logo_url ?? null,
            ] : null,
            'userModules' => $modules,
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
            ],
            'locale' => app()->getLocale(),
            'vueModules' => config('ui.vue_modules', []),
        ];
    }
}
