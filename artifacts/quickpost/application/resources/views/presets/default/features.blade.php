@extends('Template::layouts.frontend')
@section('content')

{{-- ============================================================
     Features Page — Premium Redesign
     Full-bleed hero · Glassmorphic cards · Sticky CTA · Animations
     ============================================================ --}}

{{-- ─── Features Hero ─────────────────────────────────────────── --}}
<section class="features__hero">
    <div class="features__hero__grid"></div>
    <div class="features__hero__glow"></div>
    <div class="container">
        <div class="features__hero__content">
            <span class="features__hero__eyebrow">Platform Capabilities</span>
            <h1 class="features__hero__title">{{ __($pageTitle) }}</h1>
            <p class="features__hero__sub">Everything you need to grow your social presence — scheduling, analytics, and multi-platform publishing in one elegant workspace.</p>
            <nav class="features__hero__breadcrumb" aria-label="breadcrumb">
                <a href="{{ route('home') }}">@lang('Home')</a>
                <span class="features__hero__sep">//</span>
                <span>{{ __($pageTitle) }}</span>
            </nav>
        </div>
    </div>
    <div class="features__hero__divider"></div>
</section>

{{-- ─── Key Feature Cards ─────────────────────────────────────── --}}
<section class="key__feature features__cards__section">
    <div class="features__section__glow features__section__glow--top"></div>
    <div class="container">

        <div class="features__section__header">
            <h2 class="features__section__heading">Built for Growth</h2>
            <p class="features__section__sub">Every tool your brand needs to dominate social media — all in one place.</p>
        </div>

        <div class="row gy-4 justify-content-center">
            @forelse($features as $item)
            <div class="col-md-4 col-sm-6 features__card__col">
                <div class="key__feature__single features__card">
                    <div class="features__card__icon">
                        <img src="{{ getImage(getFilePath('feature') . '/'. $item->data_values->image) }}" alt="@lang('Image')">
                    </div>
                    <h4>{{ __($item->data_values->title) }}</h4>
                    <p>{{ __($item->data_values->description) }}</p>
                    <a href="{{ route('feature.detail', ['slug' => slug($item->data_values->title), 'id' => $item->id]) }}" class="features__card__link">@lang('Learn More') &rarr;</a>
                </div>
            </div>
            @empty
            @endforelse
        </div>

        @if($features->hasPages())
        <div class="row pt-3 gy-3 justify-content-center align-item-center">
            <div class="col-lg-12">
                {{ $features->links() }}
            </div>
        </div>
        @endif

        {{-- CTA block --}}
        <div class="features__cta__block">
            <div class="features__cta__glow"></div>
            <span class="features__hero__eyebrow">@lang('Get Started')</span>
            <h3 class="features__cta__heading">@lang('Ready to Start Growing?')</h3>
            <p class="features__cta__sub">@lang('Join thousands of creators using PULSE to grow their audience across every platform.')</p>
            <a href="{{ url('/user/register') }}" class="btn features__cta__btn">@lang('Create Your Posting Plan')</a>
        </div>

    </div>
    <div class="features__section__glow features__section__glow--bottom"></div>
</section>

    @if($sections->secs != null)
        @foreach(json_decode($sections->secs) as $sec)
            @includeIf('Template::sections.'.$sec)
        @endforeach
    @endif

{{-- ─── Sticky Floating CTA ───────────────────────────────────── --}}
<a href="{{ url('/user/register') }}" class="features__sticky-cta" aria-label="@lang('Start Growing Today')">
    <span>@lang('Start Growing Today')</span>
    <svg width="14" height="14" viewBox="0 0 14 14" fill="none" aria-hidden="true">
        <path d="M1 7h12M7 1l6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
</a>

@push('script')
<script>
(function () {
    'use strict';

    // ── Sticky CTA: appear after hero scrolls off; hide near footer CTA ──
    var stickyCta   = document.querySelector('.features__sticky-cta');
    var featHero    = document.querySelector('.features__hero');
    var featCtaBlk  = document.querySelector('.features__cta__block');

    if (stickyCta && featHero) {
        function syncStickyCta() {
            var heroBottom = featHero.getBoundingClientRect().bottom;
            var ctaTop     = featCtaBlk ? featCtaBlk.getBoundingClientRect().top : Infinity;
            var show       = heroBottom <= 0 && ctaTop > window.innerHeight * 0.75;
            stickyCta.classList.toggle('is-visible', show);
        }
        window.addEventListener('scroll', syncStickyCta, { passive: true });
        syncStickyCta();
    }

    // ── ScrollReveal ──────────────────────────────────────────────────────
    if (typeof ScrollReveal === 'function') {
        var sr = ScrollReveal({
            origin:   'bottom',
            distance: '36px',
            duration: 700,
            delay:    80,
            easing:   'cubic-bezier(0.5, 0, 0, 1)',
            reset:    false
        });

        sr.reveal('.features__hero__content', {
            origin: 'top',
            distance: '24px',
            delay: 60
        });

        sr.reveal('.features__section__header', { delay: 60 });

        sr.reveal('.features__card__col', {
            interval: 120,
            delay: 80
        });

        sr.reveal('.features__cta__block', { delay: 60 });
    }
})();
</script>
@endpush

@endsection
