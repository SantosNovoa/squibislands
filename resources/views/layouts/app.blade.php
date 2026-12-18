<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php
    header('Permissions-Policy: interest-cohort=()');
    ?>

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @if (config('lorekeeper.extensions.use_recaptcha'))
        <!-- ReCaptcha v3 -->
        {!! RecaptchaV3::initJs() !!}
    @endif

    <title>{{ config('lorekeeper.settings.site_name', 'Lorekeeper') }}{!! View::hasSection('title') ? ' - ' . trim(View::getSection('title')) : '' !!}</title>



    
    <!-- Primary Meta Tags -->
    @php
        // Shared values for the search and link-preview tags below. Titles and descriptions are decoded and then
        // escaped once, so names with quotes or ampersands can't break the tags or show up as &amp;.
        $metaTitle = html_entity_decode(config('lorekeeper.settings.site_name', 'Lorekeeper') . (View::hasSection('title') ? ' - ' . trim(View::getSection('title')) : ''), ENT_QUOTES);
        $metaDesc = html_entity_decode(View::hasSection('meta-desc') ? trim(strip_tags(View::getSection('meta-desc'))) : config('lorekeeper.settings.site_desc', 'A Lorekeeper ARPG'), ENT_QUOTES);
        // Pages like characters, items and profiles set their own preview image; everything else uses the site's share image
        $metaImg = View::hasSection('meta-img') ? trim(View::getSection('meta-img')) : '';
        $metaImgIsDefault = $metaImg === '';
        if ($metaImgIsDefault) {
            $metaImg = asset('images/share-image.jpg');
        }
    @endphp
    <meta name="title" content="{{ $metaTitle }}">
    <meta name="description" content="{{ $metaDesc }}">
    {{-- Colour of the bar beside link previews in Discord and of the browser bar on phones --}}
    <meta name="theme-color" content="#1a8395">

    <!-- Open Graph / Facebook / Discord -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('lorekeeper.settings.site_name', 'Lorekeeper') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $metaImg }}">
    @if ($metaImgIsDefault)
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
        <meta property="og:image:alt" content="{{ config('lorekeeper.settings.site_name', 'Lorekeeper') }}">
    @endif
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDesc }}">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ url()->current() }}">
    <meta name="twitter:image" content="{{ $metaImg }}">
    <meta name="twitter:title" content="{{ $metaTitle }}">
    <meta name="twitter:description" content="{{ $metaDesc }}">

    <!-- No AI scraping directives -->
    <meta name="robots" content="noai">
    <meta name="robots" content="noimageai">

    <!-- Scripts -->
    {{-- jQuery/Bootstrap (app.js), site.js and selectize load right away, since page scripts call them as the page is read.
         Everything else is deferred: it still runs before any $(document).ready() code, but no longer holds up the first paint. --}}
    <script src="{{ asset('js/app.js') }}"></script>
    <script src="{{ asset('js/site.js') . '?v=' . filemtime(public_path('js/site.js')) }}"></script>
    <script src="{{ asset('js/selectize.min.js') }}"></script>
    <script defer src="{{ asset('js/jquery-ui.min.js') }}"></script>
    <script defer src="{{ asset('js/bootstrap4-toggle.min.js') }}"></script>
    <script defer src="{{ asset('js/tinymce.min.js') }}"></script>
    <script defer src="{{ asset('js/jquery.tinymce.min.js') }}"></script>
    {{-- Turns on the browser's built-in spell check for every TinyMCE editor (deferred so it runs right after TinyMCE loads) --}}
    <script defer src="{{ asset('js/tinymce-defaults.js') }}"></script>
    <script defer src="{{ asset('js/lightbox.min.js') }}"></script>
    <script defer src="{{ asset('js/bootstrap-colorpicker.min.js') }}"></script>
    <script defer src="{{ asset('js/bs-custom-file-input.min.js') }}"></script>
    <script defer src="{{ asset('js/jquery-ui-timepicker-addon.js') }}"></script>
    <script defer src="{{ asset('js/croppie.min.js') }}"></script>
    <script defer src="{{ asset('js/jquery.ui.touch-punch.min.js') }}"></script>
    {{-- Winwheel and TweenMax are only loaded on the wheel daily page (dailies/_wheel_daily) --}}

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cherry+Bomb+One&family=DynaPuff:wdth,wght@75..100,400..700&family=Lato:wght@400;700&family=Roboto+Condensed:wght@400;700&display=swap" rel="stylesheet">

    <!-- Styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('css/lorekeeper.css?v=' . filemtime(public_path('css/lorekeeper.css'))) }}" rel="stylesheet">
    {{-- The content box's grain texture is only found once lorekeeper.css is read; preloading starts it right away --}}
    <link rel="preload" as="image" type="image/webp" href="{{ asset('images/noise.webp') }}">

    {{-- Font Awesome: loaded without holding up the first paint (preload, then switched to a stylesheet once it arrives).
         Icons can appear a moment after the text. The <noscript> copy covers browsers with JavaScript turned off. --}}
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="preload" as="style" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" onload="this.onload=null;this.rel='stylesheet'" />
    <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" /></noscript>

    {{-- jQuery UI --}}
    <link href="{{ asset('css/jquery-ui.min.css') }}" rel="stylesheet">

    {{-- Bootstrap Toggle --}}
    <link href="{{ asset('css/bootstrap4-toggle.min.css') }}" rel="stylesheet">
    

    <link href="{{ asset('css/lightbox.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/bootstrap-colorpicker.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/jquery-ui-timepicker-addon.css') }}" rel="stylesheet">
    <link href="{{ asset('css/croppie.css') }}" rel="stylesheet">
    <link href="{{ asset('css/selectize.bootstrap4.css') }}" rel="stylesheet">

    @if (file_exists(public_path() . '/css/custom.css'))
        <link href="{{ asset('css/custom.css') . '?v=' . filemtime(public_path('css/custom.css')) }}" rel="stylesheet">
    @endif

    @stack('styles')
    
    @if (isset($theme) && $theme?->prioritize_css)
        @include('layouts.editable_theme')
    @endif
    @if (isset($theme) && $theme?->has_css)
        <style type="text/css" media="screen">
            @php include_once($theme?->cssPath) @endphp
        </style>
    @endif
    @if (isset($theme) && !$theme?->prioritize_css)
        @include('layouts.editable_theme')
    @endif

    {{-- Conditional Themes are dependent on other site features --}}
    @if (isset($conditionalTheme) && $conditionalTheme?->prioritize_css)
        @include('layouts.editable_theme', ['theme' => $conditionalTheme])
    @endif
    @if (isset($conditionalTheme) && $conditionalTheme?->has_css)
        <style type="text/css" media="screen">
            @php include_once($conditionalTheme?->cssUrl)
            @endphp
            {{-- css in style tag so that order matters --}}
        </style>
    @endif
    @if (isset($conditionalTheme) && !$conditionalTheme?->prioritize_css)
        @include('layouts.editable_theme', ['theme' => $conditionalTheme])
    @endif

    @if (isset($decoratorTheme) && $decoratorTheme?->prioritize_css)
        @include('layouts.editable_theme', ['theme' => $decoratorTheme])
    @endif
    @if (isset($decoratorTheme) && $decoratorTheme?->has_css)
        <style type="text/css" media="screen">
            @php include_once($decoratorTheme?->cssUrl)
            @endphp
            {{-- css in style tag so that order matters --}}
        </style>
    @endif
    @if (isset($decoratorTheme) && !$decoratorTheme?->prioritize_css)
        @include('layouts.editable_theme', ['theme' => $decoratorTheme])
    @endif

    @include('feed::links')
</head>

<body>
    <div id="app">
        <div class="site-header-image" id="header" style="background-image: url('{{ asset('images/header.png') }}');">
            <a href="{{ url('/') }}"><img id="logo" class="gelatine" src="{{ $decoratorTheme?->logoUrl ?? ($conditionalTheme?->logoUrl ?? ($theme?->logoUrl ?? asset('images/logo.png'))) }}" alt="{{ config('lorekeeper.settings.site_name') }}"></a>
        </div>
        @include('layouts._nav')
        {{-- @if (View::hasSection('sidebar'))
            <div class="site-mobile-header bg-secondary"><a href="#" class="btn btn-sm btn-outline-light" id="mobileMenuButton">Menu <i class="fas fa-caret-right ml-1"></i></a></div>
        @endif --}}

        <main class="container-fluid" id="main">
            <div class="row">
                <div class="main-content p-4">
                    <div>
                        @if (Settings::get('is_maintenance_mode'))
                            <div class="alert alert-secondary">
                                The site is currently in maintenance mode!
                                @if (!Auth::check() || !Auth::user()->hasPower('maintenance_access'))
                                    You can browse public content, but cannot make any submissions.
                                @endif
                            </div>
                        @endif
                        @if (Auth::check() && Auth::user()->hasUnseenMail && !Auth::user()->is_banned)
                            <div class="alert alert-danger">
                                <h5 class="mb-0"><i class="fas fa-exclamation"></i> <i class="fas fa-envelope"></i> - You have unread messages from staff. <a href="{{ url('mail#modMail') }}">View here.</a></h5>
                            </div>
                        @endif
                        @if (Auth::check() && !config('lorekeeper.extensions.navbar_news_notif'))
                            @if (Auth::user()->is_news_unread)
                                <div class="alert alert-info"><a href="{{ url('news') }}">There is a new news post!</a></div>
                            @endif
                            @if (Auth::user()->is_sales_unread)
                                <div class="alert alert-info"><a href="{{ url('sales') }}">There is a new sales post!</a></div>
                            @endif
                        @endif
                        @include('flash::message')
                        @yield('content')
                    </div>
                </div>
            </div>

        </main>

    <div class="sidebar" id="sidebar">
        @yield('sidebar')
    </div> 


    <div class="sidebar" id="sidebar-right">
        @if(Auth::check())
            <ul class="text-center pl-0">
                <li class="sidebar-header">
                    <a href="#" class="card-link" style="display: block; color: white; font-size: 17px; font-family: DynaPuff, serif !important;">Selected Character</a>
                </li>
                <li class="sidebar-section p-2 feat-container">
                    @if(Auth::user()->settings->selected_character_id)
                        @php
                            $featuredChar = App\Models\Character\Character::find(Auth::user()->settings->selected_character_id);
                        @endphp
                        
                        @if($featuredChar && $featuredChar->user_id == Auth::user()->id)
                            <div class="featured-character">
                                <a href="{{ $featuredChar->url }}">
                                    <img src="{{ $featuredChar->image->thumbnailUrl }}" class="img-thumbnail" alt="{{ $featuredChar->fullName }}" />
                                </a>
                            </div>
                            <div class="mt-1">
                                <a href="{{ $featuredChar->url }}" class="h5 mb-0">
                                    @if(!$featuredChar->is_visible) <i class="fas fa-eye-slash"></i> @endif 
                                    {{ Illuminate\Support\Str::limit($featuredChar->fullName, 15, $end = '...')  }}
                                </a>
                            </div>
                            <a href="{{ url('characters') }}" class="btn btn-primary" style="text-transform: none; color: #fff; font-family: Lato, sans-serif;">
                                Switch <i class="fas fa-arrow-right"></i>
                            </a>
                        @else
                            <div class="featured-character">
                                <a href="{{ url('characters') }}" aria-label="Select a character"><img src="{{ asset('images/account.png') }}" class="img-thumbnail" alt="" /></a>
                            </div>
                            <p>Character not found!</p>
                            <a href="{{ url('characters') }}" class="btn btn-primary" style="text-transform: none; color: #fff; font-family: Lato, sans-serif;">
                                Select <i class="fas fa-arrow-right"></i>
                            </a>
                        @endif
                    @else
                        <div class="featured-character">
                            <a href="{{ url('characters') }}" aria-label="Select a character"><img src="{{ asset('images/account.png') }}" class="img-thumbnail" alt="" /></a>
                        </div>
                        <strong class="p-2">You haven't selected a character!</strong>
                        <a href="{{ url('characters') }}" class="btn btn-primary" style="text-transform: none; color: #fff; font-family: Lato, sans-serif; min-width: 110px;">
                            Select <i class="fas fa-arrow-right"></i>
                        </a>   
                    @endif
                </li>
            </ul>
            <ul class="text-center pl-0">
                <li class="sidebar-section d-flex flex-column align-items-center pb-3" style="gap: 10px;">
                    <div class="sidebar-currency-container d-flex pt-3">
                        @foreach(Auth::user()->getCurrencies(false) as $currency)
                            <div class="pl-1 pr-1">{!! $currency->display($currency->quantity) !!}</div>
                        @endforeach
                    </div>
                    <a href="{{ url('redeem-code') }}" class="btn btn-primary" style="text-transform: none; color: #fff; font-family: Lato, sans-serif; min-width: 110px;">
                        Codes <i class="fas fa-arrow-right"></i>
                    </a>  
                </li>
            </ul>
        @endif
    </div>

        

        <div class="site-footer mt-4" id="footer">
                        @include('layouts._footer')
        </div>

        
        @include('layouts._terms_modal')

        <div class="modal fade" id="modal" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <span class="modal-title h5 mb-0"></span>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                    </div>
                </div>
            </div>
        </div>

        @yield('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                document.querySelectorAll('.modal').forEach(function (modal) {
                    document.body.appendChild(modal);
                });
            });
        </script>
        
        @include('layouts._pagination_js')
        <script>
            $(document).on('focusin', function(e) {
                if ($(e.target).closest(".tox-tinymce, .tox-tinymce-aux, .moxman-window, .tam-assetmanager-root").length) {
                    e.stopImmediatePropagation();
                }
            });

            $(function() {
                $('[data-toggle="tooltip"]').tooltip({
                    html: true
                });

                class BlurValid extends $.colorpicker.Extension {
                    constructor(colorpicker, options = {}) {
                        super(colorpicker, options);

                        if (this.colorpicker.inputHandler.hasInput()) {
                            const onBlur = function(colorpicker, fallback) {
                                return () => {
                                    colorpicker.setValue(colorpicker.blurFallback._original.color);
                                }
                            };
                            this.colorpicker.inputHandler.input[0].addEventListener('blur', onBlur(this.colorpicker));
                        }
                    }

                    onInvalid(e) {
                        const color = this.colorpicker.colorHandler.getFallbackColor();
                        if (color._original.valid)
                            this.colorpicker.blurFallback = color;
                    }
                }

                $.colorpicker.extensions.blurvalid = BlurValid;
                console.log($['colorpicker'].extensions);

                $('.cp').colorpicker({
                    'autoInputFallback': false,
                    'autoHexInputFallback': false,
                    'format': 'auto',
                    'useAlpha': true,
                    extensions: [{
                        name: 'blurValid'
                    }]
                });

                tinymce.init({
                    selector: '.wysiwyg',
                    height: 500,
                    menubar: false,
                    convert_urls: false,
                    plugins: [
                        'advlist autolink lists link image charmap print preview anchor',
                        'searchreplace visualblocks code fullscreen spoiler',
                        'insertdatetime media table paste code help wordcount'
                    ],
                    toolbar: 'undo redo | formatselect | bold italic backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image | spoiler-add spoiler-remove | removeformat | code',
                    content_css: [
                        'https://fonts.googleapis.com/css2?family=Cherry+Bomb+One&family=DynaPuff:wdth,wght@75..100,400..700&family=Lato:wght@400;700&family=Roboto+Condensed:wght@400;700&display=swap',
                        '{{ asset('css/app.css') }}',
                        '{{ asset('css/lorekeeper.css?v=' . filemtime(public_path('css/lorekeeper.css'))) }}',
                        {!! file_exists(public_path() . '/css/custom.css') ? "'" . asset('css/custom.css?v=') . filemtime(public_path('css/custom.css')) . "'," : '' !!}
                        {!! $theme?->cssUrl ? "'" . asset($theme?->cssUrl) . "'," : '' !!}
                        {!! $conditionalTheme?->cssUrl ? "'" . asset($conditionalTheme?->cssUrl) . "'," : '' !!}
                        {!! $decoratorTheme?->cssUrl ? "'" . asset($decoratorTheme?->cssUrl) . "'," : '' !!} '{{ asset('css/all.min.css') }}' //fontawesome
                    ],
                    content_style: `
                        {!! str_replace(['<style>', '</style>'], '', view('layouts.editable_theme', ['theme' => $theme])) !!}
                        {!! isset($conditionalTheme) && $conditionalTheme ? str_replace(['<style>', '</style>'], '', view('layouts.editable_theme', ['theme' => $conditionalTheme])) : '' !!}
                        {!! isset($decoratorTheme) && $decoratorTheme ? str_replace(['<style>', '</style>'], '', view('layouts.editable_theme', ['theme' => $decoratorTheme])) : '' !!}
                    `,
                    spoiler_caption: 'Toggle Spoiler',
                    target_list: false
                });
                bsCustomFileInput.init();
                var $mobileMenuButton = $('#mobileMenuButton');
                var $sidebar = $('#sidebar');
                $('#mobileMenuButton').on('click', function(e) {
                    e.preventDefault();
                    $sidebar.toggleClass('active');
                });

                $('.inventory-log-stack').on('click', function(e) {
                    e.preventDefault();
                    loadModal("{{ url('items') }}/" + $(this).data('id') + "?read_only=1", $(this).data('name'));
                });

                $('.spoiler-text').hide();
                $('.spoiler-toggle').click(function() {
                    $(this).next().toggle();
                });
            });
        </script>
        @include('js._liveclock')
    </div>
</body>

</html>
