@extends('Template::layouts.frontend')
@section('content')
@php
    $bannerContent = getContent('banner.content', true);
    $bannerElements = getContent('banner.element', false, 6);
    $bannerImages = getContent('banner_image.element', false, 3);
@endphp

<!--==========================  Hero Section Start  ==========================-->
<section class="hero__area hero__area--editorial">
    <div class="hero__editorial__media">
        <img class="hero__editorial__media--desktop" src="{{ asset('assets/images/frontend/hero/hero-banner.jpg') }}" alt="@lang('Voxa House')">
        <img class="hero__editorial__media--mobile" src="{{ asset('assets/images/frontend/hero/hero-banner-mobile.png') }}" alt="@lang('Voxa House')">
        <div class="hero__editorial__scrim"></div>
    </div>
    <div class="container">
        <div class="hero__editorial__content">
            <ul class="hero__editorial__social">
                <li><a href="#" target="_blank" aria-label="TikTok"><img src="{{ asset('assets/images/frontend/social/tiktok.png') }}" alt="TikTok"></a></li>
                <li><a href="#" target="_blank" aria-label="Instagram"><img src="{{ asset('assets/images/frontend/social/instagram.png') }}" alt="Instagram"></a></li>
                <li><a href="#" target="_blank" aria-label="X"><img src="{{ asset('assets/images/frontend/social/x.png') }}" alt="X"></a></li>
                <li><a href="#" target="_blank" aria-label="Facebook"><img src="{{ asset('assets/images/frontend/social/facebook.png') }}" alt="Facebook"></a></li>
                <li><a href="#" target="_blank" aria-label="LinkedIn"><img src="{{ asset('assets/images/frontend/social/linkedin.png') }}" alt="LinkedIn"></a></li>
                <li><a href="#" target="_blank" aria-label="Snapchat"><img src="{{ asset('assets/images/frontend/social/snapchat.png') }}" alt="Snapchat"></a></li>
            </ul>
            <span class="hero__editorial__eyebrow">{{ __($bannerContent->data_values->title ?? 'Voxa House') }}</span>
            <h1>{!! __($bannerContent->data_values->heading) !!}</h1>
            <p>{{ __($bannerContent->data_values->subheading) }}</p>
            <div class="hero__btn">
                <a href="{{ url($bannerContent->data_values->primary_button_url)}}" class="btn btn--base">{{ __($bannerContent->data_values->primary_button_text) }}</a>
                <a href="{{ url($bannerContent->data_values->secondary_button_url)}}" class="btn btn--white">{{ __($bannerContent->data_values->secondary_button_text) }}</a>
            </div>
        </div>
    </div>
</section>
<!--==========================  Hero Section End  ==========================-->

@if($sections->secs != null)
    @foreach(json_decode($sections->secs) as $sec)
        @includeIf('Template::sections.'.$sec)
    @endforeach
@endif
@endsection


