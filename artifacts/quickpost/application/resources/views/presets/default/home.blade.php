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
            <h2 class="home__steps__title">Up and Running in Three Steps</h2>
            <p class="home__steps__sub">No technical setup. No agency fees. No guesswork — just a consistent social presence from day one.</p>
        </div>
        <div class="home__steps__grid">
            <div class="home__steps__item">
                <span class="home__steps__num">01</span>
                <div class="home__steps__icon">
                    <i class="fa-solid fa-plug-circle-check"></i>
                </div>
                <h3 class="home__steps__name">Connect Your Platforms</h3>
                <p class="home__steps__desc">Link Instagram, TikTok, Facebook, X, LinkedIn and more in minutes. One-time setup — all your channels in a single dashboard.</p>
            </div>
            <div class="home__steps__arrow" aria-hidden="true">&#8594;</div>
            <div class="home__steps__item">
                <span class="home__steps__num">02</span>
                <div class="home__steps__icon">
                    <i class="fa-solid fa-calendar-plus"></i>
                </div>
                <h3 class="home__steps__name">Schedule Your Content</h3>
                <p class="home__steps__desc">Compose once, publish everywhere. Queue posts at peak engagement times across every platform — weeks in advance.</p>
            </div>
            <div class="home__steps__arrow" aria-hidden="true">&#8594;</div>
            <div class="home__steps__item">
                <span class="home__steps__num">03</span>
                <div class="home__steps__icon">
                    <i class="fa-solid fa-arrow-trend-up"></i>
                </div>
                <h3 class="home__steps__name">Grow on Autopilot</h3>
                <p class="home__steps__desc">Your brand posts every day without you lifting a finger. Build trust, reach new audiences, and grow while you focus on your business.</p>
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
        </div>
        <div class="home__beforeafter__grid">
            <div class="home__beforeafter__col home__beforeafter__col--before">
                <div class="home__beforeafter__col__header">
                    <span class="home__beforeafter__badge home__beforeafter__badge--before">Without PULSE</span>
                </div>
                <ul class="home__beforeafter__list">
                    <li><span class="home__beforeafter__x">&#10005;</span> Logging into five different apps every single day</li>
                    <li><span class="home__beforeafter__x">&#10005;</span> Going quiet for weeks and losing your audience</li>
                    <li><span class="home__beforeafter__x">&#10005;</span> Inconsistent tone and branding across platforms</li>
                    <li><span class="home__beforeafter__x">&#10005;</span> No strategy — just winging it and hoping for the best</li>
                    <li><span class="home__beforeafter__x">&#10005;</span> Watching competitors grow while you fall behind</li>
                    <li><span class="home__beforeafter__x">&#10005;</span> Wasting 10+ hours a week on repetitive tasks</li>
                </ul>
            </div>
            <div class="home__beforeafter__col home__beforeafter__col--after">
                <div class="home__beforeafter__col__header">
                    <span class="home__beforeafter__badge home__beforeafter__badge--after">With PULSE</span>
                </div>
                <ul class="home__beforeafter__list">
                    <li><span class="home__beforeafter__check">&#10003;</span> Every platform managed from one clean dashboard</li>
                    <li><span class="home__beforeafter__check">&#10003;</span> Content scheduled weeks ahead — never go quiet again</li>
                    <li><span class="home__beforeafter__check">&#10003;</span> Consistent brand voice and visuals on every channel</li>
                    <li><span class="home__beforeafter__check">&#10003;</span> A professional posting strategy delivering results daily</li>
                    <li><span class="home__beforeafter__check">&#10003;</span> Growing audience and engagement while you run your business</li>
                    <li><span class="home__beforeafter__check">&#10003;</span> Hours reclaimed each week — time back in your day</li>
                </ul>
            </div>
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
            <div class="home__showcase__mock">
                <div class="home__showcase__mock__bar">
                    <div class="home__showcase__mock__dots">
                        <span style="background:#ff5f57"></span>
                        <span style="background:#febc2e"></span>
                        <span style="background:#28c840"></span>
                    </div>
                    <span class="home__showcase__mock__bar__title">PULSE — Post Queue</span>
                </div>
                <div class="home__showcase__mock__body">
                    <div class="home__showcase__mock__post">
                        <span class="home__showcase__mock__platform" style="background:#E1306C">IG</span>
                        <div class="home__showcase__mock__post__info">
                            <span class="home__showcase__mock__post__text">Summer lookbook drop 🌊 #fashion #style</span>
                            <span class="home__showcase__mock__post__time">Today &middot; 9:00 AM</span>
                        </div>
                        <span class="home__showcase__mock__status home__showcase__mock__status--scheduled">Scheduled</span>
                    </div>
                    <div class="home__showcase__mock__post">
                        <span class="home__showcase__mock__platform" style="background:#111">TT</span>
                        <div class="home__showcase__mock__post__info">
                            <span class="home__showcase__mock__post__text">Behind the scenes — new collection reveal</span>
                            <span class="home__showcase__mock__post__time">Today &middot; 2:30 PM</span>
                        </div>
                        <span class="home__showcase__mock__status home__showcase__mock__status--scheduled">Scheduled</span>
                    </div>
                    <div class="home__showcase__mock__post">
                        <span class="home__showcase__mock__platform" style="background:#0077B5">LI</span>
                        <div class="home__showcase__mock__post__info">
                            <span class="home__showcase__mock__post__text">How we grew 300% with a consistent strategy</span>
                            <span class="home__showcase__mock__post__time">Wed &middot; 10:00 AM</span>
                        </div>
                        <span class="home__showcase__mock__status home__showcase__mock__status--queued">Queued</span>
                    </div>
                    <div class="home__showcase__mock__post">
                        <span class="home__showcase__mock__platform" style="background:#1877F2">FB</span>
                        <div class="home__showcase__mock__post__info">
                            <span class="home__showcase__mock__post__text">Weekend promo — 20% off all services 🎉</span>
                            <span class="home__showcase__mock__post__time">Fri &middot; 6:00 PM</span>
                        </div>
                        <span class="home__showcase__mock__status home__showcase__mock__status--queued">Queued</span>
                    </div>
                </div>
                <div class="home__showcase__mock__footer">
                    <div class="home__showcase__mock__stat">
                        <span class="home__showcase__mock__stat__val">248</span>
                        <span class="home__showcase__mock__stat__lbl">Posts This Month</span>
                    </div>
                    <div class="home__showcase__mock__stat">
                        <span class="home__showcase__mock__stat__val home__showcase__mock__stat__val--up">&#8593; 34%</span>
                        <span class="home__showcase__mock__stat__lbl">Engagement Rate</span>
                    </div>
                    <div class="home__showcase__mock__stat">
                        <span class="home__showcase__mock__stat__val">8</span>
                        <span class="home__showcase__mock__stat__lbl">Platforms Active</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--==========================  Dashboard Showcase End  ==========================-->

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
