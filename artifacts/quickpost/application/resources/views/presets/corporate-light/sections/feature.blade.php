@php
    $content = getContent('feature.content', true);
    $elements = getContent('feature.element', false, 3);
    $heroImages = ['card-multiplatform.jpg', 'card-categories.jpg', 'card-templates.jpg'];
@endphp

<!--==========================  Key Feature Section Start  ==========================-->
<section class="key__feature features__home__section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="key__topbar mb-60">
                    <div class="section__heading ms-0">
                        <span class="text--pink">{{ __($content->data_values->title) }}</span>
                        <h2>{{ __($content->data_values->heading) }}</h2>
                        <p>{{ __($content->data_values->subheading) }}</p>
                    </div>
                    <a href="{{ route('features') }}" class="btn btn--base">@lang('View all Features')</a>
                </div>
            </div>
        </div>
        <div class="row gy-4 justify-content-center">
            @forelse($elements as $item)
            <div class="col-md-4 col-sm-6 features__card__col">
                <div class="key__feature__single features__card">
                    <div class="features__card__photo"
                         style="background-image: url('{{ asset('assets/images/frontend/feature-hero/' . ($heroImages[$loop->index] ?? 'card-ai.jpg')) }}')">
                    </div>
                    <h4>{{ __($item->data_values->title) }}</h4>
                    <p>{{ __($item->data_values->description) }}</p>
                    <span class="features__card__link">@lang('Learn More') &rarr;</span>
                </div>
            </div>
            @empty
            @endforelse
        </div>
    </div>
</section>
<!--==========================  Key Feature Section End  ==========================-->
