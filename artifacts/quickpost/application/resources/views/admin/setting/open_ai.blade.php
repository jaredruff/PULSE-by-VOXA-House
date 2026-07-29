@extends('admin.layouts.app')
@section('panel')
    <div class="row gy-4 justify-content-start mb-none-30">
        <div class="col-xxl-3 col-xl-3 col-lg-12">
            @include('admin.components.navigate_sidebar')
        </div>

        <div class="col-xxl-9 col-xl-9 col-lg-12 mb-30">
            <form action="{{ route('admin.setting.openai.update') }}" method="POST">
                @csrf
                <div class="row gy-4">
                    <div class="col-xxl-12">
                        <div class="card bg--white br--solid radius--base p-16">
                            <h5 class="mb-3">@lang('Open Ai Setup')</h5>

                            <div class="row gy-4 mb-4 pb-3">
                                <div class="col-md-12 col-xs-12">
                                    <label class="required">@lang('API Key')</label>
                                    <input class="form-control" type="text" name="api_key" required value="{{ $general->api_key }}">
                                </div>
                                <div class="col-md-6 col-xs-12">
                                    <label class="required">@lang('Max Result Length')</label>
                                    <input class="form-control" type="number" name="gpt_max_result_length" required value="{{ $general->gpt_max_result_length }}" step="1" min="100">
                                </div>
                                <div class="col-md-6 col-xs-12">
                                    <label> @lang('GPT Model')</label>
                                    <select class="form-control form-select" name="gpt_model">
                                        @foreach ($gpt_models as $key => $data)
                                            <option value="{{ $data->name }}" @selected($general->gpt_model == $data->name)>
                                                {{ $data->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row gy-4 mb-4 pb-3">
                                <h5 class="mb-3">@lang('AI Generate Control')</h5>

                                <div class="col-md-6 col-xs-12">
                                    <label> @lang('Per Hashtag Generatae Credits')</label>
                                    <input class="form-control" type="number" name="per_hashtag_credit" value="{{ getAmount($general->per_hashtag_credit) }}" step="any" min="0">
                                </div>
                                <div class="col-md-6 col-xs-12">
                                    <label> @lang('Per Content Generatae Credits')</label>
                                    <input class="form-control" type="number" name="per_content_credit" value="{{ getAmount($general->per_content_credit) }}" step="any" min="0">
                                </div>
                                <div class="col-md-6 col-xs-12">
                                    <label> @lang('Per Image Generatae Credits')</label>
                                    <input class="form-control" type="number" name="per_image_credit" value="{{ getAmount($general->per_image_credit) }}" step="any" min="0">
                                </div>
                                <div class="col-md-6 col-xs-12">
                                    <label>@lang('Per Credit Price')</label>
                                    <div class="input-group">
                                        <input type="text" name="per_credit_price" class="form-control border-radius-5" value="{{ getAmount($general->per_credit_price)  }}" step="any" min="0">
                                        <span class="input-group-text bg--primary text--white">{{ __($general->cur_text) }} </span>
                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-6">
                                    <div class="form-group d-flex justify-content-between align-items-center">
                                        <label class="fw--500 mb-0">@lang('AI Image Generate')</label>
                                        <label class="switch m-0">
                                            <input type="checkbox" class="toggle-switch" name="image_generate_status" {{ $general->image_generate_status ? 'checked' : null }}>
                                            <span class="slider round"></span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                                            <div class="row gy-4 mb-4 pb-3">
                                <h5 class="mb-2">@lang('AI Video Series (Shotstack)')</h5>
                                <p class="text-muted small mb-2">@lang('Required for automated video rendering. Get your API key at') <a href="https://shotstack.io" target="_blank">shotstack.io</a>.</p>

                                <div class="col-md-12 col-xs-12">
                                    <label>@lang('Shotstack API Key')</label>
                                    <input class="form-control" type="text" name="shotstack_api_key"
                                           placeholder="ss-sandbox-..." value="{{ $general->shotstack_api_key ?? '' }}">
                                </div>
                                <div class="col-md-4 col-sm-6">
                                    <div class="form-group d-flex justify-content-between align-items-center">
                                        <label class="fw--500 mb-0">@lang('Enable Video Series')</label>
                                        <label class="switch m-0">
                                            <input type="checkbox" class="toggle-switch" name="video_series_status"
                                                   {{ ($general->video_series_status ?? 0) ? 'checked' : '' }}>
                                            <span class="slider round"></span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col text-end">
                                    <button type="submit" class="btn btn--primary">@lang('Save Changes')</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('breadcrumb-plugins')
    <a class="btn btn--primary" href="{{ route('admin.setting.openai.model') }}"><i class="fa-solid fa-wand-magic-sparkles"></i> @lang('Model Import')</a>
@endpush
