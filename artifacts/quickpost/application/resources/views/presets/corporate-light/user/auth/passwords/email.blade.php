@extends('Template::layouts.auth')
@section('content')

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
                <h2>{{ __($pageTitle) }}</h2>
                <p>@lang('Enter your email or username and we\'ll send you a reset code.')</p>
            </div>

            <form method="POST" action="{{ route('user.password.email') }}">
                @csrf

                <div class="auth__field mb-3">
                    <label>@lang('Username or Email')</label>
                    <div class="position-relative">
                        <input type="text" name="value" value="{{ old('value') }}"
                               placeholder="@lang('Enter username or email')" required autofocus="off">
                    </div>
                </div>

                <div class="auth__field">
                    <button type="submit" class="btn--auth-submit">@lang('Send Reset Code')</button>
                </div>

                <div class="auth__split__switch">
                    <p><a href="{{ route('user.login') }}">@lang('Back to Sign In')</a></p>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection
