<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Gradual Vue 3 + Inertia Feature Flags
    |--------------------------------------------------------------------------
    |
    | Toggle individual modules or screens between legacy Blade views and
    | Inertia Vue 3 pages. Keeping a module false routes traffic to the
    | existing Blade implementation for instant, zero-downtime rollback.
    |
    */
    'vue_modules' => [
        'projectroadmap' => (bool) env('VUE_PROJECTROADMAP', false),
        'qrcode' => (bool) env('VUE_QRCODE', false),
        'client' => (bool) env('VUE_CLIENT', false),
        'product' => (bool) env('VUE_PRODUCT', false),
        'pricing' => (bool) env('VUE_PRICING', false),
        'purchase' => (bool) env('VUE_PURCHASE', false),
        'production' => (bool) env('VUE_PRODUCTION', false),
    ],
];
