@extends('Template::layouts.frontend')

@section('content')

{{-- ══════════════════════════════════════════════════
     HERO — dark, matches features/industries hero
     ══════════════════════════════════════════════════ --}}
<section class="ap__hero">
    <div class="ap__hero__grid"   aria-hidden="true"></div>
    <div class="ap__hero__glow"   aria-hidden="true"></div>
    <div class="container">
        <div class="ap__hero__inner">
            <span class="ap__eyebrow">
                <i class="fa-solid fa-rocket"></i> Free Tool — Social Media Action Plan
            </span>
            <h1 class="ap__hero__title">A Personalised Roadmap<br>to Grow Your Business<br>on Social Media.</h1>
            <p class="ap__hero__sub">Understand exactly what to post, where to post, and how often — then receive a complete strategic PDF report built specifically around your business, audience, and goals.</p>
            <div class="ap__hero__ctas">
                <button class="ap__btn ap__btn--gold" data-ap-trigger>
                    Create My Action Plan &rarr;
                </button>
                <span class="ap__hero__note">
                    <i class="fa-solid fa-clock"></i> Under 3 minutes &nbsp;·&nbsp; <i class="fa-solid fa-envelope"></i> Delivered to your inbox
                </span>
            </div>
        </div>
    </div>
    <div class="ap__hero__divider" aria-hidden="true"></div>
</section>

{{-- ══════════════════════════════════════════════════
     WHAT YOU'LL RECEIVE — light bg, 4-col grid
     ══════════════════════════════════════════════════ --}}
<section class="ap__receive">
    <div class="container">
        <div class="ap__section-head">
            <span class="ap__label">Your Personalised Report</span>
            <h2 class="ap__section-title">12 Sections.<br>Built for Your Business.</h2>
            <p class="ap__section-sub">Every action plan is uniquely generated from your answers — not a template. Here's exactly what you'll get.</p>
        </div>
        <div class="ap__receive__grid">
            @foreach([
                ['icon' => 'fa-calendar-days',     'title' => 'Posting Schedule',        'desc' => 'Exact days & times for maximum reach on each platform.'],
                ['icon' => 'fa-layer-group',        'title' => 'Platform Recommendations','desc' => 'Which platforms deserve your time — and which to skip entirely.'],
                ['icon' => 'fa-pen-nib',            'title' => 'Content Strategy',        'desc' => 'A clear framework for the type of content that works in your industry.'],
                ['icon' => 'fa-users',              'title' => 'Audience Analysis',       'desc' => 'A deep profile of your ideal customer and how to speak directly to them.'],
                ['icon' => 'fa-chart-line',         'title' => 'Growth Opportunities',    'desc' => 'Specific gaps in your market you can move into right now.'],
                ['icon' => 'fa-microphone',         'title' => 'Brand Voice Guide',       'desc' => 'The tone, language, and personality your brand should project online.'],
                ['icon' => 'fa-hashtag',            'title' => 'Hashtag Strategy',        'desc' => 'Recommended hashtag sets tailored to your industry and platforms.'],
                ['icon' => 'fa-grid-2',             'title' => 'Content Pillars',         'desc' => 'The 4–6 core themes that will anchor every piece of content you create.'],
                ['icon' => 'fa-binoculars',         'title' => 'Competitive Review',      'desc' => 'Where your competitors are weak and how you can stand apart.'],
                ['icon' => 'fa-road',               'title' => '90-Day Roadmap',          'desc' => 'A phased, step-by-step plan to implement in your first three months.'],
                ['icon' => 'fa-chart-bar',          'title' => 'Monthly Recommendations', 'desc' => 'What to focus on each month to keep building momentum.'],
                ['icon' => 'fa-list-check',         'title' => 'Priority Checklist',      'desc' => 'The most important actions to take first, ranked by impact.'],
            ] as $item)
            <div class="ap__receive__item">
                <span class="ap__receive__icon">
                    <i class="fa-solid {{ $item['icon'] }}"></i>
                </span>
                <h3 class="ap__receive__title">{{ $item['title'] }}</h3>
                <p class="ap__receive__desc">{{ $item['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ══════════════════════════════════════════════════
     HOW IT WORKS — dark band, 4 numbered steps
     ══════════════════════════════════════════════════ --}}
<section class="ap__how">
    <div class="ap__how__glow ap__how__glow--l" aria-hidden="true"></div>
    <div class="ap__how__glow ap__how__glow--r" aria-hidden="true"></div>
    <div class="container">
        <div class="ap__section-head ap__section-head--light">
            <span class="ap__label ap__label--gold">The Process</span>
            <h2 class="ap__section-title ap__section-title--light">How It Works</h2>
        </div>
        <div class="ap__how__steps">
            @foreach([
                ['num' => '01', 'title' => 'Answer five quick questions', 'desc' => 'Use your voice or type — tell us about your business, customers, and goals in plain language.'],
                ['num' => '02', 'title' => 'Our AI analyses your responses', 'desc' => 'Your answers are processed against industry benchmarks to produce a detailed strategic report.'],
                ['num' => '03', 'title' => 'Receive your Action Plan', 'desc' => 'Your personalised Social Media Action Plan is generated and delivered straight to your inbox as a PDF.'],
                ['num' => '04', 'title' => 'Start implementing today', 'desc' => 'Your roadmap is clear, prioritised, and ready to action — with VOXA House here to help you execute it.'],
            ] as $i => $step)
            <div class="ap__how__step">
                <div class="ap__how__step__num">{{ $step['num'] }}</div>
                <h3 class="ap__how__step__title">{{ $step['title'] }}</h3>
                <p class="ap__how__step__desc">{{ $step['desc'] }}</p>
            </div>
            @if($i < 3)
            <div class="ap__how__arrow" aria-hidden="true">
                <i class="fa-solid fa-arrow-right"></i>
            </div>
            @endif
            @endforeach
        </div>
        <div class="ap__how__cta">
            <button class="ap__btn ap__btn--gold" data-ap-trigger>
                Create My Free Action Plan &rarr;
            </button>
            <p class="ap__how__cta-note">Free · No sign-up required · PDF delivered to your inbox</p>
        </div>
    </div>
</section>

{{-- ══════════════════════════════════════════════════
     QUESTIONNAIRE OVERLAY
     ══════════════════════════════════════════════════ --}}
<div id="ap-overlay" class="ap-overlay" hidden aria-modal="true" role="dialog" aria-label="Social Media Action Plan Questionnaire">
    <div class="ap-overlay__inner">

        {{-- Progress bar --}}
        <div class="ap-progress">
            <div class="ap-progress__bar" id="ap-progress-bar"></div>
        </div>

        {{-- Question screen --}}
        <div id="ap-question-screen">
            <span class="ap-step-label" id="ap-step-label">Question 1 of 5</span>
            <h2 class="ap-question" id="ap-question-text"></h2>
            <p class="ap-hint" id="ap-hint-text"></p>

            <div id="ap-mic-wrap" class="ap-mic-wrap">
                <button class="ap-mic-btn" id="ap-mic-btn" type="button" aria-label="Start speaking">
                    <i class="fa-solid fa-microphone"></i>
                </button>
                <span class="ap-mic-label" id="ap-mic-label">Tap to speak</span>
            </div>

            <div class="ap-or"><span>or type your answer</span></div>

            <textarea class="ap-textarea" id="ap-textarea" rows="3" placeholder="Type here…"></textarea>

            <div class="ap-platforms" id="ap-platforms" hidden></div>

            <div class="ap-nav">
                <button class="ap-btn-back" id="ap-btn-back" type="button">&larr; Back</button>
                <button class="ap-btn-next" id="ap-btn-next" type="button">Continue &rarr;</button>
            </div>
        </div>

        {{-- Processing screen --}}
        <div id="ap-processing-screen" hidden>
            <div class="ap-processing__spinner">
                <div class="ap-spinner-ring"></div>
            </div>
            <p class="ap-processing__msg" id="ap-processing-msg">Analysing your business…</p>
            <p class="ap-processing__sub">Building your personalised strategy report…</p>
        </div>

        {{-- Email capture screen --}}
        <div id="ap-email-screen" hidden>
            <div class="ap-email__icon"><i class="fa-solid fa-file-pdf"></i></div>
            <h2 class="ap-email__title">Your Action Plan Is Ready</h2>
            <p class="ap-email__sub">Enter your email address and we'll send your personalised Social Media Action Plan directly to your inbox.</p>
            <input type="email" class="ap-email__input" id="ap-email-input" placeholder="your@email.com" autocomplete="email">
            <p id="ap-error-msg" class="ap-error-msg" hidden></p>
            <button class="ap__btn ap__btn--gold ap-email__submit" id="ap-email-submit" type="button">
                Receive My Action Plan &rarr;
            </button>
            <p class="ap-email__note"><i class="fa-solid fa-lock"></i> No spam. Unsubscribe any time.</p>
        </div>

        {{-- Thank you screen --}}
        <div id="ap-thankyou-screen" hidden>
            <div class="ap-thankyou__check"><i class="fa-solid fa-circle-check"></i></div>
            <h2 class="ap-thankyou__title">You're All Set!</h2>
            <p id="ap-thankyou-sub" class="ap-thankyou__sub">
                Your personalised Social Media Action Plan has been generated for <strong id="ap-thankyou-email"></strong> and is on its way to your inbox.
            </p>
            <a id="ap-download-btn" href="#" class="ap__btn ap__btn--gold ap-thankyou__btn" hidden>
                <i class="fa-solid fa-file-arrow-down"></i> Download Your PDF
            </a>
            <a href="{{ route('home') }}" class="ap-thankyou__back">&larr; Back to PULSE</a>
        </div>

        {{-- Close --}}
        <button class="ap-close" id="ap-close" type="button" aria-label="Close questionnaire">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
</div>

@endsection

@push('script')
<script src="{{ asset('assets/presets/default/js/action-plan.js') }}?v={{ time() }}"></script>
@endpush
