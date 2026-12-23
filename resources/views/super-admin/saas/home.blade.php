@extends('super-admin.layouts.saas-app')

@section('content')
    @php
        $isTrialCta = isset($packageSetting, $trialPackage) && $packageSetting && !is_null($trialPackage);
        $saasHomeProps = [
            'header' => [
                'title' => $trFrontDetail->header_title ?? '',
                'description' => $trFrontDetail->header_description ?? '',
                'imageUrl' => $trFrontDetail->image_url ?? '',
                'enableRegister' => (bool) ($setting->enable_register ?? false),
                'isTrial' => $isTrialCta,
                'ctaUrl' => route('front.signup.index'),
                'ctaLabel' => $isTrialCta ? $packageSetting->trial_message ?? '' : $frontMenu->get_start ?? '',
            ],
            'clientsSection' => [
                'title' => $trFrontDetail->client_title ?? '',
                'detail' => $trFrontDetail->client_detail ?? '',
                'items' => collect($frontClients ?? [])
                    ->map(
                        fn($c) => [
                            'id' => $c->id ?? null,
                            'imageUrl' => $c->image_url ?? '',
                        ],
                    )
                    ->values()
                    ->all(),
            ],
            'featureWithImages' => collect($featureWithImages ?? [])
                ->map(
                    fn($f) => [
                        'id' => $f->id ?? null,
                        'title' => $f->title ?? '',
                        'description' => $f->description ?? '',
                        'imageUrl' => $f->image_url ?? '',
                    ],
                )
                ->values()
                ->all(),
            'featureWithIconsSection' => [
                'title' => $trFrontDetail->feature_title ?? '',
                'description' => $trFrontDetail->feature_description ?? '',
                'items' => collect($featureWithIcons ?? [])
                    ->map(
                        fn($f) => [
                            'id' => $f->id ?? null,
                            'icon' => $f->icon ?? '',
                            'title' => $f->title ?? '',
                            'description' => $f->description ?? '',
                        ],
                    )
                    ->values()
                    ->all(),
            ],
            'testimonialsSection' => [
                'title' => $trFrontDetail->testimonial_title ?? '',
                'items' => collect($testimonials ?? [])
                    ->map(
                        fn($t) => [
                            'id' => $t->id ?? null,
                            'name' => $t->name ?? '',
                            'comment' => $t->comment ?? '',
                            'rating' => (int) ($t->rating ?? 5),
                        ],
                    )
                    ->values()
                    ->all(),
            ],
        ];
    @endphp

    <div id="saas-home-vue-root" data-vue-island="SaasHome" data-vue-props-id="saas-home-vue-props"></div>
    <script id="saas-home-vue-props" type="application/json" data-vue-props="SaasHome">@json($saasHomeProps)</script>
@endsection

@push('footer-script')
    @vite('resources/js/vue/islands.js')
    <script>
        $(document).ready(function() {
            const maxHeight = Math.max(...$('.planNameHead').map(function() {
                return $(this).height();
            }));

            $('.planNameHead').height(Math.round(maxHeight)).next('.planNameTitle').height(Math.round(maxHeight -
                28));
        });

        function planShow(type) {
            $('#monthlyPlan').toggle(type === 'monthly');
            $('#annualPlan').toggle(type !== 'monthly');
        }
    </script>
@endpush
