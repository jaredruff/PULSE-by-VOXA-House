@extends('Template::layouts.frontend')

@section('content')

<!--==========================  Action Plan Hero  ==========================-->
<section class="ap-lp__hero">
    <div class="container">
        <div class="ap-lp__hero__inner">
            <span class="home__eyebrow">Social Media Action Plan</span>
            <h1 class="ap-lp__hero__title">A personalised roadmap for growing your business on social media.</h1>
            <p class="ap-lp__hero__sub">Understand exactly what you should post, where to post, how often to post, and how to turn your content into measurable business growth.</p>
            <button class="btn--industries-primary btn--industries-lg" data-ap-trigger>
                Create My Action Plan &rarr;
            </button>
            <p class="ap-lp__hero__note">Average completion time: Under 3 minutes.</p>
        </div>
    </div>
</section>

<!--==========================  What You'll Receive  ==========================-->
<section class="ap-lp__receive">
    <div class="container">
        <div class="ap-lp__section-head">
            <span class="home__eyebrow">Your Personalised Report</span>
            <h2 class="ap-lp__section-title">What You'll Receive</h2>
            <p class="ap-lp__section-sub">Your Social Media Action Plan is a complete strategic document — 12 detailed sections built specifically around your business, audience, and goals.</p>
        </div>
        <div class="ap-lp__receive__grid">
            <div class="ap-lp__receive__item">
                <i class="fa-solid fa-calendar-days ap-lp__receive__icon"></i>
                <h3 class="ap-lp__receive__label">Personalised Posting Schedule</h3>
                <p>The exact days and times to post for maximum reach on each platform.</p>
            </div>
            <div class="ap-lp__receive__item">
                <i class="fa-solid fa-layer-group ap-lp__receive__icon"></i>
                <h3 class="ap-lp__receive__label">Platform Recommendations</h3>
                <p>Which platforms deserve your time and which to skip entirely.</p>
            </div>
            <div class="ap-lp__receive__item">
                <i class="fa-solid fa-pen-nib ap-lp__receive__icon"></i>
                <h3 class="ap-lp__receive__label">Content Strategy</h3>
                <p>A clear framework for the type of content that works for your industry.</p>
            </div>
            <div class="ap-lp__receive__item">
                <i class="fa-solid fa-users ap-lp__receive__icon"></i>
                <h3 class="ap-lp__receive__label">Audience Analysis</h3>
                <p>A deep profile of your ideal customer and how to speak directly to them.</p>
            </div>
            <div class="ap-lp__receive__item">
                <i class="fa-solid fa-chart-line ap-lp__receive__icon"></i>
                <h3 class="ap-lp__receive__label">Growth Opportunities</h3>
                <p>Specific gaps in your market you can move into right now.</p>
            </div>
            <div class="ap-lp__receive__item">
                <i class="fa-solid fa-microphone ap-lp__receive__icon"></i>
                <h3 class="ap-lp__receive__label">Brand Voice Guide</h3>
                <p>The tone, language, and personality your brand should project online.</p>
            </div>
            <div class="ap-lp__receive__item">
                <i class="fa-solid fa-hashtag ap-lp__receive__icon"></i>
                <h3 class="ap-lp__receive__label">Hashtag Strategy</h3>
                <p>Recommended hashtag sets tailored to your industry and platforms.</p>
            </div>
            <div class="ap-lp__receive__item">
                <i class="fa-solid fa-grid-2 ap-lp__receive__icon"></i>
                <h3 class="ap-lp__receive__label">Content Pillars</h3>
                <p>The 4–6 core themes that will anchor every piece of content you create.</p>
            </div>
            <div class="ap-lp__receive__item">
                <i class="fa-solid fa-binoculars ap-lp__receive__icon"></i>
                <h3 class="ap-lp__receive__label">Competitive Review</h3>
                <p>Where your competitors are weak and how you can stand apart.</p>
            </div>
            <div class="ap-lp__receive__item">
                <i class="fa-solid fa-road ap-lp__receive__icon"></i>
                <h3 class="ap-lp__receive__label">90-Day Roadmap</h3>
                <p>A phased, step-by-step action plan to implement in your first three months.</p>
            </div>
            <div class="ap-lp__receive__item">
                <i class="fa-solid fa-chart-bar ap-lp__receive__icon"></i>
                <h3 class="ap-lp__receive__label">Monthly Recommendations</h3>
                <p>What to focus on each month to keep building momentum.</p>
            </div>
            <div class="ap-lp__receive__item">
                <i class="fa-solid fa-list-check ap-lp__receive__icon"></i>
                <h3 class="ap-lp__receive__label">Priority Checklist</h3>
                <p>The most important actions to take first, ranked by impact.</p>
            </div>
        </div>
    </div>
</section>

<!--==========================  How It Works  ==========================-->
<section class="ap-lp__how">
    <div class="container">
        <div class="ap-lp__section-head">
            <span class="home__eyebrow">The Process</span>
            <h2 class="ap-lp__section-title">How It Works</h2>
        </div>
        <div class="home__steps__list ap-lp__how__steps">
            <div class="home__steps__item">
                <div class="home__steps__num">01</div>
                <div class="home__steps__content">
                    <h3 class="home__steps__title">Answer five quick questions</h3>
                    <p class="home__steps__desc">Use your voice or type — tell us about your business, customers, and goals in plain language.</p>
                </div>
            </div>
            <div class="home__steps__arrow"><i class="fa-solid fa-arrow-right"></i></div>
            <div class="home__steps__item">
                <div class="home__steps__num">02</div>
                <div class="home__steps__content">
                    <h3 class="home__steps__title">Our AI analyses your responses</h3>
                    <p class="home__steps__desc">Your answers are processed against industry benchmarks to produce a detailed strategic report.</p>
                </div>
            </div>
            <div class="home__steps__arrow"><i class="fa-solid fa-arrow-right"></i></div>
            <div class="home__steps__item">
                <div class="home__steps__num">03</div>
                <div class="home__steps__content">
                    <h3 class="home__steps__title">Receive your Action Plan</h3>
                    <p class="home__steps__desc">Your personalised Social Media Action Plan is generated and delivered straight to your inbox as a PDF.</p>
                </div>
            </div>
            <div class="home__steps__arrow"><i class="fa-solid fa-arrow-right"></i></div>
            <div class="home__steps__item">
                <div class="home__steps__num">04</div>
                <div class="home__steps__content">
                    <h3 class="home__steps__title">Start implementing today</h3>
                    <p class="home__steps__desc">Your roadmap is clear, prioritised, and ready to action — with VOXA House here to help you execute it.</p>
                </div>
            </div>
        </div>
        <div class="ap-lp__how__cta">
            <button class="btn--industries-primary btn--industries-lg" data-ap-trigger>
                Create My Free Action Plan &rarr;
            </button>
        </div>
    </div>
</section>

<!--==========================  Voice Questionnaire Overlay  ==========================-->
<div id="ap-overlay" class="ap-overlay" hidden aria-modal="true" role="dialog" aria-label="Social Media Action Plan Questionnaire">
    <div class="ap-overlay__inner">

        <!-- Progress bar -->
        <div class="ap-progress">
            <div class="ap-progress__bar" id="ap-progress-bar"></div>
        </div>

        <!-- Question screen -->
        <div id="ap-question-screen">
            <span class="ap-step-label" id="ap-step-label">Question 1 of 5</span>
            <h2 class="ap-question" id="ap-question-text"></h2>
            <p class="ap-hint" id="ap-hint-text"></p>

            <!-- Mic -->
            <div id="ap-mic-wrap" class="ap-mic-wrap">
                <button class="ap-mic-btn" id="ap-mic-btn" type="button" aria-label="Start speaking">
                    <i class="fa-solid fa-microphone"></i>
                </button>
                <span class="ap-mic-label" id="ap-mic-label">Tap to speak</span>
            </div>

            <div class="ap-or">or type your answer</div>

            <textarea class="ap-textarea" id="ap-textarea" rows="3"></textarea>

            <!-- Platform checkboxes (Q4 only) -->
            <div class="ap-platforms" id="ap-platforms" hidden></div>

            <div class="ap-nav">
                <button class="ap-btn-back" id="ap-btn-back" type="button">&larr; Back</button>
                <button class="ap-btn-next" id="ap-btn-next" type="button">Continue &rarr;</button>
            </div>
        </div>

        <!-- Processing screen -->
        <div id="ap-processing-screen" hidden>
            <div class="ap-processing__spinner">
                <div class="ap-spinner-ring"></div>
            </div>
            <p class="ap-processing__msg" id="ap-processing-msg">Analysing your business…</p>
            <p class="ap-processing__sub">Building your personalised strategy report…</p>
        </div>

        <!-- Email capture screen -->
        <div id="ap-email-screen" hidden>
            <div class="ap-email__icon"><i class="fa-solid fa-file-pdf"></i></div>
            <h2 class="ap-email__title">Your Action Plan Is Ready</h2>
            <p class="ap-email__sub">Enter your email address and we'll send your personalised Social Media Action Plan directly to your inbox.</p>
            <input type="email" class="ap-email__input" id="ap-email-input" placeholder="your@email.com" autocomplete="email">
            <p id="ap-error-msg" class="ap-error-msg" hidden></p>
            <button class="ap-email__submit btn--industries-primary" id="ap-email-submit" type="button">
                Receive My Action Plan &rarr;
            </button>
            <p class="ap-email__note">No spam. Unsubscribe any time.</p>
        </div>

        <!-- Thank you screen -->
        <div id="ap-thankyou-screen" hidden>
            <div class="ap-thankyou__check"><i class="fa-solid fa-circle-check"></i></div>
            <h2 class="ap-thankyou__title">Your Action Plan Is Ready</h2>
            <p id="ap-thankyou-sub" class="ap-thankyou__sub">Your personalised Social Media Action Plan has been generated for <strong id="ap-thankyou-email"></strong> and is on its way to your inbox.</p>
            <a id="ap-download-btn" href="#" class="btn--industries-primary btn--industries-lg ap-thankyou__btn" hidden>
                Download Your PDF &darr;
            </a>
            <a href="{{ route('home') }}" class="ap-thankyou__back">
                &larr; Back to PULSE
            </a>
        </div>

        <!-- Close button -->
        <button class="ap-close" id="ap-close" type="button" aria-label="Close questionnaire">&times;</button>
    </div>
</div>

@endsection

@push('script')
<script src="{{ asset('assets/presets/default/js/action-plan.js') }}?v={{ time() }}"></script>
@endpush
