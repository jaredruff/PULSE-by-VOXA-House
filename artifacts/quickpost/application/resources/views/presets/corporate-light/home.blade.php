@extends('Template::layouts.frontend')
@section('content')
@php
    $bannerContent    = getContent('banner.content', true);
    $contact          = getContent('contact_us.content', true);
    $faqs             = getContent('faq.content', false, 8);
    $plans            = App\Models\Plan::where('status', 1)->orderBy('price')->get();
    $featContent      = getContent('feature.content', true);
    $featElements     = getContent('feature.element', false, 3);
    $featHeroImages   = ['card-scheduler.jpg', 'card-multiplatform.jpg', 'card-analytics.jpg'];
    $planHeroImages   = ['card-categories.jpg', 'card-multiplatform.jpg', 'card-analytics.jpg'];
    $activeTemplateTrue = 'assets/presets/corporate-light/';
@endphp

{{-- ══════════════════════════════════════════════════
     SECTION 1: HERO — two-column, person in circle
     ══════════════════════════════════════════════════ --}}
<section class="seoly-hero">
    <div class="seoly-hero__blob seoly-hero__blob--1" aria-hidden="true"></div>
    <div class="seoly-hero__blob seoly-hero__blob--2" aria-hidden="true"></div>
    <div class="container">
        <div class="seoly-hero__grid">

            {{-- Left: copy --}}
            <div class="seoly-hero__left">
                <span class="seoly-badge seoly-badge--gold reveal">
                    <i class="fa-solid fa-trophy"></i>
                    Best Social Media Scheduling Platform
                </span>
                <h1 class="reveal">
                    {!! __($bannerContent->data_values->heading ?? 'Grow Your Brand Visibility with AI-Driven Social Scheduling') !!}
                </h1>
                <p class="reveal reveal--delay-1">
                    {{ __($bannerContent->data_values->subheading ?? 'Plan, schedule, and publish to Instagram, TikTok, LinkedIn, Facebook and more from one powerful dashboard. Done-for-you consistency, every single day.') }}
                </p>
                <div class="seoly-hero__ctas reveal reveal--delay-2">
                    <a href="{{ url($bannerContent->data_values->primary_button_url ?? '/user/register') }}" class="seoly-btn seoly-btn--primary">
                        {{ __($bannerContent->data_values->primary_button_text ?? 'Get Started Free') }}
                    </a>
                    <a href="{{ url($bannerContent->data_values->secondary_button_url ?? '/pricing') }}" class="seoly-btn seoly-btn--ghost">
                        {{ __($bannerContent->data_values->secondary_button_text ?? 'View Pricing') }} &rarr;
                    </a>
                </div>
                <div class="seoly-hero__stats reveal reveal--delay-3">
                    <div class="seoly-hero__stat">
                        <strong>500+</strong>
                        <span>Businesses</span>
                    </div>
                    <div class="seoly-hero__stat-sep" aria-hidden="true"></div>
                    <div class="seoly-hero__stat">
                        <strong>8</strong>
                        <span>Platforms</span>
                    </div>
                    <div class="seoly-hero__stat-sep" aria-hidden="true"></div>
                    <div class="seoly-hero__stat">
                        <strong>10M+</strong>
                        <span>Posts Scheduled</span>
                    </div>
                </div>
            </div>

            {{-- Right: person photo in circle + floating card --}}
            <div class="seoly-hero__right reveal reveal--delay-1">
                <div class="seoly-hero__circle-wrap">
                    <div class="seoly-hero__circle">
                        <img src="{{ asset('assets/images/frontend/hero/slide-4-social.jpg') }}"
                             alt="Social media management" style="object-position: center 30%;">
                    </div>
                    {{-- Floating stat card --}}
                    <div class="seoly-hero__float-card seoly-hero__float-card--top">
                        <div class="seoly-hero__float-card__icon">
                            <i class="fa-solid fa-arrow-trend-up"></i>
                        </div>
                        <div>
                            <strong>+2,400</strong>
                            <span>Posts this month</span>
                        </div>
                    </div>
                    {{-- Floating platform card --}}
                    <div class="seoly-hero__float-card seoly-hero__float-card--bottom">
                        <div class="seoly-hero__float-card__platforms">
                            <i class="fa-brands fa-instagram" style="color:#E1306C"></i>
                            <i class="fa-brands fa-tiktok" style="color:#000"></i>
                            <i class="fa-brands fa-linkedin" style="color:#0077B5"></i>
                            <i class="fa-brands fa-facebook" style="color:#1877F2"></i>
                        </div>
                        <span>All platforms in sync</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ══════════════════════════════════════════════════
     LOGO MARQUEE — trusted-by strip
     ══════════════════════════════════════════════════ --}}
<div class="cl-logos" aria-label="Trusted by">
    <p class="cl-logos__label">Trusted by teams at</p>
    <div class="cl-logos__track" aria-hidden="true">
        <img src="{{ asset('assets/images/frontend/logos/beaufort-hotel.png') }}"           alt="Beaufort Hotel">
        <img src="{{ asset('assets/images/frontend/logos/charles-sturt-university.png') }}" alt="Charles Sturt University">
        <img src="{{ asset('assets/images/frontend/logos/compass.png') }}"                  alt="Compass">
        <img src="{{ asset('assets/images/frontend/logos/cosmopolitan.png') }}"             alt="Cosmopolitan">
        <img src="{{ asset('assets/images/frontend/logos/d-link.png') }}"                   alt="D-Link">
        <img src="{{ asset('assets/images/frontend/logos/daniel-pullen.png') }}"            alt="Daniel Pullen">
        <img src="{{ asset('assets/images/frontend/logos/dublin-bus.png') }}"               alt="Dublin Bus">
        <img src="{{ asset('assets/images/frontend/logos/elle.png') }}"                     alt="Elle">
        <img src="{{ asset('assets/images/frontend/logos/esquire.png') }}"                  alt="Esquire">
        <img src="{{ asset('assets/images/frontend/logos/harpers-bazaar.png') }}"           alt="Harper's Bazaar">
        <img src="{{ asset('assets/images/frontend/logos/hertz.png') }}"                    alt="Hertz">
        <img src="{{ asset('assets/images/frontend/logos/lehigh-university.png') }}"        alt="Lehigh University">
        <img src="{{ asset('assets/images/frontend/logos/martin.png') }}"                   alt="Martin">
        <img src="{{ asset('assets/images/frontend/logos/weld.png') }}"                     alt="Weld">
        {{-- Duplicate set for seamless loop --}}
        <img src="{{ asset('assets/images/frontend/logos/beaufort-hotel.png') }}"           alt="">
        <img src="{{ asset('assets/images/frontend/logos/charles-sturt-university.png') }}" alt="">
        <img src="{{ asset('assets/images/frontend/logos/compass.png') }}"                  alt="">
        <img src="{{ asset('assets/images/frontend/logos/cosmopolitan.png') }}"             alt="">
        <img src="{{ asset('assets/images/frontend/logos/d-link.png') }}"                   alt="">
        <img src="{{ asset('assets/images/frontend/logos/daniel-pullen.png') }}"            alt="">
        <img src="{{ asset('assets/images/frontend/logos/dublin-bus.png') }}"               alt="">
        <img src="{{ asset('assets/images/frontend/logos/elle.png') }}"                     alt="">
        <img src="{{ asset('assets/images/frontend/logos/esquire.png') }}"                  alt="">
        <img src="{{ asset('assets/images/frontend/logos/harpers-bazaar.png') }}"           alt="">
        <img src="{{ asset('assets/images/frontend/logos/hertz.png') }}"                    alt="">
        <img src="{{ asset('assets/images/frontend/logos/lehigh-university.png') }}"        alt="">
        <img src="{{ asset('assets/images/frontend/logos/martin.png') }}"                   alt="">
        <img src="{{ asset('assets/images/frontend/logos/weld.png') }}"                     alt="">
    </div>
</div>

{{-- ══════════════════════════════════════════════════
     INDUSTRIES — light-mode photo-card grid
     ══════════════════════════════════════════════════ --}}
<section class="seoly-industries" id="industries">
    <div class="container">

        {{-- Section header --}}
        <div class="seoly-industries__head reveal">
            <span class="seoly-badge seoly-badge--gold">Built for You</span>
            <h2>Every Industry.<br>One Platform.</h2>
            <p>PULSE is built for the businesses that show up every single day.</p>
        </div>

        {{-- 3×2 photo card grid --}}
        <div class="seoly-industries__grid">
            @foreach([
                ['img' => 'restaurants.webp',     'label' => 'Restaurants'],
                ['img' => 'real-estate.webp',      'label' => 'Real Estate'],
                ['img' => 'hotels.webp',           'label' => 'Hotels'],
                ['img' => 'contractors.webp',      'label' => 'Contractors'],
                ['img' => 'content-creators.webp', 'label' => 'Content Creators'],
                ['img' => 'small-business.webp',   'label' => 'Small Business'],
            ] as $i => $ind)
            <a href="{{ route('industries') }}"
               class="seoly-industries__card reveal {{ $i >= 3 ? 'reveal--delay-' . ($i - 2) : '' }}">
                <div class="seoly-industries__card__photo"
                     style="background-image:url('{{ asset('assets/presets/default/images/industries/' . $ind['img']) }}')">
                </div>
                <span class="seoly-industries__card__label">{{ $ind['label'] }}</span>
            </a>
            @endforeach
        </div>

        {{-- Icon-only bottom row --}}
        <div class="seoly-industries__icons reveal">
            @foreach([
                ['icon' => 'fa-scale-balanced', 'label' => 'Law Firms'],
                ['icon' => 'fa-dumbbell',        'label' => 'Fitness'],
                ['icon' => 'fa-stethoscope',     'label' => 'Medical'],
            ] as $ic)
            <a href="{{ route('industries') }}" class="seoly-industries__icon-card">
                <i class="fa-solid {{ $ic['icon'] }}"></i>
                <span>{{ $ic['label'] }}</span>
            </a>
            @endforeach
        </div>

        {{-- CTA --}}
        <div class="seoly-industries__cta reveal">
            <a href="{{ route('industries') }}" class="seoly-btn seoly-btn--ghost">
                View All Industries &rarr;
            </a>
        </div>

    </div>
</section>

{{-- ══════════════════════════════════════════════════
     ACTION PLAN — split: full-height image left, copy right
     ══════════════════════════════════════════════════ --}}
<section class="seoly-ap">

    {{-- Left: full-height edge-to-edge photo --}}
    <div class="seoly-ap__photo" aria-hidden="true">
        <img src="{{ asset('assets/presets/corporate-light/images/action-plan.png') }}?v=3" alt="Social Media Action Plan">
        <div class="seoly-ap__photo__scrim"></div>
    </div>

    {{-- Right: content --}}
    <div class="seoly-ap__body">
        <div class="seoly-ap__body-inner">

            <span class="seoly-ap__eyebrow">
                <i class="fa-solid fa-rocket"></i> Free Tool
            </span>

            <h2 class="seoly-ap__heading">Get Your Free<br>Social Media<br>Action Plan</h2>

            <p class="seoly-ap__sub">Answer a few quick questions and we'll generate a personalised roadmap — exactly what to post, where to post, and how often to turn followers into customers.</p>

            <div class="seoly-ap__deliverables">
                @foreach([
                    ['icon' => 'fa-calendar-days', 'title' => 'Posting Schedule',    'desc' => 'Exact days & times for max reach on each platform'],
                    ['icon' => 'fa-pen-nib',        'title' => 'Content Strategy',    'desc' => 'A framework for content that works in your industry'],
                    ['icon' => 'fa-chart-line',     'title' => 'Growth Opportunities','desc' => 'Specific gaps in your market you can move into now'],
                    ['icon' => 'fa-layer-group',    'title' => 'Platform Picks',      'desc' => 'Which platforms deserve your time — and which to skip'],
                ] as $d)
                <div class="seoly-ap__deliverable">
                    <span class="seoly-ap__deliverable-icon">
                        <i class="fa-solid {{ $d['icon'] }}"></i>
                    </span>
                    <div>
                        <strong>{{ $d['title'] }}</strong>
                        <p>{{ $d['desc'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="seoly-ap__ctas">
                <a href="{{ route('action-plan') }}" class="seoly-btn seoly-btn--gold">
                    Create My Action Plan &rarr;
                </a>
                <span class="seoly-ap__note">
                    <i class="fa-solid fa-clock"></i> Under 3 minutes &nbsp;·&nbsp;
                    <i class="fa-solid fa-file-pdf"></i> PDF to your inbox
                </span>
            </div>

        </div>
    </div>

</section>

{{-- ══════════════════════════════════════════════════
     SECTION 2: FEATURES INTRO + 3 CARDS
     ══════════════════════════════════════════════════ --}}
<section class="seoly-features" id="features">
    <div class="container">

        {{-- Intro: heading left, text right --}}
        <div class="seoly-features__intro reveal">
            <div class="seoly-features__intro-left">
                <span class="seoly-badge seoly-badge--outline">What We Do</span>
                <h2>Grow Your Audience &amp;<br>Increase Engagement</h2>
            </div>
            <div class="seoly-features__intro-right">
                <p>We take the complexity out of social media. PULSE handles the scheduling, the timing, and the cross-platform publishing so you can focus on creating content that matters to your audience and growing the business you've built.</p>
            </div>
        </div>

        {{-- 3 feature cards — photography layout --}}
        <div class="row gy-4 justify-content-center">
            @forelse($featElements as $item)
            <div class="col-md-4 col-sm-6 features__card__col reveal {{ $loop->index === 1 ? 'reveal--delay-1' : ($loop->index === 2 ? 'reveal--delay-2' : '') }}">
                <div class="key__feature__single features__card">
                    <div class="features__card__photo"
                         style="background-image: url('{{ asset('assets/images/frontend/feature-hero/' . ($featHeroImages[$loop->index] ?? 'card-ai.jpg')) }}')">
                    </div>
                    <h4>{{ __($item->data_values->title) }}</h4>
                    <p>{{ __($item->data_values->description) }}</p>
                    <a href="{{ route('features') }}" class="features__card__link">@lang('Learn More') &rarr;</a>
                </div>
            </div>
            @empty
            {{-- Static fallback with photography --}}
            @foreach([
                ['img' => 'card-scheduler.jpg',    'title' => 'Smart Scheduling',         'desc' => 'Queue weeks of content in minutes. PULSE publishes at peak engagement times across every platform — automatically, every day.'],
                ['img' => 'card-multiplatform.jpg', 'title' => 'Multi-Platform Composer',  'desc' => 'Write once, publish everywhere. Tailor captions, hashtags, and media per platform in one unified composer with live previews.'],
                ['img' => 'card-analytics.jpg',     'title' => 'Analytics & Insights',     'desc' => 'Track reach, engagement, and follower growth across all channels. See exactly what\'s working and double down on what drives results.'],
            ] as $i => $card)
            <div class="col-md-4 col-sm-6 features__card__col reveal {{ $i === 1 ? 'reveal--delay-1' : ($i === 2 ? 'reveal--delay-2' : '') }}">
                <div class="key__feature__single features__card">
                    <div class="features__card__photo"
                         style="background-image: url('{{ asset('assets/images/frontend/feature-hero/' . $card['img']) }}')">
                    </div>
                    <h4>{{ $card['title'] }}</h4>
                    <p>{{ $card['desc'] }}</p>
                    <a href="{{ route('features') }}" class="features__card__link">Learn More &rarr;</a>
                </div>
            </div>
            @endforeach
            @endforelse
        </div>

    </div>
</section>

{{-- ══════════════════════════════════════════════════
     SECTION 3: ABOUT — person photo left, copy right
     ══════════════════════════════════════════════════ --}}
<section class="seoly-about" id="about">
    <div class="container">
        <div class="seoly-about__grid">

            {{-- Left: person in circle --}}
            <div class="seoly-about__visual reveal">
                <div class="seoly-about__circle-wrap">
                    <div class="seoly-about__circle">
                        <img src="{{ asset('assets/images/frontend/hero/slide-3-lawyer.webp') }}"
                             alt="PULSE social media expert">
                    </div>
                    <div class="seoly-about__exp-badge">
                        <strong>5+</strong>
                        <span>Years of expertise</span>
                    </div>
                </div>
            </div>

            {{-- Right: copy --}}
            <div class="seoly-about__content reveal reveal--delay-1">
                <span class="seoly-badge seoly-badge--outline">About Us</span>
                <h2>Elevate Your Brand's Social Presence for Sustainable Growth</h2>
                <p>PULSE is the all-in-one social media scheduling platform built by VOXA House — a team of digital marketers, designers, and developers who have helped 500+ businesses grow their online presence. We built the tool we always wished existed.</p>
                <ul class="seoly-checklist">
                    <li><i class="fa-solid fa-circle-check"></i> Consistent cross-platform posting, every day</li>
                    <li><i class="fa-solid fa-circle-check"></i> AI-optimised scheduling for peak engagement windows</li>
                    <li><i class="fa-solid fa-circle-check"></i> Real-time analytics across all connected platforms</li>
                    <li><i class="fa-solid fa-circle-check"></i> Built-in media library and team collaboration tools</li>
                </ul>
                <div class="seoly-about__ctas">
                    <a href="{{ route('user.register') }}" class="seoly-btn seoly-btn--primary">Get Started</a>
                    <a href="{{ route('features') }}" class="seoly-btn seoly-btn--ghost">Learn More &rarr;</a>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ══════════════════════════════════════════════════
     SECTION 4: WHY CHOOSE US — 3 cols + partner logos
     ══════════════════════════════════════════════════ --}}
<section class="seoly-whyus">
    <div class="container">

        <div class="seoly-whyus__head reveal">
            <div>
                <span class="seoly-badge seoly-badge--outline">Why Choose Us</span>
                <h2>Boost Your Online Visibility</h2>
            </div>
            <a href="{{ route('features') }}" class="seoly-btn seoly-btn--ghost seoly-btn--sm">See All Features &rarr;</a>
        </div>

        <div class="seoly-whyus__cols">
            <div class="seoly-whyus__col reveal">
                <h4><i class="fa-solid fa-bolt"></i> What We Do</h4>
                <ul>
                    <li>Schedule posts across 8+ platforms</li>
                    <li>Publish at optimal engagement times</li>
                    <li>Centralise all social accounts in one dashboard</li>
                    <li>Manage a full content calendar visually</li>
                    <li>Provide real-time publishing status updates</li>
                </ul>
            </div>
            <div class="seoly-whyus__col reveal reveal--delay-1">
                <h4><i class="fa-solid fa-star"></i> Why Choose Us</h4>
                <ul>
                    <li>No technical knowledge required</li>
                    <li>Built by social media professionals</li>
                    <li>500+ businesses already trust PULSE</li>
                    <li>Transparent pricing, no hidden fees</li>
                    <li>Cancel any time — no lock-in</li>
                </ul>
            </div>
            <div class="seoly-whyus__col reveal reveal--delay-2">
                <h4><i class="fa-solid fa-trophy"></i> Benefits for You</h4>
                <ul>
                    <li>Save 10+ hours per week on social media</li>
                    <li>Grow followers with consistent posting</li>
                    <li>Never miss peak engagement windows</li>
                    <li>Build brand credibility that converts</li>
                    <li>See measurable growth from week one</li>
                </ul>
            </div>
        </div>

        {{-- Partner / platform logos --}}
        <div class="seoly-partners reveal">
            <div class="seoly-partners__item">
                <i class="fa-brands fa-meta"></i>
                <span>Meta Business Partners</span>
            </div>
            <div class="seoly-partners__item">
                <i class="fa-brands fa-instagram"></i>
                <span>Instagram Partner</span>
            </div>
            <div class="seoly-partners__item">
                <i class="fa-brands fa-tiktok"></i>
                <span>TikTok Marketing Partner</span>
            </div>
            <div class="seoly-partners__item">
                <i class="fa-brands fa-linkedin"></i>
                <span>LinkedIn Partner</span>
            </div>
        </div>

    </div>
</section>

{{-- ══════════════════════════════════════════════════
     VIDEO CLIPPING — Coming Soon teaser
     ══════════════════════════════════════════════════ --}}
<section class="seoly-vc-teaser">
    <div class="container">
        <div class="seoly-vc-teaser__inner">

            {{-- Left: icon device with orbiting platform bubbles --}}
            <div class="seoly-vc-teaser__visual reveal">
                <div class="seoly-vc-teaser__ring">
                    <div class="seoly-vc-teaser__ring__icon">
                        <i class="fa-solid fa-scissors" aria-hidden="true"></i>
                    </div>
                    <span class="seoly-vc-teaser__orb seoly-vc-teaser__orb--1" aria-hidden="true">
                        <i class="fa-brands fa-tiktok"></i>
                    </span>
                    <span class="seoly-vc-teaser__orb seoly-vc-teaser__orb--2" aria-hidden="true">
                        <i class="fa-brands fa-instagram"></i>
                    </span>
                    <span class="seoly-vc-teaser__orb seoly-vc-teaser__orb--3" aria-hidden="true">
                        <i class="fa-brands fa-youtube"></i>
                    </span>
                </div>
            </div>

            {{-- Right: copy --}}
            <div class="seoly-vc-teaser__content reveal reveal--delay-1">
                <span class="seoly-vc-teaser__badge">
                    <i class="fa-solid fa-bolt" aria-hidden="true"></i> Coming Soon
                </span>
                <h2 class="seoly-vc-teaser__heading">Video Clipping<br>for Social Media</h2>
                <p class="seoly-vc-teaser__sub">
                    Turn your long-form videos into scroll-stopping short clips — automatically.
                    PULSE will detect your best moments, cut them to platform spec, and schedule
                    them to TikTok, Reels, and YouTube Shorts without you lifting a finger.
                </p>
                <ul class="seoly-vc-teaser__platforms">
                    <li><i class="fa-brands fa-tiktok" aria-hidden="true"></i> TikTok</li>
                    <li><i class="fa-brands fa-instagram" aria-hidden="true"></i> Reels</li>
                    <li><i class="fa-brands fa-youtube" aria-hidden="true"></i> YouTube Shorts</li>
                </ul>
                <a href="{{ route('contact') }}" class="seoly-btn seoly-btn--gold seoly-vc-teaser__cta">
                    <i class="fa-solid fa-bell" aria-hidden="true"></i> Join the Waitlist
                </a>
            </div>

        </div>
    </div>
</section>

{{-- ══════════════════════════════════════════════════
     SECTION 5: TESTIMONIAL — full-width indigo stripe
     ══════════════════════════════════════════════════ --}}
<section class="seoly-testimonial">
    <div class="container">
        <div class="seoly-testimonial__inner">
            <div class="seoly-testimonial__quote-col">
                <i class="fa-solid fa-quote-left seoly-testimonial__icon" aria-hidden="true"></i>
                <blockquote class="seoly-testimonial__quote">
                    "Exceptional Results! Our social accounts have grown significantly since we started using PULSE. The scheduling tools are unparalleled, and our engagement has never been higher. Highly recommended for any business serious about social media."
                </blockquote>
                <div class="seoly-testimonial__author">
                    <div class="seoly-testimonial__avatar">SC</div>
                    <div>
                        <strong>Sofia C.</strong>
                        <span>Restaurant Owner &mdash; Hospitality Industry</span>
                    </div>
                </div>
                <div class="seoly-testimonial__dots" aria-hidden="true">
                    <span class="active"></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
            <div class="seoly-testimonial__rating-col">
                <p class="seoly-testimonial__rating-label">Excellent</p>
                <div class="seoly-testimonial__stars" aria-label="4.9 out of 5 stars">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star-half-stroke"></i>
                </div>
                <p class="seoly-testimonial__score">4.9 out of 5</p>
                <p class="seoly-testimonial__platform">
                    <i class="fa-solid fa-shield-check"></i> Trustpilot
                </p>
            </div>
        </div>
    </div>
</section>

{{-- ══════════════════════════════════════════════════
     SECTION 7: PRICING — 3 indigo plan cards
     ══════════════════════════════════════════════════ --}}
<section class="seoly-pricing" id="pricing">
    <div class="container">
        <div class="seoly-pricing__head reveal">
            <span class="seoly-badge seoly-badge--outline">Pricing</span>
            <h2>Plans for Every Business</h2>
            <p>Start free. Upgrade as you grow. No hidden fees, no long-term contracts.</p>
        </div>

        <div class="seoly-pricing__cards">
        @forelse($plans->take(3) as $index => $plan)
            <div class="seoly-pricing-card {{ $index === 1 ? 'seoly-pricing-card--featured' : '' }} reveal {{ $index === 2 ? 'reveal--delay-2' : '' }}">
                @if($index === 1)
                <div class="seoly-pricing-card__popular">Most Popular</div>
                @endif

                {{-- High-impact photo header --}}
                <div class="seoly-pricing-card__photo"
                     style="background-image: url('{{ asset('assets/images/frontend/feature-hero/' . ($planHeroImages[$index] ?? 'card-ai.jpg')) }}')">
                </div>

                {{-- Card body — all plan info --}}
                <div class="seoly-pricing-card__body">
                    <h3 class="seoly-pricing-card__name">{{ __($plan->name) }}</h3>
                    @if($plan->description)
                    <p class="seoly-pricing-card__desc">{{ __($plan->description) }}</p>
                    @endif

                    <div class="seoly-pricing-card__price">
                        @if($plan->price == 0)
                            <span class="seoly-pricing-card__amount">Free</span>
                        @else
                            <span class="seoly-pricing-card__currency">$</span>
                            <span class="seoly-pricing-card__amount">{{ number_format($plan->price, 2) }}</span>
                            <span class="seoly-pricing-card__period">/{{ $plan->type == 1 ? 'mo' : 'yr' }}</span>
                        @endif
                    </div>

                    @if($plan->features)
                    <ul class="seoly-pricing-card__features">
                        @foreach(explode("\n", $plan->features) as $feature)
                            @if(trim($feature))
                            <li><i class="fa-solid fa-check"></i> {{ trim($feature) }}</li>
                            @endif
                        @endforeach
                    </ul>
                    @endif

                    <a href="{{ route('user.register') }}" class="seoly-pricing-card__cta">
                        {{ $plan->price == 0 ? 'Start Free' : 'Get Started' }}
                    </a>
                </div>
            </div>
        @empty
            {{-- Static fallback --}}
            @foreach([
                ['img'=>'card-categories.jpg',   'name'=>'Free Plan',  'price'=>null,   'desc'=>'Perfect for getting started.',         'cta'=>'Start Free',  'featured'=>false, 'feats'=>['10 Scheduled Posts/mo','3 Social Profiles','Basic Analytics','Email Support']],
                ['img'=>'card-multiplatform.jpg', 'name'=>'Business',   'price'=>'119.99','desc'=>'For growing teams and brands.',       'cta'=>'Get Started', 'featured'=>true,  'feats'=>['Unlimited Scheduled Posts','10 Social Profiles','Advanced Analytics','Priority Support','AI Captions']],
                ['img'=>'card-analytics.jpg',     'name'=>'Pro',        'price'=>'199.99','desc'=>'For agencies managing multiple accounts.','cta'=>'Get Started','featured'=>false,'feats'=>['Unlimited Posts','30 Social Profiles','White-label Reports','Dedicated Manager','API Access']],
            ] as $i => $fp)
            <div class="seoly-pricing-card {{ $fp['featured'] ? 'seoly-pricing-card--featured' : '' }} reveal {{ $i === 2 ? 'reveal--delay-2' : '' }}">
                @if($fp['featured'])
                <div class="seoly-pricing-card__popular">Most Popular</div>
                @endif
                <div class="seoly-pricing-card__photo"
                     style="background-image: url('{{ asset('assets/images/frontend/feature-hero/' . $fp['img']) }}')">
                </div>
                <div class="seoly-pricing-card__body">
                    <h3 class="seoly-pricing-card__name">{{ $fp['name'] }}</h3>
                    <p class="seoly-pricing-card__desc">{{ $fp['desc'] }}</p>
                    <div class="seoly-pricing-card__price">
                        @if(!$fp['price'])
                            <span class="seoly-pricing-card__amount">Free</span>
                        @else
                            <span class="seoly-pricing-card__currency">$</span>
                            <span class="seoly-pricing-card__amount">{{ $fp['price'] }}</span>
                            <span class="seoly-pricing-card__period">/mo</span>
                        @endif
                    </div>
                    <ul class="seoly-pricing-card__features">
                        @foreach($fp['feats'] as $f)
                        <li><i class="fa-solid fa-check"></i> {{ $f }}</li>
                        @endforeach
                    </ul>
                    <a href="{{ route('user.register') }}" class="seoly-pricing-card__cta">{{ $fp['cta'] }}</a>
                </div>
            </div>
            @endforeach
        @endforelse
        </div>

        <div class="seoly-pricing__link reveal">
            <a href="{{ route('pricing') }}">See full plan details &rarr;</a>
        </div>
    </div>
</section>

{{-- ══════════════════════════════════════════════════
     SECTION 7: FAQ — two-column accordion
     ══════════════════════════════════════════════════ --}}
<section class="seoly-faq" id="faq">
    <div class="container">
        <div class="seoly-faq__head reveal">
            <div>
                <p class="seoly-faq__pre">Do you have</p>
                <h2>Any questions?</h2>
            </div>
            <a href="{{ route('faq') }}" class="seoly-btn seoly-btn--ghost seoly-btn--sm">More details &rarr;</a>
        </div>

        <div class="seoly-faq__grid">
            @forelse($faqs as $i => $faq)
            <div class="seoly-faq__item reveal {{ $i % 2 == 1 ? 'reveal--delay-1' : '' }}">
                <button class="seoly-faq__q" aria-expanded="false">
                    {{ __($faq->data_values->question ?? 'Question') }}
                    <i class="fa-solid fa-chevron-down seoly-faq__icon" aria-hidden="true"></i>
                </button>
                <div class="seoly-faq__a" hidden>
                    <p>{{ __($faq->data_values->answer ?? 'Answer') }}</p>
                </div>
            </div>
            @empty
            @php
            $staticFaqs = [
                ['q' => 'What is PULSE and why is it important?',   'a' => 'PULSE is a multi-platform social media scheduler that publishes your content to Instagram, TikTok, LinkedIn, Facebook, and more — automatically. Consistent posting is the single biggest driver of social media growth.'],
                ['q' => 'How long does it take to see results?',     'a' => 'Most users see measurable follower and engagement growth within 30 days of consistent posting. PULSE makes it easy to maintain a publishing cadence your audience can rely on.'],
                ['q' => 'Can you guarantee results?',                'a' => 'We guarantee consistent, automated publishing across all your connected platforms. Growth results depend on your content quality and audience, but staying consistent is the foundation — and PULSE handles that for you.'],
                ['q' => 'What will your service cost my business?',  'a' => 'PULSE starts completely free. Paid plans start from $119.99/month and scale with your needs. There are no setup fees and you can cancel any time.'],
                ['q' => 'Do you optimise timing for each platform?', 'a' => 'Yes. PULSE lets you schedule posts at any time you choose, and our platform data helps you identify peak engagement windows for each social network.'],
                ['q' => 'How do you report on results?',             'a' => 'Your PULSE dashboard shows reach, engagement, follower growth, and publishing history across all connected accounts — updated in real time.'],
                ['q' => 'What kind of support do you provide?',      'a' => 'All plans include email support. Business and Ultimate plans include priority support with faster response times and dedicated account assistance.'],
                ['q' => 'What if I need to cancel my plan?',         'a' => 'You can cancel any time from your account dashboard — no questions asked, no penalties. Your plan stays active until the end of your billing period.'],
            ];
            @endphp
            @foreach($staticFaqs as $i => $faq)
            <div class="seoly-faq__item reveal {{ $i % 2 == 1 ? 'reveal--delay-1' : '' }}">
                <button class="seoly-faq__q" aria-expanded="{{ $i === 0 ? 'true' : 'false' }}">
                    {{ $faq['q'] }}
                    <i class="fa-solid fa-chevron-down seoly-faq__icon" aria-hidden="true"></i>
                </button>
                <div class="seoly-faq__a" {{ $i === 0 ? '' : 'hidden' }}>
                    <p>{{ $faq['a'] }}</p>
                </div>
            </div>
            @endforeach
            @endforelse
        </div>
    </div>
</section>

{{-- ══════════════════════════════════════════════════
     SECTION 8: CONTACT — info cards + form
     ══════════════════════════════════════════════════ --}}
<section class="seoly-contact" id="contact">
    <div class="container">
        <div class="seoly-contact__head reveal">
            <span class="seoly-badge seoly-badge--outline">Get In Touch</span>
            <h2>Get In Touch With Us Today</h2>
            <p>Have a question or want to get started? We're happy to help from {{ $contact->data_values->office_hour ?? '9am – 6pm Mon–Fri' }}.</p>
        </div>

        <div class="seoly-contact__grid">

            {{-- Info cards --}}
            <div class="seoly-contact__info">
                @if($contact->data_values->address ?? false)
                <div class="seoly-contact__info-card">
                    <div class="seoly-contact__info-icon">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>
                    <div>
                        <strong>Office Address</strong>
                        <span>{{ __($contact->data_values->address) }}</span>
                    </div>
                </div>
                @endif
                @if($contact->data_values->email_address ?? false)
                <div class="seoly-contact__info-card">
                    <div class="seoly-contact__info-icon">
                        <i class="fa-solid fa-envelope"></i>
                    </div>
                    <div>
                        <strong>Email Address</strong>
                        <span>{{ __($contact->data_values->email_address) }}</span>
                    </div>
                </div>
                @endif
                @if($contact->data_values->phone ?? false)
                <div class="seoly-contact__info-card">
                    <div class="seoly-contact__info-icon">
                        <i class="fa-solid fa-phone"></i>
                    </div>
                    <div>
                        <strong>Phone Number</strong>
                        <span>{{ __($contact->data_values->phone) }}</span>
                    </div>
                </div>
                @endif
                {{-- Fallback info if CMS empty --}}
                @if(!($contact->data_values->address ?? false) && !($contact->data_values->email_address ?? false))
                <div class="seoly-contact__info-card">
                    <div class="seoly-contact__info-icon"><i class="fa-solid fa-envelope"></i></div>
                    <div>
                        <strong>Email Address</strong>
                        <span>hello@voxahouse.com</span>
                    </div>
                </div>
                <div class="seoly-contact__info-card">
                    <div class="seoly-contact__info-icon"><i class="fa-solid fa-clock"></i></div>
                    <div>
                        <strong>Office Hours</strong>
                        <span>Monday – Friday, 9am – 6pm</span>
                    </div>
                </div>
                @endif
            </div>

            {{-- Contact form --}}
            <div class="seoly-contact__form-wrap">
                <form action="{{ route('contact') }}" method="POST" class="seoly-contact__form">
                    @csrf
                    <div class="seoly-contact__form-row">
                        <div class="seoly-contact__form-group">
                            <label for="contact_name">First Name</label>
                            <input type="text" id="contact_name" name="name" placeholder="Your first name" required>
                        </div>
                        <div class="seoly-contact__form-group">
                            <label for="contact_email">Email Address</label>
                            <input type="email" id="contact_email" name="email" placeholder="your@email.com" required>
                        </div>
                    </div>
                    <div class="seoly-contact__form-group">
                        <label for="contact_subject">Subject</label>
                        <input type="text" id="contact_subject" name="subject" placeholder="How can we help?" required>
                    </div>
                    <div class="seoly-contact__form-group">
                        <label for="contact_message">Message</label>
                        <textarea id="contact_message" name="message" rows="5" placeholder="Tell us about your business and what you need..." required></textarea>
                    </div>
                    <button type="submit" class="seoly-btn seoly-btn--primary seoly-btn--full">Send Message</button>
                </form>
            </div>

        </div>
    </div>
</section>

@endsection

@push('script')
<script>
// ── FAQ accordion ──────────────────────────────────────────────
document.querySelectorAll('.seoly-faq__q').forEach(function(btn) {
    btn.addEventListener('click', function() {
        var item = btn.closest('.seoly-faq__item');
        var ans  = item.querySelector('.seoly-faq__a');
        var open = btn.getAttribute('aria-expanded') === 'true';

        // Close all
        document.querySelectorAll('.seoly-faq__q').forEach(function(b) {
            b.setAttribute('aria-expanded', 'false');
            var a = b.closest('.seoly-faq__item').querySelector('.seoly-faq__a');
            if (a) a.hidden = true;
        });

        // Toggle current
        if (!open) {
            btn.setAttribute('aria-expanded', 'true');
            if (ans) ans.hidden = false;
        }
    });
});

// Open first item by default
var firstBtn = document.querySelector('.seoly-faq__q');
if (firstBtn && firstBtn.getAttribute('aria-expanded') !== 'true') {
    firstBtn.click();
}

// Reveal on scroll is handled globally by main.js IntersectionObserver (.reveal → .is-visible)
</script>
@endpush
