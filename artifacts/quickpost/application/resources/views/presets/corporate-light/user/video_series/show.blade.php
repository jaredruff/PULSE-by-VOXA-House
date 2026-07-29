@extends('Template::layouts.master')
@section('content')
<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <a href="{{ route('user.video-series.index') }}" class="text-muted small">
                ← @lang('All Series')
            </a>
            <h4 class="mb-0 mt-1">{{ $series->name }}</h4>
        </div>
        <div class="d-flex gap-2">
            @if($series->status == \App\Models\VideoSeries::STATUS_ACTIVE)
            <form action="{{ route('user.video-series.pause', $series->id) }}" method="POST">
                @csrf
                <button class="btn btn--warning btn-sm"><i class="fa-solid fa-pause"></i> @lang('Pause Series')</button>
            </form>
            @else
            <form action="{{ route('user.video-series.resume', $series->id) }}" method="POST">
                @csrf
                <button class="btn btn--success btn-sm"><i class="fa-solid fa-play"></i> @lang('Resume Series')</button>
            </form>
            @endif
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-sm-6 col-md-3">
                <div class="small text-muted">@lang('Topic')</div>
                <div class="fw-600">{{ $series->topic }}</div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="small text-muted">@lang('Style')</div>
                <div>{{ ucfirst($series->content_style) }} · {{ ucfirst($series->voice_tone) }}</div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="small text-muted">@lang('Duration / Time')</div>
                <div>{{ $series->video_duration }} · {{ $series->publish_time }}</div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="small text-muted">@lang('Platforms')</div>
                <div>
                    @foreach($series->platforms ?? [] as $p)
                        <i class="fa-brands fa-{{ $p }}"></i> {{ ucfirst($p) }}&nbsp;
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <h5 class="mb-3">@lang('Episodes')</h5>
        @if($episodes->isEmpty())
            <p class="text-muted text-center py-4">@lang('No episodes yet. The first episode is being generated.')</p>
        @else
        <div class="table--responsive">
            <table class="table table--responsive--lg">
                <thead>
                    <tr>
                        <th>@lang('Episode')</th>
                        <th>@lang('Status')</th>
                        <th>@lang('Scheduled')</th>
                        <th>@lang('Published')</th>
                        <th>@lang('Action')</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($episodes as $episode)
                <tr>
                    <td>#{{ $episode->episode_number }}</td>
                    <td>{!! $episode->statusBadge !!}</td>
                    <td>{{ $episode->scheduled_at ? showDateTime($episode->scheduled_at, 'd M Y, H:i') : '—' }}</td>
                    <td>{{ $episode->published_at ? showDateTime($episode->published_at, 'd M Y, H:i') : '—' }}</td>
                    <td>
                        @if($episode->status == \App\Models\VideoSeriesEpisode::STATUS_FAILED)
                        <form action="{{ route('user.video-series.episode.retry', $episode->id) }}" method="POST" style="display:inline">
                            @csrf
                            <button class="btn btn--warning btn-sm">
                                <i class="fa-solid fa-rotate-right"></i> @lang('Retry')
                            </button>
                        </form>
                        @endif
                        @if($episode->video_url)
                        <a href="{{ $episode->video_url }}" target="_blank" class="btn btn--primary btn-sm">
                            <i class="fa-solid fa-play"></i> @lang('Preview')
                        </a>
                        @endif
                        @if($episode->error_message)
                        <span class="text-danger small" title="{{ $episode->error_message }}">
                            <i class="fa-solid fa-circle-exclamation"></i> @lang('Error')
                        </span>
                        @endif
                    </td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ paginateLinks($episodes) }}</div>
        @endif
    </div>
</div>
@endsection
