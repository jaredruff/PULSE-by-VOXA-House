@extends('admin.layouts.app')

@section('panel')
    <div class="row gy-4 justify-content-between mb-3 pb-4">
        <div class="col-xl-8 col-lg-10">
            <form method="GET" action="{{ route('admin.action-plan.index') }}">
                <div class="row gy-3">
                    <div class="col-md-4">
                        <div class="search-input--wrap position-relative">
                            <input type="text" name="search" class="form-control"
                                placeholder="@lang('Search by email')"
                                value="{{ request()->search }}">
                            <button class="search--btn position-absolute" type="submit">
                                <i class="fa fa-search"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-md-4">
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
                    <div class="col-md-4">
                        <select name="lead_status" class="form-control" onchange="this.form.submit()">
                            <option value="">@lang('All Lead Statuses')</option>
                            @foreach($leadStatuses as $value => $label)
                                <option value="{{ $value }}" {{ request('lead_status') === $value ? 'selected' : '' }}>
                                    {{ __($label) }}
                                </option>
                            @endforeach
                        </select>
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
                                    <th>@lang('PDF Status')</th>
                                    <th>@lang('Email Sent')</th>
                                    <th>@lang('Lead Status')</th>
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
                                        <td class="text-truncate" style="max-width:220px;" title="{{ $submission->q1 }}">
                                            {{ \Illuminate\Support\Str::limit($submission->q1, 50) }}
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
                                            <form method="POST" action="{{ route('admin.action-plan.lead-status', $submission->id) }}">
                                                @csrf
                                                <select name="lead_status" class="form-control form-control-sm lead-status-select"
                                                    data-id="{{ $submission->id }}"
                                                    style="min-width:110px;">
                                                    @foreach($leadStatuses as $value => $label)
                                                        <option value="{{ $value }}" {{ ($submission->lead_status ?? 'new') === $value ? 'selected' : '' }}>
                                                            {{ __($label) }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </form>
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
                                            <button type="button" class="btn btn--danger btn--sm delete-btn"
                                                data-id="{{ $submission->id }}"
                                                data-email="{{ $submission->email }}">
                                                <i class="fa-solid fa-trash"></i> @lang('Delete')
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="text-center" colspan="7">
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

    {{-- Delete Confirmation Modal --}}
    <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Confirm Delete')</h5>
                    <button type="button" class="close" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <p>@lang('Are you sure you want to delete the submission from') <strong id="deleteEmail"></strong>?</p>
                    <p class="text--danger"><small>@lang('This will also remove the generated PDF file. This action cannot be undone.')</small></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn--dark btn--sm" data-bs-dismiss="modal">@lang('Cancel')</button>
                    <form id="deleteForm" method="POST">
                        @csrf
                        <button type="submit" class="btn btn--danger btn--sm">
                            <i class="fa-solid fa-trash"></i> @lang('Delete')
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('breadcrumb-plugins')
    <span class="badge badge--primary fs-6">{{ $submissions->total() }} @lang('Total')</span>
@endpush

@push('script')
<script>
    // Delete modal
    document.querySelectorAll('.delete-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var id    = this.dataset.id;
            var email = this.dataset.email;
            document.getElementById('deleteEmail').textContent = email;
            document.getElementById('deleteForm').action = '{{ url("admin/action-plan") }}/' + id + '/delete';
            var modal = new bootstrap.Modal(document.getElementById('deleteModal'));
            modal.show();
        });
    });

    // Lead status: auto-submit on change
    document.querySelectorAll('.lead-status-select').forEach(function(select) {
        select.addEventListener('change', function() {
            this.closest('form').submit();
        });
    });
</script>
@endpush
