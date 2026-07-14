@extends('admin.layouts.master')

@push('head-script')
<script>
    (function(){
        /* Anti-flash: restore saved theme preference before CSS paints.
           Only runs on admin dashboard pages — pushed from app.blade.php,
           which auth pages (login, password reset) do NOT extend. */
        var t = localStorage.getItem('vx_theme');
        document.documentElement.setAttribute('data-bs-theme', t === 'dark' ? 'dark' : 'light');
    }());
</script>
@endpush

@section('content')
<div class="body-overlay"></div>

<!-- page-wrapper start -->
<div class="page-wrapper default-version">
    @include('admin.components.sidenav')
    <div class="">
        @include('admin.components.topnav')
        <div class="breadcrumb-wrapper">
            @include('admin.components.breadcrumb')
        </div>
    </div>

    <div class="body-wrapper">
        <div class="bodywrapper__inner">


            @yield('panel')


        </div><!-- bodywrapper__inner end -->
    </div><!-- body-wrapper end -->
</div>



@endsection
