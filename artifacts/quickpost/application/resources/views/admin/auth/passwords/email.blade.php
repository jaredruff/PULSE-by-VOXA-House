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
                <h2>@lang('Account Recovery')</h2>
                <p>@lang("Enter your email or username and we'll send you a reset code.")</p>
            </div>
            <div class="login__body w-100">
                <form action="{{ route('admin.password.reset') }}" method="POST">
                    @csrf
                    <div class="field mb-3">
                        <label>@lang('Username or Email')</label>
                        <div class="position-relative">
                            <input type="text" name="identifier" placeholder="@lang('Enter username or email')" value="{{ old('identifier') }}" autocomplete="username" required>
                        </div>
                    </div>
                    <div class="field">
                        <button type="submit" class="sign-in">@lang('Send Reset Code') →</button>
                    </div>
                    <div class="login__footer d-flex justify-content-center mt-2">
                        <a href="{{ route('admin.login') }}">@lang('← Back to Sign In')</a>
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
