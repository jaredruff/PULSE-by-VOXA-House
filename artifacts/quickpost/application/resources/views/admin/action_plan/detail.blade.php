@extends('admin.layouts.app')
@php use App\Models\ActionPlanSubmission; @endphp

@section('panel')
    <div class="row justify-content-center">
        <div class="col-xl-9 col-lg-10">

            {{-- Header card --}}
            <div class="card b-radius--10 mb-4">
                <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div>
                            <h5 class="mb-1">{{ $submission->email }}</h5>
                            <small class="text--muted">
                                @lang('Submitted') {{ showDateTime($submission->created_at) }}
                                ({{ diffForHumans($submission->created_at) }})
                            </small>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            @if($submission->email_sent)
                                <span class="badge badge--success px-3 py-2">
                                    <i class="fa-solid fa-envelope-circle-check me-1"></i>@lang('Email Sent')
                                </span>
                            @else
                                <span class="badge badge--warning px-3 py-2">
                                    <i class="fa-solid fa-envelope me-1"></i>@lang('Email Not Sent')
                                </span>
                            @endif

                            @if($submission->pdf_path && file_exists($submission->pdf_path))
                                <a href="{{ route('admin.action-plan.download', $submission->id) }}"
                                    class="btn btn--primary btn--sm">
                                    <i class="fa-solid fa-download me-1"></i>@lang('Download PDF')
                                </a>
                                <form method="POST"
                                    action="{{ route('admin.action-plan.resend-email', $submission->id) }}"
                                    class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn--secondary btn--sm">
                                        <i class="fa-solid fa-paper-plane me-1"></i>@lang('Resend Email')
                                    </button>
                                </form>
                            @else
                                <span class="badge badge--danger px-3 py-2">
                                    <i class="fa-solid fa-file-circle-xmark me-1"></i>@lang('PDF Not Available')
                                </span>
                            @endif
                        </div>
                    </div>

                    {{-- Lead status row --}}
                    <div class="border-top mt-3 pt-3 d-flex flex-wrap align-items-center gap-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="text--muted fw-semibold">@lang('Lead Status'):</span>
                            @php
                                $statusMap = [
                                    'new'       => ['label' => __('New'),       'class' => 'badge--primary'],
                                    'contacted' => ['label' => __('Contacted'), 'class' => 'badge--warning'],
                                    'closed'    => ['label' => __('Closed'),    'class' => 'badge--success'],
                                ];
                                $current = $statusMap[$submission->lead_status] ?? $statusMap['new'];
                            @endphp
                            <span class="badge {{ $current['class'] }} px-3 py-2">
                                {{ $current['label'] }}
                            </span>
                        </div>

                        <form method="POST"
                              action="{{ route('admin.action-plan.lead-status', $submission->id) }}"
                              class="d-flex align-items-center gap-2">
                            @csrf
                            <select name="lead_status" class="form-select form-select-sm"
                                    style="width:auto;min-width:130px;">
                                @foreach(ActionPlanSubmission::leadStatuses() as $value => $label)
                                    <option value="{{ $value }}"
                                        {{ $submission->lead_status === $value ? 'selected' : '' }}>
                                        {{ __($label) }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn btn--dark btn--sm">
                                <i class="fa-solid fa-check me-1"></i>@lang('Update')
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Answers --}}
            <div class="card b-radius--10">
                <div class="card-header">
                    <h5 class="card-title mb-0">@lang('Questionnaire Answers')</h5>
                </div>
                <div class="card-body">

                    @php
                        $questions = [
                            'q1' => __('Tell us about your business.'),
                            'q2' => __('Who is your ideal customer?'),
                            'q3' => __('What are your biggest marketing goals?'),
                            'q4' => __('What social platforms are you currently using?'),
                            'q5' => __('If social media was working perfectly, what would success look like one year from now?'),
                        ];
                    @endphp

                    @foreach($questions as $key => $label)
                        <div class="mb-4 {{ !$loop->last ? 'pb-4 border-bottom' : '' }}">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="badge badge--primary"
                                    style="min-width:28px;text-align:center;">{{ $loop->index + 1 }}</span>
                                <h6 class="mb-0">{{ $label }}</h6>
                            </div>
                            <p class="mb-0 ps-4" style="white-space:pre-wrap;">{{ $submission->{$key} ?: '—' }}</p>
                        </div>
                    @endforeach

                </div>
            </div>

        </div>
    </div>
@endsection

@push('breadcrumb-plugins')
    <a href="{{ route('admin.action-plan.index') }}" class="btn btn--dark btn--sm">
        <i class="fa-solid fa-arrow-left me-1"></i>@lang('Back to List')
    </a>
@endpush
