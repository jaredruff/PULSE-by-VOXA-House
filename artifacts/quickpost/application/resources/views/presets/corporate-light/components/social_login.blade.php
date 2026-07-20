@php
    $credentials = gs('socialite_credentials');
@endphp

<div class="auth__social__wrapper">
    <div class="auth__or">
        <span>@lang('or')</span>
    </div>
    <ul class="auth__social__list">
        {{-- Google: always visible --}}
        <li>
            <a href="{{ route('user.social.login', 'google') }}" class="auth__social__btn auth__social__btn--google">
                <svg class="auth__social__icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48" aria-hidden="true">
                    <path fill="#EA4335" d="M24 9.5c3.3 0 6.2 1.1 8.5 3.3l6.4-6.4C34.8 2.7 29.7.5 24 .5 14.9.5 7.1 5.8 3.3 13.4l7.5 5.8C12.6 13.1 17.9 9.5 24 9.5z"/>
                    <path fill="#4285F4" d="M46.5 24.5c0-1.6-.1-3.1-.4-4.5H24v8.5h12.7c-.6 3-2.3 5.5-4.8 7.2l7.5 5.8c4.3-4 6.9-9.9 7.1-17z"/>
                    <path fill="#FBBC05" d="M10.8 28.7A14.6 14.6 0 0 1 9.5 24c0-1.6.3-3.2.8-4.7L2.8 13.5A23.5 23.5 0 0 0 .5 24c0 3.8.9 7.4 2.5 10.6l7.8-5.9z"/>
                    <path fill="#34A853" d="M24 47.5c5.7 0 10.5-1.9 14-5.1l-7.5-5.8c-1.9 1.3-4.3 2-6.5 2-6.1 0-11.3-3.7-13.2-9.1l-7.8 5.9C7.1 42.2 14.9 47.5 24 47.5z"/>
                </svg>
                <span>@lang('Google')</span>
            </a>
        </li>

        {{-- Facebook: only when admin has enabled it --}}
        @if ($credentials->facebook->status == Status::YES)
        <li>
            <a href="{{ route('user.social.login', 'facebook') }}" class="auth__social__btn auth__social__btn--facebook">
                <i class="fa-brands fa-facebook-f auth__social__icon auth__social__icon--fa"></i>
                <span>@lang('Facebook')</span>
            </a>
        </li>
        @endif

        {{-- TikTok: only when admin has enabled it --}}
        @if (isset($credentials->tiktok) && $credentials->tiktok->status == Status::YES)
        <li>
            <a href="{{ route('user.social.login', 'tiktok') }}" class="auth__social__btn auth__social__btn--tiktok">
                <i class="fa-brands fa-tiktok auth__social__icon auth__social__icon--fa auth__social__icon--tiktok"></i>
                <span>@lang('TikTok')</span>
            </a>
        </li>
        @endif
    </ul>
</div>
