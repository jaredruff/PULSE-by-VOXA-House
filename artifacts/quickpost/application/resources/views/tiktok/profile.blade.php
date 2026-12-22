@extends('Template::layouts.master')
@section('content')
    <div class="row gy-4">
        <div class="col-12 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h5 class="mb-0"><i class="fa-brands fa-tiktok"></i> @lang('TikTok profile')</h5>
            <a href="{{ route('user.social.account.index') }}" class="btn btn--base btn-sm">@lang('Back to social accounts')</a>
        </div>

        @if ($reconnect)
            <div class="col-12">
                <div class="alert alert-warning mb-0 d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <span>@lang('This TikTok account needs to be reconnected.')</span>
                    <a href="{{ route('user.social.account.connect', 'tiktok') }}" class="btn btn--base btn-sm"><i class="fa-solid fa-rotate-right me-1"></i>@lang('Reconnect')</a>
                </div>
            </div>
        @else
        @if (!$profile['ok'])
            <div class="col-12">
                <div class="alert alert-warning mb-0">@lang('TikTok could not load this profile right now. Please try again later.')</div>
            </div>
        @else
            @php $u = $profile['data']; @endphp
            <div class="col-12">
                <div class="card custom--card">
                    <div class="card-body d-flex flex-wrap align-items-center gap-3">
                        <img src="{{ $u['avatar_url'] ?? $account->profile_image }}" alt="" width="80" height="80" class="rounded-circle" style="object-fit:cover">
                        <div class="flex-grow-1">
                            <h5 class="mb-1">{{ $u['display_name'] ?? $account->profile_name }}
                                @if (!empty($u['is_verified']))
                                    <i class="fa-solid fa-circle-check text-primary" title="@lang('Verified')"></i>
                                @endif
                            </h5>
                            @if (!empty($u['username']))
                                <p class="mb-1 text-muted">{{ '@' . $u['username'] }}</p>
                            @endif
                            @if (!empty($u['bio_description']))
                                <p class="mb-0">{{ $u['bio_description'] }}</p>
                            @endif
                        </div>
                        @if (!empty($u['profile_deep_link']))
                            <a href="{{ $u['profile_deep_link'] }}" target="_blank" rel="noopener" class="btn btn--base btn-sm">@lang('Open in TikTok')</a>
                        @endif
                    </div>
                    <div class="card-footer d-flex flex-wrap gap-4">
                        @foreach (['follower_count' => 'Followers', 'following_count' => 'Following', 'likes_count' => 'Likes', 'video_count' => 'Videos'] as $key => $label)
                            <div><strong>{{ number_format((int) ($u[$key] ?? 0)) }}</strong> <span class="text-muted">{{ __($label) }}</span></div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        <div class="col-12">
            <h6 class="mb-3">@lang('Videos')</h6>
            @if (!$videos['ok'])
                <div class="alert alert-warning mb-0">@lang('TikTok could not load the videos right now. Please try again later.')</div>
            @elseif (empty($videos['data']['videos']))
                <p class="text-muted mb-0">@lang('No videos yet.')</p>
            @else
                <div class="row g-3">
                    @foreach ($videos['data']['videos'] as $video)
                        <div class="col-6 col-md-4 col-xl-3">
                            <div class="card h-100">
                                <a href="{{ $video['share_url'] ?? '#' }}" target="_blank" rel="noopener">
                                    <img src="{{ $video['cover_image_url'] ?? '' }}" alt="" class="card-img-top" style="aspect-ratio:9/16;object-fit:cover;background:#eee">
                                </a>
                                <div class="card-body p-2">
                                    <p class="small mb-1">{{ \Illuminate\Support\Str::limit($video['title'] ?? ($video['video_description'] ?? ''), 80) ?: __('Untitled') }}</p>
                                    <small class="text-muted d-block">
                                        @if (!empty($video['create_time'])){{ date('M j, Y', (int) $video['create_time']) }} · @endif
                                        {{ number_format((int) ($video['view_count'] ?? 0)) }} @lang('views') ·
                                        {{ number_format((int) ($video['like_count'] ?? 0)) }} @lang('likes') ·
                                        {{ number_format((int) ($video['comment_count'] ?? 0)) }} @lang('comments')
                                    </small>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                @if (!empty($videos['data']['has_more']) && !empty($videos['data']['cursor']))
                    <div class="mt-3">
                        <a href="{{ route('user.tiktok.profile', $account->id) }}?cursor={{ (int) $videos['data']['cursor'] }}" class="btn btn--base btn-sm">@lang('Older videos')</a>
                    </div>
                @endif
            @endif
        </div>
        @endif
    </div>
@endsection
