@extends('admin.layouts.app')

@section('panel')
    {{-- Summary cards --}}
    @if($expiredCount > 0 || $expiringSoonCount > 0)
    <div class="row gy-3 mb-4">
        @if($expiredCount > 0)
        <div class="col-sm-6 col-xl-3">
            <div class="dashboard-widget--card position-relative border border-danger">
                <div class="dashboard-widget__icon">
                    <i class="dashboard-card-icon fa-solid fa-triangle-exclamation text--danger"></i>
                </div>
                <div class="dashboard-widget__content">
                    <span class="title text--danger">@lang('Expired Tokens')</span>
                    <h5 class="number text--danger">{{ $expiredCount }}</h5>
                </div>
            </div>
        </div>
        @endif
        @if($expiringSoonCount > 0)
        <div class="col-sm-6 col-xl-3">
            <div class="dashboard-widget--card position-relative border border-warning">
                <div class="dashboard-widget__icon">
                    <i class="dashboard-card-icon fa-solid fa-clock text--warning"></i>
                </div>
                <div class="dashboard-widget__content">
                    <span class="title text--warning">@lang('Expiring Within 7 Days')</span>
                    <h5 class="number text--warning">{{ $expiringSoonCount }}</h5>
                </div>
            </div>
        </div>
        @endif
    </div>
    @endif

    <div class="row gy-4 justify-content-between mb-3">
        <div class="col-xl-4 col-md-6">
            <form class="form-inline w-100">
                <div class="search-input--wrap position-relative">
                    <input type="text" name="search" class="form-control" placeholder="@lang('Search by user or profile')..." value="{{ request()->search ?? '' }}">
                    <button class="search--btn position-absolute"><i class="fa fa-search"></i></button>
                </div>
            </form>
        </div>
    </div>

    <div class="row gy-4">
        <div class="col-md-12 mb-30">
            <div class="card b-radius--10">
                <div class="card-body p-0">
                    <div class="table-responsive--sm table-responsive">
                        <table class="table table--light style--two custom-data-table">
                            <thead>
                                <tr>
                                    <th>@lang('S.L')</th>
                                    <th class="text-start">@lang('User')</th>
                                    <th class="text-start">@lang('Account')</th>
                                    <th>@lang('Platform')</th>
                                    <th>@lang('Posts')</th>
                                    <th>@lang('Token Status')</th>
                                    <th>@lang('Connected')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($accounts as $loop => $account)
                                @php
                                    $now = \Carbon\Carbon::now();
                                    $soonThreshold = \Carbon\Carbon::now()->addDays(7);
                                    $isExpired   = $account->expired_at && \Carbon\Carbon::parse($account->expired_at)->lt($now);
                                    $isExpiringSoon = !$isExpired && $account->expired_at && \Carbon\Carbon::parse($account->expired_at)->lte($soonThreshold);
                                @endphp
                                <tr class="{{ $isExpired ? 'table-danger-row' : ($isExpiringSoon ? 'table-warning-row' : '') }}">
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <a href="{{ route('admin.users.detail', $account->user_id) }}" class="fw--600">
                                            {{ $account->user?->username ?? '--' }}
                                        </a>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            @if($account->profile_image)
                                                <img src="{{ $account->profile_image }}" alt="" class="rounded-circle" style="width:32px;height:32px;object-fit:cover;">
                                            @else
                                                <img src="{{ getImage('assets/images/general/avatar.png') }}" alt="" class="rounded-circle" style="width:32px;height:32px;object-fit:cover;">
                                            @endif
                                            <span>{{ $account->profile_name }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge badge--primary">{{ $account->platform?->name ?? '--' }}</span>
                                    </td>
                                    <td>{{ $account->posts_count }}</td>
                                    <td>
                                        @if($isExpired)
                                            <span class="badge badge--danger">
                                                <i class="fa-solid fa-circle-xmark me-1"></i>@lang('Expired')
                                            </span>
                                            <br>
                                            <small class="text--muted">{{ \Carbon\Carbon::parse($account->expired_at)->format('d M Y') }}</small>
                                        @elseif($isExpiringSoon)
                                            <span class="badge badge--warning">
                                                <i class="fa-solid fa-clock me-1"></i>@lang('Expires Soon')
                                            </span>
                                            <br>
                                            <small class="text--muted">{{ \Carbon\Carbon::parse($account->expired_at)->format('d M Y') }} &mdash; {{ \Carbon\Carbon::parse($account->expired_at)->diffForHumans() }}</small>
                                        @elseif($account->expired_at)
                                            <span class="badge badge--success">
                                                <i class="fa-solid fa-circle-check me-1"></i>@lang('Active')
                                            </span>
                                            <br>
                                            <small class="text--muted">@lang('Expires') {{ \Carbon\Carbon::parse($account->expired_at)->format('d M Y') }}</small>
                                        @else
                                            <span class="badge badge--secondary">@lang('No Expiry')</span>
                                        @endif
                                    </td>
                                    <td>{{ showDateTime($account->created_at, 'd M Y') }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text--muted">@lang('No social accounts found')</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            @if($accounts->hasPages())
            <div class="row mt-3">
                <div class="col-lg-12">
                    {{ $accounts->links() }}
                </div>
            </div>
            @endif
        </div>
    </div>
@endsection

@push('style')
<style>
    .table-danger-row td {
        background-color: hsl(var(--danger) / 0.08) !important;
    }
    .table-warning-row td {
        background-color: hsl(var(--warning) / 0.08) !important;
    }
</style>
@endpush
