<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $global = global_setting();
        $frontDetail = $frontDetail ?? \App\Models\SuperAdmin\FrontDetail::first();
    @endphp

    <title inertia>{{ $global->global_app_name }}</title>

    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="theme-color" content="#ffffff">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ $global->favicon_url }}">
    <meta name="msapplication-TileImage" content="{{ $global->favicon_url }}">

    <!-- Exact same SaaS CSS as legacy saas-app.blade.php -->
    <link type="text/css" rel="stylesheet" media="all" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
    <link type="text/css" rel="stylesheet" media="all" href="{{ asset('saas/vendor/animate-css/animate.min.css') }}">
    <link type="text/css" rel="stylesheet" media="all" href="{{ asset('saas/fonts/flaticon/flaticon.css') }}">
    <link href="https://use.fontawesome.com/releases/v5.0.8/css/all.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('vendor/css/bootstrap-icons.css') }}">
    <link type="text/css" rel="stylesheet" media="all" href="{{ asset('saas/css/main.css') }}">
    <link type="text/css" rel="stylesheet" media="all" href="{{ asset('saas/vendor/material-design-iconic-font/css/material-design-iconic-font.min.css') }}">
    <link type="text/css" rel="stylesheet" media="all" href="{{ asset('saas/css/quill.snow.css') }}">
    <link type="text/css" rel="stylesheet" media="all" href="{{ asset('saas/css/saas-rtl.css') }}">

    <style>
        {!! $frontDetail->custom_css_theme_two ?? '' !!}
        :root {
            --main-color: {{ $frontDetail->primary_color ?? '#1d82f5' }};
            --main-home-background: {{ $frontDetail->background_color ?? '#ffffff' }};
        }

        .section-hero .banner::after {
            position: absolute;
            content: '';
            left: 0;
            top: 0;
            z-index: -1;
            width: 100%;
            height: 100%;
            background-color: #CDDCDC;
            background-image: radial-gradient(at 50% 100%, rgba(255, 255, 255, 0.50) 0%, rgba(0, 0, 0, 0.50) 100%), linear-gradient(to bottom, rgba(255, 255, 255, 0.25) 0%, rgba(0, 0, 0, 0.25) 100%);
            background-blend-mode: screen, overlay;
            opacity: 0.95;
            padding-bottom: 400px;
        }

        .f-14 {
            font-size: 14px !important;
        }
    </style>

    @if ($frontDetail && $frontDetail->homepage_background != 'default')
        @if ($frontDetail->homepage_background == 'image' || $frontDetail->homepage_background == 'image_and_color')
            <style>
                .section-hero .banner {
                    background: url("{!! $frontDetail->background_image_url !!}") center center/cover no-repeat !important;
                }
            </style>
        @endif
        @if ($frontDetail->homepage_background == 'image')
            <style>
                .section-hero .banner::after {
                    background-color: unset !important;
                }
            </style>
        @endif
    @endif

    @inertiaHead
    @vite('resources/js/vue/app.js')
</head>

<body id="home">
    @inertia
</body>

</html>
