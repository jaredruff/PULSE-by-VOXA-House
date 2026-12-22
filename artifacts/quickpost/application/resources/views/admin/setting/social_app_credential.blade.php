@extends('admin.layouts.app')
@section('panel')
    <div class="row gy-4 justify-content-start mb-none-30">
        <div class="col-xxl-3 col-xl-3 col-lg-4 col-md-4">
            @include('admin.components.navigate_sidebar')
        </div>

        <div class="col-xxl-9 col-xl-9 col-lg-8 col-md-8 mb-30">
            <div class="row gy-4">
                <div class="col-md-12 mb-30">
                    <div class="card b-radius--10 ">
                        <div class="card-body p-0">
                            <div class="table-responsive--sm table-responsive">
                                <table class="table table--light style--two custom-data-table">
                                    <thead>
                                        <tr>
                                            <th>@lang('Title')</th>
                                            <th>@lang('Client ID')</th>
                                            <th>@lang('Status')</th>
                                            <th>@lang('Action')</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($credentials as $key => $credential)
                                            <tr>
                                                <td class="fw-bold">{{ ucfirst($key) }}</td>
                                                <td>{{ $credential->client_id }}</td>
                                                <td>
                                                    @if ($credential->status == Status::ENABLE)
                                                        <span class="badge badge--success">@lang('Enabled')</span>
                                                    @else
                                                        <span class="badge badge--warning">@lang('Disabled')</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="d-flex justify-content-end align-items-center gap-2">
                                                        <div class="form-group mb-0">
                                                            <label class="switch m-0" title="@lang('Change Status')">
                                                                <input type="checkbox" class="toggle-switch confirmationBtn" data-action="{{ route('admin.setting.social_app.credentials.status.update', $key) }}"
                                                                data-question="@lang('Are you sure to change credential status from this system?')" @checked($credential->status)>
                                                                <span class="slider round"></span>
                                                            </label>
                                                        </div>

                                                        <button type="button" data-type="{{ $key }}" class="btn btn-sm helpBtn" title="@lang('Help')">
                                                            <i class="fa-solid fa-question"></i>
                                                        </button>
                                                        <button class="btn btn-sm editBtn" data-client_id="{{ $credential->client_id }}" data-client_secret="{{ $credential->client_secret }}" @if($key == 'youtube') data-api_key="{{ $credential->api_key }}" @endif data-key="{{ $key }}" data-action="{{ route('admin.setting.social_app.credentials.update', $key) }}" data-callbackurl="{{ route('user.social.account.connect.callback', $key == 'linkedin' ? 'linkedin-openid' : $key) }}" title="@lang('Configure')">
                                                            <i class="fa-solid fa-gears"></i>
                                                        </button>

                                                    </div>
                                                </td>
                                            </tr>
                                        @empty

                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- EDIT METHOD MODAL --}}
    <div id="editModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('Update Credential'): <span class="credential-name text-end fw-bold"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">

                    </button>
                </div>
                <form method="POST" action="">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label>@lang('Client ID')</label>
                            <input type="text" class="form-control" name="client_id">
                        </div>
                        <div class="form-group">
                            <label>@lang('Client Secret')</label>
                            <input type="text" class="form-control" name="client_secret">
                        </div>
                        <div class="form-group youtube_key">
                            <label>@lang('API Key')</label>
                            <input type="text" class="form-control" name="api_key">
                        </div>

                        <div class="form-group">
                            <label>@lang('Callback URL')</label>
                            <div class="input-group">
                                <input type="text" class="form-control callback" readonly>
                                <button type="button" class="input-group-text copyInput" title="@lang('Copy')">
                                    <i class="las la-clipboard"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn--primary" id="editBtn">@lang('Submit')</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    {{-- HELP METHOD MODAL --}}
    <div id="helpModal" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">@lang('How to get credentials?')</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <div class="modal-body">
                    <ul class="desc">

                    </ul>
                </div>
            </div>
        </div>
    </div>
    <x-confirmation-modal/>
@endsection

@push('script')
    <script>
        (function($) {
            "use strict";

            $(document).on('click', '.editBtn', function() {
                let modal = $('#editModal');
                let data = $(this).data();
                modal.find('form').attr('action', $(this).data('action'));
                modal.find('.credential-name').text(data.key);
                modal.find('[name=client_id]').val(data.client_id);
                modal.find('[name=client_secret]').val(data.client_secret);
                if(data.key == 'youtube'){
                    modal.find('.youtube_key').show();
                    modal.find('[name=api_key]').val(data.api_key);
                }else{
                    modal.find('.youtube_key').hide();
                }
                modal.find('.callback').val($(this).data('callbackurl'));
                modal.modal('show');
            });


            $('.copyInput').on('click', function(e) {
                var copybtn = $(this);
                var input = copybtn.closest('.input-group').find('input');
                if (input && input.select) {
                    input.select();
                    try {
                        document.execCommand('SelectAll')
                        document.execCommand('Copy', false, null);
                        input.blur();
                        notify('success', `Copied: ${copybtn.closest('.input-group').find('input').val()}`);
                    } catch (err) {

                    }
                }
            });


            $(document).on('click', '.helpBtn', function() {
                var modal = $('#helpModal');
                var type = $(this).data('type');
                var html = '';

                if(type == 'google'){ // YouTube / Google
                    html = `
                        <li class="mb-2"><span class="fw-bold">@lang('Step 1'):</span> @lang('Go to') <a href="https://console.cloud.google.com" target="_blank">@lang('Google Cloud Console')</a></li>
                        <li class="mb-2"><span class="fw-bold">@lang('Step 2'):</span> @lang('Create a new project')</li>
                        <li class="mb-2"><span class="fw-bold">@lang('Step 3'):</span> @lang('Go to APIs & Services → OAuth consent screen and select External. Fill out details and publish')</li>
                        <li class="mb-2"><span class="fw-bold">@lang('Step 4'):</span> @lang('Go to APIs & Services → Credentials → Create Credentials → OAuth Client ID')</li>
                        <li class="mb-2"><span class="fw-bold">@lang('Step 5'):</span> @lang('Select Web Application, add your Authorized Redirect URI and create the client')</li>
                        <li class="mb-2"><span class="fw-bold">@lang('Step 6'):</span> @lang('Copy your Client ID and Client Secret and paste them into your admin panel')</li>
                        <li class="mb-2"><span class="fw-bold">@lang('Step 7 (API Key)'):</span> @lang('Go to Credentials → Create Credentials → API Key and copy the generated API Key')</li>
                    `;

                } else if(type == 'facebook'){
                    html = `
                        <li class="mb-2"><span class="fw-bold">@lang('Step 1:')</span> @lang('Go to') <a href="https://developers.facebook.com/" target="_blank">@lang('Meta for Developers')</a></li>
                        <li class="mb-2"><span class="fw-bold">@lang('Step 2:')</span> @lang('Create an App (Consumer)')</li>
                        <li class="mb-2"><span class="fw-bold">@lang('Step 3:')</span> @lang('Enable Facebook Login and configure settings')</li>
                        <li class="mb-2"><span class="fw-bold">@lang('Step 4:')</span> @lang('Add Valid OAuth Redirect URIs')</li>
                        <li class="mb-2"><span class="fw-bold">@lang('Step 5:')</span> @lang('Copy App ID and App Secret from Settings → Basic')</li>
                    `;

                } else if(type == 'instagram'){
                    html = `
                        <li class="mb-2"><span class="fw-bold">@lang('Step 1:')</span>
                            @lang('Go to') <a href="https://developers.facebook.com/" target="_blank">@lang('Meta for Developers')</a>
                        </li>
                        <li class="mb-2"><span class="fw-bold">@lang('Step 2:')</span> @lang('Create a Consumer App')</li>
                        <li class="mb-2"><span class="fw-bold">@lang('Step 3:')</span> @lang('Enable Instagram Basic Display / Instagram Login')</li>
                        <li class="mb-2"><span class="fw-bold">@lang('Step 4:')</span> @lang('Add Redirect URI under Instagram settings')</li>
                        <li class="mb-2"><span class="fw-bold">@lang('Step 5:')</span> @lang('Copy App ID and App Secret')</li>
                    `;

                } else if(type == 'linkedin'){
                    html = `
                        <li class="mb-2"><span class="fw-bold">@lang('Step 1'):</span>
                            @lang('Go to') <a href="https://www.linkedin.com/developers/" target="_blank">@lang('LinkedIn Developer Portal')</a>
                        </li>
                        <li class="mb-2"><span class="fw-bold">@lang('Step 2'):</span> @lang('Create an App')</li>
                        <li class="mb-2"><span class="fw-bold">@lang('Step 3'):</span> @lang('Enable Sign In with LinkedIn')</li>
                        <li class="mb-2"><span class="fw-bold">@lang('Step 4'):</span> @lang('Add OAuth Redirect URI')</li>
                        <li class="mb-2"><span class="fw-bold">@lang('Step 5'):</span> @lang('Copy Client ID and Client Secret')</li>
                    `;

                } else if(type == 'twitter'){
                    html = `
                        <li class="mb-2"><span class="fw-bold">@lang('Step 1:')</span>
                            @lang('Go to') <a href="https://developer.twitter.com" target="_blank">@lang('Twitter Developer Portal')</a></li>
                        <li class="mb-2"><span class="fw-bold">@lang('Step 2:')</span> @lang('Create Project & App')</li>
                        <li class="mb-2"><span class="fw-bold">@lang('Step 3:')</span> @lang('Enable OAuth 2.0 and configure redirect URLs')</li>
                        <li class="mb-2"><span class="fw-bold">@lang('Step 4:')</span> @lang('Copy Client ID, Client Secret, API Key, API Secret')</li>
                    `;

                } else if(type == 'tiktok'){
                    html = `
                        <li class="mb-2"><span class="fw-bold">@lang('Step 1:')</span>
                            @lang('Go to') <a href="https://developers.tiktok.com" target="_blank">@lang('TikTok Developer Portal')</a></li>
                        <li class="mb-2"><span class="fw-bold">@lang('Step 2:')</span> @lang('Create an App and fill required info')</li>
                        <li class="mb-2"><span class="fw-bold">@lang('Step 3:')</span> @lang('Enable Login Kit under Products')</li>
                        <li class="mb-2"><span class="fw-bold">@lang('Step 4:')</span> @lang('Go to App Settings → OAuth and add Redirect URL')</li>

                        <hr>
                        <li class="fw-bold mb-1">@lang('Content Posting API Steps'):</li>
                        <li>@lang('Enable Content Posting API under Products')</li>
                        <li>@lang('Turn on Direct Post')</li>
                        <li>@lang('Verify your domain for posting permissions')</li>
                    `;
                }

                $('.desc').html(html);
                modal.modal('show');
            });



        })(jQuery);
    </script>
@endpush
