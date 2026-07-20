@extends('Template::layouts.auth')
@section('content')
@php
    $content = getContent('authentication.content', true);
@endphp

<div class="auth__split">

    {{-- ── Left panel: fashion photo ─────────────────────────── --}}
    <div class="auth__split__photo">
        <img src="{{ asset('assets/presets/default/images/auth-fashion-desktop.png') }}"
             class="auth__split__photo--desktop" alt="">
        <img src="{{ asset('assets/presets/default/images/auth-fashion-mobile.png') }}"
             class="auth__split__photo--mobile" alt="">
        <div class="auth__split__scrim"></div>
        <div class="auth__split__logo">
            <a href="{{ route('home') }}">
                <img src="{{ asset('assets/images/general/logo_white.png') }}" alt="@lang('Logo')">
            </a>
        </div>
        <div class="auth__split__tagline">
            <p>Creator<br><em>Network</em></p>
        </div>
    </div>

    {{-- ── Right panel: form ───────────────────────────────────── --}}
    <div class="auth__split__form">
        <div class="auth__split__form__inner">

            <div class="login__header">
                <h2>{{ __($content->data_values->sign_in) }}</h2>
                <p>{{ __($general->site_name) }} @lang('Dashboard')</p>
            </div>

            <form method="POST" action="{{ route('user.login') }}" class="verify-gcaptcha">
                @csrf

                <div class="auth__field mb-3">
                    <label>@lang('Username or Email')</label>
                    <div class="position-relative">
                        <input type="text" name="username" value="{{ old('username') }}"
                               placeholder="@lang('Enter username or email')" required>
                    </div>
                </div>

                <div class="auth__field">
                    <label>@lang('Password')</label>
                    <div class="position-relative password__field">
                        <input type="password" name="password"
                               placeholder="@lang('Enter password')" required>
                        <div class="password-show-hide">
                            <i class="fa-solid fa-eye-slash open-eye-icon"></i>
                            <i class="fa-solid fa-eye close-eye-icon"></i>
                        </div>
                    </div>
                </div>

                <div class="login__footer">
                    <div class="remember_wrapper form--check flex-nowrap">
                        <input class="form-check-input" type="checkbox" name="remember"
                               id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label remember" for="remember">@lang('Remember me')</label>
                    </div>
                    <div>
                        <a href="{{ route('user.password.request') }}">@lang('Forgot password?')</a>
                    </div>
                </div>

                <x-captcha></x-captcha>

                <div class="auth__field">
                    <button type="submit" id="recaptcha" class="btn--auth-submit">@lang('Sign In')</button>
                </div>

                @includeIf('Template::components.social_login')

                <div class="auth__split__switch">
                    <p>@lang("Don't have any account?") <a href="{{ route('user.register') }}">@lang('Sign Up')</a></p>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection
