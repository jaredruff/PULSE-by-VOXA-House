@extends('Template::layouts.master')
@section('content')
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="dashboard__table">
                    <table class="table table--responsive--lg">
                        <thead>
                            <tr>
                                <th>@lang('S.L')</th>
                                <th class="text-start">@lang('Account')</th>
                                <th>@lang('Platform')</th>
                                <th>@lang('Title')</th>
                                <th>@lang('Created At')</th>
                                <th>@lang('Status')</th>
                                <th>@lang('Action')</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($post->socialAccounts as $loop => $account)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        <div class="d-flex gap-2 align-items-center">
                                            <div class="dc__account__img">
                                                <img class="fit--img"
                                                    src="{{ getImage(getFilePath('platform') . '/' . $account->platform?->image, getFileSize('platform')) }}"
                                                    alt="image">
                                                <img class="fit--img dc__platfrom"
                                                    src="{{ $account->profile_image != null ? $account->profile_image : getImage('assets/images/general/avatar.png') }}"
                                                    alt="">
                                            </div>
                                            <div class="table__plt">
                                                <h4>{{ $account->profile_name }}</h4>
                                                <p>{{ $account->platform?->name ?? '' }}</p>
                                            </div>
                                        </div>
                                    </td>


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

                                        @php
                                            $platformName = strtolower(trim($account->platform->name));

                                            $badgeClass = $platformBadgeClasses[$platformName] ?? 'bg--default';
                                        @endphp

                                        <span class="badge {{ $badgeClass }} mb-2">
                                            {{ ucfirst($account->platform->name) }}
                                        </span>
                                    </td>


                                    <td>{{ strLimit(__($post->title), 10) }}</td>
                                    <td>{{ showDateTime($post->created_at, 'd M Y, H:i:A') }}</td>

                                    <td>
                                        @if($account->pivot->status == 1)
                                            <span class="badge badge--success">@lang('Published')</span>
                                        @else
                                            <span class="badge badge--danger">@lang('Failed')</span>
                                            @if($account->pivot->message)
                                                <small class="d-block text-danger mt-1" style="max-width:220px;word-break:break-word;">{{ $account->pivot->message }}</small>
                                            @endif
                                        @endif
                                    </td>

                                    <td>
                                        @if($account->pivot->status == 0)
                                        <a class="btn btn--base btn--sm confirmationBtn" href="javascript:void(0)" data-action="{{ route('user.posts.republish', ['post_id' => $post->id, 'account_id' => $account->id]) }}"

                                           data-question="@lang('Are you sure to republish this post?')">@lang('Republish')</a>
                                        @else

                                        <a class="btn btn--base btn--sm" href="{{ route('user.posts.index') }}" >@lang('Back To Posts')</a>
                                        @endif


                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="100%" class="text-center">{{ __($emptyMessage) }}</td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>



            </div>
        </div>
    </div>

        <x-confirmation-modal></x-confirmation-modal>
@endsection


