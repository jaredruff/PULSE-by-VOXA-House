<!doctype html>
<html lang="{{ config('app.locale') }}" itemscope itemtype="http://schema.org/WebPage">
<head>
    <script>
        (function(){var t=localStorage.getItem('vx_theme');if(t==='dark')document.documentElement.setAttribute('data-theme','dark');}());
    </script>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title> {{ $general->siteName(__($pageTitle)) }}</title>
    @include('includes.seo')
    <link rel="shortcut icon" href="{{ siteFavicon() }}">
    <link rel="stylesheet" href="{{ asset('assets/common/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{asset('assets/common/css/all.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/common/css/line-awesome.min.css')}}">

    @stack('style-lib')
    <link rel="stylesheet" href="{{ asset($activeTemplateTrue.'css/swiper-bundle.min.css') }}">
    <link rel="stylesheet" href="{{ asset($activeTemplateTrue.'css/main.css') }}">
    <link rel="stylesheet" href="{{ asset($activeTemplateTrue.'css/color.php') }}?color={{ $general->base_color }}&secondColor={{ $general->secondary_color }}">
    <link rel="stylesheet" href="{{asset($activeTemplateTrue.'css/custom.css')}}">
    @stack('style')
</head>
<body>

    @includeIf('Template::components.preloader')

    <div class="dashboard">
        @includeIf('Template::components.sidebar')
        <div class="dashboard__wrap">
            @includeIf('Template::components.dashboard_header')
            <div class="dashboard__wrapper">
                @includeIf('Template::components.breadcrumb')
                @yield('content')
            </div>
        </div>
    </div>

    <script src="{{asset('assets/common/js/jquery-3.7.1.min.js')}}"></script>
    <script src="{{asset('assets/common/js/bootstrap.bundle.min.js')}}"></script>

    @stack('script-lib')
    <script src="{{ asset($activeTemplateTrue.'js/scrollreveal.min.js') }}"></script>
    <script src="{{ asset($activeTemplateTrue.'js/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset($activeTemplateTrue.'js/main.js') }}"></script>
    <script src="{{ asset($activeTemplateTrue.'js/footer.js') }}"></script>
    @stack('script')

    <script>
    (function(){
        var KEY = 'vx_theme';
        var html = document.documentElement;
        var btn  = document.getElementById('dash-theme-toggle');
        var icon = document.getElementById('dash-theme-icon');
        function applyTheme(dark) {
            if (dark) {
                html.setAttribute('data-theme', 'dark');
                if (icon) icon.className = 'fa-solid fa-sun';
                localStorage.setItem(KEY, 'dark');
            } else {
                html.removeAttribute('data-theme');
                if (icon) icon.className = 'fa-solid fa-moon';
                localStorage.setItem(KEY, 'light');
            }
        }
        applyTheme(html.getAttribute('data-theme') === 'dark');
        if (btn) btn.addEventListener('click', function(){
            applyTheme(html.getAttribute('data-theme') !== 'dark');
        });
    })();
    </script>

    @include('includes.plugins')

    @include('includes.notify')


<script>
    (function ($) {
        "use strict";
        var inputElements = $('[type=text],select,textarea');
        $.each(inputElements, function (index, element) {
            element = $(element);
            element.closest('.form-group').find('label').attr('for',element.attr('name'));
            element.attr('id',element.attr('name'))
        });

        $.each($('input, select, textarea'), function (i, element) {

            if (element.hasAttribute('required')) {
                $(element).closest('.form-group').find('label').addClass('required');
            }

        });

    })(jQuery);
</script>

</body>
</html>
