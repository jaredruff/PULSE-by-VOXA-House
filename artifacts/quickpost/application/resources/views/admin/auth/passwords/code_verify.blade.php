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
                <h2>@lang('Verification')</h2>
                <p>@lang('Enter the 6-digit code sent to your email')</p>
            </div>
            <div class="login__body w-100">
                <form class="form w-100 submit-form" action="{{ route('admin.password.verify.code') }}" method="POST">
                    @csrf
                    <div class="field mb-4">
                        <label>@lang('Verification Code')</label>
                        <div class="verification-code-two mt-3">
                            <input type="text" name="code" id="verification-code" class="form-control overflow-hidden" required autocomplete="off" hidden>
                            <div class="boxes-two">
                                <input type="text" class="code-input" maxlength="1" placeholder="-">
                                <input type="text" class="code-input" maxlength="1" placeholder="-">
                                <input type="text" class="code-input" maxlength="1" placeholder="-">
                                <input type="text" class="code-input" maxlength="1" placeholder="-">
                                <input type="text" class="code-input" maxlength="1" placeholder="-">
                                <input type="text" class="code-input" maxlength="1" placeholder="-">
                            </div>
                        </div>
                    </div>
                    <div class="field">
                        <button type="submit" class="sign-in">@lang('Verify Code')</button>
                    </div>
                    <div class="login__footer d-flex justify-content-center mt-2">
                        <a href="{{ route('admin.password.reset') }}">@lang('Resend code')</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('style')
    <link rel="stylesheet" href="{{ asset('assets/admin/css/auth.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/common/css/verification_code.css') }}">
@endpush

@push('script')
<script>
    (function($) {
        'use strict';

        let codeInput = $('#verification-code');
        let inputs = $('.code-input');

        inputs.on('input', function() {
            let code = '';
            inputs.each(function() {
                code += $(this).val();
            });
            codeInput.val(code);

            if (code.length === 6) {
                setTimeout(() => {
                    $('.submit-form').find('button[type=submit]').html('<i class="las la-spinner fa-spin"></i>');
                    $('.submit-form').find('button[type=submit]').removeClass('disabled');
                    $('.submit-form').submit();
                }, 200);
            } else {
                $('.submit-form').find('button[type=submit]').addClass('disabled');
            }

            if ($(this).val().length === 1 && $(this).next('.code-input').length) {
                $(this).next('.code-input').focus();
            }
        });

        inputs.on('focus', function() {
            $(this).select();
        });

    })(jQuery);
</script>
@endpush
