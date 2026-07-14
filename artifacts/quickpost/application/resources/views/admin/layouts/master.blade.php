<!-- meta tags and other links -->
<!DOCTYPE html>
<html lang="en">

<head>
    <script>
        (function(){var t=localStorage.getItem('vx_theme');if(t==='dark')document.documentElement.setAttribute('data-theme','dark');}());
    </script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $general->siteName($pageTitle ?? '') }}</title>

    <link rel="shortcut icon" type="image/png" href="{{getImage(getFilePath('logoIcon') .'/favicon.png')}}">

    <link rel="stylesheet" href="{{ asset('assets/common/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{asset('assets/admin/css/bootstrap-toggle.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/common/css/all.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/common/css/line-awesome.min.css')}}">

    @stack('style-lib')


    <link rel="stylesheet" href="{{asset('assets/admin/css/admin.css')}}">
    <link rel="stylesheet" href="{{asset('assets/admin/css/custom-style.css')}}">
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

    <script src="{{asset('assets/admin/js/admin.js')}}"></script>

    @stack('script')

    <script>
    (function(){
        var KEY = 'vx_theme';
        var html = document.documentElement;
        var btn  = document.getElementById('admin-theme-toggle');
        var icon = document.getElementById('admin-theme-icon');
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

</body>

</html>
