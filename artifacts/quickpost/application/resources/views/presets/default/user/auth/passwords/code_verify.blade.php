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
                <h2>@lang('Verify Email Address')</h2>
                <p>@lang('A 6-digit verification code was sent to') {{ showEmailAddress($email) }}</p>
            </div>

            <form action="{{ route('user.password.verify.code') }}" method="POST" class="submit-form">
                @csrf
                <input type="hidden" name="email" value="{{ $email }}">

                <div class="auth__field mb-3">
                    @include('Template::components.verification_code')
                </div>

                <div class="auth__field mb-3">
                    <button type="submit" class="btn--auth-submit">@lang('Submit')</button>
                </div>

                <div class="auth__split__switch">
                    <p>@lang('Didn\'t receive it?')
                        <a href="{{ route('user.password.request') }}">@lang('Send again')</a>
                    </p>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection
