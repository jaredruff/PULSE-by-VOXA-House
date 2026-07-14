@extends('admin.layouts.app')

@section('panel')
    <div class="row gy-4 justify-content-between mb-3 pb-3">
        <div class="col-xl-4 col-md-6">
            <div class="d-flex flex-wrap justify-content-start w-100">
                <form class="form-inline w-100">
                    <div class="search-input--wrap position-relative">
                        <input type="text" name="search" class="form-control" placeholder="@lang('Search')..." value="{{ request()->search ?? '' }}">
                        <button class="search--btn position-absolute"><i class="fa fa-search"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="row gy-4">
        <div class="col-md-12 mb-30">
            <div class="card b-radius--10 ">
                <div class="card-body p-0">
                    <div class="table-responsive--sm table-responsive">
                        <table class="table table--light style--two custom-data-table">
                            <thead>
                                <tr>
                                    <th>@lang('S.L')</th>
                                    <th class="text-center">@lang('Platforms')</th>
                                    <th>@lang('Title')</th>
                                    <th>@lang('Schedule')</th>
                                    <th>@lang('Status')</th>
                                </tr>
                            </thead>
                            <tbody id="items_table__body">
                                @forelse($posts as $loop=>$post)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        @php
                                            $platformBadgeClasses = [
                                                'facebook'  => 'bg--facebook',
                                                'instagram' => 'bg--instagram',
                                                'linkedin'  => 'bg--linkedin',
                                                'twitter'   => 'bg--twitter',
                                                'tiktok'    => 'bg--tiktok',
                                                'youtube'   => 'bg--youtube',
                                            ];
                                        @endphp

                                        @forelse($post->socialAccounts as $account)
                                            @php
                                                $platformName = strtolower(trim($account->platform->name));

                                                $badgeClass = $platformBadgeClasses[$platformName] ?? 'bg--default';
                                            @endphp

                                            <span class="badge {{ $badgeClass }} mb-2">
                                                {{ ucfirst($account->platform->name) }}
                                            </span>
                                        @empty

                                        @endforelse

                                    </td>

                                    <td>{{ strLimit($post->title, 20) }}</td>

                                    <td>@php echo $post->scheduleStatusBadge; @endphp
                                        @if($post->is_schedule)
                                        <br>
                                        {{ showDateTime($post->schedule_datetime, 'd M Y, H:i:A') }}
                                        @endif
                                    </td>


                                    <td>
                                        @php echo $post->statusBadge; @endphp
                                        @if($post->status == \App\Constants\Status::POST_FAILED)
                                            @php
                                                $firstFailed = $post->socialAccounts->first(fn($a) => $a->pivot->status == 0 && $a->pivot->message);
                                                $failureHint = $firstFailed ? $firstFailed->platform->name . ': ' . $firstFailed->pivot->message : null;
                                            @endphp
                                            @if($failureHint)
                                                <small class="d-block text-danger mt-1" style="max-width:200px;word-break:break-word;">{{ Str::limit($failureHint, 90) }}</small>
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                                @empty

                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div id="pagination-wrapper"  class="pagination__wrapper py-4 {{ $posts->hasPages() ? '' : 'd-none' }}">
                    @if ($posts->hasPages())
                    {{ paginateLinks($posts) }}
                    @endif
                </div>

            </div>
        </div>
    </div>


@endsection

@push('style')
    <style>
        .bg--facebook{
            background-color: hsl(var(--success)/0.1) !important;
            color: hsl(var(--success)) !important;
        }
        .bg--instagram{
            background-color: hsl(var(--danger)/0.1) !important;
            color: hsl(var(--danger)) !important;
        }
        .bg--linkedin{
            background-color: hsl(var(--warning)/0.1) !important;
            color: hsl(var(--warning)) !important;
        }
        .bg--tiktok{
            background-color: hsl(var(--primary)/0.1) !important;
            color: hsl(var(--primary)) !important;
        }
        .bg--youtube{
            background-color: #00c2e01a !important;
            color: #00c2e0 !important;
        }
        .bg--twitter{
            background-color: #ff00bf1a !important;
            color: #ff00bf !important;
        }
    </style>
@endpush


