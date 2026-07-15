@extends('Template::layouts.frontend')
@section('content')

@php
    $hasMonthly = $plans->where('type', Status::PLAN_MONTHLY)->count() > 0 || gs('free_post_status');
    $hasYearly  = $plans->where('type', Status::PLAN_YEARLY)->count() > 0;
    $showToggle = $hasMonthly && $hasYearly;
    // Default active tab: monthly if it has plans, otherwise yearly
    $defaultTab = $hasMonthly ? 'monthly' : 'yearly';
@endphp

{{-- ═══════════════════════════════════════════════════════════════════════
     PRICING HERO — full-bleed image, scrim, headline, toggle at bottom
     ═══════════════════════════════════════════════════════════════════════ --}}
<section class="pricing__hero">
    <div class="pricing__hero__media">
        <img src="{{ asset($activeTemplateTrue . 'images/pricing/hero.jpg') }}" alt="Social media creator">
    </div>
    <div class="pricing__hero__scrim"></div>
    <div class="pricing__hero__inner">
        <div class="container">
            <div class="pricing__hero__content">
                <span class="pricing__hero__overline">SOCIAL MEDIA MANAGEMENT</span>
                <h1 class="pricing__hero__headline">Scale Your Social&nbsp;Media.<br>Dominate Every Platform.</h1>
                <p class="pricing__hero__sub">Simple, transparent pricing for creators and teams of every&nbsp;size. No hidden fees. Cancel anytime.</p>

                {{-- Monthly / Yearly toggle — hidden when only one plan type exists --}}
                @if($showToggle)
                <div class="pricing__wrap">
                    <ul class="nav nav-pills custom--tab pricing-toggle pricing-toggle--hero" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link {{ $defaultTab === 'monthly' ? 'active' : '' }}" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="{{ $defaultTab === 'monthly' ? 'true' : 'false' }}">@lang('Monthly')</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link {{ $defaultTab === 'yearly' ? 'active' : '' }}" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="{{ $defaultTab === 'yearly' ? 'true' : 'false' }}">@lang('Yearly') <span class="pricing-toggle__save">@lang('Save 20%')</span></button>
                        </li>
                    </ul>
                </div>
                @endif

                {{-- Trust micro-line --}}
                <p class="pricing__hero__trust">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="#B89A68" aria-hidden="true"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    4.9 rated &nbsp;&middot;&nbsp; 2,300+ creators &nbsp;&middot;&nbsp; 14-day money-back guarantee
                </p>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════════════════
     VALUE-PROP TRUSTBAR
     ═══════════════════════════════════════════════════════════════════════ --}}
<div class="pricing__trustbar">
    <div class="container">
        <div class="pricing__trustbar__inner">
            <div class="pricing__trustbar__item">
                <svg class="pricing__trustbar__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                <div>
                    <strong>4.9 &#9733; Rated</strong>
                    <span>by 2,300+ creators</span>
                </div>
            </div>
            <div class="pricing__trustbar__sep" aria-hidden="true"></div>
            <div class="pricing__trustbar__item">
                <svg class="pricing__trustbar__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                <div>
                    <strong>Cancel Anytime</strong>
                    <span>No long-term commitment</span>
                </div>
            </div>
            <div class="pricing__trustbar__sep" aria-hidden="true"></div>
            <div class="pricing__trustbar__item">
                <svg class="pricing__trustbar__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                <div>
                    <strong>14-Day Money-Back</strong>
                    <span>Risk-free guarantee</span>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════════════════════
     PRICING CARDS — light cream background, white cards
     ═══════════════════════════════════════════════════════════════════════ --}}
<section class="pricing__cards-section">
    <div class="container">
        <div class="tab-content" id="pills-tabContent">

            {{-- ── MONTHLY TAB ── --}}
            <div class="tab-pane fade{{ $defaultTab === 'monthly' ? ' show active' : '' }}" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab" tabindex="0">
                <div class="row g-4 justify-content-center pricing__card-row" id="pricing-row-monthly">

                    @if(gs('free_post_status'))
                    <div class="col-xl-4 col-md-6 reveal">
                        <div class="pricing__card">
                            <div class="pricing__topbar">
                                <span class="pricing__plan-dot pricing__plan-dot--free"></span>
                                <h5>@lang('Free Plan')</h5>
                                <p>{{ gs('featured_text') }}</p>
                                <div class="pricing__price">
                                    <h3>@lang('Free')</h3>
                                </div>
                            </div>
                            <div class="pricing__include">
                                <span>@lang('What\'s Included')</span>
                            </div>
                            <div class="pricing__content">
                                <ul>
                                    <li>
                                        <i class="fa-solid fa-circle-check pricing__check"></i> {{ gs('schedule_post_count') }} @lang('Scheduled Posts per Month')
                                    </li>
                                    <li>
                                        <i class="fa-solid fa-circle-check pricing__check"></i> {{ gs('connected_profile') }} @lang('Connected Social Profiles')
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
                                        <i class="fa-solid fa-circle-check pricing__check"></i> @lang('Platform Access')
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

                                    @php
                                        $gContents = is_array(gs('plan_contents')) ? gs('plan_contents') : json_decode(gs('plan_contents'), true);
                                    @endphp
                                    @if(!empty($gContents))
                                    <div class="pricing__features-overflow">
                                        @forelse($gContents as $gdata)
                                            <li><i class="fa-solid fa-circle-check pricing__check"></i> {{ __($gdata) }}</li>
                                        @empty
                                        @endforelse
                                    </div>
                                    <button class="pricing__expand-btn" type="button" aria-expanded="false">
                                        @lang('Show all features') &darr;
                                    </button>
                                    @endif
                                </ul>

                                @if(auth()->user())
                                <a href="{{ auth()->user()->free_plan_used ? 'javascript:void(0)' : route('user.free.plan.subscription') }}" class="btn pricing__cta-btn pricing__cta-btn--outline w-100" data-plan-name="@lang('Free Plan')">{{ auth()->user()->free_plan_used ? __('SUBSCRIBED') : __('GET STARTED FREE') }}</a>
                                @else
                                <a href="{{ route('user.free.plan.subscription') }}" class="btn pricing__cta-btn pricing__cta-btn--outline w-100" data-plan-name="@lang('Free Plan')">@lang('GET STARTED FREE')</a>
                                @endif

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
                                <span class="pricing__label">@lang('Most Popular')</span>
                            @endif
                            <div class="pricing__topbar">
                                <span class="pricing__plan-dot {{ $index ? $dotClass : 'bg--info' }}"></span>
                                <h5>{{ __($plan->name) }}</h5>
                                <p>{{ __($plan->short_description) }}</p>
                                <div class="pricing__price">
                                    <h3>{{ __($general->cur_sym) }}{{ showAmount($plan->price, 2) }}<span>/{{ $plan->type == 1 ? trans('mon') : trans('yer') }}</span></h3>
                                </div>
                            </div>
                            <div class="pricing__include">
                                <span>@lang('What\'s Included')</span>
                            </div>
                            <div class="pricing__content">
                                <ul>
                                    <li>
                                        <i class="fa-solid fa-circle-check pricing__check"></i> {{ $plan->schedule_post }} @lang('Scheduled Posts per Month')
                                    </li>
                                    <li>
                                        <i class="fa-solid fa-circle-check pricing__check"></i> {{ $plan->connected_profile }} @lang('Connected Social Profiles')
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
                                        <i class="fa-solid fa-circle-check pricing__check"></i> @lang('Platforms Supported')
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

                                    @if($plan->schedule_status)
                                        <li><i class="fa-solid fa-circle-check pricing__check"></i> @lang('Scheduled Publishing')</li>
                                    @else
                                        <li><i class="fa-solid fa-circle-xmark pricing__cross"></i> @lang('Scheduled Publishing not available')</li>
                                    @endif

                                    <div class="pricing__features-overflow">
                                        @if($plan->ai_assistant_status)
                                            <li><i class="fa-solid fa-circle-check pricing__check"></i> @lang('AI Caption Generation') &mdash; {{ $plan->generated_content_count }} @lang('credits')</li>
                                        @else
                                            <li><i class="fa-solid fa-circle-xmark pricing__cross"></i> @lang('AI Caption Generation not available')</li>
                                        @endif

                                        @php
                                            $contents = is_array($plan->contents) ? $plan->contents : json_decode($plan->contents, true);
                                        @endphp

                                        @forelse($contents as $data)
                                            <li><i class="fa-solid fa-circle-check pricing__check"></i> {{ __($data) }}</li>
                                        @empty
                                        @endforelse
                                    </div>
                                    <button class="pricing__expand-btn" type="button" aria-expanded="false">
                                        @lang('Show all features') &darr;
                                    </button>
                                </ul>

                                @if(auth()->check() && auth()->user()->plan_id == $plan->id)
                                    <span class="btn pricing__cta-btn pricing__cta-btn--outline w-100" data-plan-name="{{ __($plan->name) }}">@lang('SUBSCRIBED')</span>
                                @else
                                    <a href="{{ route('user.plan.payment', $plan->id) }}" class="btn w-100 {{ $plan->feature_status ? 'pricing__cta-btn--gold' : 'pricing__cta-btn pricing__cta-btn--outline' }}" data-plan-name="{{ __($plan->name) }}">@lang('GET STARTED')</a>
                                @endif

                                <p class="pricing__reassurance">@lang('No credit card required · Cancel anytime')</p>

                                <div class="pricing__guarantee">
                                    <i class="fa-solid fa-shield-halved"></i> @lang('14-day money-back guarantee')
                                </div>
                            </div>
                        </div>
                    </div>

                    @empty
                    <div class="pricing__skeleton"></div>
                    <div class="pricing__skeleton"></div>
                    <div class="pricing__skeleton"></div>
                    @endforelse

                </div>
            </div>

            {{-- ── YEARLY TAB ── --}}
            <div class="tab-pane fade{{ $defaultTab === 'yearly' ? ' show active' : '' }}" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab" tabindex="0">
                <div class="row g-4 justify-content-center pricing__card-row" id="pricing-row-yearly">
                    @forelse($plans->where('type', Status::PLAN_YEARLY) as $index => $plan)

                    @php
                        $colors = ['bg--success', 'bg--danger', 'bg--warning', 'bg--pink', 'bg--primary'];
                        $dotClass = $colors[$index % count($colors)];
                    @endphp

                    <div class="col-xl-4 col-md-6 reveal">
                        <div class="pricing__card{{ $plan->feature_status ? ' pricing__card--featured' : '' }}">
                            @if($plan->feature_status)
                                <span class="pricing__label">@lang('Most Popular')</span>
                            @endif
                            <div class="pricing__topbar">
                                <span class="pricing__plan-dot {{ $index ? $dotClass : 'bg--info' }}"></span>
                                <h5>{{ __($plan->name) }}</h5>
                                <p>{{ __($plan->short_description) }}</p>
                                <div class="pricing__price">
                                    <h3>{{ __($general->cur_sym) }}{{ showAmount($plan->price, 2) }}<span>/{{ $plan->type == 1 ? trans('mon') : trans('yer') }}</span></h3>
                                </div>
                            </div>
                            <div class="pricing__include">
                                <span>@lang('What\'s Included')</span>
                            </div>
                            <div class="pricing__content">
                                <ul>
                                    <li>
                                        <i class="fa-solid fa-circle-check pricing__check"></i> {{ $plan->schedule_post }} @lang('Scheduled Posts per Month')
                                    </li>
                                    <li>
                                        <i class="fa-solid fa-circle-check pricing__check"></i> {{ $plan->connected_profile }} @lang('Connected Social Profiles')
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
                                        <i class="fa-solid fa-circle-check pricing__check"></i> @lang('Platforms Supported')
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

                                    @if($plan->schedule_status)
                                        <li><i class="fa-solid fa-circle-check pricing__check"></i> @lang('Scheduled Publishing')</li>
                                    @else
                                        <li><i class="fa-solid fa-circle-xmark pricing__cross"></i> @lang('Scheduled Publishing not available')</li>
                                    @endif

                                    <div class="pricing__features-overflow">
                                        @if($plan->ai_assistant_status)
                                            <li><i class="fa-solid fa-circle-check pricing__check"></i> @lang('AI Caption Generation') &mdash; {{ $plan->generated_content_count }} @lang('credits')</li>
                                        @else
                                            <li><i class="fa-solid fa-circle-xmark pricing__cross"></i> @lang('AI Caption Generation not available')</li>
                                        @endif

                                        @php
                                            $contents = is_array($plan->contents) ? $plan->contents : json_decode($plan->contents, true);
                                        @endphp

                                        @forelse($contents as $data)
                                            <li><i class="fa-solid fa-circle-check pricing__check"></i> {{ __($data) }}</li>
                                        @empty
                                        @endforelse
                                    </div>
                                    <button class="pricing__expand-btn" type="button" aria-expanded="false">
                                        @lang('Show all features') &darr;
                                    </button>
                                </ul>

                                @if(auth()->check() && auth()->user()->plan_id == $plan->id)
                                    <span class="btn pricing__cta-btn pricing__cta-btn--outline w-100" data-plan-name="{{ __($plan->name) }}">@lang('SUBSCRIBED')</span>
                                @else
                                    <a href="{{ route('user.plan.payment', $plan->id) }}" class="btn w-100 {{ $plan->feature_status ? 'pricing__cta-btn--gold' : 'pricing__cta-btn pricing__cta-btn--outline' }}" data-plan-name="{{ __($plan->name) }}">@lang('GET STARTED')</a>
                                @endif

                                <p class="pricing__reassurance">@lang('No credit card required · Cancel anytime')</p>

                                <div class="pricing__guarantee">
                                    <i class="fa-solid fa-shield-halved"></i> @lang('14-day money-back guarantee')
                                </div>
                            </div>
                        </div>
                    </div>

                    @empty
                    <div class="pricing__skeleton"></div>
                    <div class="pricing__skeleton"></div>
                    <div class="pricing__skeleton"></div>
                    @endforelse

                </div>
            </div>
        </div>

        {{-- Dot/pill progress indicators (mobile carousel) --}}
        <div class="pricing__dots" id="pricing-dots" aria-hidden="true"></div>

    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════════════════
     PLATFORM COVERAGE STRIP
     ═══════════════════════════════════════════════════════════════════════ --}}
<div class="pricing__platforms">
    <div class="container">
        <p class="pricing__platforms__label">Works with every major platform</p>
        <div class="pricing__platforms__logos">
            <div class="pricing__platform-item">
                <img src="{{ asset('assets/images/frontend/social/instagram.png') }}" alt="Instagram">
                <span>Instagram</span>
            </div>
            <div class="pricing__platform-item">
                <img src="{{ asset('assets/images/frontend/social/tiktok.png') }}" alt="TikTok">
                <span>TikTok</span>
            </div>
            <div class="pricing__platform-item">
                <img src="{{ asset('assets/images/frontend/social/linkedin.png') }}" alt="LinkedIn">
                <span>LinkedIn</span>
            </div>
            <div class="pricing__platform-item">
                <img src="{{ asset('assets/images/frontend/social/facebook.png') }}" alt="Facebook">
                <span>Facebook</span>
            </div>
            <div class="pricing__platform-item">
                <img src="{{ asset('assets/images/frontend/social/x.png') }}" alt="X / Twitter">
                <span>X</span>
            </div>
            <div class="pricing__platform-item">
                <img src="{{ asset('assets/images/frontend/social/youtube.png') }}" alt="YouTube">
                <span>YouTube</span>
            </div>
        </div>
    </div>
</div>

{{-- ═══════════════════════════════════════════════════════════════════════
     FEATURE COMPARISON TABLE
     Only rendered when there is at least one monthly plan or the free plan
     is active; otherwise the table would display with only the "Features"
     header column and no data columns, which looks broken.
     ═══════════════════════════════════════════════════════════════════════ --}}
@php $monthlyPlansForTable = $plans->where('type', Status::PLAN_MONTHLY)->sortBy('price'); @endphp
@if($monthlyPlansForTable->isNotEmpty() || gs('free_post_status'))
<section class="pricing__compare">
    <div class="container">
        <div class="pricing__compare__head">
            <span class="pricing__compare__overline">SIDE-BY-SIDE BREAKDOWN</span>
            <h2 class="pricing__compare__title">Compare All Plans</h2>
            <p class="pricing__compare__sub">Everything you need to choose the right plan — no surprises.</p>
        </div>

        <div class="pricing__compare__scroll-wrap">
            <table class="pricing__compare__table">
                <thead>
                    <tr>
                        <th class="pricing__compare__label-col" scope="col">Features</th>

                        @if(gs('free_post_status'))
                        <th class="pricing__compare__plan-col" scope="col">
                            <span class="pricing__compare__plan-name">Free</span>
                            <span class="pricing__compare__plan-price">$0<small>/mo</small></span>
                        </th>
                        @endif

                        @foreach($plans->where('type', Status::PLAN_MONTHLY)->sortBy('price') as $cmpPlan)
                        <th class="pricing__compare__plan-col{{ $cmpPlan->feature_status ? ' pricing__compare__plan-col--featured' : '' }}" scope="col">
                            @if($cmpPlan->feature_status)
                                <span class="pricing__compare__popular-badge">Most Popular</span>
                            @endif
                            <span class="pricing__compare__plan-name">{{ __($cmpPlan->name) }}</span>
                            <span class="pricing__compare__plan-price">{{ $general->cur_sym }}{{ showAmount($cmpPlan->price, 0) }}<small>/mo</small></span>
                        </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>

                    {{-- ── Row: Scheduled Posts/Month (always shown — DB field) ─── --}}
                    <tr class="pricing__compare__row pricing__compare__row--numeric">
                        <td class="pricing__compare__label-col">
                            <span class="pricing__compare__feature-name">Scheduled Posts/Month</span>
                        </td>
                        @if(gs('free_post_status'))
                        <td class="pricing__compare__cell">
                            <span class="pricing__compare__num">{{ gs('schedule_post_count') }}</span>
                        </td>
                        @endif
                        @foreach($plans->where('type', Status::PLAN_MONTHLY)->sortBy('price') as $cmpPlan)
                        <td class="pricing__compare__cell{{ $cmpPlan->feature_status ? ' pricing__compare__cell--featured' : '' }}">
                            <span class="pricing__compare__num">{{ number_format($cmpPlan->schedule_post) }}</span>
                        </td>
                        @endforeach
                    </tr>

                    {{-- ── Row: Connected Profiles (always shown — DB field) ──────── --}}
                    <tr class="pricing__compare__row pricing__compare__row--numeric">
                        <td class="pricing__compare__label-col">
                            <span class="pricing__compare__feature-name">Connected Profiles</span>
                        </td>
                        @if(gs('free_post_status'))
                        <td class="pricing__compare__cell">
                            <span class="pricing__compare__num">{{ gs('connected_profile') }}</span>
                        </td>
                        @endif
                        @foreach($plans->where('type', Status::PLAN_MONTHLY)->sortBy('price') as $cmpPlan)
                        <td class="pricing__compare__cell{{ $cmpPlan->feature_status ? ' pricing__compare__cell--featured' : '' }}">
                            <span class="pricing__compare__num">{{ number_format($cmpPlan->connected_profile) }}</span>
                        </td>
                        @endforeach
                    </tr>

                    {{-- ── Dynamic feature rows — driven by plan_feature_rows table ─ --}}
                    @php $cmpMonthlyPlans = $plans->where('type', Status::PLAN_MONTHLY)->sortBy('price'); @endphp
                    @foreach($featureRows as $fRow)
                    @php
                        $isLastRow = $loop->last;
                    @endphp
                    <tr class="pricing__compare__row{{ $isLastRow ? ' pricing__compare__row--last' : '' }}">
                        <td class="pricing__compare__label-col">
                            <span class="pricing__compare__feature-name">{{ $fRow->label }}</span>
                        </td>

                        {{-- Free plan cell — driven by free_plan_feature_values table --}}
                        @if(gs('free_post_status'))
                        @php
                            $fpFv     = $freePlanFeatureValues[$fRow->id] ?? null;
                            $fpType   = $fpFv ? $fpFv->value_type : 'cross';
                            $fpText   = $fpFv ? $fpFv->text_value : null;
                        @endphp
                        <td class="pricing__compare__cell">
                            @if($fpType === 'check')
                                <i class="fa-solid fa-circle-check pricing__compare__yes" aria-label="Included"></i>
                            @elseif($fpType === 'text' && $fpText)
                                <span class="pricing__compare__num">{{ $fpText }}</span>
                            @else
                                <i class="fa-solid fa-circle-xmark pricing__compare__no" aria-label="Not included"></i>
                            @endif
                        </td>
                        @endif

                        @foreach($cmpMonthlyPlans as $cmpPlan)
                        @php
                            $fv   = $featureValues[$cmpPlan->id][$fRow->id] ?? null;
                            $fvType = $fv ? $fv->value_type : 'cross';
                            $fvText = $fv ? $fv->text_value : null;
                        @endphp
                        <td class="pricing__compare__cell{{ $cmpPlan->feature_status ? ' pricing__compare__cell--featured' : '' }}">
                            @if($fvType === 'check')
                                <i class="fa-solid fa-circle-check pricing__compare__yes" aria-label="Included"></i>
                            @elseif($fvType === 'text' && $fvText)
                                <span class="pricing__compare__num">{{ $fvText }}</span>
                            @else
                                <i class="fa-solid fa-circle-xmark pricing__compare__no" aria-label="Not included"></i>
                            @endif
                        </td>
                        @endforeach
                    </tr>
                    @endforeach

                    {{-- ── CTA row ───────────────────────────────────────────────── --}}
                    <tr class="pricing__compare__row pricing__compare__cta-row">
                        <td class="pricing__compare__label-col"></td>
                        @if(gs('free_post_status'))
                        <td class="pricing__compare__cell">
                            <a href="{{ route('user.free.plan.subscription') }}" class="btn pricing__compare__cta-btn pricing__compare__cta-btn--outline">Get Free</a>
                        </td>
                        @endif
                        @foreach($plans->where('type', Status::PLAN_MONTHLY)->sortBy('price') as $cmpPlan)
                        <td class="pricing__compare__cell{{ $cmpPlan->feature_status ? ' pricing__compare__cell--featured' : '' }}">
                            @if(auth()->check() && auth()->user()->plan_id == $cmpPlan->id)
                                <span class="btn pricing__compare__cta-btn pricing__compare__cta-btn--outline">Subscribed</span>
                            @else
                                <a href="{{ route('user.plan.payment', $cmpPlan->id) }}" class="btn pricing__compare__cta-btn{{ $cmpPlan->feature_status ? ' pricing__compare__cta-btn--gold' : ' pricing__compare__cta-btn--outline' }}">Get Started</a>
                            @endif
                        </td>
                        @endforeach
                    </tr>

                </tbody>
            </table>
        </div>

    </div>
</section>
@endif

{{-- ═══════════════════════════════════════════════════════════════════════
     YEARLY FEATURE COMPARISON TABLE
     Only rendered when there is at least one yearly plan; otherwise the
     table would display with only the "Features" header column and no data
     columns, which looks broken — same guard pattern as the monthly table.
     ═══════════════════════════════════════════════════════════════════════ --}}
@php $yearlyPlansForTable = $plans->where('type', Status::PLAN_YEARLY)->sortBy('price'); @endphp
@if($yearlyPlansForTable->isNotEmpty())
<section class="pricing__compare pricing__compare--yearly">
    <div class="container">
        <div class="pricing__compare__head">
            <span class="pricing__compare__overline">SIDE-BY-SIDE BREAKDOWN — YEARLY</span>
            <h2 class="pricing__compare__title">Compare All Yearly Plans</h2>
            <p class="pricing__compare__sub">Everything you need to choose the right plan — no surprises.</p>
        </div>

        <div class="pricing__compare__scroll-wrap">
            <table class="pricing__compare__table">
                <thead>
                    <tr>
                        <th class="pricing__compare__label-col" scope="col">Features</th>

                        @foreach($yearlyPlansForTable as $cmpPlan)
                        <th class="pricing__compare__plan-col{{ $cmpPlan->feature_status ? ' pricing__compare__plan-col--featured' : '' }}" scope="col">
                            @if($cmpPlan->feature_status)
                                <span class="pricing__compare__popular-badge">Most Popular</span>
                            @endif
                            <span class="pricing__compare__plan-name">{{ __($cmpPlan->name) }}</span>
                            <span class="pricing__compare__plan-price">{{ $general->cur_sym }}{{ showAmount($cmpPlan->price, 0) }}<small>/yr</small></span>
                        </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>

                    {{-- ── Row: Scheduled Posts/Month (always shown — DB field) ─── --}}
                    <tr class="pricing__compare__row pricing__compare__row--numeric">
                        <td class="pricing__compare__label-col">
                            <span class="pricing__compare__feature-name">Scheduled Posts/Month</span>
                        </td>
                        @foreach($yearlyPlansForTable as $cmpPlan)
                        <td class="pricing__compare__cell{{ $cmpPlan->feature_status ? ' pricing__compare__cell--featured' : '' }}">
                            <span class="pricing__compare__num">{{ number_format($cmpPlan->schedule_post) }}</span>
                        </td>
                        @endforeach
                    </tr>

                    {{-- ── Row: Connected Profiles (always shown — DB field) ──────── --}}
                    <tr class="pricing__compare__row pricing__compare__row--numeric">
                        <td class="pricing__compare__label-col">
                            <span class="pricing__compare__feature-name">Connected Profiles</span>
                        </td>
                        @foreach($yearlyPlansForTable as $cmpPlan)
                        <td class="pricing__compare__cell{{ $cmpPlan->feature_status ? ' pricing__compare__cell--featured' : '' }}">
                            <span class="pricing__compare__num">{{ number_format($cmpPlan->connected_profile) }}</span>
                        </td>
                        @endforeach
                    </tr>

                    {{-- ── Dynamic feature rows — driven by plan_feature_rows table ─ --}}
                    @php $cmpYearlyPlans = $yearlyPlansForTable; @endphp
                    @foreach($featureRows as $fRow)
                    @php
                        $isLastRow = $loop->last;
                    @endphp
                    <tr class="pricing__compare__row{{ $isLastRow ? ' pricing__compare__row--last' : '' }}">
                        <td class="pricing__compare__label-col">
                            <span class="pricing__compare__feature-name">{{ $fRow->label }}</span>
                        </td>

                        @foreach($cmpYearlyPlans as $cmpPlan)
                        @php
                            $fv   = $featureValues[$cmpPlan->id][$fRow->id] ?? null;
                            $fvType = $fv ? $fv->value_type : 'cross';
                            $fvText = $fv ? $fv->text_value : null;
                        @endphp
                        <td class="pricing__compare__cell{{ $cmpPlan->feature_status ? ' pricing__compare__cell--featured' : '' }}">
                            @if($fvType === 'check')
                                <i class="fa-solid fa-circle-check pricing__compare__yes" aria-label="Included"></i>
                            @elseif($fvType === 'text' && $fvText)
                                <span class="pricing__compare__num">{{ $fvText }}</span>
                            @else
                                <i class="fa-solid fa-circle-xmark pricing__compare__no" aria-label="Not included"></i>
                            @endif
                        </td>
                        @endforeach
                    </tr>
                    @endforeach

                    {{-- ── CTA row ───────────────────────────────────────────────── --}}
                    <tr class="pricing__compare__row pricing__compare__cta-row">
                        <td class="pricing__compare__label-col"></td>
                        @foreach($yearlyPlansForTable as $cmpPlan)
                        <td class="pricing__compare__cell{{ $cmpPlan->feature_status ? ' pricing__compare__cell--featured' : '' }}">
                            @if(auth()->check() && auth()->user()->plan_id == $cmpPlan->id)
                                <span class="btn pricing__compare__cta-btn pricing__compare__cta-btn--outline">Subscribed</span>
                            @else
                                <a href="{{ route('user.plan.payment', $cmpPlan->id) }}" class="btn pricing__compare__cta-btn{{ $cmpPlan->feature_status ? ' pricing__compare__cta-btn--gold' : ' pricing__compare__cta-btn--outline' }}">Get Started</a>
                            @endif
                        </td>
                        @endforeach
                    </tr>

                </tbody>
            </table>
        </div>

    </div>
</section>
@endif

{{-- ═══════════════════════════════════════════════════════════════════════
     BOTTOM CTA BAND — dark, gold headline, two buttons
     ═══════════════════════════════════════════════════════════════════════ --}}
<section class="pricing__cta-band">
    <div class="container">
        <div class="pricing__cta-band__inner">
            <div class="pricing__cta-band__copy">
                <span class="pricing__cta-band__overline">READY TO GROW?</span>
                <h2 class="pricing__cta-band__headline">Start scheduling smarter today.</h2>
                <p class="pricing__cta-band__sub">Join thousands of creators who trust PULSE to manage their social presence across every platform.</p>
                <div class="pricing__cta-band__btns">
                    <a href="{{ route('user.free.plan.subscription') }}" class="btn pricing__cta-band__btn--primary">Start Free</a>
                    <a href="{{ route('contact') }}" class="btn pricing__cta-band__btn--outline">Book a Demo</a>
                </div>
            </div>
            <div class="pricing__cta-band__deco" aria-hidden="true">
                <div class="pricing__cta-band__rule"></div>
            </div>
        </div>
    </div>
</section>

{{-- Sticky bottom CTA bar (mobile only) --}}
<div class="pricing__sticky-cta" id="pricing-sticky-cta" aria-hidden="true">
    <span class="pricing__sticky-cta__name"></span>
    <a class="btn pricing__sticky-cta__btn" href="#">@lang('Get Started')</a>
</div>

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

    // ── Dots + auto-scroll to featured card ──────────────────────────────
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

    var tabBtns = document.querySelectorAll('[data-bs-target="#pills-profile"], [data-bs-target="#pills-home"]');
    tabBtns.forEach(function (btn) {
        btn.addEventListener('shown.bs.tab', function () {
            var isYearly = btn.dataset.bsTarget === '#pills-profile';
            if (isYearly && yearly)  { yearly.buildDots();  setTimeout(yearly.scrollToFeatured,  200); }
            if (!isYearly && monthly){ monthly.buildDots(); setTimeout(monthly.scrollToFeatured, 200); }
        });
    });

    // ── Collapsible feature list expanders ───────────────────────────────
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

    // ── Sticky bottom CTA bar ─────────────────────────────────────────────
    var stickyBar = document.getElementById('pricing-sticky-cta');

    if (stickyBar && isMobile.matches) {
        var stickyName = stickyBar.querySelector('.pricing__sticky-cta__name');
        var stickyBtn  = stickyBar.querySelector('.pricing__sticky-cta__btn');
        var ctaBtns    = document.querySelectorAll('.pricing__cta-btn, .pricing__cta-btn--gold, .pricing__cta-btn--outline');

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

        ctaBtns.forEach(function (btn) {
            new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (!entry.isIntersecting && entry.boundingClientRect.bottom < 0) {
                        showSticky(btn);
                    } else {
                        hideSticky();
                    }
                });
            }, { threshold: 0 }).observe(btn);
        });
    }

})();
</script>
@endpush

@push('script')
<script>
(function () {
    'use strict';

    var isMobile = window.matchMedia('(max-width: 767px)');

    function initMobilePlanTabs(paneId) {
        if (!isMobile.matches) return;

        var pane = document.getElementById(paneId);
        if (!pane) return;

        var row = pane.querySelector('.pricing__card-row');
        if (!row) return;

        var cols = Array.from(row.querySelectorAll(':scope > [class*="col-"]'));
        if (cols.length < 1) return;

        // Remove any previously injected tab nav for this pane
        var existing = pane.querySelector('.pricing__mobile-tabs');
        if (existing) existing.remove();

        // Strip previous tab classes from cols so we start clean
        cols.forEach(function (col) {
            col.classList.remove('pricing__plan-tab--hidden', 'pricing__plan-tab--visible');
        });

        // Parse each card: name + price
        var plans = cols.map(function (col) {
            var card   = col.querySelector('.pricing__card');
            var nameEl = card ? card.querySelector('.pricing__topbar h5') : null;
            var priceEl= card ? card.querySelector('.pricing__price h3') : null;
            var name   = nameEl  ? nameEl.textContent.trim()  : 'Plan';
            var raw    = priceEl ? priceEl.textContent.trim()  : '';
            var isFree = /free/i.test(raw);
            var price  = isFree ? 0 : (parseFloat(raw.replace(/[^0-9.]/g, '')) || 0);
            return { col: col, name: name, price: price };
        });

        // Default: highest-priced plan (last occurrence if tied)
        var maxPrice   = Math.max.apply(null, plans.map(function (p) { return p.price; }));
        var defaultIdx = 0;
        plans.forEach(function (p, i) { if (p.price === maxPrice) defaultIdx = i; });

        // Build pill tab nav
        var tabNav = document.createElement('div');
        tabNav.className = 'pricing__mobile-tabs';
        plans.forEach(function (plan, i) {
            var btn   = document.createElement('button');
            btn.className   = 'pricing__mobile-tab';
            btn.textContent = plan.name;
            btn.type        = 'button';
            btn.dataset.planIdx = i;
            tabNav.appendChild(btn);
        });

        // Insert before the card row
        row.parentNode.insertBefore(tabNav, row);

        // Make row non-scrolling
        row.classList.add('pricing__card-row--tabbed');

        function showPlan(idx) {
            plans.forEach(function (plan, i) {
                plan.col.classList.toggle('pricing__plan-tab--hidden',  i !== idx);
                plan.col.classList.toggle('pricing__plan-tab--visible', i === idx);
            });
            Array.from(tabNav.querySelectorAll('.pricing__mobile-tab')).forEach(function (btn, i) {
                btn.classList.toggle('is-active', i === idx);
            });
        }

        showPlan(defaultIdx);

        tabNav.addEventListener('click', function (e) {
            var btn = e.target.closest('.pricing__mobile-tab');
            if (!btn) return;
            showPlan(parseInt(btn.dataset.planIdx, 10));
        });
    }

    // Init for the active (monthly) tab on load
    initMobilePlanTabs('pills-home');

    // Re-init whenever the monthly/yearly Bootstrap tab is switched
    document.querySelectorAll('[data-bs-target="#pills-profile"], [data-bs-target="#pills-home"]').forEach(function (btn) {
        btn.addEventListener('shown.bs.tab', function () {
            var targetId = btn.getAttribute('data-bs-target') === '#pills-profile'
                ? 'pills-profile'
                : 'pills-home';
            initMobilePlanTabs(targetId);
        });
    });

})();
</script>
@endpush

@push('script')
<script>
(function () {
    'use strict';

    /* ── Comparison table mobile plan-picker tabs ───────────────────
       On mobile (≤767px) inject a pill tab bar above each comparison
       table so users view one plan column at a time with no horizontal
       scrolling required.
    ────────────────────────────────────────────────────────────────── */

    function initCompareTableTabs() {
        document.querySelectorAll('.pricing__compare__scroll-wrap').forEach(function (wrap) {
            if (wrap.dataset.tabsInit) return;
            wrap.dataset.tabsInit = '1';

            var table = wrap.querySelector('.pricing__compare__table');
            if (!table) return;

            var planHeaders = Array.from(table.querySelectorAll('thead th.pricing__compare__plan-col'));
            if (planHeaders.length === 0) return;

            // Build pill tab bar
            var tabBar = document.createElement('div');
            tabBar.className = 'pricing__compare__mobile-tabs';

            planHeaders.forEach(function (th, idx) {
                var nameEl  = th.querySelector('.pricing__compare__plan-name');
                var priceEl = th.querySelector('.pricing__compare__plan-price');
                var btn     = document.createElement('button');
                btn.type    = 'button';
                btn.className = 'pricing__compare__mobile-tab' + (idx === 0 ? ' is-active' : '');
                btn.dataset.cmpColIdx = th.cellIndex;
                var nameText  = nameEl  ? nameEl.textContent.trim()  : 'Plan';
                var priceText = priceEl ? priceEl.textContent.trim()  : '';
                btn.innerHTML = nameText +
                    (priceText ? '<small>' + priceText + '</small>' : '');
                tabBar.appendChild(btn);
            });

            wrap.parentNode.insertBefore(tabBar, wrap);

            function showCol(activeCellIdx) {
                table.querySelectorAll('thead tr, tbody tr').forEach(function (row) {
                    Array.from(row.cells).forEach(function (cell) {
                        if (cell.classList.contains('pricing__compare__label-col')) {
                            cell.classList.remove('pricing__cmp-col--hidden');
                        } else {
                            cell.classList.toggle('pricing__cmp-col--hidden', cell.cellIndex !== activeCellIdx);
                        }
                    });
                });
            }

            showCol(parseInt(planHeaders[0].cellIndex, 10));

            tabBar.addEventListener('click', function (e) {
                var btn = e.target.closest('.pricing__compare__mobile-tab');
                if (!btn) return;
                tabBar.querySelectorAll('.pricing__compare__mobile-tab').forEach(function (b) {
                    b.classList.toggle('is-active', b === btn);
                });
                showCol(parseInt(btn.dataset.cmpColIdx, 10));
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initCompareTableTabs);
    } else {
        initCompareTableTabs();
    }

})();
</script>
@endpush
