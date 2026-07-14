@extends('admin.layouts.master')
@section('content')
    <div class="admin__auth__area">
        <div class="admin__auth__photo">
            <img src="{{ asset('assets/presets/default/images/auth-fashion-desktop.png') }}" class="admin__auth__photo--desktop" alt="">
            <img src="{{ asset('assets/presets/default/images/auth-fashion-mobile.png') }}" class="admin__auth__photo--mobile" alt="">
            <div class="admin__auth__photo__scrim"></div>
            <div class="admin__auth__photo__logo">
                <a href="{{ route('home') }}">
                    <img src="{{ asset('assets/images/general/logo_white.png') }}" alt="@lang('Logo')">
                </a>
            </div>
            <div class="admin__auth__photo__tagline">
                <p>Creator<br><em>Network</em></p>
            </div>
        </div>
        <div class="admin__auth__form">
            <div class="admin__auth__form__inner">
                <div class="login__header">
                    <h2>{{ __($pageTitle) }}</h2>
                    <p>{{ __($general->site_name) }} @lang('Dashboard')</p>
                </div>
                <div class="login__body w-100">
                    <form action="{{ route('admin.login') }}" method="POST">
                        @csrf
                        <div class="field mb-3">
                            <label>@lang('Username')</label>
                            <div class="position-relative">
                                <input type="text" name="username" placeholder="@lang('Enter username')">
                            </div>
                        </div>
                        <div class="field">
                            <label>@lang('Password')</label>
                            <div class="position-relative">
                                <input type="password" name="password" placeholder="@lang('Enter password')">
                            </div>
                        </div>
                        <div class="login__footer">
                            <div class="field_remember">
                                <div class="remember_wrapper form--check flex-nowrap">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                    <label class="form-check-label remember" for="remember">@lang('Remember me')</label>
                                </div>
                            </div>
                            <div class="field_foget">
                                <a href="{{ route('admin.password.reset') }}">@lang('Forgot password?')</a>
                            </div>
                        </div>
                        <x-captcha></x-captcha>
                        <div class="field">
                            <button type="submit" class="sign-in">@lang('Sign In')</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('style')
    <link rel="stylesheet" href="{{ asset('assets/admin/css/auth.css') }}">
@endpush
