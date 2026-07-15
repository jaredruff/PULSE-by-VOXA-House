@extends('Template::layouts.frontend')
@section('content')

<section class="pricing__area my-120">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">

                {{-- Step 1: Editorial section header --}}
                <div class="pricing__page-header">
                    <span class="pricing__overline">MEMBERSHIP</span>
                    <hr class="pricing__overline-rule">
                </div>

                <div class="pricing__intro">
                    <p>@lang('Choose the plan that best fits your business. Upgrade anytime.')</p>
                </div>

                {{-- Step 2: 5-star social proof row --}}
                <div class="pricing__stars">
                    <span class="pricing__stars-icons" aria-label="5 stars">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="var(--pulse-gold)" aria-hidden="true"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="var(--pulse-gold)" aria-hidden="true"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="var(--pulse-gold)" aria-hidden="true"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="var(--pulse-gold)" aria-hidden="true"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="var(--pulse-gold)" aria-hidden="true"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    </span>
                    <span class="pricing__stars-text">Trusted by 2,300+ creators &middot; 4.9 &#9733;</span>
                </div>

                <div class="pricing__wrap">
                    <ul class="nav nav-pills custom--tab pricing-toggle" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">@lang('Monthly')</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">@lang('Yearly') <span class="pricing-toggle__save">@lang('Save 20%')</span></button>
                        </li>
                    </ul>

                    {{-- Step 5: Trust strip with marquee wrapper + duplicated spans for seamless loop --}}
                    <div class="pricing__trust-strip">
                        <div class="pricing__trust-marquee">
                            <span><i class="fa-solid fa-circle-check"></i>@lang('Cancel Anytime')</span>
                            <span><i class="fa-solid fa-circle-check"></i>@lang('Secure Payments')</span>
                            <span><i class="fa-solid fa-circle-check"></i>@lang('No Hidden Fees')</span>
                            {{-- Duplicated for seamless marquee loop --}}
                            <span aria-hidden="true"><i class="fa-solid fa-circle-check"></i>@lang('Cancel Anytime')</span>
                            <span aria-hidden="true"><i class="fa-solid fa-circle-check"></i>@lang('Secure Payments')</span>
                            <span aria-hidden="true"><i class="fa-solid fa-circle-check"></i>@lang('No Hidden Fees')</span>
                        </div>
                    </div>

                    <div class="tab-content" id="pills-tabContent">
                        <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab" tabindex="0">
                            <div class="row g-4 justify-content-center pricing__card-row" id="pricing-row-monthly">

                                @if(gs('free_post_status'))
                                <div class="col-xl-4 col-md-6 reveal">
                                    <div class="pricing__card">
                                        <img class="sparkle__sp" src="{{ asset($activeTemplateTrue . 'images/sparkle-outline.svg') }}" alt="image">
                                        <div class="pricing__topbar">
                                            <span class="bg--pink"><img src="{{ asset($activeTemplateTrue . 'images/sparkle.svg') }}" alt="image"></span>
                                            <h5>@lang('Free Plan')</h5>
                                            <p>{{ gs('featured_text') }}</p>
                                        </div>
                                        <div class="pricing__include">
                                            <span>@lang('What\'s Included')</span>
                                        </div>
                                        <div class="pricing__content">
                                            <ul>
                                                <li>
                                                    <i class="fa-solid fa-circle-check text--success"></i> {{ gs('schedule_post_count') }} @lang('Social Post')
                                                </li>
                                                <li>
                                                    <i class="fa-solid fa-circle-check text--success"></i> {{ gs('connected_profile') }} @lang('Social Profile Connection')
                                                </li>

                                                @php
                                                    $platformBadgeClasses = [
                                                        'facebook'  => 'bg--facebook',
                                                        'instagram' => 'bg--instagram',
                                                        'linkedin'  => 'bg--linkedin',
                                                        'twitter'   => 'bg--twitter',
                                                        'tiktok'    => 'bg--tiktok',
                                                        'youtube'   => 'bg--youtube',
                                                    ];
                                                    $activePlatforms = getActivePlatformNames();
                                                @endphp

                                                @if(count($activePlatforms) > 0)
                                                <li>
                                                    <i class="fa-solid fa-circle-check text--success"></i> @lang('Platform Access')
                                                    <div class="d-flex flex-wrap gap-2 mt-2">
                                                        @forelse($activePlatforms as $platform)
                                                            @php
                                                                $key = strtolower(trim($platform));
                                                                $badgeClass = $platformBadgeClasses[$key] ?? 'bg--default';
                                                            @endphp
                                                            <span class="badge {{ $badgeClass }} custom--badge">
                                                                {{ ucfirst($platform) }}
                                                            </span>
                                                        @empty
                                                            <span class="text-muted">@lang('No platforms available')</span>
                                                        @endforelse
                                                    </div>
                                                </li>
                                                @endif

                                                {{-- Step 12: Overflow wrapper — extra features hidden by default on mobile --}}
                                                @php
                                                    $gContents = is_array(gs('plan_contents')) ? gs('plan_contents') : json_decode(gs('plan_contents'), true);
                                                @endphp
                                                @if(!empty($gContents))
                                                <div class="pricing__features-overflow">
                                                    @forelse($gContents as $gdata)
                                                        <li><i class="fa-solid fa-circle-check text--success"></i> {{ __($gdata) }}</li>
                                                    @empty
                                                    @endforelse
                                                </div>
                                                <button class="pricing__expand-btn" type="button" aria-expanded="false">
                                                    @lang('Show all features') &darr;
                                                </button>
                                                @endif
                                            </ul>

                                            @if(auth()->user())
                                            <a href="{{ auth()->user()->free_plan_used ? 'javascript:void(0)' : route('user.free.plan.subscription') }}" class="btn btn-outline--base w-100 pricing__cta-btn" data-plan-name="@lang('Free Plan')">{{ auth()->user()->free_plan_used ? __('SUBSCRIBED') : __('SUBSCRIBE NOW') }}</a>
                                            @else
                                            <a href="{{ route('user.free.plan.subscription') }}" class="btn btn-outline--base w-100 pricing__cta-btn" data-plan-name="@lang('Free Plan')">@lang('SUBSCRIBE NOW')</a>
                                            @endif

                                            {{-- Step 15: Reassurance micro-copy --}}
                                            <p class="pricing__reassurance">@lang('No credit card required · Cancel anytime')</p>
                                        </div>
                                    </div>
                                </div>
                                @endif


                                @forelse($plans->where('type', Status::PLAN_MONTHLY) as $index => $plan)
                                @php
                                $colors = ['bg--success', 'bg--danger', 'bg--warning', 'bg--pink', 'bg--primary'];
                                $dotClass = $colors[$index % count($colors)];
                                @endphp

                                <div class="col-xl-4 col-md-6 reveal">
                                    <div class="pricing__card{{ $plan->feature_status ? ' pricing__card--featured' : '' }}">
                                        @if($plan->feature_status)
                                            <span class="pricing__label">@lang('Popular')</span>
                                        @endif
                                        <img class="sparkle__sp" src="{{ asset($activeTemplateTrue . 'images/sparkle-outline.svg') }}" alt="image">
                                        <div class="pricing__topbar">
                                            <span class="{{ $index ? $dotClass : 'bg--info' }}"><img src="{{ asset($activeTemplateTrue . 'images/sparkle.svg') }}" alt="image"></span>
                                            <h5>{{ __($plan->name) }}</h5>
                                            <p>{{ __($plan->short_description) }}</p>
                                            <h3>{{ __($general->cur_sym) }}{{ showAmount($plan->price, 2) }}<span>/{{ $plan->type == 1 ? trans('mon') : trans('yer') }}</span></h3>
                                        </div>
                                        <div class="pricing__include">
                                            <span>@lang('What\'s Included')</span>
                                        </div>
                                        <div class="pricing__content">
                                            <ul>
                                                <li>
                                                    <i class="fa-solid fa-circle-check text--success"></i> {{ $plan->schedule_post }} @lang('Social Post')
                                                </li>
                                                <li>
                                                    <i class="fa-solid fa-circle-check text--success"></i> {{ $plan->connected_profile }} @lang('Social Profile Connection')
                                                </li>

                                                @php
                                                    $platforms = getPlatformNames($plan->platform_access);
                                                    $platformBadgeClasses = [
                                                        'facebook'  => 'bg--facebook',
                                                        'instagram' => 'bg--instagram',
                                                        'linkedin'  => 'bg--linkedin',
                                                        'twitter'   => 'bg--twitter',
                                                        'tiktok'    => 'bg--tiktok',
                                                        'youtube'   => 'bg--youtube',
                                                    ];
                                                @endphp

                                                @if(count($platforms) > 0)
                                                <li>
                                                    <i class="fa-solid fa-circle-check text--success"></i> @lang('Platform Access')
                                                    <div class="d-flex flex-wrap gap-2 mt-2">
                                                        @forelse($platforms as $platform)
                                                            @php
                                                                $key = strtolower(trim($platform));
                                                                $badgeClass = $platformBadgeClasses[$key] ?? 'bg--default';
                                                            @endphp
                                                            <span class="badge {{ $badgeClass }} custom--badge">
                                                                {{ ucfirst($platform) }}
                                                            </span>
                                                        @empty
                                                            <span class="text-muted">@lang('No platforms available')</span>
                                                        @endforelse
                                                    </div>
                                                </li>
                                                @endif

                                                {{-- Item 4 always visible: schedule status --}}
                                                @if($plan->schedule_status)
                                                    <li><i class="fa-solid fa-circle-check text--success"></i> @lang('Schedule posting available')</li>
                                                @else
                                                    <li><i class="fa-solid fa-circle-xmark text--danger"></i> @lang('Schedule posting not available')</li>
                                                @endif

                                                {{-- Step 12: Overflow wrapper — AI + custom features hidden by default on mobile --}}
                                                <div class="pricing__features-overflow">
                                                    @if($plan->ai_assistant_status)
                                                        <li><i class="fa-solid fa-circle-check text--success"></i> @lang('Generate ') {{ $plan->generated_content_count }} @lang('content via AI')</li>
                                                    @else
                                                        <li><i class="fa-solid fa-circle-xmark text--danger"></i> @lang('AI Assistant not available')</li>
                                                    @endif

                                                    @php
                                                        $contents = is_array($plan->contents) ? $plan->contents : json_decode($plan->contents, true);
                                                    @endphp

                                                    @forelse($contents as $data)
                                                        <li><i class="fa-solid fa-circle-check text--success"></i> {{ __($data) }}</li>
                                                    @empty
                                                    @endforelse
                                                </div>
                                                <button class="pricing__expand-btn" type="button" aria-expanded="false">
                                                    @lang('Show all features') &darr;
                                                </button>
                                            </ul>

                                            @if(auth()->check() && auth()->user()->plan_id == $plan->id)
                                                <span class="btn btn-outline--base w-100 pricing__cta-btn" data-plan-name="{{ __($plan->name) }}">@lang('SUBSCRIBED')</span>
                                            @else
                                                <a href="{{ route('user.plan.payment', $plan->id) }}" class="btn btn-outline--base w-100 pricing__cta-btn" data-plan-name="{{ __($plan->name) }}">@lang('SUBSCRIBE NOW')</a>
                                            @endif

                                            {{-- Step 15: Reassurance micro-copy --}}
                                            <p class="pricing__reassurance">@lang('No credit card required · Cancel anytime')</p>

                                            {{-- Step 16: Money-back guarantee chip (paid plans only) --}}
                                            <div class="pricing__guarantee">
                                                <i class="fa-solid fa-shield-halved"></i> @lang('14-day money-back guarantee')
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                @empty
                                {{-- Step 20: Skeleton placeholder when no plans exist --}}
                                <div class="pricing__skeleton"></div>
                                <div class="pricing__skeleton"></div>
                                <div class="pricing__skeleton"></div>
                                @endforelse

                            </div>
                        </div>

                        <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab" tabindex="0">
                            <div class="row g-4 justify-content-center pricing__card-row" id="pricing-row-yearly">
                                @forelse($plans->where('type', Status::PLAN_YEARLY) as $index => $plan)

                                @php
                                    $colors = ['bg--success', 'bg--danger', 'bg--warning', 'bg--pink', 'bg--primary'];
                                    $dotClass = $colors[$index % count($colors)];
                                @endphp

                                <div class="col-xl-4 col-md-6 reveal">
                                    <div class="pricing__card{{ $plan->feature_status ? ' pricing__card--featured' : '' }}">
                                        @if($plan->feature_status)
                                            <span class="pricing__label">@lang('Popular')</span>
                                        @endif
                                        <img class="sparkle__sp" src="{{ asset($activeTemplateTrue . 'images/sparkle-outline.svg') }}" alt="image">
                                        <div class="pricing__topbar">
                                            <span class="{{ $index ? $dotClass : 'bg--info' }}"><img src="{{ asset($activeTemplateTrue . 'images/sparkle.svg') }}" alt="@lang('Image')"></span>
                                            <h5>{{ __($plan->name) }}</h5>
                                            <p>{{ __($plan->short_description) }}</p>
                                            <h3>{{ __($general->cur_sym) }}{{ showAmount($plan->price, 2) }}<span>/{{ $plan->type == 1 ? trans('mon') : trans('yer') }}</span></h3>
                                        </div>
                                        <div class="pricing__include">
                                            <span>@lang('What\'s Included')</span>
                                        </div>
                                        <div class="pricing__content">
                                            <ul>
                                                <li>
                                                    <i class="fa-solid fa-circle-check text--success"></i> {{ $plan->schedule_post }} @lang('Social Post')
                                                </li>
                                                <li>
                                                    <i class="fa-solid fa-circle-check text--success"></i> {{ $plan->connected_profile }} @lang('Social Profile Connection')
                                                </li>

                                                @php
                                                    $platforms = getPlatformNames($plan->platform_access);
                                                    $platformBadgeClasses = [
                                                        'facebook'  => 'bg--facebook',
                                                        'instagram' => 'bg--instagram',
                                                        'linkedin'  => 'bg--linkedin',
                                                        'twitter'   => 'bg--twitter',
                                                        'tiktok'    => 'bg--tiktok',
                                                        'youtube'   => 'bg--youtube',
                                                    ];
                                                @endphp

                                                @if(count($platforms) > 0)
                                                <li>
                                                    <i class="fa-solid fa-circle-check text--success"></i> @lang('Platform Access')
                                                    <div class="d-flex flex-wrap gap-2 mt-2">
                                                        @forelse($platforms as $platform)
                                                            @php
                                                                $key = strtolower(trim($platform));
                                                                $badgeClass = $platformBadgeClasses[$key] ?? 'bg--default';
                                                            @endphp
                                                            <span class="badge {{ $badgeClass }} custom--badge">
                                                                {{ ucfirst($platform) }}
                                                            </span>
                                                        @empty
                                                            <span class="text-muted">@lang('No platforms available')</span>
                                                        @endforelse
                                                    </div>
                                                </li>
                                                @endif

                                                {{-- Item 4 always visible: schedule status --}}
                                                @if($plan->schedule_status)
                                                    <li><i class="fa-solid fa-circle-check text--success"></i> @lang('Schedule posting available')</li>
                                                @else
                                                    <li><i class="fa-solid fa-circle-xmark text--danger"></i> @lang('Schedule posting not available')</li>
                                                @endif

                                                {{-- Step 12: Overflow wrapper for yearly plans — AI + custom only --}}
                                                <div class="pricing__features-overflow">
                                                    @if($plan->ai_assistant_status)
                                                        <li><i class="fa-solid fa-circle-check text--success"></i> @lang('Generate ') {{ $plan->generated_content_count }} @lang('content via AI')</li>
                                                    @else
                                                        <li><i class="fa-solid fa-circle-xmark text--danger"></i> @lang('AI Assistant not available')</li>
                                                    @endif

                                                    @php
                                                        $contents = is_array($plan->contents) ? $plan->contents : json_decode($plan->contents, true);
                                                    @endphp

                                                    @forelse($contents as $data)
                                                        <li><i class="fa-solid fa-circle-check text--success"></i> {{ __($data) }}</li>
                                                    @empty
                                                    @endforelse
                                                </div>
                                                <button class="pricing__expand-btn" type="button" aria-expanded="false">
                                                    @lang('Show all features') &darr;
                                                </button>
                                            </ul>

                                            @if(auth()->check() && auth()->user()->plan_id == $plan->id)
                                                <span class="btn btn-outline--base w-100 pricing__cta-btn" data-plan-name="{{ __($plan->name) }}">@lang('SUBSCRIBED')</span>
                                            @else
                                                <a href="{{ route('user.plan.payment', $plan->id) }}" class="btn btn-outline--base w-100 pricing__cta-btn" data-plan-name="{{ __($plan->name) }}">@lang('SUBSCRIBE NOW')</a>
                                            @endif

                                            {{-- Step 15: Reassurance micro-copy --}}
                                            <p class="pricing__reassurance">@lang('No credit card required · Cancel anytime')</p>

                                            {{-- Step 16: Money-back guarantee chip (paid plans only) --}}
                                            <div class="pricing__guarantee">
                                                <i class="fa-solid fa-shield-halved"></i> @lang('14-day money-back guarantee')
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                @empty
                                {{-- Step 20: Skeleton placeholder when no yearly plans exist --}}
                                <div class="pricing__skeleton"></div>
                                <div class="pricing__skeleton"></div>
                                <div class="pricing__skeleton"></div>
                                @endforelse

                            </div>
                        </div>
                    </div>

                    {{-- Step 7: Dot/pill progress indicators --}}
                    <div class="pricing__dots" id="pricing-dots" aria-hidden="true"></div>

                </div>
            </div>
        </div>
    </div>

    {{-- Step 17: Sticky bottom CTA bar --}}
    <div class="pricing__sticky-cta" id="pricing-sticky-cta" aria-hidden="true">
        <span class="pricing__sticky-cta__name"></span>
        <a class="btn pricing__sticky-cta__btn" href="#">@lang('Get Started')</a>
    </div>
</section>

    @if($sections->secs != null)
        @foreach(json_decode($sections->secs) as $sec)
            @includeIf('Template::sections.'.$sec)
        @endforeach
    @endif
@endsection

@push('script')
<script>
(function () {
    'use strict';

    var isMobile = window.matchMedia('(max-width: 767px)');

    // ── Step 7 + 8: Dots + auto-scroll to featured card ──────────────────
    function initCarousel(tabPaneId, rowId) {
        var pane = document.getElementById(tabPaneId);
        var row  = document.getElementById(rowId);
        if (!pane || !row) return;

        var cards = Array.from(row.querySelectorAll('.col-xl-4, .col-md-6'));
        var dotsContainer = document.getElementById('pricing-dots');

        function buildDots() {
            if (!isMobile.matches || !dotsContainer) return;
            dotsContainer.innerHTML = '';
            cards.forEach(function (_, i) {
                var dot = document.createElement('span');
                dot.className = 'pricing__dot' + (i === 0 ? ' pricing__dot--active' : '');
                dotsContainer.appendChild(dot);
            });
        }

        function updateDots() {
            if (!isMobile.matches || !dotsContainer) return;
            var dots = dotsContainer.querySelectorAll('.pricing__dot');
            var rowRect = row.getBoundingClientRect();
            cards.forEach(function (card, i) {
                var rect = card.getBoundingClientRect();
                var cardCenter = rect.left + rect.width / 2;
                var rowCenter  = rowRect.left + rowRect.width / 2;
                if (Math.abs(cardCenter - rowCenter) < rect.width * 0.5) {
                    dots.forEach(function (d) { d.classList.remove('pricing__dot--active'); });
                    if (dots[i]) dots[i].classList.add('pricing__dot--active');
                }
            });
        }

        buildDots();
        row.addEventListener('scroll', updateDots, { passive: true });

        // Step 8: auto-scroll to featured card on mobile
        function scrollToFeatured() {
            if (!isMobile.matches) return;
            var featured = pane.querySelector('.pricing__card--featured');
            if (featured) {
                featured.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
            }
        }

        if (pane.classList.contains('active')) {
            buildDots();
            setTimeout(scrollToFeatured, 200);
        }

        return { buildDots: buildDots, scrollToFeatured: scrollToFeatured };
    }

    var monthly = initCarousel('pills-home',    'pricing-row-monthly');
    var yearly  = initCarousel('pills-profile', 'pricing-row-yearly');

    // Re-init dots + auto-scroll when tab switches
    var tabBtns = document.querySelectorAll('[data-bs-target="#pills-profile"], [data-bs-target="#pills-home"]');
    tabBtns.forEach(function (btn) {
        btn.addEventListener('shown.bs.tab', function () {
            var isYearly = btn.dataset.bsTarget === '#pills-profile';
            if (isYearly && yearly)  { yearly.buildDots();  setTimeout(yearly.scrollToFeatured,  200); }
            if (!isYearly && monthly){ monthly.buildDots(); setTimeout(monthly.scrollToFeatured, 200); }
        });
    });

    // ── Step 12: Collapsible feature list expanders ───────────────────────
    document.querySelectorAll('.pricing__expand-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var overflow = btn.previousElementSibling;
            if (!overflow || !overflow.classList.contains('pricing__features-overflow')) return;
            var isOpen = btn.getAttribute('aria-expanded') === 'true';
            if (isOpen) {
                overflow.style.maxHeight = '0';
                btn.setAttribute('aria-expanded', 'false');
                btn.innerHTML = '@lang("Show all features") &darr;';
            } else {
                overflow.style.maxHeight = overflow.scrollHeight + 'px';
                btn.setAttribute('aria-expanded', 'true');
                btn.innerHTML = '@lang("Show fewer features") &uarr;';
            }
        });
    });

    // ── Step 17: Sticky bottom CTA bar ────────────────────────────────────
    var stickyBar = document.getElementById('pricing-sticky-cta');

    if (stickyBar && isMobile.matches) {
        var stickyName = stickyBar.querySelector('.pricing__sticky-cta__name');
        var stickyBtn  = stickyBar.querySelector('.pricing__sticky-cta__btn');
        var ctaBtns    = document.querySelectorAll('.pricing__cta-btn');

        function showSticky(btn) {
            var planName = btn.dataset.planName || '';
            var href     = btn.getAttribute('href') || '#';
            stickyName.textContent = planName;
            stickyBtn.href = href;
            stickyBar.classList.add('is-visible');
            stickyBar.setAttribute('aria-hidden', 'false');
        }

        function hideSticky() {
            stickyBar.classList.remove('is-visible');
            stickyBar.setAttribute('aria-hidden', 'true');
        }

        var observers = [];
        ctaBtns.forEach(function (btn) {
            var obs = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    // Show sticky only when the CTA has been scrolled PAST (above viewport: bottom < 0).
                    // Hide when it is visible again or when it hasn't been reached yet (below viewport).
                    if (!entry.isIntersecting && entry.boundingClientRect.bottom < 0) {
                        showSticky(btn);
                    } else {
                        hideSticky();
                    }
                });
            }, { threshold: 0 });
            obs.observe(btn);
            observers.push(obs);
        });
    }

})();
</script>
@endpush
