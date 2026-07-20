@extends('Template::layouts.frontend')
@section('content')

{{-- ============================================================
     Feature Detail Page — Premium Dark Theme
     ============================================================ --}}

{{-- ─── Feature Hero ───────────────────────────────────────────── --}}
<section class="feat__detail__hero">
    <div class="features__hero__grid"></div>
    <div class="features__hero__glow"></div>
    <div class="container">
        <div class="features__hero__content">
            <span class="features__hero__eyebrow">@lang('Platform Feature')</span>
            <h1 class="features__hero__title">{{ __($pageTitle) }}</h1>
            <nav class="features__hero__breadcrumb" aria-label="breadcrumb">
                <a href="{{ route('home') }}">@lang('Home')</a>
                <span class="features__hero__sep">//</span>
                <a href="{{ route('features') }}">@lang('Features')</a>
                <span class="features__hero__sep">//</span>
                <span>{{ __($pageTitle) }}</span>
            </nav>
        </div>
    </div>
    <div class="features__hero__divider"></div>
</section>

{{-- ─── Feature Body ────────────────────────────────────────────── --}}
<section class="feat__detail__body">
    <div class="feat__detail__body__glow"></div>
    <div class="container">
        <div class="row gy-5 justify-content-center">

            {{-- ── Main Content ─────────────────────────────────── --}}
            <div class="col-xl-8 col-lg-7">

                {{-- Feature Image --}}
                <div class="feat__detail__image__wrap">
                    <img
                        src="{{ getImage(getFilePath('feature') . '/' . $feature->data_values->image) }}"
                        alt="{{ __($feature->data_values->title) }}"
                        class="feat__detail__image"
                    >
                    <div class="feat__detail__image__glow"></div>
                </div>

                {{-- Title + Description --}}
                <div class="feat__detail__content">
                    <h2 class="feat__detail__heading">{{ __($feature->data_values->title) }}</h2>
                    <div class="feat__detail__desc wyg">
                        {!! nl2br(e(__($feature->data_values->description))) !!}
                    </div>

                    {{-- Use-case Walkthrough --}}
                    <div class="feat__detail__walkthrough">
                        <div class="feat__detail__walkthrough__header">
                            <span class="features__hero__eyebrow">@lang('How It Works')</span>
                            <h3 class="feat__detail__walkthrough__title">@lang('Put It Into Practice')</h3>
                        </div>
                        <ol class="feat__detail__steps">
                            <li class="feat__detail__step">
                                <span class="feat__detail__step__num">01</span>
                                <div>
                                    <strong>@lang('Connect your accounts')</strong>
                                    <p>@lang('Link your social profiles in seconds — Facebook, Instagram, X, LinkedIn, TikTok and YouTube are all supported.')</p>
                                </div>
                            </li>
                            <li class="feat__detail__step">
                                <span class="feat__detail__step__num">02</span>
                                <div>
                                    <strong>@lang('Create your content')</strong>
                                    <p>@lang('Use the PULSE composer to craft your post once and customise it per platform, then schedule or publish immediately.')</p>
                                </div>
                            </li>
                            <li class="feat__detail__step">
                                <span class="feat__detail__step__num">03</span>
                                <div>
                                    <strong>@lang('Grow with data')</strong>
                                    <p>@lang('Track engagement, reach, and growth across every channel from a single, elegant dashboard.')</p>
                                </div>
                            </li>
                        </ol>
                    </div>

                    {{-- CTA --}}
                    <div class="feat__detail__cta">
                        <a href="{{ url('/user/register') }}" class="btn feat__detail__cta__btn">
                            @lang('Get Started Free')
                            <svg width="14" height="14" viewBox="0 0 14 14" fill="none" aria-hidden="true" style="margin-left:8px;vertical-align:middle;">
                                <path d="M1 7h12M7 1l6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                        <a href="{{ route('features') }}" class="feat__detail__back__link">
                            &larr; @lang('All Features')
                        </a>
                    </div>
                </div>
            </div>

            {{-- ── Sidebar: Other Features ───────────────────────── --}}
            <div class="col-xl-4 col-lg-5">
                <aside class="feat__detail__sidebar">
                    <h6 class="feat__detail__sidebar__title">@lang('Explore More Features')</h6>
                    <ul class="feat__detail__sidebar__list">
                        @forelse($otherFeatures as $other)
                        <li class="feat__detail__sidebar__item">
                            <a href="{{ route('feature.detail', ['slug' => slug($other->data_values->title), 'id' => $other->id]) }}" class="feat__detail__sidebar__link">
                                <span class="feat__detail__sidebar__icon">
                                    <img src="{{ getImage(getFilePath('feature') . '/' . $other->data_values->image) }}" alt="{{ __($other->data_values->title) }}">
                                </span>
                                <span class="feat__detail__sidebar__info">
                                    <strong>{{ __($other->data_values->title) }}</strong>
                                    <span>{{ Str::limit(__($other->data_values->description), 72) }}</span>
                                </span>
                                <svg class="feat__detail__sidebar__arrow" width="16" height="16" viewBox="0 0 14 14" fill="none" aria-hidden="true">
                                    <path d="M1 7h12M7 1l6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </a>
                        </li>
                        @empty
                        @endforelse
                    </ul>

                    {{-- Sidebar CTA card --}}
                    <div class="feat__detail__sidebar__cta">
                        <div class="feat__detail__sidebar__cta__glow"></div>
                        <p class="feat__detail__sidebar__cta__eyebrow">@lang('Ready?')</p>
                        <h5 class="feat__detail__sidebar__cta__heading">@lang('Start Your Free Plan Today')</h5>
                        <a href="{{ url('/user/register') }}" class="btn feat__detail__sidebar__cta__btn">@lang('Create Account')</a>
                    </div>
                </aside>
            </div>

        </div>
    </div>
</section>

@push('script')
<script>
(function () {
    'use strict';
    if (typeof ScrollReveal === 'function') {
        var sr = ScrollReveal({
            origin:   'bottom',
            distance: '32px',
            duration: 700,
            delay:    80,
            easing:   'cubic-bezier(0.5, 0, 0, 1)',
            reset:    false
        });
        sr.reveal('.features__hero__content', { origin: 'top', distance: '24px', delay: 60 });
        sr.reveal('.feat__detail__image__wrap', { delay: 80 });
        sr.reveal('.feat__detail__content', { delay: 120 });
        sr.reveal('.feat__detail__sidebar', { delay: 160 });
        sr.reveal('.feat__detail__step', { interval: 100, delay: 80 });
    }
})();
</script>
@endpush

@endsection
