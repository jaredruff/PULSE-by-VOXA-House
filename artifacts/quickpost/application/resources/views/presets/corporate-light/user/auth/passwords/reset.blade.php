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
                <h2>@lang('Reset Password')</h2>
                <p>@lang('Choose a strong password and don\'t share it with anyone.')</p>
            </div>

            <form method="POST" action="{{ route('user.password.update') }}">
                @csrf
                <input type="hidden" name="email" value="{{ $email }}">
                <input type="hidden" name="token" value="{{ $token }}">

                <div class="auth__field mb-3">
                    <label>@lang('Password')</label>
                    <div class="position-relative password__field">
                        <input type="password" name="password"
                               placeholder="@lang('Enter new password')" required>
                        <div class="password-show-hide">
                            <i class="fa-solid fa-eye-slash open-eye-icon"></i>
                            <i class="fa-solid fa-eye close-eye-icon"></i>
                        </div>
                    </div>
                </div>

                <div class="auth__field mb-3">
                    <label>@lang('Confirm Password')</label>
                    <div class="position-relative password__field">
                        <input type="password" name="password_confirmation"
                               placeholder="@lang('Confirm new password')" required>
                        <div class="password-show-hide">
                            <i class="fa-solid fa-eye-slash open-eye-icon"></i>
                            <i class="fa-solid fa-eye close-eye-icon"></i>
                        </div>
                    </div>
                </div>

                <div class="auth__field">
                    <button type="submit" class="btn--auth-submit">@lang('Save Password')</button>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection

@push('script-lib')
<script src="{{ asset('assets/common/js/secure_password.js') }}"></script>
@endpush
@push('script')
<script>
    (function ($) {
        "use strict";
        @if ($general->secure_password)
            $('input[name=password]').on('input', function () {
                secure_password($(this));
            });

        $('[name=password]').on('focus',function () {
            $(this).closest('.form-group').addClass('hover-input-popup');
        });

        $('[name=password]').on('focusout', function () {
            $(this).closest('.form-group').removeClass('hover-input-popup');
        });
        @endif
    })(jQuery);
</script>
@endpush
