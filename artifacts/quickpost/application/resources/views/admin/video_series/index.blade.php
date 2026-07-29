@extends('admin.layouts.app')
@section('panel')
<div class="row">
    <div class="col-12">
        <div class="card b-radius--10">
            <div class="card-body p-0">
                <div class="table-responsive--sm table-responsive">
                    <table class="table table--light style--two">
                        <thead>
                            <tr>
                                <th>@lang('User')</th>
                                <th>@lang('Series Name')</th>
                                <th>@lang('Topic')</th>
                                <th>@lang('Platforms')</th>
                                <th>@lang('Episodes')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($seriesList as $series)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.users.detail', $series->user_id) }}">
                                        {{ $series->user->username ?? '—' }}
                                    </a>
                                </td>
                                <td>{{ $series->name }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($series->topic, 40) }}</td>
                                <td>
                                    @foreach($series->platforms ?? [] as $p)
                                        <span class="badge badge--primary">{{ ucfirst($p) }}</span>
                                    @endforeach
                                </td>
                                <td>{{ $series->episodes_count }}</td>
                                <td>{!! $series->statusBadge !!}</td>
                                <td>
                                    @if($series->status == \App\Models\VideoSeries::STATUS_ACTIVE)
                                    <form action="{{ route('admin.video-series.pause', $series->id) }}" method="POST" style="display:inline">
                                        @csrf
                                        <button class="btn btn--warning btn-sm">@lang('Pause')</button>
                                    </form>
                                    @else
                                    <form action="{{ route('admin.video-series.resume', $series->id) }}" method="POST" style="display:inline">
                                        @csrf
                                        <button class="btn btn--success btn-sm">@lang('Resume')</button>
                                    </form>
                                    @endif
                                    <form action="{{ route('admin.video-series.destroy', $series->id) }}" method="POST"
                                          style="display:inline" onsubmit="return confirm('Delete this series?')">
                                        @csrf
                                        <button class="btn btn--danger btn-sm"><i class="las la-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center">@lang('No video series found.')</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($seriesList->hasPages())
            <div class="card-footer py-4">
                {{ paginateLinks($seriesList) }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('breadcrumb-plugins')
<form action="" method="GET" class="d-flex gap-2">
    <input type="text" name="search" class="form-control" placeholder="@lang('Search by name or user')" value="{{ request('search') }}">
    <button type="submit" class="btn btn--primary">@lang('Search')</button>
</form>
@endpush
