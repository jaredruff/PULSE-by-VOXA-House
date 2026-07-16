<!-- meta tags and other links -->
<!DOCTYPE html>
<html lang="en">

<head>
    @stack('head-script')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $general->siteName($pageTitle ?? '') }}</title>

    <link rel="shortcut icon" type="image/png" href="{{getImage(getFilePath('logoIcon') .'/favicon.png')}}">

    <link rel="stylesheet" href="{{ asset('assets/common/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{asset('assets/admin/css/bootstrap-toggle.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/common/css/all.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/common/css/line-awesome.min.css')}}">

    @stack('style-lib')


    <link rel="stylesheet" href="{{ asset('assets/admin/css/admin.css') }}?v={{ assetVersion('assets/admin/css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/css/custom-style.css') }}?v={{ assetVersion('assets/admin/css/custom-style.css') }}">
    @stack('style')
</head>

<body>
    @yield('content')




    <script src="{{asset('assets/common/js/jquery-3.7.1.min.js')}}"></script>
    <script src="{{asset('assets/common/js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{asset('assets/admin/js/bootstrap-toggle.min.js')}}"></script>
    <script src="{{asset('assets/admin/js/jquery.slimscroll.min.js')}}"></script>

    @include('includes.notify')
    @stack('script-lib')

    <script src="{{asset('assets/admin/js/admin.js')}}?v={{ assetVersion('assets/admin/js/admin.js') }}"></script>

    @stack('script')

    <script>
    (function(){
        /* Guard: only apply theme on pages that have the toggle button.
           Auth pages (login, password reset) share this layout but never
           include topnav.blade.php, so btn will be null there. */
        var btn = document.getElementById('admin-theme-toggle');
        if (!btn) return;
        var KEY  = 'vx_theme';
        var html = document.documentElement;
        var icon = document.getElementById('admin-theme-icon');
        function applyTheme(dark) {
            html.setAttribute('data-bs-theme', dark ? 'dark' : 'light');
            if (icon) icon.className = dark ? 'fa-solid fa-sun' : 'fa-solid fa-moon';
            localStorage.setItem(KEY, dark ? 'dark' : 'light');
        }
        applyTheme(html.getAttribute('data-bs-theme') === 'dark');
        btn.addEventListener('click', function(){
            applyTheme(html.getAttribute('data-bs-theme') !== 'dark');
        });
    })();
    </script>

</body>

</html>
