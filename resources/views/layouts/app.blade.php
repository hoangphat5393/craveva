<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="icon" type="image/png" sizes="16x16" href="{{ companyOrGlobalSetting()->favicon_url }}">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="{{ asset('vendor/css/all.min.css') }}" defer="defer">

    <!-- Simple Line Icons -->
    <link rel="stylesheet" href="{{ asset('vendor/css/simple-line-icons.css') }}" defer="defer">

    <!-- Datepicker -->
    <link rel="stylesheet" href="{{ asset('vendor/css/datepicker.min.css') }}" defer="defer">

    <!-- TimePicker -->
    <link rel="stylesheet" href="{{ asset('vendor/css/bootstrap-timepicker.min.css') }}" defer="defer">

    <!-- Select Plugin -->
    <link rel="stylesheet" href="{{ asset('vendor/css/select2.min.css') }}" defer="defer">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-select/css/bootstrap-select.min.css') }}" defer="defer">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="{{ asset('vendor/css/bootstrap-icons.css') }}" defer="defer">

    <!-- Dropzone -->
    <link rel="stylesheet" href="{{ asset('vendor/css/dropzone.min.css') }}">

    <!-- Dropify -->
    <link rel="stylesheet" href="{{ asset('vendor/dropify/css/dropify.min.css') }}">

    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="{{ asset('vendor/sweetalert/sweetalert2.min.css') }}">

    <!-- Quill -->
    {{-- <link rel="stylesheet" href="{{ asset('vendor/quill/quill.snow.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/quill/quill-emoji.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/quill/quill.mention.min.css') }}"> --}}

    @stack('datatable-styles')

    <!-- Template CSS -->
    <link type="text/css" rel="stylesheet" media="all" href="{{ asset('css/main.css') }}">

    <title>{{ is_array(__($pageTitle)) ? $pageTitle : __($pageTitle) }}</title>
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="{{ companyOrGlobalSetting()->favicon_url }}">
    <meta name="theme-color" content="#ffffff">
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    @isset($activeSettingMenu)
        <style>
            .preloader-container {
                margin-left: 510px;
                width: calc(100% - 510px)
            }

            .blur-code {
                filter: blur(3px);

            }

            .purchase-code {
                transition: filter .2s ease-out;
                margin-right: 4px;
            }

            .ql-editor {
                text-align: left;
                white-space: unset;
            }
        </style>
    @endisset

    @stack('styles')

    <style>
        :root {
            --fc-border-color: #E8EEF3;
            --fc-button-text-color: #99A5B5;
            --fc-button-border-color: #99A5B5;
            --fc-button-bg-color: #ffffff;
            --fc-button-active-bg-color: #171f29;
            --fc-today-bg-color: #f2f4f7;
        }

        /* Unified single-layer loading: disable full-screen white preloader & modernize DataTables processing pill */
        .preloader-container {
            display: none !important;
        }

        div.dataTables_wrapper div.dataTables_processing {
            padding: 8px 16px !important;
            width: auto !important;
            margin-left: 0 !important;
            transform: translate(-50%, -50%);
            border-radius: 999px !important;
            background: rgba(15, 23, 42, 0.88) !important;
            color: #ffffff !important;
            font-size: 12px !important;
            font-weight: 500 !important;
            border: none !important;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.15) !important;
            z-index: 20 !important;
        }

        .fc a[data-navlink] {
            color: #99a5b5;
        }

        .ql-editor p {
            line-height: 1.42;
            margin: revert;
        }

        .ql-container .ql-tooltip {
            left: 8.5px !important;
            top: -17px !important;
        }

        .table [contenteditable="true"] {
            height: 55px;
        }

        .table [contenteditable="true"]:hover::after {
            content: "{{ __('app.clickEdit') }}" !important;
        }

        .table [contenteditable="true"]:focus::after {
            content: "{{ __('app.anywhereSave') }}" !important;
        }

        .table-bordered .displayName {
            padding: 17px;
        }

        p {
            word-break: break-word;
        }

        .inactive {
            opacity: 0.7;
        }
    </style>

    <link
        href="{{ asset('css/app-custom.css') }}?v={{ file_exists(public_path('css/app-custom.css')) ? filemtime(public_path('css/app-custom.css')) : time() }}"
        rel="stylesheet">

    {{-- @if (file_exists(public_path() . '/css/custom-css/theme-custom.css'))
        <link href="{{ asset('css/custom-css/theme-custom.css') }}" rel="stylesheet">
    @endif --}}

    {{-- Keep this include after optional custom theme CSS, so dynamic DB theme colors win on staging overrides. --}}
    @include('sections.theme_css')

    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/jquery/modernizr.min.js') }}"></script>
    <script src="{{ asset('vendor/jquery/bootstrap-colorpicker.js') }}"></script>
    <script>
        // Some legacy inline modules expect KTUtil from old bundles.
        // Provide a minimal safe fallback to avoid "KTUtil is not defined".
        if (typeof window.KTUtil === 'undefined') {
            window.KTUtil = {
                isMobileDevice: function() {
                    return /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator
                        .userAgent);
                },
                isDesktopDevice: function() {
                    return !window.KTUtil.isMobileDevice();
                }
            };
        }
    </script>

    <!-- Bootstrap Bundle -->
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script>
        // jQuery UI (loaded later in some AJAX partials) replaces $.fn.tooltip and breaks Bootstrap tooltips + positioning.
        window.bootstrapTooltipFn = jQuery.fn.tooltip;
    </script>

    <!-- Moment -->
    <script src="{{ asset('vendor/moment/moment-with-locales.min.js') }}"></script>

    <!-- Bootstrap Select -->
    <script src="{{ asset('vendor/bootstrap-select/js/bootstrap-select.min.js') }}"></script>

    <!-- Bootstrap Datepicker -->
    <script src="{{ asset('vendor/jquery/bootstrap-datepicker.min.js') }}"></script>
    <script src="{{ asset('vendor/jquery/datepicker.min.js') }}"></script>

    {{-- Timepicker --}}
    <script src="{{ asset('vendor/jquery/bootstrap-timepicker.min.js') }}" defer="defer"></script>

    @includeif('sections.push-setting-include')

    {{-- Include file for widgets if exist --}}
    @includeif('sections.custom_script')

    <script>
        const checkMiniSidebar = localStorage.getItem("mini-sidebar");
    </script>

</head>


<body id="body" class="{{ user()->dark_theme ? 'dark-theme' : '' }} {{ isRtl('rtl') }}">
    <script>
        if (checkMiniSidebar == "yes" || checkMiniSidebar == "") {
            $('body').addClass('sidebar-toggled');
        }
    </script>
    {{-- include topbar --}}
    @if (user()->is_superadmin)
        @includeIf('super-admin.sections.topbar')
    @else
        @include('sections.topbar')
    @endif

    {{-- include sidebar menu --}}
    @include('sections.sidebar')

    <!-- BODY WRAPPER START -->
    <div class="clearfix body-wrapper">


        <!-- MAIN CONTAINER START -->
        <section class="mb-5 main-container bg-additional-grey mb-sm-0" id="fullscreen">

            <div class="preloader-container d-flex justify-content-center align-items-center">
                <div class="spinner-border" role="status" aria-hidden="true"></div>
            </div>


            @yield('filter-section')

            <x-app-title class="d-block d-lg-none" :pageTitle="$pageTitle"></x-app-title>

            @yield('content')


        </section>
        <!-- MAIN CONTAINER END -->
    </div>
    <!-- BODY WRAPPER END -->
    @include('sections.modals')

    <!-- Global Required Javascript -->
    <script src="{{ asset('vendor/jquery/dropzone.min.js') }}"></script>
    <script src="{{ asset('vendor/dropify/js/dropify.min.js') }}"></script>
    <script src="{{ asset('vendor/sweetalert/sweetalert2.all.min.js') }}"></script>

    <!-- Quill JS -->
    <script src="{{ asset('vendor/quill/quill.min.js') }}"></script>
    <script src="{{ asset('vendor/quill/quill-emoji.js') }}"></script>
    <script src="{{ asset('vendor/quill/quill.mention.min.js') }}"></script>
    <script src="{{ asset('vendor/quill/quill-magic-url.js') }}"></script>

    <script src="{{ asset('vendor/helper/helper.js') }}?v={{ filemtime(public_path('vendor/helper/helper.js')) }}">
    </script>
    <script src="{{ asset('js/main.js') }}?v={{ filemtime(public_path('js/main.js')) }}"></script>
    <script src="{{ asset('js/custom.js') }}?v={{ filemtime(public_path('js/custom.js')) }}"></script>
    <script>
        $(function() {
            var path = window.location.pathname.replace(/\/$/, '') || '/';
            $('.main-sidebar a.nav-item[href]').each(function() {
                var href = $(this).attr('href');
                if (!href || href.indexOf('javascript:') === 0) {
                    return;
                }
                var a = document.createElement('a');
                a.href = href;
                var p = a.pathname.replace(/\/$/, '') || '/';
                if (p === path) {
                    $(this).addClass('active');
                    $(this).closest('.accordionItem').addClass('openIt').removeClass('closeIt');
                }
            });
        });
    </script>
    <script>
        // Translation of default values for the select picker box.
        $.fn.selectpicker.Constructor.DEFAULTS.noneSelectedText = "@lang('placeholders.noneSelectedText')";
        $.fn.selectpicker.Constructor.DEFAULTS.noneResultsText = "@lang('placeholders.noneResultsText')";
        $.fn.selectpicker.Constructor.DEFAULTS.selectAllText = "@lang('placeholders.selectAllText')";
        $.fn.selectpicker.Constructor.DEFAULTS.deselectAllText = "@lang('placeholders.deselectAllText')";

        const MODAL_DEFAULT = '#myModalDefault';
        const MODAL_LG = '#myModal';
        const MODAL_XL = '#myModalXl';
        const MODAL_HEADING = '#modelHeading';
        const RIGHT_MODAL = '#task-detail-1';
        const RIGHT_MODAL_CONTENT = '#right-modal-content';
        const RIGHT_MODAL_TITLE = '#right-modal-title';
        @php
            $companyJson = '{}';
            $pusherSettingJson = '{}';
            $messageSettingJson = '{}';
            try {
                $companyJson = (string) \Illuminate\Support\Js::from(companyOrGlobalSetting());
            } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
                $companyJson = '{}';
            }
            try {
                $pusherSettingJson = (string) \Illuminate\Support\Js::from(pusher_settings());
            } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
                $pusherSettingJson = '{}';
            }
            try {
                $messageSettingJson = (string) \Illuminate\Support\Js::from(message_setting());
            } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
                $messageSettingJson = '{}';
            }
        @endphp
        const company = {!! $companyJson !!};
        const pusher_setting = {!! $pusherSettingJson !!};
        const message_setting = {!! $messageSettingJson !!};
        const SEARCH_KEYWORD = "{{ request('search_keyword') }}";
        const MOMENTJS_TIME_FORMAT =
            "{{ companyOrGlobalSetting()->time_format == 'h:i A' ? 'hh:mm A' : (companyOrGlobalSetting()->time_format == 'h:i a' ? 'hh:mm a' : 'H:mm') }}";

        const datepickerConfig = {
            formatter: (input, date, instance) => {
                input.value = moment(date).format('{{ companyOrGlobalSetting()->moment_date_format }}')
            },
            showAllDates: true,
            customDays: {!! json_encode(\App\Models\GlobalSetting::getDaysOfWeek()) !!},
            customMonths: {!! json_encode(\App\Models\GlobalSetting::getMonthsOfYear()) !!},
            customOverlayMonths: {!! json_encode(\App\Models\GlobalSetting::getMonthsOfYear()) !!},
            overlayButton: "@lang('app.submit')",
            overlayPlaceholder: "@lang('app.enterYear')",
            startDay: parseInt("{{ attendance_setting()?->week_start_from }}")
        };

        const daterangeConfig = {
            "@lang('app.today')": [moment(), moment()],
            "@lang('app.last30Days')": [moment().subtract(29, 'days'), moment()],
            "@lang('app.thisMonth')": [moment().startOf('month'), moment().endOf('month')],
            "@lang('app.lastMonth')": [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf(
                'month')],
            "@lang('app.last90Days')": [moment().subtract(89, 'days'), moment()],
            "@lang('app.last6Months')": [moment().subtract(6, 'months'), moment()],
            "@lang('app.last1Year')": [moment().subtract(1, 'years'), moment()]
        };

        const daterangeLocale = {
            "format": "{{ companyOrGlobalSetting()->moment_date_format }}",
            "customRangeLabel": "@lang('app.customRange')",
            "separator": " @lang('app.to') ",
            "applyLabel": "@lang('app.apply')",
            "cancelLabel": "@lang('app.cancel')",
            "monthNames": {!! json_encode(\App\Models\GlobalSetting::getMonthsOfYear()) !!},
            "daysOfWeek": {!! json_encode(\App\Models\GlobalSetting::getDaysOfWeek()) !!},
            "firstDay": parseInt("{{ attendance_setting()?->week_start_from }}")
        };

        const dropifyMessages = {
            default: "@lang('app.dragDrop')",
            replace: "@lang('app.dragDropReplace')",
            remove: "@lang('app.remove')",
            error: "@lang('messages.errorOccured')",
        };

        const DROPZONE_FILE_ALLOW = "{{ global_setting()->allowed_file_types }}";
        const DROPZONE_MAX_FILESIZE = "{{ global_setting()->allowed_file_size }}";
        const DROPZONE_MAX_FILES = "{{ global_setting()->allow_max_no_of_files }}";

        if (typeof Dropzone !== 'undefined' && Dropzone.prototype && Dropzone.prototype.defaultOptions) {
            Dropzone.prototype.defaultOptions.dictFallbackMessage =
                "{{ __('modules.projectTemplate.dropFallbackMessage') }}";
            Dropzone.prototype.defaultOptions.dictFallbackText = "{{ __('modules.projectTemplate.dropFallbackText') }}";
            Dropzone.prototype.defaultOptions.dictFileTooBig = "{{ __('modules.projectTemplate.dropFileTooBig') }}";
            Dropzone.prototype.defaultOptions.dictInvalidFileType =
                "{{ __('modules.projectTemplate.dropInvalidFileType') }}";
            Dropzone.prototype.defaultOptions.dictResponseError = "{{ __('modules.projectTemplate.dropResponseError') }}";
            Dropzone.prototype.defaultOptions.dictCancelUpload = "{{ __('modules.projectTemplate.dropCancelUpload') }}";
            Dropzone.prototype.defaultOptions.dictCancelUploadConfirmation =
                "{{ __('modules.projectTemplate.dropCancelUploadConfirmation') }}";
            Dropzone.prototype.defaultOptions.dictRemoveFile = "{{ __('modules.projectTemplate.dropRemoveFile') }}";
            Dropzone.prototype.defaultOptions.dictMaxFilesExceeded =
                "{{ __('modules.projectTemplate.dropMaxFilesExceeded') }}";
            Dropzone.prototype.defaultOptions.dictDefaultMessage = "{{ __('modules.projectTemplate.dropFile') }}";
            Dropzone.prototype.defaultOptions.timeout = 0;
        }

        $('#datatableRange').on('apply.daterangepicker', (event, picker) => {
            cb(picker.startDate, picker.endDate);
            const startDate = picker.startDate.format('{{ companyOrGlobalSetting()->moment_date_format }}');
            const endDate = picker.endDate.format('{{ companyOrGlobalSetting()->moment_date_format }}');
            $('#datatableRange').val(`${startDate} @lang('app.to') ${endDate}`);
        });

        $('#datatableRange2').on('apply.daterangepicker', (event, picker) => {
            cb(picker.startDate, picker.endDate);
            $('#datatableRange2').val(picker.startDate.format(
                    '{{ companyOrGlobalSetting()->moment_date_format }}') +
                ' @lang('app.to') ' + picker.endDate.format(
                    '{{ companyOrGlobalSetting()->moment_date_format }}'));
        });

        function cb(start, end) {
            $('#datatableRange, #datatableRange2').val(start.format('{{ companyOrGlobalSetting()->moment_date_format }}') +
                ' @lang('app.to') ' + end.format(
                    '{{ companyOrGlobalSetting()->moment_date_format }}'));
            $('#reset-filters, #reset-filters-2').removeClass('d-none');

        }
    </script>

    <script>
        window.Laravel = {!! json_encode([
            'csrfToken' => csrf_token(),
            'user' => user(),
        ]) !!};
    </script>

    @stack('scripts')

    <script>
        $(function() {
            // Hide preloader immediately on DOM ready so slow external assets never block the UI
            init();
            $(".preloader-container").fadeOut("fast", function() {
                $(this).removeClass("d-flex");
            });
        });

        $('body').on('click', '.view-notification', function(event) {
            event.preventDefault();
            const id = $(this).data('notification-id');
            const href = $(this).attr('href');

            window.apiHttp.postUrlEncoded("{{ route('mark_single_notification_read') }}", {
                    '_token': "{{ csrf_token() }}",
                    'id': id
                })
                .then(function() {
                    if (typeof href !== 'undefined') {
                        window.location = href;
                    }
                })
                .catch(function(error) {
                    $.handleApiFormError(error);
                });
        });

        $('body').on('click', '.img-lightbox', function() {
            const imageUrl = $(this).data('image-url');
            const url = "{{ route('front.public.show_image') . '?image_url=' }}" + encodeURIComponent(imageUrl);
            $(MODAL_XL + ' ' + MODAL_HEADING).html('...');
            $.ajaxModal(MODAL_XL, url);
        });

        $('body').on('click', '.piechart-full-screen', function() {
            const chartData = JSON.stringify($(this).data('chart-data'));
            const chartId = $(this).data('chart-id');
            const url = "{{ route('front.public.show_piechart') . '?chart_data=' }}" + encodeURIComponent(
                chartData) + "&chart_id=" + chartId;
            $(MODAL_XL + ' ' + MODAL_HEADING).html('...');
            $.ajaxModal(MODAL_XL, url);
        });

        function updateOnesignalPlayerId(userId) {
            window.apiHttp.postUrlEncoded('{{ route('profile.update_onesignal_id') }}', {
                    'userId': userId,
                    '_token': '{{ csrf_token() }}'
                })
                .catch(function(error) {
                    $.handleApiFormError(error);
                });
        }

        if (SEARCH_KEYWORD !== '' && $('#search-text-field').length > 0) {
            $('#search-text-field').val(SEARCH_KEYWORD);
            $('#reset-filters').removeClass('d-none');
        }

        $('body').on('click', '.show-hide-purchase-code', function() {
            $('> .icon', this).toggleClass('fa-eye-slash fa-eye');
            $(this).siblings('span').toggleClass('blur-code ');
        });
    </script>

    @include('layouts.quill-script-include')

    <script>
        $('body').on('click', '#pause-timer-btn, .pause-active-timer', function() {
            const id = $(this).data('time-id');
            let url = "{{ route('timelogs.pause_timer', ':id') }}";
            url = url.replace(':id', id);
            const token = '{{ csrf_token() }}';

            let currentUrl = $(this).data('url');

            $('#pause-timer-btn').prop('disabled', true);
            $.easyBlockUI('body');

            window.apiHttp.postUrlEncoded(url, {
                    timeId: id,
                    currentUrl: currentUrl,
                    _token: token
                })
                .then(function(response) {
                    if (response.status === 'success') {
                        // Always refresh the page when timer is paused
                        window.location.reload();
                        // if ($('#myActiveTimer').length > 0) {
                        //     $(MODAL_XL + ' .modal-content').html(response.html);

                        //     if ($('#allTasks-table').length) {
                        //         window.LaravelDataTables["allTasks-table"].draw(true);
                        //     }
                        // }

                        // if ($('#allTasks-table').length) {
                        //     window.LaravelDataTables["allTasks-table"].draw(true);
                        // }

                        // if (response.reload === 'yes') {
                        //     window.location.reload();
                        // } else {
                        //     $('#timer-clock').html(response.clockHtml);
                        // }
                    }
                })
                .catch(function(error) {
                    $.handleApiFormError(error);
                })
                .finally(function() {
                    $('#pause-timer-btn').prop('disabled', false);
                    $.easyUnblockUI('body');
                });
        });

        $('body').on('click', '#resume-timer-btn, .resume-active-timer', function() {
            const id = $(this).data('time-id');
            let url = "{{ route('timelogs.resume_timer', ':id') }}";
            url = url.replace(':id', id);
            const token = '{{ csrf_token() }}';

            let currentUrl = $(this).data('url');

            $('#resume-timer-btn').prop('disabled', true);
            $.easyBlockUI('body');

            window.apiHttp.postUrlEncoded(url, {
                    timeId: id,
                    currentUrl: currentUrl,
                    _token: token
                })
                .then(function(response) {

                    if (response.status === 'success') {
                        if ($('#myActiveTimer').length > 0) {
                            $(MODAL_XL + ' .modal-content').html(response.html);
                        }

                        $('#timer-clock').html(response.clockHtml);
                        if ($('#allTasks-table').length) {
                            window.LaravelDataTables["allTasks-table"].draw(true);
                        }

                        if (response.reload === 'yes') {
                            window.location.reload();
                        }
                    }
                })
                .catch(function(error) {
                    $.handleApiFormError(error);
                })
                .finally(function() {
                    $('#resume-timer-btn').prop('disabled', false);
                    $.easyUnblockUI('body');
                });
        });

        $('body').on('click', '.stop-active-timer', function() {
            var url = "{{ route('timelogs.stopper_alert', ':id') }}?via=timelog";
            var id = $(this).data('time-id');
            url = url.replace(':id', id);
            $(MODAL_LG + ' ' + MODAL_HEADING).html('...');
            $.ajaxModal(MODAL_LG, url);
        });
    </script>

    @if (in_array('messages', user_modules()))
        <script>
            function newMessageNotificationPlay() {
                var audio = new Audio("{{ asset('message-notification.mp3') }}");
                audio.play();
            }

            function checkNewMessage() {
                var url = "{{ route('messages.check_new_message') }}";
                var token = "{{ csrf_token() }}";

                window.apiHttp.postUrlEncoded(url, {
                        '_token': token,
                    })
                    .then(function(response) {
                        if (response.new_message_count > 0) {
                            newMessageNotificationPlay();
                            Swal.fire({
                                icon: 'info',
                                text: 'New message received.',

                                toast: true,
                                position: "top-end",
                                timer: 3000,
                                timerProgressBar: true,
                                showConfirmButton: false,

                                customClass: {
                                    confirmButton: "btn btn-primary",
                                },
                                showClass: {
                                    popup: "swal2-noanimation",
                                    backdrop: "swal2-noanimation",
                                },
                            });
                        }
                    })
                    .catch(function(error) {
                        $.handleApiFormError(error);
                    });
            }

            @if (!user()->is_superadmin)
                // if (message_setting.send_sound_notification == 1 && !(pusher_setting.status === 1 && pusher_setting.messages === 1)) {
                //     window.setInterval(function () {
                //         checkNewMessage()
                //     }, 10000); // Check messages every 10 seconds
                // }
            @endif
        </script>
    @endif


    @php
        $globalAi = global_setting();
        $hasAiAssistantEmbed = $globalAi->hasAiAssistantWidgetEmbedCode();
        $aiAssistantWidgetUrl = $hasAiAssistantEmbed ? null : $globalAi->aiAssistantWidgetScriptUrl();
        $aiAssistantWidgetApiKey = $globalAi->aiAssistantWidgetApiKey();
        $hasAiAssistantIntegration = $globalAi->hasAiAssistantWidgetIntegration();
    @endphp
    @if ($hasAiAssistantIntegration)
        <div id="ai-chatbot-container" class="d-none" aria-hidden="true"></div>

        <style>
            #craveva-chat-window,
            button.craveva-chat-button {
                z-index: 10001 !important;
            }

            #craveva-chat-window input[type="text"],
            #craveva-chat-window input[type="email"],
            #craveva-chat-window textarea {
                box-sizing: border-box;
                flex: 1 1 auto;
                min-width: 0;
                width: auto;
                height: auto;
                min-height: unset;
                max-height: none;
                margin: 0;
                -webkit-appearance: none;
                appearance: none;
            }

            #craveva-chat-window h3,
            #craveva-chat-window p {
                margin: 0;
            }

            button.craveva-chat-button {
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 0;
                text-transform: none;
            }

            #craveva-chat-window button {
                text-transform: none;
            }
        </style>

        @if ($hasAiAssistantEmbed)
            {!! $globalAi->ai_assistant_widget_embed_code !!}
        @endif

        <script>
            $(document).ready(function() {
                const widgetScriptUrl = @json($aiAssistantWidgetUrl);
                const aiAssistantWidgetApiKey = @json($aiAssistantWidgetApiKey);
                const usesEmbedCode = @json($hasAiAssistantEmbed);
                let isScriptLoaded = usesEmbedCode;
                let isWidgetOpen = false;

                function getCravevaWidgetElements() {
                    return {
                        button: document.querySelector('.craveva-chat-button'),
                        window: document.getElementById('craveva-chat-window'),
                    };
                }

                function waitForCravevaWidget(maxWaitMs = 10000) {
                    return new Promise((resolve) => {
                        const startedAt = Date.now();

                        const timer = setInterval(() => {
                            if (getCravevaWidgetElements().button) {
                                clearInterval(timer);
                                resolve(true);

                                return;
                            }

                            if (Date.now() - startedAt >= maxWaitMs) {
                                clearInterval(timer);
                                resolve(false);
                            }
                        }, 100);
                    });
                }

                function loadWidget() {
                    if (usesEmbedCode) {
                        return waitForCravevaWidget();
                    }

                    if (isScriptLoaded) {
                        return waitForCravevaWidget();
                    }

                    if (!widgetScriptUrl) {
                        return Promise.resolve(false);
                    }

                    return new Promise((resolve) => {
                        const script = document.createElement('script');
                        script.src = widgetScriptUrl;
                        script.async = true;

                        if (aiAssistantWidgetApiKey) {
                            script.setAttribute('data-api-key', aiAssistantWidgetApiKey);
                        }

                        script.onload = () => {
                            isScriptLoaded = true;
                            waitForCravevaWidget().then(resolve);
                        };

                        script.onerror = () => resolve(false);
                        document.body.appendChild(script);
                    });
                }

                function showChatWindow(chatWindow, button) {
                    chatWindow.style.display = 'flex';
                    chatWindow.setAttribute('aria-hidden', 'false');

                    if (button) {
                        button.style.display = 'none';
                        button.setAttribute('aria-hidden', 'true');
                    }
                }

                function hideChatWindow(chatWindow, button) {
                    if (chatWindow) {
                        chatWindow.style.display = 'none';
                        chatWindow.setAttribute('aria-hidden', 'true');
                    }

                    if (button) {
                        button.style.display = 'flex';
                        button.setAttribute('aria-hidden', 'false');
                    }
                }

                function showChat() {
                    loadWidget().then((ready) => {
                        if (!ready) {
                            return;
                        }

                        const {
                            button,
                            window: chatWindow
                        } = getCravevaWidgetElements();

                        if (chatWindow) {
                            showChatWindow(chatWindow, button);
                            isWidgetOpen = true;

                            return;
                        }

                        if (button) {
                            button.click();
                            isWidgetOpen = true;
                        }
                    });
                }

                function hideChat() {
                    const {
                        button,
                        window: chatWindow
                    } = getCravevaWidgetElements();

                    hideChatWindow(chatWindow, button);
                    isWidgetOpen = false;
                }

                function toggleAiAssistantWidget() {
                    if (isWidgetOpen) {
                        hideChat();
                    } else {
                        showChat();
                    }
                }

                const widgetCloseObserver = new MutationObserver(() => {
                    if (isWidgetOpen && !document.getElementById('craveva-chat-window')) {
                        isWidgetOpen = false;
                    }
                });

                widgetCloseObserver.observe(document.body, {
                    childList: true,
                    subtree: true,
                });

                $(document).on('click', '.js-ai-assistant-widget-toggle', function(e) {
                    e.preventDefault();
                    toggleAiAssistantWidget();
                });
            });
        </script>
    @endif

    @include('components.ai-chat-widget')

</body>

</html>
