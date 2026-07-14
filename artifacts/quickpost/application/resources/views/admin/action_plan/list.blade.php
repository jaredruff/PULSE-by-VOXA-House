@extends('admin.layouts.app')

@section('panel')
    <div class="row gy-4 justify-content-between mb-3 pb-4">
        <div class="col-xl-6 col-lg-7">
            <form method="GET" action="{{ route('admin.action-plan.index') }}">
                <div class="row gy-3">
                    <div class="col-md-6">
                        <div class="search-input--wrap position-relative">
                            <input type="text" name="search" class="form-control"
                                placeholder="@lang('Search by email')"
                                value="{{ request()->search }}">
                            <button class="search--btn position-absolute" type="submit">
                                <i class="fa fa-search"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="search-input--wrap position-relative">
                            <input name="date" type="text" data-range="true"
                                data-multiple-dates-separator=" - " data-language="en"
                                class="datepicker-here form-control"
                                data-position="bottom right"
                                placeholder="@lang('Date from - to')" autocomplete="off"
                                value="{{ request()->date }}">
                            <button class="search--btn position-absolute" type="submit">
                                <i class="fa fa-search"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10">
                <div class="card-body p-0">
                    <div class="table-responsive--md table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                                <tr>
                                    <th>@lang('Email')</th>
                                    <th>@lang('Business / Description')</th>
                                    <th>@lang('Submitted')</th>
                                    <th>@lang('Status')</th>
                                    <th>@lang('Email Sent')</th>
                                    <th>@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($submissions as $submission)
                                    @php
                                        $orphaned = $submission->isOrphaned();
                                    @endphp
                                    <tr @if($orphaned) class="table-warning" @endif>
                                        <td>{{ $submission->email }}</td>
                                        <td class="text-truncate" style="max-width:260px;" title="{{ $submission->q1 }}">
                                            {{ \Illuminate\Support\Str::limit($submission->q1, 60) }}
                                        </td>
                                        <td>
                                            {{ showDateTime($submission->created_at) }}
                                            <br>
                                            <small class="text--muted">{{ diffForHumans($submission->created_at) }}</small>
                                        </td>
                                        <td>
                                            @if($submission->status === 'complete' && $submission->pdf_path && file_exists($submission->pdf_path))
                                                <span class="badge badge--success">@lang('Complete')</span>
                                            @elseif($submission->status === 'failed')
                                                <span class="badge badge--danger">@lang('Failed')</span>
                                            @elseif($orphaned)
                                                <span class="badge badge--danger">@lang('Orphaned')</span>
                                                <br><small class="text--muted">@lang('No PDF after 1 hour')</small>
                                            @else
                                                <span class="badge badge--warning">@lang('Pending')</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($submission->email_sent)
                                                <span class="badge badge--success">@lang('Sent')</span>
                                            @else
                                                <span class="badge badge--warning">@lang('Not Sent')</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.action-plan.detail', $submission->id) }}"
                                                class="btn btn--primary btn--sm">
                                                <i class="fa-solid fa-eye"></i> @lang('View')
                                            </a>
                                            @if($submission->pdf_path && file_exists($submission->pdf_path))
                                                <a href="{{ route('admin.action-plan.download', $submission->id) }}"
                                                    class="btn btn--dark btn--sm">
                                                    <i class="fa-solid fa-download"></i> @lang('PDF')
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="text-center" colspan="6">
                                            {{ __($emptyMessage ?? 'No submissions found') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if($submissions->hasPages())
                    <div class="pagination__wrapper py-4">
                        {{ paginateLinks($submissions) }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('breadcrumb-plugins')
    <span class="badge badge--primary fs-6">{{ $submissions->total() }} @lang('Total')</span>
@endpush
