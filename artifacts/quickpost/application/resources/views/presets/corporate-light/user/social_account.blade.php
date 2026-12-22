@extends('Template::layouts.master')
@section('content')

    <div class="row g-4 justify-content-center">
        @forelse($platforms as $platform)
        <div class="col-xl-3 col-md-4 col-sm-6">
            <div class="add__account {{ checkPlanPlatform($platform->name) == false ? 'premium-locked' : '' }}">
                <span class="premium--btn"><i class="fa-solid fa-crown"></i> @lang('Premium Feature')</span>
                <img class="dc__img" src="{{ getImage($activeTemplateTrue . 'images/star-outline.png') }}" alt="image">
                <div class="add__account__topbar">
                    <img src="{{ getImage(getFilePath('platform') . '/' . $platform->image, getFileSize('platform')) }}" alt="@lang('Image')">
                    <h4>{{ __($platform->name) }}</h4>
                </div>

                <div class="add__account__btn">
                    <a href="{{ route('user.social.account.connect', strtolower($platform->name == 'linkedin' ? 'linkedin-openid' : $platform->name)) }}" class="btn btn--base"><i class="fa-solid fa-plus"></i> @lang('Connect')</a>
                </div>
            </div>
        </div>
        @empty

        @endforelse
    </div>


    @if($accounts->isNotEmpty())

    {{-- Expiry warning banner --}}
    @php
        $now = \Carbon\Carbon::now();
        $soonThreshold = \Carbon\Carbon::now()->addDays(7);
        $expiredAccounts = $accounts->filter(fn($a) => $a->expired_at && \Carbon\Carbon::parse($a->expired_at)->lt($now));
        $soonAccounts    = $accounts->filter(fn($a) => $a->expired_at && \Carbon\Carbon::parse($a->expired_at)->gte($now) && \Carbon\Carbon::parse($a->expired_at)->lte($soonThreshold));
    @endphp

    @if($expiredAccounts->isNotEmpty())
    <div class="alert d-flex align-items-start gap-3 mt-4 mb-0" style="background:hsl(var(--danger)/0.12);border:1px solid hsl(var(--danger)/0.35);border-radius:8px;padding:16px 20px;">
        <i class="fa-solid fa-circle-xmark fa-lg mt-1" style="color:hsl(var(--danger));flex-shrink:0;"></i>
        <div>
            <strong style="color:hsl(var(--danger));">@lang('Token expired — reconnect required')</strong>
            <p class="mb-0 mt-1" style="font-size:0.875rem;opacity:0.85;">
                @lang('One or more connected accounts have expired tokens. Scheduled posts to these accounts will fail until you reconnect.')
                @foreach($expiredAccounts as $ea)
                    <br><span class="fw-semibold">{{ $ea->profile_name }}</span> ({{ $ea->platform?->name }})
                @endforeach
            </p>
        </div>
    </div>
    @elseif($soonAccounts->isNotEmpty())
    <div class="alert d-flex align-items-start gap-3 mt-4 mb-0" style="background:hsl(var(--warning)/0.12);border:1px solid hsl(var(--warning)/0.35);border-radius:8px;padding:16px 20px;">
        <i class="fa-solid fa-clock fa-lg mt-1" style="color:hsl(var(--warning));flex-shrink:0;"></i>
        <div>
            <strong style="color:hsl(var(--warning));">@lang('Account token expiring soon')</strong>
            <p class="mb-0 mt-1" style="font-size:0.875rem;opacity:0.85;">
                @lang('The following connected accounts will expire within 7 days. Reconnect them before they expire to keep scheduled posts running.')
                @foreach($soonAccounts as $sa)
                    <br><span class="fw-semibold">{{ $sa->profile_name }}</span> ({{ $sa->platform?->name }}) &mdash; @lang('expires') {{ \Carbon\Carbon::parse($sa->expired_at)->format('d M Y') }}
                @endforeach
            </p>
        </div>
    </div>
    @endif

    <div class="row mt-3">
        <div class="col-lg-12">
            <div class="card">
                <h4>@lang('Connected Accounts')</h4>
                <div class="dashboard__table">
                    <table class="table table--responsive--lg">
                        <thead>
                            <tr>
                                <th>@lang('S.L')</th>
                                <th class="text-start">@lang('Account')</th>
                                <th>@lang('Total Post')</th>
                                <th>@lang('Token Status')</th>
                                <th>@lang('Connected At')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($accounts as $loop=>$data)
                            @php
                                $isExpired      = $data->expired_at && \Carbon\Carbon::parse($data->expired_at)->lt($now);
                                $isExpiringSoon = !$isExpired && $data->expired_at && \Carbon\Carbon::parse($data->expired_at)->lte($soonThreshold);
                                $connectRoute   = route('user.social.account.connect', strtolower($data->platform?->name == 'linkedin' ? 'linkedin-openid' : $data->platform?->name));
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    <div class="d-flex gap-2 align-items-center">
                                        <div class="dc__account__img">
                                            <img class="fit--img" src="{{ getImage(getFilePath('platform') . '/'. $data?->platform?->image, getFileSize('platform')) }}" alt="@lang('Image')">
                                            <img class="fit--img dc__platfrom" src="{{ $data->profile_image != null ? $data->profile_image : getImage('assets/images/general/avatar.png') }}" alt="@lang('Image')">
                                        </div>
                                        <div class="table__plt">
                                            <h4>{{ $data->profile_name }}</h4>
@if ($data->platform_id == 5 && $data->id)<a href="{{ route('user.tiktok.profile', $data->id) }}" class="small d-inline-block mb-1"><i class="fa-brands fa-tiktok"></i> @lang('View TikTok profile & videos')</a>@endif
                                            <p>{{ $data?->platform?->name ?? '' }}</p>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    {{ $data->posts_count }}
                                </td>

                                <td>
                                    @if($isExpired)
                                        <span class="badge badge--danger d-inline-flex align-items-center gap-1">
                                            <i class="fa-solid fa-circle-xmark"></i> @lang('Expired')
                                        </span>
                                        <div class="mt-1">
                                            <a href="{{ $connectRoute }}" class="btn btn--sm btn--danger" style="font-size:0.75rem;padding:4px 10px;">
                                                <i class="fa-solid fa-rotate-right me-1"></i>@lang('Reconnect')
                                            </a>
                                        </div>
                                    @elseif($isExpiringSoon)
                                        <span class="badge badge--warning d-inline-flex align-items-center gap-1">
                                            <i class="fa-solid fa-clock"></i> @lang('Expires Soon')
                                        </span>
                                        <div class="mt-1" style="font-size:0.78rem;opacity:0.8;">
                                            {{ \Carbon\Carbon::parse($data->expired_at)->diffForHumans() }}
                                        </div>
                                        <div class="mt-1">
                                            <a href="{{ $connectRoute }}" class="btn btn--sm btn--warning" style="font-size:0.75rem;padding:4px 10px;">
                                                <i class="fa-solid fa-rotate-right me-1"></i>@lang('Reconnect')
                                            </a>
                                        </div>
                                    @elseif($data->expired_at)
                                        <span class="badge badge--success d-inline-flex align-items-center gap-1">
                                            <i class="fa-solid fa-circle-check"></i> @lang('Active')
                                        </span>
                                        <div style="font-size:0.78rem;opacity:0.7;margin-top:2px;">
                                            @lang('Expires') {{ \Carbon\Carbon::parse($data->expired_at)->format('d M Y') }}
                                        </div>
                                    @else
                                        <span class="badge badge--success d-inline-flex align-items-center gap-1">
                                            <i class="fa-solid fa-circle-check"></i> @lang('Connected')
                                        </span>
                                    @endif
                                </td>

                                <td>{{ showDateTime($data->created_at, 'd M Y, H:i:A') }}</td>
                            </tr>
                            @empty

                            @endforelse

                        </tbody>
                    </table>
                </div>


                @if($accounts->hasPages())
                <div class="row">
                    <div class="col-lg-12">
                        {{ $accounts->links() }}
                    </div>
                </div>
                @endif


            </div>
        </div>
    </div>
    @endif

@endsection



@push('style')
<style>
    .add__account.premium-locked {
        position: relative;
        z-index: 1;
        overflow: hidden;
    }

    .add__account.premium-locked .btn{
        z-index: -1;
    }

    .premium--btn {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background-color: hsl(var(--warning));
        color: hsl(var(--white));
        padding: 10px 15px;
        border-radius: 6px;
        font-weight: bold;
        font-size: 0.9rem;
        z-index: 2;
        cursor: pointer;
        display: none;
        overflow: hidden;
    }

    .premium--btn::after {
        position: absolute;
        left: -10%;
        top: 50%;
        transform: translateY(-50%) rotate(-25deg);
        width: 10px;
        height: 150%;
        background-color: hsl(var(--white) / 0.6);
        content: "";
        z-index: -1;
        filter: blur(10px);
        animation: premium-shine 1.5s ease 0s infinite normal none;
    }

    @keyframes premium-shine {
        0% {
            left: -10%;
        }

        80% {
            left: 120%;
        }
        100% {
            left: 120%;
        }
    }

    .add__account.premium-locked .premium--btn{
        display: block;
    }

    .add__account.premium-locked::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: hsl(var(--base-d-700) / 0.2);
        backdrop-filter: blur(2px);
        z-index: 1;
        cursor: pointer;
    }

</style>
@endpush

@push('script')

<script>
    $(document).on('click', '.premium-locked', function(e) {
        // Optional: prevent accidental link clicks inside
        e.preventDefault();

        // Redirect to the upgrade page
        window.location.href = "{{ route('user.plans') }}";
    });

</script>
@endpush
