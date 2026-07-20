@extends('Template::layouts.auth')
@section('content')
@php
    $content = getContent('authentication.content', true);
    $policyPages = getContent('policy_pages.element', false, null, true);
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
    <div class="auth__split__form auth__split__form--register">
        <div class="auth__split__form__inner">

            <div class="login__header">
                <h2>{{ __($content->data_values->sign_up) }}</h2>
                <p>{{ __($general->site_name) }} @lang('— Create your account')</p>
            </div>

            <form action="{{ route('user.register') }}" method="POST" class="verify-gcaptcha">
                @csrf

                @if(session()->get('reference') != null)
                <div class="auth__field mb-3">
                    <label>@lang('Reference by')</label>
                    <div class="position-relative">
                        <input type="text" name="referBy" id="referenceBy"
                               value="{{ session()->get('reference') }}" readonly>
                    </div>
                </div>
                @endif

                <div class="auth__field__row">
                    <div class="auth__field mb-3">
                        <label>@lang('Username')</label>
                        <div class="position-relative">
                            <input type="text" class="checkUser" name="username"
                                   value="{{ old('username') }}"
                                   placeholder="@lang('Enter Username')" required>
                            <small class="text-danger usernameExist"></small>
                        </div>
                    </div>
                    <div class="auth__field mb-3">
                        <label>@lang('Email')</label>
                        <div class="position-relative">
                            <input type="email" class="checkUser" name="email"
                                   placeholder="@lang('Enter Email')"
                                   value="{{ old('email') }}" required>
                        </div>
                    </div>
                </div>

                <div class="auth__field__row">
                    <div class="auth__field mb-3">
                        <label>@lang('Password')</label>
                        <div class="position-relative password__field">
                            <input type="password" name="password"
                                   placeholder="@lang('Enter Password')" required>
                            <div class="password-show-hide">
                                <i class="fa-solid fa-eye close-eye-icon"></i>
                                <i class="fa-solid fa-eye-slash open-eye-icon"></i>
                            </div>
                        </div>
                    </div>
                    <div class="auth__field mb-3">
                        <label>@lang('Confirm Password')</label>
                        <div class="position-relative password__field">
                            <input type="password" name="password_confirmation"
                                   placeholder="@lang('Enter Confirm Password')" required>
                            <div class="password-show-hide">
                                <i class="fa-solid fa-eye close-eye-icon"></i>
                                <i class="fa-solid fa-eye-slash open-eye-icon"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <x-captcha></x-captcha>

                @if($general->agree)
                <div class="auth__agree">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="agree"
                               @checked(old('agree')) name="agree" required>
                        <label class="form-check-label" for="agree">
                            @lang('I agree with')
                            @foreach($policyPages as $policy)
                                <a href="{{ route('policy.pages', [slug($policy->data_values->title), $policy->id]) }}">{{ __($policy->data_values->title) }}</a>@if(!$loop->last), @endif
                            @endforeach
                        </label>
                    </div>
                </div>
                @endif

                <div class="auth__field">
                    <button type="submit" id="recaptcha" class="btn--auth-submit">@lang('Sign Up')</button>
                </div>

                @includeIf('Template::components.social_login')

                <div class="auth__split__switch">
                    <p>@lang('Already have an account?') <a href="{{ route('user.login') }}">@lang('Sign In')</a></p>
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
        @if($general->secure_password)
            $('input[name=password]').on('input', function () {
                secure_password($(this));
            });
            $('[name=password]').on('focus', function () {
                $(this).closest('.form-group').addClass('hover-input-popup');
            });
            $('[name=password]').on('focusout', function () {
                $(this).closest('.form-group').removeClass('hover-input-popup');
            });
        @endif

        $('.checkUser').on('focusout', function (e) {
            var url = '{{ route('user.checkUser') }}';
            var value = $(this).val();
            var token = '{{ csrf_token() }}';
            if ($(this).attr('name') == 'mobile') {
                var mobile = `${$('.mobile-code').text().substr(1)}${value}`;
                var data = { mobile: mobile, _token: token };
            }
            if ($(this).attr('name') == 'email') {
                var data = { email: value, _token: token };
            }
            if ($(this).attr('name') == 'username') {
                var data = { username: value, _token: token };
            }
            $.post(url, data, function (response) {
                if (response.data != false) {
                    $(`.${response.type}Exist`).text(`${response.type} already exist`);
                } else {
                    $(`.${response.type}Exist`).text('');
                }
            });
        });
    })(jQuery);
</script>
@endpush
