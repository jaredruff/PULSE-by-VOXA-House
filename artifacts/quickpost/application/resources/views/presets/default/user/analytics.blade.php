@extends($activeTemplate . 'layouts.master')
@section('content')
    <div class="row gy-4">
        <div class="col-lg-2 col-md-3 col-sm-6">
            <div class="dashboard__card card">
                <img class="dc__img" src="{{ getImage($activeTemplateTrue . 'images/star-outline.png') }}"
                    alt="@lang('Image')">
                <div class="dc__account">
                    <span><i class="fa-solid fa-blog"></i></span>
                    <div class="dc__account__content">
                        <h4>@lang('Followers')</h4>
                        <p>{{ getAmount($widgets['followers']['totalFollowers'] ?? 0) }}</p>
                    </div>
                </div>
            </div>
        </div>



        <div class="col-lg-2 col-md-3 col-sm-6">
            <div class="dashboard__card card">
                <img class="dc__img" src="{{ getImage($activeTemplateTrue . 'images/star-outline.png') }}"
                    alt="@lang('Image')">
                <div class="dc__account">
                    <span><i class="fa-solid fa-blog"></i></span>
                    <div class="dc__account__content">
                        <h4>@lang('Likes')</h4>
                        <p>{{ getAmount($widgets['likes']['totalLikes'] ?? 0) }}</p>
                    </div>
                </div>
            </div>
        </div>


        <div class="col-lg-2 col-md-3 col-sm-6">
            <div class="dashboard__card card">
                <img class="dc__img" src="{{ getImage($activeTemplateTrue . 'images/star-outline.png') }}"
                    alt="@lang('Image')">
                <div class="dc__account">
                    <span><i class="fa-solid fa-blog"></i></span>
                    <div class="dc__account__content">
                        <h4>@lang('Comments')</h4>
                        <p>{{ getAmount($widgets['comments']['totalComments'] ?? 0) }}</p>
                    </div>
                </div>
            </div>
        </div>


        <div class="col-lg-2 col-md-3 col-sm-6">
            <div class="dashboard__card card">
                <img class="dc__img" src="{{ getImage($activeTemplateTrue . 'images/star-outline.png') }}"
                    alt="@lang('Image')">
                <div class="dc__account">
                    <span><i class="fa-solid fa-blog"></i></span>
                    <div class="dc__account__content">
                        <h4>@lang('Posts')</h4>
                        <p>{{ getAmount($widgets['posts']['totalPosts'] ?? 0) }}</p>
                    </div>
                </div>
            </div>
        </div>


        <div class="col-lg-2 col-md-3 col-sm-6">
            <div class="dashboard__card card">
                <img class="dc__img" src="{{ getImage($activeTemplateTrue . 'images/star-outline.png') }}"
                    alt="@lang('Image')">
                <div class="dc__account">
                    <span><i class="fa-solid fa-blog"></i></span>
                    <div class="dc__account__content">
                        <h4>@lang('Shares')</h4>
                        <p>{{ getAmount($widgets['shares']['totalShares'] ?? 0) }}</p>
                    </div>
                </div>
            </div>
        </div>


        <div class="col-lg-2 col-md-3 col-sm-6">
            <div class="dashboard__card card">
                <img class="dc__img" src="{{ getImage($activeTemplateTrue . 'images/star-outline.png') }}"
                    alt="@lang('Image')">
                <div class="dc__account">
                    <span><i class="fa-solid fa-blog"></i></span>
                    <div class="dc__account__content">
                        <h4>@lang('Engagement')</h4>
                        <p>{{ $widgets['engagement']['totalEngagement'] ?? 0 }}%</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if (isset($widgets['latestPosts']))
        <div class="card mt-3">
            <div class="row">
                <div class="col-lg-12">
                    <h6 class="post__title">@lang('Latest Posts') </h6>
                    <table class="table table--responsive--md">
                        <thead>
                            <tr>
                                <th>@lang('S.l')</th>
                                <th> @lang('Platform')</th>
                                <th> @lang('Content')</th>
                                <th> @lang('Publish Date')</th>
                                <th> @lang('Reaction')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($widgets['latestPosts'] ?? [] as $loop=>$post)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="{{ $widgets['profileImage'] ?? '' }}"
                                                class="rounded-circle me-2"
                                                width="40" height="40"
                                                alt="Profile">

                                            <span class="fw-semibold">{{ $widgets['pageName'] ?? '' }}</span>
                                        </div>
                                    </td>

                                    <td>
                                        <a href="{{ $post['permalink'] }}" target="_blank" class="text-decoration-none text-dark">
                                            <div class="d-flex align-items-start">
                                                @if ($post['image'])
                                                    <img src="{{ $post['image'] }}"
                                                        class="img-fluid rounded me-2"
                                                        style="width: 70px; height: 70px; object-fit: cover;"
                                                        alt="Post Image">
                                                @endif

                                                <p class="mb-0 text-muted">
                                                    {{ strLimit($post['text'] ?? '', 70) }}
                                                </p>
                                            </div>
                                        </a>
                                    </td>

                                    <td>
                                        {{ showDateTime($post['date'] ?? '') }}
                                    </td>

                                    <td>
                                        <div class="d-flex justify-content-end gap-3">
                                            <span class="d-flex align-items-center">
                                                <i class="fa-solid fa-comment-dots me-1 text-primary"></i>
                                                {{ getAmount($post['comments'] ?? 0) }}
                                            </span>

                                            <span class="d-flex align-items-center">
                                                <i class="fa-solid fa-thumbs-up me-1 text-success"></i>
                                                {{ getAmount($post['likes'] ?? 0) }}
                                            </span>
                                        </div>
                                    </td>
                                </tr>

                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
@endsection

@push('breadcrumb-plugins')
    <form action="" method="GET" id ="account-form">
        <div class="search__box">
            <select class="form-select select2 account w-100" name="account_id" data-minimum-results-for-search="-1">
                @foreach ($socialAccounts as $account)
                    <option value="{{ $account->id }}" @selected(request()->account_id == $account->id)>{{ $account->profile_name }}</option>
                @endforeach
            </select>
        </div>
    </form>
@endpush

@push('style-lib')
    <link rel="stylesheet" href="{{ asset('assets/common/css/select2.min.css') }}">
@endpush

@push('script-lib')
    <script src="{{ asset('assets/common/js/select2.min.js') }}"></script>
    <script src="{{ asset('assets/common/js/apexcharts.min.js') }}"></script>
@endpush

@push('script')
    <script>
        (function($) {
            "use strict";
            $('.account').on('change', function() {
                $('#account-form').submit();
            });
        })(jQuery);
    </script>
@endpush
