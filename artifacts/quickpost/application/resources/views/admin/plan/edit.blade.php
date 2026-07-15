@extends('admin.layouts.app')
@section('panel')
<div class="row">
    <div class="col-lg-12">
        <div class="card br--solid radius--base bg--white mb-4">
            <form action="{{ route('admin.plan.update', $plan->id) }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="name">@lang('Name')</label>
                                <input type="text" name="name" class="form-control" id="name" value="{{ $plan->name }}" required>
                            </div>
                        </div>


                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="type">@lang('Type')</label>
                                <select name="type" id="type" class="form-control form-select">
                                    <option value="1" {{ $plan->type == Status::PLAN_MONTHLY ? 'selected' : '' }}>@lang('Monthly')</option>
                                    <option value="2" {{ $plan->type == Status::PLAN_YEARLY ? 'selected' : '' }}>@lang('Yearly')</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="price">@lang('Price')</label>
                                <input type="number" name="price" class="form-control" id="price" value="{{ $plan->price }}" step="any" min="0" required>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="total_profile">@lang('Connected Profile')</label>
                                <input type="number" name="connected_profile" class="form-control" id="total_profile" value="{{ $plan->connected_profile }}" step="1" min="1" required>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="form-group">
                                <label for="total_post">@lang('Schedule Post')</label>
                                <input type="number" name="schedule_post" class="form-control" id="total_post" value="{{ $plan->schedule_post }}" step="1" min="1" required>
                            </div>
                        </div>


                        <div class="col-lg-12">
                            <div class="form-group">
                                <label for="platform_access">@lang('Platform Access')</label>
                                <select name="platform_access[]" id="platform_access" class="form-control form-select select2-auto-tokenize" multiple>
                                    @foreach($platforms as $key => $value)
                                        <option value="{{ strtolower($key) }}" {{ in_array($key, json_decode($plan->platform_access)) ? 'selected' : '' }}>{{ ucfirst($value) }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div class="form-group">
                                <label for="short_desc">@lang('Short Description')</label>
                                <input type="text" name="short_description" class="form-control" id="short_desc" value="{{ $plan->short_description }}" required>
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div class="row gy-3">
                                <div class="col-12">
                                    <p class="font-weight-bold">@lang('Content')</p>
                                </div>

                                <div class="col-12">
                                    <div class="content-fields">
                                        @if(isset($plan->contents))
                                        @foreach(json_decode($plan->contents) ?? [] as $key => $value)
                                                <div class="row content-field">
                                                    <div class="col-11">
                                                        <div class="form-group">
                                                            <input type="text" name="contents[{{ $key }}]" id="content_{{ $key }}" value="{{ $value }}"
                                                                class="form-control" placeholder="@lang('Content')">
                                                        </div>
                                                    </div>
                                                    <div class="col-1">
                                                        <button type="button" class="btn btn--danger text--white planContentDelete"><i class="la la-times"></i></button>
                                                    </div>
                                                </div>
                                            @endforeach
                                        @endif
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div id="planContent"></div>
                                </div>

                                <div class="col-12 d-flex justify-content-end">
                                    <button type="button" class="btn btn--primary addPlanContent"><i class="fa fa-plus"></i> @lang('Add New Content')</button>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="d-flex align-items-center flex-wrap gap-3">
                                <div class="form-group mb-0 d-flex justify-content-start align-items-center">
                                    <span class="fw--500 text--dark mb-1">@lang('Feature Plan')</span>
                                    <label class="switch m-0">
                                        <input type="checkbox" class="toggle-switch" name="feature_status" @checked($plan->feature_status)>
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                                <div class="form-group mb-0 d-flex justify-content-start align-items-center">
                                    <span class="fw--500 text--dark mb-1">@lang('Schedule Post')</span>
                                    <label class="switch m-0">
                                        <input type="checkbox" class="toggle-switch" name="schedule_status" @checked($plan->schedule_status)>
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                        </div>


                        @include('admin.plan._feature_values')

                        <div class="col-lg-12 text-end">
                            <button type="submit" class="btn btn--primary">@lang('Update')</button>
                        </div>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>


{{-- Subscribers Table --}}
<div class="row mt-4">
    <div class="col-12">
        <div class="card br--solid radius--base bg--white">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fa-solid fa-users me-2"></i>@lang('Subscribers') <span class="badge badge--primary ms-1">{{ $subscribers->total() }}</span></h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>@lang('User')</th>
                                <th>@lang('Started')</th>
                                <th>@lang('Expires')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Actions')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($subscribers as $sub)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.users.detail', $sub->user_id) }}" class="fw--600">
                                            {{ $sub->user?->username ?? '--' }}
                                        </a>
                                        @if($sub->user)
                                            <br><small class="text--muted">{{ $sub->user->fullname }}</small>
                                        @endif
                                    </td>
                                    <td>{{ $sub->started_at ? \Carbon\Carbon::parse($sub->started_at)->format('M d, Y') : '--' }}</td>
                                    <td class="{{ $sub->expired_at && \Carbon\Carbon::parse($sub->expired_at)->isPast() ? 'text--danger' : '' }}">
                                        {{ $sub->expired_at ? \Carbon\Carbon::parse($sub->expired_at)->format('M d, Y') : '--' }}
                                    </td>
                                    <td>{!! $sub->statusBadge !!}</td>
                                    <td>
                                        <button type="button" class="btn btn--primary btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#extendModal"
                                            data-username="{{ $sub->user?->username }}"
                                            data-action="{{ route('admin.plan.subscription.extend', $sub->id) }}">
                                            <i class="fa-solid fa-clock"></i> @lang('Extend')
                                        </button>
                                        <form action="{{ route('admin.plan.subscription.status', $sub->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm {{ $sub->status == \App\Constants\Status::SUBSCRIPTION_RUNNING ? 'btn--danger' : 'btn--success' }}"
                                                onclick="return confirm('@lang('Change subscription status?')')">
                                                {{ $sub->status == \App\Constants\Status::SUBSCRIPTION_RUNNING ? __('Expire') : __('Activate') }}
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">@lang('No subscribers found for this plan.')</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($subscribers->hasPages())
                    <div class="card-footer">
                        {{ $subscribers->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Extend Subscription Modal --}}
<div class="modal fade" id="extendModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">@lang('Extend Subscription') — <span id="extendUsername"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="extendForm" method="POST" action="">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>@lang('Add Time')</label>
                        <div class="input-group">
                            <input type="number" name="quantity" class="form-control" min="1" max="3650" value="1" required>
                            <select name="unit" class="form-control form-select" style="max-width:130px;">
                                <option value="days">@lang('Days')</option>
                                <option value="weeks">@lang('Weeks')</option>
                                <option value="months">@lang('Months')</option>
                                <option value="years">@lang('Years')</option>
                            </select>
                        </div>
                    </div>
                    <p class="text--muted small mt-2">@lang('Adds time to the current expiration date (or from today if already expired). Also updates the user\'s account expiry.')</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn--dark" data-bs-dismiss="modal">@lang('Cancel')</button>
                    <button type="submit" class="btn btn--primary">@lang('Extend')</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('breadcrumb-plugins')
    <a href="{{ route('admin.plan.index') }}" class="btn btn-sm btn--primary"><i class="fa-solid fa-arrow-left"></i> @lang('Back') </a>
@endpush






@push('script-lib')
    <script src="{{asset('assets/common/js/select2.min.js')}}"></script>
@endpush

@push('style-lib')
    <link rel="stylesheet" href="{{asset('assets/common/css/select2.min.css')}}">
@endpush

@push('script')

<script>
    (function ($) {
        "use strict";

        $('.select2-auto-tokenize').select2({
            dropdownParent: $('.card-body'),
            tags: true,
            tokenSeparators: [',']
        });

        var fileAdded = 0;
        $('.addPlanContent').on('click', function () {

            $("#planContent").append(`
                <div class="row gy-3">
                    <div class="col-11">
                        <div class="form-group">
                        <input type="text" name="contents[]" id="content" value="{{ old('contents.0') }}" class="form-control" placeholder="@lang('Content')">
                        </div>
                    </div>
                    <div class="col-1">
                        <button type="button" class="btn btn--danger planContentDelete"><i class="la la-times ms-0"></i></button>
                    </div>
                </div>
            `)
        });

        $(document).on('click', '.planContentDelete', function () {
            fileAdded--;
            $(this).closest('.row').remove();
        });

        // Extend subscription modal wiring
        $('#extendModal').on('show.bs.modal', function (e) {
            var btn = $(e.relatedTarget);
            var username = btn.data('username');
            var action = btn.data('action');
            $('#extendUsername').text('@' + username);
            $('#extendForm').attr('action', action);
        });

    })(jQuery);
</script>

@endpush






