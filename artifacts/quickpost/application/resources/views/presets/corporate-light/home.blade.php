@extends('Template::layouts.frontend')
@section('content')
@php
    $bannerContent = getContent('banner.content', true);
@endphp

<!--==========================  Hero Section  ==========================-->
<section class="cl-hero">
    <div class="cl-hero__blob cl-hero__blob--1" aria-hidden="true"></div>
    <div class="cl-hero__blob cl-hero__blob--2" aria-hidden="true"></div>
    <div class="container">
        <div class="cl-hero__grid">
            {{-- Left: copy --}}
            <div class="cl-hero__copy">
                <span class="cl-hero__eyebrow reveal">{{ __($bannerContent->data_values->title ?? 'Social Media Scheduling') }}</span>
                <h1 class="reveal">{!! __($bannerContent->data_values->heading ?? 'Schedule Smarter.<br>Grow Every Platform.') !!}</h1>
                <p class="reveal reveal--delay-1">{{ __($bannerContent->data_values->subheading ?? 'Plan, schedule, and publish to every social network from one powerful dashboard. Done-for-you consistency, every day.') }}</p>
                <div class="cl-hero__ctas reveal reveal--delay-2">
                    <a href="{{ url($bannerContent->data_values->primary_button_url ?? '/user/register') }}" class="cl-btn cl-btn--primary">
                        {{ __($bannerContent->data_values->primary_button_text ?? 'Start Free Trial') }}
                    </a>
                    <a href="{{ url($bannerContent->data_values->secondary_button_url ?? '/pricing') }}" class="cl-btn cl-btn--ghost">
                        {{ __($bannerContent->data_values->secondary_button_text ?? 'View Pricing') }} &rarr;
                    </a>
                </div>
                <div class="cl-hero__trust reveal reveal--delay-3">
                    <span><i class="fa-solid fa-circle-check"></i> 14-day free trial</span>
                    <span><i class="fa-solid fa-circle-check"></i> No credit card required</span>
                    <span><i class="fa-solid fa-circle-check"></i> Cancel any time</span>
                </div>
            </div>
            {{-- Right: dashboard mockup illustration --}}
            <div class="cl-hero__visual reveal reveal--delay-1" aria-hidden="true">
                <div class="cl-mockup">
                    <div class="cl-mockup__topbar">
                        <span class="cl-mockup__dot cl-mockup__dot--r"></span>
                        <span class="cl-mockup__dot cl-mockup__dot--y"></span>
                        <span class="cl-mockup__dot cl-mockup__dot--g"></span>
                        <span class="cl-mockup__url">app.pulse.io/dashboard</span>
                    </div>
                    <div class="cl-mockup__body">
                        <div class="cl-mockup__sidebar">
                            <span class="cl-mockup__nav-item cl-mockup__nav-item--active"></span>
                            <span class="cl-mockup__nav-item"></span>
                            <span class="cl-mockup__nav-item"></span>
                            <span class="cl-mockup__nav-item"></span>
                            <span class="cl-mockup__nav-item"></span>
                        </div>
                        <div class="cl-mockup__main">
                            <div class="cl-mockup__stat-row">
                                <div class="cl-mockup__stat">
                                    <span class="cl-mockup__stat-num">2.4k</span>
                                    <span class="cl-mockup__stat-lbl">Posts Sent</span>
                                </div>
                                <div class="cl-mockup__stat">
                                    <span class="cl-mockup__stat-num cl-mockup__stat-num--up">↑ 18%</span>
                                    <span class="cl-mockup__stat-lbl">Engagement</span>
                                </div>
                                <div class="cl-mockup__stat">
                                    <span class="cl-mockup__stat-num">8</span>
                                    <span class="cl-mockup__stat-lbl">Platforms</span>
                                </div>
                            </div>
                            <div class="cl-mockup__chart">
                                <span class="cl-mockup__bar" style="height:45%"></span>
                                <span class="cl-mockup__bar" style="height:65%"></span>
                                <span class="cl-mockup__bar" style="height:50%"></span>
                                <span class="cl-mockup__bar" style="height:80%"></span>
                                <span class="cl-mockup__bar" style="height:60%"></span>
                                <span class="cl-mockup__bar cl-mockup__bar--accent" style="height:90%"></span>
                                <span class="cl-mockup__bar" style="height:70%"></span>
                            </div>
                            <div class="cl-mockup__queue">
                                <div class="cl-mockup__queue-item">
                                    <span class="cl-mockup__platform cl-mockup__platform--ig"></span>
                                    <span class="cl-mockup__queue-line cl-mockup__queue-line--w70"></span>
                                    <span class="cl-mockup__badge cl-mockup__badge--scheduled">Scheduled</span>
                                </div>
                                <div class="cl-mockup__queue-item">
                                    <span class="cl-mockup__platform cl-mockup__platform--li"></span>
                                    <span class="cl-mockup__queue-line cl-mockup__queue-line--w55"></span>
                                    <span class="cl-mockup__badge cl-mockup__badge--published">Published</span>
                                </div>
                                <div class="cl-mockup__queue-item">
                                    <span class="cl-mockup__platform cl-mockup__platform--tw"></span>
                                    <span class="cl-mockup__queue-line cl-mockup__queue-line--w65"></span>
                                    <span class="cl-mockup__badge cl-mockup__badge--scheduled">Scheduled</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--==========================  Hero Section End  ==========================-->

<!--==========================  Capability Ticker  ==========================-->
<div class="cl-ticker" aria-hidden="true">
    <div class="cl-ticker__track">
        <span class="cl-ticker__item"><i class="fa-brands fa-instagram"></i> Instagram</span>
        <span class="cl-ticker__sep">·</span>
        <span class="cl-ticker__item"><i class="fa-brands fa-x-twitter"></i> X / Twitter</span>
        <span class="cl-ticker__sep">·</span>
        <span class="cl-ticker__item"><i class="fa-brands fa-linkedin"></i> LinkedIn</span>
        <span class="cl-ticker__sep">·</span>
        <span class="cl-ticker__item"><i class="fa-brands fa-facebook"></i> Facebook</span>
        <span class="cl-ticker__sep">·</span>
        <span class="cl-ticker__item"><i class="fa-brands fa-tiktok"></i> TikTok</span>
        <span class="cl-ticker__sep">·</span>
        <span class="cl-ticker__item"><i class="fa-brands fa-youtube"></i> YouTube</span>
        <span class="cl-ticker__sep">·</span>
        <span class="cl-ticker__item"><i class="fa-solid fa-calendar-check"></i> Auto-scheduling</span>
        <span class="cl-ticker__sep">·</span>
        <span class="cl-ticker__item"><i class="fa-solid fa-chart-line"></i> Analytics</span>
        <span class="cl-ticker__sep">·</span>
        <span class="cl-ticker__item"><i class="fa-solid fa-users"></i> Team Collaboration</span>
        <span class="cl-ticker__sep">·</span>
        <span class="cl-ticker__item"><i class="fa-solid fa-file-image"></i> Media Library</span>
        <span class="cl-ticker__sep">·</span>
        {{-- Duplicate for seamless loop --}}
        <span class="cl-ticker__item"><i class="fa-brands fa-instagram"></i> Instagram</span>
        <span class="cl-ticker__sep">·</span>
        <span class="cl-ticker__item"><i class="fa-brands fa-x-twitter"></i> X / Twitter</span>
        <span class="cl-ticker__sep">·</span>
        <span class="cl-ticker__item"><i class="fa-brands fa-linkedin"></i> LinkedIn</span>
        <span class="cl-ticker__sep">·</span>
        <span class="cl-ticker__item"><i class="fa-brands fa-facebook"></i> Facebook</span>
        <span class="cl-ticker__sep">·</span>
        <span class="cl-ticker__item"><i class="fa-brands fa-tiktok"></i> TikTok</span>
        <span class="cl-ticker__sep">·</span>
        <span class="cl-ticker__item"><i class="fa-brands fa-youtube"></i> YouTube</span>
        <span class="cl-ticker__sep">·</span>
        <span class="cl-ticker__item"><i class="fa-solid fa-calendar-check"></i> Auto-scheduling</span>
        <span class="cl-ticker__sep">·</span>
        <span class="cl-ticker__item"><i class="fa-solid fa-chart-line"></i> Analytics</span>
        <span class="cl-ticker__sep">·</span>
        <span class="cl-ticker__item"><i class="fa-solid fa-users"></i> Team Collaboration</span>
        <span class="cl-ticker__sep">·</span>
        <span class="cl-ticker__item"><i class="fa-solid fa-file-image"></i> Media Library</span>
        <span class="cl-ticker__sep">·</span>
    </div>
</div>
<!--==========================  Capability Ticker End  ==========================-->

<!--==========================  Logo Marquee  ==========================-->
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
<!--==========================  Logo Marquee End  ==========================-->

<!--==========================  Action Plan Promo  ==========================-->
<section class="home__action-plan-promo">
    <div class="container">
        <div class="home__action-plan-promo__inner">
            <div class="home__action-plan-promo__text reveal">
                <span class="home__eyebrow">Free Strategy Tool</span>
                <h2 class="home__action-plan-promo__title">Get Your Free Social Media Action Plan</h2>
                <p class="home__action-plan-promo__sub">Answer five quick voice-guided questions and receive a customised roadmap for growing your business online — delivered as a professional PDF.</p>
                <ul class="home__action-plan-promo__checks">
                    <li>Personalised for your business</li>
                    <li>Voice guided in under 3 minutes</li>
                    <li>Delivered instantly as a professional PDF</li>
                    <li>Includes a 90-day content strategy</li>
                </ul>
            </div>
            <div class="home__action-plan-promo__cta reveal reveal--delay-2">
                <a href="{{ route('action-plan') }}" class="btn--industries-primary btn--industries-lg">
                    Create My Free Action Plan
                </a>
                <span class="home__action-plan-promo__note">Average completion time: Under 3 minutes.</span>
            </div>
        </div>
    </div>
</section>
<!--==========================  Action Plan Promo End  ==========================-->

<!--==========================  Trust Bar  ==========================-->
<section class="home__trust">
    <div class="container">
        <ul class="home__trust__list">
            <li class="reveal">
                <span class="home__trust__num">500+</span>
                <span class="home__trust__label">Businesses Served</span>
            </li>
            <li class="reveal reveal--delay-1">
                <span class="home__trust__num">30+</span>
                <span class="home__trust__label">Industries Covered</span>
            </li>
            <li class="reveal reveal--delay-2">
                <span class="home__trust__num">10M+</span>
                <span class="home__trust__label">Posts Scheduled</span>
            </li>
            <li class="reveal reveal--delay-3">
                <span class="home__trust__num">8</span>
                <span class="home__trust__label">Platforms Supported</span>
            </li>
        </ul>
    </div>
</section>
<!--==========================  Trust Bar End  ==========================-->

<!--==========================  How It Works  ==========================-->
<section class="home__steps" id="how-it-works">
    <div class="container">
        <div class="home__steps__head reveal">
            <span class="home__eyebrow">Simple Process</span>
            <h2 class="home__steps__title">Up and Running in Four Steps</h2>
            <p class="home__steps__sub">No technical setup. No agency fees. No guesswork — just a consistent social presence from day one.</p>
        </div>
        <div class="home__steps__grid">
            <div class="home__steps__item reveal">
                <span class="home__steps__num">01</span>
                <div class="home__steps__icon">
                    <i class="fa-solid fa-plug-circle-check"></i>
                </div>
                <h3 class="home__steps__name">Connect Your Accounts</h3>
                <p class="home__steps__desc">Link Instagram, TikTok, Facebook, X, LinkedIn and more in minutes. One-time setup — every channel in a single dashboard.</p>
            </div>
            <div class="home__steps__arrow" aria-hidden="true">&#8594;</div>
            <div class="home__steps__item reveal reveal--delay-1">
                <span class="home__steps__num">02</span>
                <div class="home__steps__icon">
                    <i class="fa-solid fa-pen-nib"></i>
                </div>
                <h3 class="home__steps__name">Compose Your Content</h3>
                <p class="home__steps__desc">Write once in the PULSE composer and tailor captions per platform. Upload images, add hashtags, and preview every post before it goes live.</p>
            </div>
            <div class="home__steps__arrow" aria-hidden="true">&#8594;</div>
            <div class="home__steps__item reveal reveal--delay-2">
                <span class="home__steps__num">03</span>
                <div class="home__steps__icon">
                    <i class="fa-solid fa-calendar-check"></i>
                </div>
                <h3 class="home__steps__name">Schedule &amp; Queue</h3>
                <p class="home__steps__desc">Pick the date and time — or let PULSE suggest peak engagement windows. Queue weeks of content in an afternoon and never scramble again.</p>
            </div>
            <div class="home__steps__arrow" aria-hidden="true">&#8594;</div>
            <div class="home__steps__item reveal reveal--delay-3">
                <span class="home__steps__num">04</span>
                <div class="home__steps__icon">
                    <i class="fa-solid fa-arrow-trend-up"></i>
                </div>
                <h3 class="home__steps__name">Auto-Publish &amp; Grow</h3>
                <p class="home__steps__desc">PULSE fires every post at the right moment across every platform — automatically. Your brand stays visible while you focus on running your business.</p>
            </div>
        </div>
    </div>
</section>
<!--==========================  How It Works End  ==========================-->

<!--==========================  Feature Cards  ==========================-->
@includeIf('Template::sections.feature')
<!--==========================  Feature Cards End  ==========================-->

<!--==========================  Industries Showcase  ==========================-->
<section class="home__industries">
    <div class="container">
        <div class="home__industries__head reveal">
            <span class="home__eyebrow">Built For You</span>
            <h2 class="home__industries__title">Every Industry. One Platform.</h2>
            <p class="home__industries__sub">PULSE is built for the businesses that show up every single day.</p>
        </div>
        <div class="home__industries__grid">
            <a href="{{ route('industries') }}" class="home__industries__card home__industries__card--img reveal"
               style="--ind-bg: url('{{ asset('assets/presets/default/images/industries/restaurants.webp') }}')">
                <span class="home__industries__card__label">Restaurants</span>
            </a>
            <a href="{{ route('industries') }}" class="home__industries__card home__industries__card--img reveal reveal--delay-1"
               style="--ind-bg: url('{{ asset('assets/presets/default/images/industries/real-estate.webp') }}')">
                <span class="home__industries__card__label">Real Estate</span>
            </a>
            <a href="{{ route('industries') }}" class="home__industries__card home__industries__card--img reveal reveal--delay-2"
               style="--ind-bg: url('{{ asset('assets/presets/default/images/industries/hotels.webp') }}')">
                <span class="home__industries__card__label">Hotels</span>
            </a>
            <a href="{{ route('industries') }}" class="home__industries__card home__industries__card--img reveal reveal--delay-3"
               style="--ind-bg: url('{{ asset('assets/presets/default/images/industries/contractors.webp') }}')">
                <span class="home__industries__card__label">Contractors</span>
            </a>
            <a href="{{ route('industries') }}" class="home__industries__card home__industries__card--img reveal reveal--delay-4"
               style="--ind-bg: url('{{ asset('assets/presets/default/images/industries/content-creators.webp') }}')">
                <span class="home__industries__card__label">Content Creators</span>
            </a>
            <a href="{{ route('industries') }}" class="home__industries__card home__industries__card--img reveal reveal--delay-5"
               style="--ind-bg: url('{{ asset('assets/presets/default/images/industries/small-business.webp') }}')">
                <span class="home__industries__card__label">Small Business</span>
            </a>
            <a href="{{ route('industries') }}" class="home__industries__card reveal">
                <span class="home__industries__card__icon"><i class="fa-solid fa-scale-balanced"></i></span>
                <span class="home__industries__card__label">Law Firms</span>
            </a>
            <a href="{{ route('industries') }}" class="home__industries__card reveal reveal--delay-1">
                <span class="home__industries__card__icon"><i class="fa-solid fa-dumbbell"></i></span>
                <span class="home__industries__card__label">Fitness</span>
            </a>
            <a href="{{ route('industries') }}" class="home__industries__card reveal reveal--delay-2">
                <span class="home__industries__card__icon"><i class="fa-solid fa-heart-pulse"></i></span>
                <span class="home__industries__card__label">Medical</span>
            </a>
        </div>
        <div class="home__industries__cta reveal">
            <a href="{{ route('industries') }}" class="btn--industries-ghost">View All Industries &rarr;</a>
        </div>
    </div>
</section>
<!--==========================  Industries Showcase End  ==========================-->

<!--==========================  Before / After  ==========================-->
<section class="home__beforeafter">
    <div class="container">
        <div class="home__beforeafter__head reveal">
            <span class="home__eyebrow">The Difference</span>
            <h2 class="home__beforeafter__title">Your Social Media — Before &amp; After PULSE</h2>
            <p class="home__beforeafter__strapline">Two realities. One decision.</p>
        </div>
        <div class="home__beforeafter__grid">
            <div class="home__beforeafter__col home__beforeafter__col--before reveal reveal--delay-1">
                <div class="home__beforeafter__col__header">
                    <span class="home__beforeafter__badge home__beforeafter__badge--before">
                        <i class="fa-solid fa-triangle-exclamation"></i>&ensp;Without PULSE
                    </span>
                </div>
                <ul class="home__beforeafter__list">
                    <li><span class="home__beforeafter__x">&#10005;</span> Logging into five different apps every single day</li>
                    <li><span class="home__beforeafter__x">&#10005;</span> Going quiet for weeks and losing your audience</li>
                    <li><span class="home__beforeafter__x">&#10005;</span> Inconsistent tone and branding across platforms</li>
                    <li><span class="home__beforeafter__x">&#10005;</span> No strategy — just winging it and hoping for the best</li>
                    <li><span class="home__beforeafter__x">&#10005;</span> Watching competitors grow while you fall behind</li>
                    <li><span class="home__beforeafter__x">&#10005;</span> Wasting 10+ hours a week on repetitive tasks</li>
                    <li><span class="home__beforeafter__x">&#10005;</span> Analytics scattered across dashboards you never check</li>
                </ul>
            </div>
            <div class="home__beforeafter__col home__beforeafter__col--after reveal reveal--delay-2">
                <div class="home__beforeafter__col__header">
                    <span class="home__beforeafter__badge home__beforeafter__badge--after">
                        <i class="fa-solid fa-bolt"></i>&ensp;With PULSE
                    </span>
                </div>
                <ul class="home__beforeafter__list">
                    <li><span class="home__beforeafter__check">&#10003;</span> Every platform managed from one clean dashboard</li>
                    <li><span class="home__beforeafter__check">&#10003;</span> Content scheduled weeks ahead — never go quiet again</li>
                    <li><span class="home__beforeafter__check">&#10003;</span> Consistent brand voice and visuals on every channel</li>
                    <li><span class="home__beforeafter__check">&#10003;</span> A professional posting strategy delivering real results</li>
                    <li><span class="home__beforeafter__check">&#10003;</span> Growing audience and engagement while you run your business</li>
                    <li><span class="home__beforeafter__check">&#10003;</span> Hours reclaimed each week — time back in your day</li>
                    <li><span class="home__beforeafter__check">&#10003;</span> Unified analytics across all platforms in one view</li>
                </ul>
            </div>
        </div>
        <figure class="home__beforeafter__testimonial reveal reveal--delay-3">
            <svg class="home__beforeafter__quote-mark" aria-hidden="true" width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14 20C14 14.477 18.477 10 24 10" stroke="currentColor" stroke-width="3" stroke-linecap="round"/><path d="M6 26C6 20.477 10.477 16 16 16" stroke="currentColor" stroke-width="3" stroke-linecap="round"/><path d="M6 26C6 31.523 10.477 36 16 36C19.866 36 23.247 33.975 25.124 30.938" stroke="currentColor" stroke-width="3" stroke-linecap="round"/><path d="M14 20C14 25.523 18.477 30 24 30C27.866 30 31.247 27.975 33.124 24.938" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
            <blockquote class="home__beforeafter__blockquote">
                I used to spend three hours every Monday planning content across Instagram, TikTok, and LinkedIn — copy-pasting between apps and second-guessing every caption. Six months with PULSE and I'm done by Sunday evening. My engagement is up 60% and I'm actually present with clients instead of glued to my phone.
            </blockquote>
            <figcaption class="home__beforeafter__figcaption">
                <div class="home__beforeafter__avatar" aria-hidden="true">MT</div>
                <div class="home__beforeafter__figcaption__text">
                    <span class="home__beforeafter__author">Marcus T.</span>
                    <span class="home__beforeafter__role">Personal Trainer &amp; Online Coach &mdash; PULSE member since 2023</span>
                </div>
            </figcaption>
        </figure>
        <div class="home__beforeafter__bottom-cta reveal reveal--delay-4">
            <a href="{{ url('/user/register') }}" class="btn--industries-primary">Start Your Free Trial</a>
            <span class="home__beforeafter__bottom-note">No credit card required &middot; Cancel any time</span>
        </div>
    </div>
</section>
<!--==========================  Before / After End  ==========================-->

<!--==========================  Final CTA  ==========================-->
<section class="home__finalcta">
    <div class="container">
        <h2 class="reveal">Ready to Build Your Social Media Presence?</h2>
        <p class="reveal reveal--delay-1">Join 500+ businesses already growing with PULSE. Get started in minutes.</p>
        <div class="cl-hero__ctas reveal reveal--delay-2">
            <a href="{{ url('/user/register') }}" class="cl-btn cl-btn--primary">Start Free Today</a>
            <a href="{{ route('pricing') }}" class="cl-btn cl-btn--ghost" style="color:#ffffff !important; border-color:rgba(255,255,255,0.3)">View Pricing &rarr;</a>
        </div>
    </div>
</section>
<!--==========================  Final CTA End  ==========================-->

{{-- Sticky floating CTA (appears after scrolling past hero) --}}
<div class="home__sticky-cta" id="home-sticky-cta">
    <span class="home__sticky-cta__text">Start scheduling in minutes</span>
    <a href="{{ url('/user/register') }}" class="home__sticky-cta__btn">Get Started Free</a>
</div>

@push('script')
<script>
(function () {
    'use strict';

    /* ── Reveal animations (IntersectionObserver) ── */
    var revEls = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window) {
        var revObs = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) {
                if (e.isIntersecting) {
                    e.target.classList.add('is-visible');
                    revObs.unobserve(e.target);
                }
            });
        }, { threshold: 0.12 });
        revEls.forEach(function (el) { revObs.observe(el); });
    } else {
        revEls.forEach(function (el) { el.classList.add('is-visible'); });
    }

    /* ── Sticky CTA after hero scrolled past ── */
    var hero      = document.querySelector('.cl-hero');
    var stickyBar = document.getElementById('home-sticky-cta');
    if (hero && stickyBar) {
        var stickyObs = new IntersectionObserver(function (entries) {
            stickyBar.classList.toggle('is-visible', !entries[0].isIntersecting);
        }, { threshold: 0 });
        stickyObs.observe(hero);
    }

    /* ── Mobile footer accordion ── */
    document.querySelectorAll('.footer__v2__acc-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var content = document.getElementById(btn.getAttribute('aria-controls'));
            var icon    = btn.querySelector('.footer__v2__acc-icon');
            var open    = btn.getAttribute('aria-expanded') === 'true';
            btn.setAttribute('aria-expanded', String(!open));
            if (content) content.classList.toggle('is-open');
            if (icon)    icon.style.transform = open ? '' : 'rotate(180deg)';
        });
    });

    /* ── Count-up on trust numbers ── */
    var nums = document.querySelectorAll('.home__trust__num');
    if ('IntersectionObserver' in window) {
        var numObs = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) {
                if (!e.isIntersecting) return;
                numObs.unobserve(e.target);
                var el  = e.target;
                var raw = el.textContent.trim();
                var suffix = raw.replace(/[0-9,]/g, '');
                var target = parseInt(raw.replace(/[^0-9]/g, ''), 10);
                if (isNaN(target)) return;
                var start = 0, duration = 1600;
                var startTime = null;
                function step(now) {
                    if (!startTime) startTime = now;
                    var pct = Math.min((now - startTime) / duration, 1);
                    var eased = 1 - Math.pow(1 - pct, 3);
                    el.textContent = Math.round(eased * target).toLocaleString() + suffix;
                    if (pct < 1) requestAnimationFrame(step);
                }
                requestAnimationFrame(step);
            });
        }, { threshold: 0.5 });
        nums.forEach(function (n) { numObs.observe(n); });
    }
})();
</script>
@endpush

@endsection
