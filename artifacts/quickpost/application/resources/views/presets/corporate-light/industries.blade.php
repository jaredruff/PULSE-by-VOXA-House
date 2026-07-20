@extends('Template::layouts.frontend')
@section('content')

{{-- ============================================================
     HERO
     ============================================================ --}}
<section class="industries-hero" id="industries-hero">
    <div class="industries-hero__media">
        <img class="industries-hero__media--desktop" src="{{ asset('assets/presets/default/images/industries/hero.webp') }}" alt="PULSE — Built for Every Industry">
        <img class="industries-hero__media--mobile" src="{{ asset('assets/presets/default/images/industries/hero-mobile.jpg') }}" alt="PULSE — Built for Every Industry">
        <div class="industries-hero__scrim"></div>
    </div>
    <div class="container">
        <div class="industries-hero__content">
            {{-- eyebrow removed — let headline carry the full visual weight --}}
            <div class="industries-hero__rule" aria-hidden="true"></div>
            <h1>YOUR AUDIENCE<br>IS EVERYWHERE.</h1>
            {{-- subtitle removed — kept here in case it's ever needed:
            <p>PULSE gives every type of business the tools to show up consistently, beautifully, and strategically — across every platform that matters.</p>
            --}}
            <div class="industries-hero__cta">
                <a href="{{ route('pricing') }}" class="btn btn--industries-primary">Get Started →</a>
                <a href="{{ route('features') }}" class="btn btn--industries-ghost industries-hero__cta-explore">Explore Features</a>
            </div>
        </div>
    </div>
    {{-- Scroll indicator — mobile only, replaces the ghost button --}}
    <a href="#industries-philosophy" class="industries-hero__scroll-indicator" aria-label="Scroll to explore">
        <span class="industries-hero__scroll-indicator__line"></span>
        <span class="industries-hero__scroll-indicator__chevron">
            <svg width="14" height="9" viewBox="0 0 14 9" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="M1 1.5L7 7.5L13 1.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </span>
    </a>
</section>

{{-- ============================================================
     PHILOSOPHY
     ============================================================ --}}
<section class="industries-philosophy" id="industries-philosophy">
    <div class="industries-philosophy__inner">
        <p class="industries-philosophy__text">THE RIGHT MESSAGE.<br>THE RIGHT PLATFORM.<br>EVERY TIME.</p>
        <span class="industries-philosophy__sub">Scheduling. Analytics. Growth. All in one place — for every business category on the planet.</span>
    </div>
</section>

{{-- ============================================================
     FEATURED INDUSTRIES — ALTERNATING EDITORIAL PANELS
     ============================================================ --}}

{{-- 1. Content Creators — photo left --}}
<section class="industries-feature">
    <div class="industries-feature__photo">
        <img src="{{ asset('assets/presets/default/images/industries/content-creators.webp') }}" alt="Content Creators" loading="lazy">
    </div>
    <div class="industries-feature__body">
        <span class="industries__eyebrow">CONTENT CREATORS</span>
        <h2 class="industries-feature__title">Your Brand.<br>Every Platform.</h2>
        <ul class="industries-feature__bullets">
            <li>Schedule Reels, TikToks, and Twitter threads from one dashboard</li>
            <li>Keep your aesthetic consistent across every channel</li>
            <li>Track engagement and double down on what works</li>
            <li>Spend less time posting — more time creating</li>
        </ul>
        <a href="{{ route('pricing') }}" class="btn btn--industries-primary">Start Free Trial →</a>
    </div>
</section>

{{-- 2. Real Estate — photo right (reverse) --}}
<section class="industries-feature industries-feature--reverse">
    <div class="industries-feature__photo">
        <img src="{{ asset('assets/presets/default/images/industries/real-estate.webp') }}" alt="Real Estate" loading="lazy">
    </div>
    <div class="industries-feature__body">
        <span class="industries__eyebrow">REAL ESTATE</span>
        <h2 class="industries-feature__title">List It.<br>Market It.<br>Close It.</h2>
        <ul class="industries-feature__bullets">
            <li>Auto-post new listings across Instagram, Facebook, and LinkedIn</li>
            <li>Build trust with consistent market updates and sold posts</li>
            <li>Save hours every week with intelligent scheduling</li>
            <li>Stay top-of-mind in your market, automatically</li>
        </ul>
        <a href="{{ route('pricing') }}" class="btn btn--industries-primary">Start Free Trial →</a>
    </div>
</section>

{{-- 3. Restaurants — photo left --}}
<section class="industries-feature">
    <div class="industries-feature__photo">
        <img src="{{ asset('assets/presets/default/images/industries/restaurants.webp') }}" alt="Restaurants" loading="lazy">
    </div>
    <div class="industries-feature__body">
        <span class="industries__eyebrow">RESTAURANTS & HOSPITALITY</span>
        <h2 class="industries-feature__title">Fill More<br>Covers.</h2>
        <ul class="industries-feature__bullets">
            <li>Promote daily specials, events, and seasonal menus effortlessly</li>
            <li>Schedule food photography across all social channels at once</li>
            <li>Build a loyal local following without lifting a finger daily</li>
            <li>Drive reservations with strategic, timed content</li>
        </ul>
        <a href="{{ route('pricing') }}" class="btn btn--industries-primary">Start Free Trial →</a>
    </div>
</section>

{{-- 4. Hotels — photo right (reverse) --}}
<section class="industries-feature industries-feature--reverse">
    <div class="industries-feature__photo">
        <img src="{{ asset('assets/presets/default/images/industries/hotels.webp') }}" alt="Hotels" loading="lazy">
    </div>
    <div class="industries-feature__body">
        <span class="industries__eyebrow">HOTELS & RESORTS</span>
        <h2 class="industries-feature__title">Inspire.<br>Book.<br>Repeat.</h2>
        <ul class="industries-feature__bullets">
            <li>Showcase suites, amenities, and experiences at the perfect moment</li>
            <li>Run seasonal campaigns on autopilot — no agency required</li>
            <li>Maintain a luxury brand voice across every platform</li>
            <li>Turn scrollers into guests with cinematic content</li>
        </ul>
        <a href="{{ route('pricing') }}" class="btn btn--industries-primary">Start Free Trial →</a>
    </div>
</section>

{{-- 5. Contractors — photo left --}}
<section class="industries-feature">
    <div class="industries-feature__photo">
        <img src="{{ asset('assets/presets/default/images/industries/contractors.webp') }}" alt="Contractors" loading="lazy">
    </div>
    <div class="industries-feature__body">
        <span class="industries__eyebrow">CONTRACTORS & HOME SERVICES</span>
        <h2 class="industries-feature__title">Show Your<br>Best Work.</h2>
        <ul class="industries-feature__bullets">
            <li>Share project before-and-afters automatically after completion</li>
            <li>Stay visible on Facebook, Instagram, and NextDoor year-round</li>
            <li>Build reputation and authority in your local market</li>
            <li>Generate more leads without more marketing effort</li>
        </ul>
        <a href="{{ route('pricing') }}" class="btn btn--industries-primary">Start Free Trial →</a>
    </div>
</section>

{{-- 6. Small Business — photo right (reverse) --}}
<section class="industries-feature industries-feature--reverse">
    <div class="industries-feature__photo">
        <img src="{{ asset('assets/presets/default/images/industries/small-business.webp') }}" alt="Small Business" loading="lazy">
    </div>
    <div class="industries-feature__body">
        <span class="industries__eyebrow">SMALL BUSINESS</span>
        <h2 class="industries-feature__title">Compete Like<br>a Brand.</h2>
        <ul class="industries-feature__bullets">
            <li>Look polished and professional across every social channel</li>
            <li>Plan a full month of content in under an hour</li>
            <li>Never miss a holiday, trend, or key selling moment again</li>
            <li>Grow your audience without hiring a social media team</li>
        </ul>
        <a href="{{ route('pricing') }}" class="btn btn--industries-primary">Start Free Trial →</a>
    </div>
</section>

{{-- ============================================================
     ADDITIONAL INDUSTRIES — COMPACT EDITORIAL GRID
     ============================================================ --}}
<section class="industries-grid">
    <div class="container">
        <div class="industries-grid__header">
            <span class="industries__eyebrow">AND SO MUCH MORE</span>
            <h2 class="industries-grid__title">Every Business<br>Deserves a Presence.</h2>
        </div>
        <div class="industries-grid__cards">
            @php
            $moreIndustries = [
                ['icon' => 'fa-scale-balanced',   'label' => 'Law Firms'],
                ['icon' => 'fa-dumbbell',          'label' => 'Fitness & Wellness'],
                ['icon' => 'fa-scissors',          'label' => 'Salons & Spas'],
                ['icon' => 'fa-stethoscope',       'label' => 'Medical Practices'],
                ['icon' => 'fa-store',             'label' => 'Retail Stores'],
                ['icon' => 'fa-car',               'label' => 'Automotive'],
                ['icon' => 'fa-chart-line',        'label' => 'Financial Services'],
                ['icon' => 'fa-graduation-cap',    'label' => 'Education'],
                ['icon' => 'fa-bag-shopping',      'label' => 'E-commerce'],
                ['icon' => 'fa-calendar-star',     'label' => 'Event Planning'],
                ['icon' => 'fa-hand-holding-heart','label' => 'Non-Profits'],
                ['icon' => 'fa-microchip',         'label' => 'Tech Startups'],
                ['icon' => 'fa-music',             'label' => 'Music & Entertainment'],
                ['icon' => 'fa-plane-departure',   'label' => 'Travel & Tourism'],
                ['icon' => 'fa-camera',            'label' => 'Photography'],
                ['icon' => 'fa-compass-drafting',  'label' => 'Architecture'],
                ['icon' => 'fa-couch',             'label' => 'Interior Design'],
                ['icon' => 'fa-podcast',           'label' => 'Podcast & Media'],
            ];
            @endphp
            @foreach($moreIndustries as $ind)
            <div class="industries-grid__card">
                <span class="industries-grid__card__icon"><i class="fa-solid {{ $ind['icon'] }}"></i></span>
                <span class="industries-grid__card__label">{{ $ind['label'] }}</span>
                <span class="industries-grid__card__arrow">→</span>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============================================================
     WHY PULSE WORKS EVERYWHERE
     ============================================================ --}}
<section class="industries-why">
    <div class="container">
        <div class="industries-why__header">
            <span class="industries__eyebrow">THE PULSE ADVANTAGE</span>
            <h2 class="industries-why__title">Why PULSE Works<br>Everywhere.</h2>
        </div>
        <div class="industries-why__cols">
            <div class="industries-why__col">
                <div class="industries-why__col__num">01</div>
                <h3 class="industries-why__col__title">Consistency</h3>
                <p class="industries-why__col__text">Show up every day — even when you're off the clock. PULSE keeps your brand active and visible 24/7, building the trust that turns followers into customers.</p>
            </div>
            <div class="industries-why__col">
                <div class="industries-why__col__num">02</div>
                <h3 class="industries-why__col__title">Automation</h3>
                <p class="industries-why__col__text">Stop wasting hours on repetitive posting. Schedule weeks of content in minutes, then let PULSE handle the distribution across every platform simultaneously.</p>
            </div>
            <div class="industries-why__col">
                <div class="industries-why__col__num">03</div>
                <h3 class="industries-why__col__title">Strategy</h3>
                <p class="industries-why__col__text">Every post, every platform, every time slot — optimized. PULSE gives you the analytics and clarity to double down on what's working and cut what isn't.</p>
            </div>
        </div>
    </div>
</section>

{{-- ============================================================
     STATS BAND
     ============================================================ --}}
<section class="industries-stats">
    <div class="container">
        <div class="industries-stats__inner">
            <div class="industries-stats__item">
                <span class="industries-stats__number">500<span class="industries-stats__plus">+</span></span>
                <span class="industries-stats__label">Businesses Active</span>
            </div>
            <div class="industries-stats__divider"></div>
            <div class="industries-stats__item">
                <span class="industries-stats__number">30<span class="industries-stats__plus">+</span></span>
                <span class="industries-stats__label">Industries Served</span>
            </div>
            <div class="industries-stats__divider"></div>
            <div class="industries-stats__item">
                <span class="industries-stats__number">10M<span class="industries-stats__plus">+</span></span>
                <span class="industries-stats__label">Impressions Delivered</span>
            </div>
            <div class="industries-stats__divider"></div>
            <div class="industries-stats__item">
                <span class="industries-stats__number">24<span class="industries-stats__unit">/7</span></span>
                <span class="industries-stats__label">Automated Publishing</span>
            </div>
        </div>
    </div>
</section>

{{-- ============================================================
     FULL-BLEED CTA
     ============================================================ --}}
<section class="industries-cta" id="industries-final-cta">
    <div class="industries-cta__media">
        <img src="{{ asset('assets/presets/default/images/industries/cta-bg.webp') }}" alt="" loading="lazy">
        <div class="industries-cta__scrim"></div>
    </div>
    <div class="container">
        <div class="industries-cta__inner">
            <span class="industries__eyebrow">GET STARTED TODAY</span>
            <h2 class="industries-cta__title">Your Industry.<br>Your Platform.<br>Your Audience.</h2>
            <p class="industries-cta__sub">Join hundreds of businesses that trust PULSE to keep their social presence running — beautifully and automatically.</p>
            <div class="industries-cta__btns">
                <a href="{{ route('user.register') }}" class="btn btn--industries-primary btn--industries-lg">Create Your Account →</a>
                <a href="{{ route('pricing') }}" class="btn btn--industries-ghost">View Pricing</a>
            </div>
        </div>
    </div>
</section>

{{-- ============================================================
     STICKY MOBILE CTA
     ============================================================ --}}
<a href="{{ route('pricing') }}" class="industries__sticky-cta" id="industries-sticky-cta" aria-label="Get Started">
    Get Started →
</a>

@endsection

@push('script')
<script>
(function () {
    var pill    = document.getElementById('industries-sticky-cta');
    var hero    = document.getElementById('industries-hero');
    var finalCta = document.getElementById('industries-final-cta');
    if (!pill || !hero || !finalCta) return;

    var heroVisible    = true;
    var finalCtaVisible = false;

    function update() {
        if (!heroVisible && !finalCtaVisible) {
            pill.classList.add('is-visible');
        } else {
            pill.classList.remove('is-visible');
        }
    }

    var obs = new IntersectionObserver(function (entries) {
        entries.forEach(function (e) {
            if (e.target === hero)     heroVisible     = e.isIntersecting;
            if (e.target === finalCta) finalCtaVisible = e.isIntersecting;
        });
        update();
    }, { threshold: 0.05 });

    obs.observe(hero);
    obs.observe(finalCta);
}());
</script>
@endpush
