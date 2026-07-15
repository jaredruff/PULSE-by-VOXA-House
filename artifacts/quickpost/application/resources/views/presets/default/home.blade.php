@extends('Template::layouts.frontend')
@section('content')
@php
    $bannerContent = getContent('banner.content', true);
@endphp

<!--==========================  Hero Section  ==========================-->
<section class="hero__area hero__area--editorial">
    <div class="hero__editorial__media">
        <img class="hero__editorial__media--desktop" src="{{ asset('assets/images/frontend/hero/hero-banner.jpg') }}" alt="@lang('VOXA House')">
        <img class="hero__editorial__media--mobile" src="{{ asset('assets/images/frontend/hero/hero-banner-mobile.png') }}" alt="@lang('VOXA House')">
        <div class="hero__editorial__scrim"></div>
    </div>
    <div class="container">
        <div class="hero__editorial__content">
            <ul class="hero__editorial__social">
                <li><a href="#" target="_blank" aria-label="TikTok"><img src="{{ asset('assets/images/frontend/social/tiktok.png') }}" alt="TikTok"></a></li>
                <li><a href="#" target="_blank" aria-label="Instagram"><img src="{{ asset('assets/images/frontend/social/instagram.png') }}" alt="Instagram"></a></li>
                <li><a href="#" target="_blank" aria-label="X"><img src="{{ asset('assets/images/frontend/social/x.png') }}" alt="X"></a></li>
                <li><a href="#" target="_blank" aria-label="Facebook"><img src="{{ asset('assets/images/frontend/social/facebook.png') }}" alt="Facebook"></a></li>
                <li><a href="#" target="_blank" aria-label="LinkedIn"><img src="{{ asset('assets/images/frontend/social/linkedin.png') }}" alt="LinkedIn"></a></li>
                <li><a href="#" target="_blank" aria-label="Snapchat"><img src="{{ asset('assets/images/frontend/social/snapchat.png') }}" alt="Snapchat"></a></li>
            </ul>
            <span class="hero__editorial__eyebrow">{{ __($bannerContent->data_values->title ?? 'VOXA House') }}</span>
            <h1>{!! __($bannerContent->data_values->heading ?? 'Build the Pulse<br>of Your Business') !!}</h1>
            <p class="hero__editorial__sub">{{ __($bannerContent->data_values->subheading ?? 'Done-for-you social media scheduling. Consistent posting without the stress.') }}</p>
            <div class="hero__btn">
                <a href="{{ url($bannerContent->data_values->primary_button_url ?? '/user/register') }}" class="btn btn--base">{{ __($bannerContent->data_values->primary_button_text ?? 'Start Growing Today') }}</a>
                <a href="{{ url($bannerContent->data_values->secondary_button_url ?? '/pricing') }}" class="btn btn--white">{{ __($bannerContent->data_values->secondary_button_text ?? 'View Pricing') }}</a>
            </div>
        </div>
    </div>
</section>
<!--==========================  Hero Section End  ==========================-->

<!--==========================  Mobile Hero Carousel (≤767px only)  ==========================-->
<section class="hero__mobile-carousel">
    <div class="swiper hero__mc__swiper">
        <div class="swiper-wrapper">

            {{-- Slide 1: Social Media Management --}}
            <div class="swiper-slide hero__mc__slide hero__mc__slide--1">
                <div class="hero__mc__artwork">
                    <div class="hero__mc__glow"></div>
                    <div class="hero__mc__orbs">
                        <div class="hero__mc__orb hero__mc__orb--1"><i class="fa-brands fa-tiktok"></i></div>
                        <div class="hero__mc__orb hero__mc__orb--2"><i class="fa-brands fa-instagram"></i></div>
                        <div class="hero__mc__orb hero__mc__orb--3"><i class="fa-brands fa-x-twitter"></i></div>
                        <div class="hero__mc__orb hero__mc__orb--4"><i class="fa-brands fa-facebook-f"></i></div>
                        <div class="hero__mc__orb hero__mc__orb--5"><i class="fa-brands fa-linkedin-in"></i></div>
                        <div class="hero__mc__orb hero__mc__orb--6"><i class="fa-brands fa-youtube"></i></div>
                        <div class="hero__mc__core"><i class="fa-solid fa-bolt"></i></div>
                    </div>
                </div>
                <div class="hero__mc__text">
                    <span class="hero__mc__badge">PULSE</span>
                    <h2 class="hero__mc__title">Social Media<br>Management</h2>
                    <p class="hero__mc__sub">Consistent Content. Real Growth.</p>
                </div>
            </div>

            {{-- Slide 2: AI Content Strategy --}}
            <div class="swiper-slide hero__mc__slide hero__mc__slide--2">
                <div class="hero__mc__artwork">
                    <div class="hero__mc__glow hero__mc__glow--cyan"></div>
                    <div class="hero__mc__cards">
                        <div class="hero__mc__card hero__mc__card--1">
                            <div class="hero__mc__card__label">Content Score</div>
                            <div class="hero__mc__card__value">94<span>%</span></div>
                            <div class="hero__mc__card__bar"><div style="width:94%"></div></div>
                        </div>
                        <div class="hero__mc__card hero__mc__card--2">
                            <div class="hero__mc__card__label">Engagement</div>
                            <div class="hero__mc__card__value">+218<span>%</span></div>
                            <div class="hero__mc__card__bar"><div style="width:78%"></div></div>
                        </div>
                        <div class="hero__mc__card hero__mc__card--3">
                            <div class="hero__mc__card__label">Weekly Reach</div>
                            <div class="hero__mc__card__value">12.4<span>k</span></div>
                            <div class="hero__mc__card__bar"><div style="width:62%"></div></div>
                        </div>
                    </div>
                </div>
                <div class="hero__mc__text">
                    <span class="hero__mc__badge hero__mc__badge--cyan">PULSE AI</span>
                    <h2 class="hero__mc__title">Your Content<br>Strategy</h2>
                    <p class="hero__mc__sub">Know exactly what to post.</p>
                </div>
            </div>

            {{-- Slide 3: Content Studio --}}
            <div class="swiper-slide hero__mc__slide hero__mc__slide--3">
                <div class="hero__mc__artwork">
                    <div class="hero__mc__glow hero__mc__glow--gold"></div>
                    <div class="hero__mc__calendar">
                        <div class="hero__mc__calendar__header"><i class="fa-solid fa-calendar-days"></i> Content Calendar</div>
                        <div class="hero__mc__calendar__grid">
                            @php $activeCells = [2, 5, 9, 12, 16]; $todayCell = 8; @endphp
                            @for($cell = 0; $cell < 21; $cell++)
                                <div class="hero__mc__cal__cell
                                    {{ in_array($cell, $activeCells) ? ' hero__mc__cal__cell--active' : '' }}
                                    {{ $cell === $todayCell ? ' hero__mc__cal__cell--today' : '' }}"></div>
                            @endfor
                        </div>
                    </div>
                </div>
                <div class="hero__mc__text">
                    <span class="hero__mc__badge hero__mc__badge--gold">PULSE Studio</span>
                    <h2 class="hero__mc__title">Content<br>Creation</h2>
                    <p class="hero__mc__sub">Professional content that performs.</p>
                </div>
            </div>

            {{-- Slide 4: Performance Tracking --}}
            <div class="swiper-slide hero__mc__slide hero__mc__slide--4">
                <div class="hero__mc__artwork">
                    <div class="hero__mc__glow"></div>
                    <div class="hero__mc__chart">
                        <div class="hero__mc__chart__bar" style="--h:45%"><div></div><span>Mon</span></div>
                        <div class="hero__mc__chart__bar" style="--h:62%"><div></div><span>Tue</span></div>
                        <div class="hero__mc__chart__bar" style="--h:38%"><div></div><span>Wed</span></div>
                        <div class="hero__mc__chart__bar" style="--h:79%"><div></div><span>Thu</span></div>
                        <div class="hero__mc__chart__bar" style="--h:55%"><div></div><span>Fri</span></div>
                        <div class="hero__mc__chart__bar hero__mc__chart__bar--peak" style="--h:96%"><div></div><span>Sat</span></div>
                        <div class="hero__mc__chart__bar" style="--h:70%"><div></div><span>Sun</span></div>
                    </div>
                </div>
                <div class="hero__mc__text">
                    <span class="hero__mc__badge">PULSE Analytics</span>
                    <h2 class="hero__mc__title">Performance<br>Tracking</h2>
                    <p class="hero__mc__sub">Every post. Every metric.</p>
                </div>
            </div>

            {{-- Slide 5: VOXA House --}}
            <div class="swiper-slide hero__mc__slide hero__mc__slide--5">
                <div class="hero__mc__artwork hero__mc__artwork--photo">
                    <img src="{{ asset('assets/images/frontend/hero/hero-banner-mobile.png') }}" alt="@lang('VOXA House')">
                    <div class="hero__mc__photo__scrim"></div>
                </div>
                <div class="hero__mc__text">
                    <span class="hero__mc__badge hero__mc__badge--gold">VOXA House</span>
                    <h2 class="hero__mc__title">Premium<br>Marketing</h2>
                    <p class="hero__mc__sub">Beyond social media.</p>
                </div>
            </div>

        </div>{{-- /.swiper-wrapper --}}
        <div class="hero__mc__pagination swiper-pagination"></div>
    </div>{{-- /.swiper --}}

    {{-- Below-carousel panel --}}
    <div class="hero__mc__panel">
        <div class="hero__mc__tabs">
            <button class="hero__mc__tab active">Services</button>
            <button class="hero__mc__tab">Recommended</button>
        </div>
        <a href="{{ url('/user/register') }}" class="hero__mc__dropdown">
            <span>Social Media Management</span>
            <i class="fa-solid fa-chevron-down"></i>
        </a>
        <div class="hero__mc__pills">
            <a href="{{ route('action-plan') }}" class="hero__mc__pill">Free Action Plan</a>
            <a href="{{ url('/user/register') }}" class="hero__mc__pill hero__mc__pill--cta">Start Free Trial</a>
        </div>
    </div>
</section>
<!--==========================  Mobile Hero Carousel End  ==========================-->

<!--==========================  Action Plan Promo  ==========================-->
<section class="home__action-plan-promo">
    <div class="container">
        <div class="home__action-plan-promo__inner">
            <div class="home__action-plan-promo__text">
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
            <div class="home__action-plan-promo__cta">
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
            <li>
                <span class="home__trust__num">500+</span>
                <span class="home__trust__label">Businesses Served</span>
            </li>
            <li>
                <span class="home__trust__num">30+</span>
                <span class="home__trust__label">Industries Covered</span>
            </li>
            <li>
                <span class="home__trust__num">10M+</span>
                <span class="home__trust__label">Posts Scheduled</span>
            </li>
            <li>
                <span class="home__trust__num">8</span>
                <span class="home__trust__label">Platforms Supported</span>
            </li>
        </ul>
    </div>
</section>
<!--==========================  Trust Bar End  ==========================-->

<!--==========================  How It Works  ==========================-->
<section class="home__steps">
    <div class="container">
        <div class="home__steps__head">
            <span class="home__eyebrow">Simple Process</span>
            <h2 class="home__steps__title">Up and Running in Four Steps</h2>
            <p class="home__steps__sub">No technical setup. No agency fees. No guesswork — just a consistent social presence from day one.</p>
        </div>
        <div class="home__steps__grid">
            <div class="home__steps__item">
                <span class="home__steps__num">01</span>
                <div class="home__steps__icon">
                    <i class="fa-solid fa-plug-circle-check"></i>
                </div>
                <h3 class="home__steps__name">Connect Your Accounts</h3>
                <p class="home__steps__desc">Link Instagram, TikTok, Facebook, X, LinkedIn and more in minutes. One-time setup — every channel in a single dashboard.</p>
            </div>
            <div class="home__steps__arrow" aria-hidden="true">&#8594;</div>
            <div class="home__steps__item">
                <span class="home__steps__num">02</span>
                <div class="home__steps__icon">
                    <i class="fa-solid fa-pen-nib"></i>
                </div>
                <h3 class="home__steps__name">Compose Your Content</h3>
                <p class="home__steps__desc">Write once in the PULSE composer and tailor captions per platform. Upload images, add hashtags, and preview every post before it goes live.</p>
            </div>
            <div class="home__steps__arrow" aria-hidden="true">&#8594;</div>
            <div class="home__steps__item">
                <span class="home__steps__num">03</span>
                <div class="home__steps__icon">
                    <i class="fa-solid fa-calendar-check"></i>
                </div>
                <h3 class="home__steps__name">Schedule &amp; Queue</h3>
                <p class="home__steps__desc">Pick the date and time — or let PULSE suggest peak engagement windows. Queue weeks of content in an afternoon and never scramble again.</p>
            </div>
            <div class="home__steps__arrow" aria-hidden="true">&#8594;</div>
            <div class="home__steps__item">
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

<!--==========================  Industries Showcase  ==========================-->
<section class="home__industries">
    <div class="container">
        <div class="home__industries__head">
            <span class="home__eyebrow">Built For You</span>
            <h2 class="home__industries__title">Every Industry. One Platform.</h2>
            <p class="home__industries__sub">PULSE is built for the businesses that show up every single day.</p>
        </div>
        <div class="home__industries__grid">
            <a href="{{ route('industries') }}" class="home__industries__card home__industries__card--img" style="--ind-bg: url('{{ asset('assets/presets/default/images/industries/restaurants.png') }}')">
                <span class="home__industries__card__label">Restaurants</span>
            </a>
            <a href="{{ route('industries') }}" class="home__industries__card home__industries__card--img" style="--ind-bg: url('{{ asset('assets/presets/default/images/industries/real-estate.png') }}')">
                <span class="home__industries__card__label">Real Estate</span>
            </a>
            <a href="{{ route('industries') }}" class="home__industries__card home__industries__card--img" style="--ind-bg: url('{{ asset('assets/presets/default/images/industries/hotels.png') }}')">
                <span class="home__industries__card__label">Hotels</span>
            </a>
            <a href="{{ route('industries') }}" class="home__industries__card home__industries__card--img" style="--ind-bg: url('{{ asset('assets/presets/default/images/industries/contractors.png') }}')">
                <span class="home__industries__card__label">Contractors</span>
            </a>
            <a href="{{ route('industries') }}" class="home__industries__card home__industries__card--img" style="--ind-bg: url('{{ asset('assets/presets/default/images/industries/content-creators.png') }}')">
                <span class="home__industries__card__label">Content Creators</span>
            </a>
            <a href="{{ route('industries') }}" class="home__industries__card home__industries__card--img" style="--ind-bg: url('{{ asset('assets/presets/default/images/industries/small-business.png') }}')">
                <span class="home__industries__card__label">Small Business</span>
            </a>
            <a href="{{ route('industries') }}" class="home__industries__card">
                <span class="home__industries__card__icon"><i class="fa-solid fa-scale-balanced"></i></span>
                <span class="home__industries__card__label">Law Firms</span>
            </a>
            <a href="{{ route('industries') }}" class="home__industries__card">
                <span class="home__industries__card__icon"><i class="fa-solid fa-dumbbell"></i></span>
                <span class="home__industries__card__label">Fitness</span>
            </a>
            <a href="{{ route('industries') }}" class="home__industries__card">
                <span class="home__industries__card__icon"><i class="fa-solid fa-heart-pulse"></i></span>
                <span class="home__industries__card__label">Medical</span>
            </a>
        </div>
        <div class="home__industries__cta">
            <a href="{{ route('industries') }}" class="btn--industries-ghost">View All Industries &rarr;</a>
        </div>
    </div>
</section>
<!--==========================  Industries Showcase End  ==========================-->

<!--==========================  Before / After  ==========================-->
<section class="home__beforeafter">
    <div class="container">
        <div class="home__beforeafter__head">
            <span class="home__eyebrow">The Difference</span>
            <h2 class="home__beforeafter__title">Your Social Media — Before &amp; After PULSE</h2>
            <p class="home__beforeafter__strapline">Two realities. One decision.</p>
        </div>
        <div class="home__beforeafter__grid">
            <div class="home__beforeafter__col home__beforeafter__col--before">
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
            <div class="home__beforeafter__col home__beforeafter__col--after">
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
        <figure class="home__beforeafter__testimonial">
            <svg class="home__beforeafter__quote-mark" aria-hidden="true" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14 20C14 14.477 18.477 10 24 10" stroke="currentColor" stroke-width="3" stroke-linecap="round"/><path d="M6 26C6 20.477 10.477 16 16 16" stroke="currentColor" stroke-width="3" stroke-linecap="round"/><path d="M6 26C6 31.523 10.477 36 16 36C19.866 36 23.247 33.975 25.124 30.938" stroke="currentColor" stroke-width="3" stroke-linecap="round"/><path d="M14 20C14 25.523 18.477 30 24 30C27.866 30 31.247 27.975 33.124 24.938" stroke="currentColor" stroke-width="3" stroke-linecap="round"/><path d="M32 16C32 10.477 36.477 6 42 6" stroke="currentColor" stroke-width="3" stroke-linecap="round"/><path d="M32 16C32 21.523 36.477 26 42 26C43.105 26 44 25.105 44 24" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
            <blockquote class="home__beforeafter__blockquote">
                I used to spend three hours every Monday planning content across Instagram, TikTok, and LinkedIn — copy-pasting between apps and second-guessing every caption. Six months with PULSE and I'm done by Sunday evening. My engagement is up 60%, my following has grown by over 12,000, and I'm actually present with clients instead of glued to my phone.
            </blockquote>
            <figcaption class="home__beforeafter__figcaption">
                <div class="home__beforeafter__avatar" aria-hidden="true">MT</div>
                <div class="home__beforeafter__figcaption__text">
                    <span class="home__beforeafter__author">Marcus T.</span>
                    <span class="home__beforeafter__role">Personal Trainer &amp; Online Coach &mdash; PULSE member since 2023</span>
                </div>
            </figcaption>
        </figure>
        <div class="home__beforeafter__bottom-cta">
            <a href="{{ url('/user/register') }}" class="btn--industries-primary">Start Your Free Trial</a>
            <span class="home__beforeafter__bottom-note">No credit card required &middot; Cancel any time</span>
        </div>
    </div>
</section>
<!--==========================  Before / After End  ==========================-->

<!--==========================  Content Calendar  ==========================-->
<section class="home__calendar">
    <div class="container">
        <div class="home__calendar__head">
            <span class="home__eyebrow">Always On</span>
            <h2 class="home__calendar__title">What a Week of PULSE Looks Like</h2>
            <p class="home__calendar__sub">Your brand shows up every single day — without you lifting a finger.</p>
        </div>
        <div class="home__calendar__grid">
            <div class="home__calendar__day">
                <span class="home__calendar__day__name">Monday</span>
                <div class="home__calendar__day__icon">
                    <img src="{{ asset('assets/images/frontend/social/instagram.png') }}" alt="Instagram">
                </div>
                <span class="home__calendar__day__platform">Instagram</span>
            </div>
            <div class="home__calendar__day">
                <span class="home__calendar__day__name">Tuesday</span>
                <div class="home__calendar__day__icon">
                    <img src="{{ asset('assets/images/frontend/social/tiktok.png') }}" alt="TikTok">
                </div>
                <span class="home__calendar__day__platform">TikTok</span>
            </div>
            <div class="home__calendar__day">
                <span class="home__calendar__day__name">Wednesday</span>
                <div class="home__calendar__day__icon">
                    <img src="{{ asset('assets/images/frontend/social/facebook.png') }}" alt="Facebook">
                </div>
                <span class="home__calendar__day__platform">Facebook</span>
            </div>
            <div class="home__calendar__day">
                <span class="home__calendar__day__name">Thursday</span>
                <div class="home__calendar__day__icon">
                    <img src="{{ asset('assets/images/frontend/social/linkedin.png') }}" alt="LinkedIn">
                </div>
                <span class="home__calendar__day__platform">LinkedIn</span>
            </div>
            <div class="home__calendar__day">
                <span class="home__calendar__day__name">Friday</span>
                <div class="home__calendar__day__icon">
                    <img src="{{ asset('assets/images/frontend/social/youtube.png') }}" alt="YouTube">
                </div>
                <span class="home__calendar__day__platform">YouTube</span>
            </div>
            <div class="home__calendar__day">
                <span class="home__calendar__day__name">Saturday</span>
                <div class="home__calendar__day__icon">
                    <img src="{{ asset('assets/images/frontend/social/instagram.png') }}" alt="Instagram">
                </div>
                <span class="home__calendar__day__platform">Instagram</span>
            </div>
            <div class="home__calendar__day">
                <span class="home__calendar__day__name">Sunday</span>
                <div class="home__calendar__day__icon">
                    <img src="{{ asset('assets/images/frontend/social/x.png') }}" alt="X / Threads">
                </div>
                <span class="home__calendar__day__platform">X / Threads</span>
            </div>
        </div>
        <p class="home__calendar__note">Every platform. Every day. Automatically.</p>
    </div>
</section>
<!--==========================  Content Calendar End  ==========================-->

<!--==========================  Dashboard Showcase  ==========================-->
<section class="home__showcase">
    <div class="container">
        <div class="home__showcase__wrap">
            <div class="home__showcase__prose">
                <span class="home__eyebrow">Inside PULSE</span>
                <h2 class="home__showcase__title">One Dashboard.<br>Every Platform.</h2>
                <p class="home__showcase__desc">Schedule, monitor, and optimise your social presence from a single, beautifully designed control centre. No app-switching. No missed posts. No stress.</p>
                <ul class="home__showcase__features">
                    <li><i class="fa-solid fa-check"></i> Visual content calendar</li>
                    <li><i class="fa-solid fa-check"></i> Post queue management</li>
                    <li><i class="fa-solid fa-check"></i> Real-time analytics</li>
                    <li><i class="fa-solid fa-check"></i> Multi-platform publishing</li>
                </ul>
                <a href="{{ route('pricing') }}" class="btn--industries-primary">See Plans &amp; Pricing</a>
            </div>
            <div class="home__showcase__screenshot">
                <img
                    src="{{ asset('assets/images/frontend/dashboard-screenshot.jpg') }}"
                    srcset="{{ asset('assets/images/frontend/dashboard-screenshot.jpg') }} 1x, {{ asset('assets/images/frontend/dashboard-screenshot@2x.jpg') }} 2x"
                    alt="PULSE dashboard showing the post queue with scheduled posts across Instagram, TikTok, LinkedIn and Facebook"
                    class="home__showcase__screenshot__img"
                    width="1440"
                    height="900"
                    loading="lazy"
                >
            </div>
        </div>
    </div>
</section>
<!--==========================  Dashboard Showcase End  ==========================-->

<!--==========================  Testimonials  ==========================-->
<section class="home__testimonials">
    <div class="container">
        <div class="home__testimonials__head">
            <span class="home__eyebrow">Real Results</span>
            <h2 class="home__testimonials__title">Trusted Across Every Industry</h2>
            <p class="home__testimonials__sub">Businesses of every size use PULSE to stay consistent, grow their audience, and reclaim their time.</p>
        </div>
        <div class="home__testimonials__grid">

            <div class="home__testimonials__card">
                <div class="home__testimonials__stars" aria-label="5 stars">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                </div>
                <blockquote class="home__testimonials__quote">
                    "We went from posting twice a week to every single day across four platforms — and our table bookings jumped 35% in the first two months. PULSE just works."
                </blockquote>
                <div class="home__testimonials__author">
                    <div class="home__testimonials__avatar">SC</div>
                    <div class="home__testimonials__meta">
                        <span class="home__testimonials__name">Sofia C.</span>
                        <span class="home__testimonials__role">Restaurant Owner &mdash; Hospitality</span>
                    </div>
                </div>
            </div>

            <div class="home__testimonials__card">
                <div class="home__testimonials__stars" aria-label="5 stars">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                </div>
                <blockquote class="home__testimonials__quote">
                    "I list more properties now because I'm not buried in content creation. My LinkedIn reach tripled in 90 days and referrals are coming in through Instagram for the first time."
                </blockquote>
                <div class="home__testimonials__author">
                    <div class="home__testimonials__avatar">DM</div>
                    <div class="home__testimonials__meta">
                        <span class="home__testimonials__name">Daniel M.</span>
                        <span class="home__testimonials__role">Estate Agent &mdash; Real Estate</span>
                    </div>
                </div>
            </div>

            <div class="home__testimonials__card">
                <div class="home__testimonials__stars" aria-label="5 stars">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                </div>
                <blockquote class="home__testimonials__quote">
                    "As a solo creator managing TikTok, YouTube, and Instagram, PULSE is a lifeline. I batch content once a week and the rest runs itself. My subscriber count hit 50K last month."
                </blockquote>
                <div class="home__testimonials__author">
                    <div class="home__testimonials__avatar">AJ</div>
                    <div class="home__testimonials__meta">
                        <span class="home__testimonials__name">Ava J.</span>
                        <span class="home__testimonials__role">Content Creator &mdash; PULSE member since 2023</span>
                    </div>
                </div>
            </div>

            <div class="home__testimonials__card">
                <div class="home__testimonials__stars" aria-label="5 stars">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                </div>
                <blockquote class="home__testimonials__quote">
                    "Our clinic couldn't justify a social media manager on staff. PULSE gives us the presence of a full-time hire at a fraction of the cost. Patient enquiries through Instagram are up 40%."
                </blockquote>
                <div class="home__testimonials__author">
                    <div class="home__testimonials__avatar">PR</div>
                    <div class="home__testimonials__meta">
                        <span class="home__testimonials__name">Dr. Priya R.</span>
                        <span class="home__testimonials__role">Practice Director &mdash; Medical</span>
                    </div>
                </div>
            </div>

            <div class="home__testimonials__card">
                <div class="home__testimonials__stars" aria-label="5 stars">
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                    <i class="fa-solid fa-star"></i>
                </div>
                <blockquote class="home__testimonials__quote">
                    "Before PULSE we'd go dark for weeks on end during busy project seasons. Now our brand is visible 365 days a year — leads come in even when we're flat out on site."
                </blockquote>
                <div class="home__testimonials__author">
                    <div class="home__testimonials__avatar">TH</div>
                    <div class="home__testimonials__meta">
                        <span class="home__testimonials__name">Tom H.</span>
                        <span class="home__testimonials__role">Managing Director &mdash; Contractors</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
<!--==========================  Testimonials End  ==========================-->

<!--==========================  Final CTA  ==========================-->
<section class="home__finalcta">
    <div class="home__finalcta__glow" aria-hidden="true"></div>
    <div class="container">
        <div class="home__finalcta__content">
            <span class="home__finalcta__eyebrow">Start Today</span>
            <h2 class="home__finalcta__title">Your Audience Is Online.<br>Is Your Business?</h2>
            <p class="home__finalcta__sub">Every day you're not posting consistently is a day a competitor earns that attention.<br>PULSE makes sure your brand never goes quiet again.</p>
            <div class="home__finalcta__btns">
                <a href="{{ url('/user/register') }}" class="btn--industries-primary btn--industries-lg">Start Posting Smarter</a>
                <a href="{{ route('pricing') }}" class="btn--industries-ghost">View Plans</a>
            </div>
        </div>
    </div>
</section>
<!--==========================  Final CTA End  ==========================-->

<!--==========================  Sticky Mobile CTA  ==========================-->
<div class="home__mobile__cta">
    <a href="{{ url('/user/register') }}" class="home__mobile__cta__btn">Start Free Trial &rarr;</a>
</div>

@endsection
