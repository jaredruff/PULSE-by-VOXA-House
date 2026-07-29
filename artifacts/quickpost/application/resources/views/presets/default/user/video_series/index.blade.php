@extends('Template::layouts.master')
@section('content')
<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <h4 class="mb-0">@lang('My Video Series')</h4>
        <a href="{{ route('user.video-series.create') }}" class="btn btn--primary">
            <i class="fa-solid fa-circle-plus"></i> @lang('New Series')
        </a>
    </div>
</div>

@if($seriesList->isEmpty())
<div class="card text-center py-5">
    <div class="py-4">
        <i class="fa-solid fa-film" style="font-size:3rem;color:rgba(255,255,255,.2);"></i>
        <h5 class="mt-3" style="color:rgba(255,255,255,.5);">@lang('No video series yet')</h5>
        <p style="color:rgba(255,255,255,.35);font-size:.9rem;">@lang('Create your first AI video series and start posting faceless content automatically.')</p>
        <a href="{{ route('user.video-series.create') }}" class="btn btn--primary mt-2">@lang('Create Series')</a>
    </div>
</div>
@else
<div class="row g-3">
    @foreach($seriesList as $series)
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                    <div class="flex-grow-1">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <h5 class="mb-0">{{ $series->name }}</h5>
                            {!! $series->statusBadge !!}
                        </div>
                        <p class="mb-1" style="color:rgba(255,255,255,.55);font-size:.88rem;">{{ $series->topic }}</p>
                        <div class="d-flex flex-wrap gap-3 mt-2" style="font-size:.8rem;color:rgba(255,255,255,.4);">
                            <span><i class="fa-solid fa-film me-1"></i>{{ $series->episodes_count }} @lang('episodes')</span>
                            <span><i class="fa-solid fa-clock me-1"></i>{{ $series->publish_time }}</span>
                            <span><i class="fa-solid fa-stopwatch me-1"></i>{{ $series->video_duration }}</span>
                            @foreach($series->platforms ?? [] as $platform)
                                <span><i class="fa-brands fa-{{ $platform }} me-1"></i>{{ ucfirst($platform) }}</span>
                            @endforeach
                            @if($series->latestEpisode)
                                <span>Latest: {!! $series->latestEpisode->statusBadge !!}</span>
                            @endif
                        </div>
                    </div>
                    <div class="d-flex gap-2 flex-wrap">
                        <a href="{{ route('user.video-series.show', $series->id) }}" class="btn btn--primary btn-sm">
                            <i class="fa-solid fa-eye"></i> @lang('Episodes')
                        </a>
                        @if($series->status == \App\Models\VideoSeries::STATUS_ACTIVE)
                            <form action="{{ route('user.video-series.pause', $series->id) }}" method="POST" style="display:inline">
                                @csrf
                                <button class="btn btn--warning btn-sm">
                                    <i class="fa-solid fa-pause"></i> @lang('Pause')
                                </button>
                            </form>
                        @else
                            <form action="{{ route('user.video-series.resume', $series->id) }}" method="POST" style="display:inline">
                                @csrf
                                <button class="btn btn--success btn-sm">
                                    <i class="fa-solid fa-play"></i> @lang('Resume')
                                </button>
                            </form>
                        @endif
                        <form action="{{ route('user.video-series.destroy', $series->id) }}" method="POST"
                              style="display:inline" onsubmit="return confirm('Delete this series and all its episodes?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn--danger btn-sm">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="mt-4">{{ paginateLinks($seriesList) }}</div>
@endif
@endsection
