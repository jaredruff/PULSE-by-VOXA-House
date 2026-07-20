@extends('Template::layouts.frontend')
@section('content')

{{-- ============================================================
     FAQ PAGE — Luxury editorial, matches site aesthetic
     ============================================================ --}}

<section class="faq__editorial">
    <div class="container">
        <div class="faq__editorial__header">
            <span class="industries__eyebrow">FREQUENTLY ASKED QUESTIONS</span>
            <h1 class="faq__editorial__title">Everything You Need<br>to Know About PULSE.</h1>
            <p class="faq__editorial__sub">From setup to publishing — answers to the questions we hear most.</p>
        </div>

        <div class="faq__editorial__cols">

            {{-- Left column --}}
            <div class="faq__editorial__col">

                <div class="faq__item">
                    <h3 class="faq__q">What social platforms does PULSE support?</h3>
                    <p class="faq__a">PULSE supports Facebook, Instagram, Twitter/X, LinkedIn, TikTok, YouTube, and more. Connect as many accounts as your plan allows and schedule to all of them from a single dashboard.</p>
                </div>

                <div class="faq__item">
                    <h3 class="faq__q">How far in advance can I schedule posts?</h3>
                    <p class="faq__a">There is no limit. Schedule days, weeks, or months ahead. Many users batch an entire month of content in one sitting and let PULSE handle the rest automatically.</p>
                </div>

                <div class="faq__item">
                    <h3 class="faq__q">Can I manage multiple brands or clients?</h3>
                    <p class="faq__a">Yes. Higher-tier plans allow you to manage multiple social profiles and accounts under one dashboard — ideal for agencies, freelancers, and businesses running several brands.</p>
                </div>

                <div class="faq__item">
                    <h3 class="faq__q">What happens if a post fails to publish?</h3>
                    <p class="faq__a">PULSE logs all publishing attempts and notifies you of any failures. The most common cause is an expired social media access token — simply reconnect the account and reschedule.</p>
                </div>

                <div class="faq__item">
                    <h3 class="faq__q">Is there a free plan?</h3>
                    <p class="faq__a">Yes — PULSE offers a free plan so you can explore the platform before committing. Free plan users can connect accounts and schedule a limited number of posts per month.</p>
                </div>

            </div>

            {{-- Right column --}}
            <div class="faq__editorial__col">

                <div class="faq__item">
                    <h3 class="faq__q">Do I need a credit card to sign up?</h3>
                    <p class="faq__a">No. You can create a PULSE account and use the free plan without entering any payment information. A card is only required when you upgrade to a paid plan.</p>
                </div>

                <div class="faq__item">
                    <h3 class="faq__q">How do I connect my social media accounts?</h3>
                    <p class="faq__a">From your dashboard, go to Social Accounts and click Connect. You will be redirected to the platform's official OAuth login — PULSE never stores your social media passwords.</p>
                </div>

                <div class="faq__item">
                    <h3 class="faq__q">Can I upload images and videos to posts?</h3>
                    <p class="faq__a">Yes. PULSE supports image and video attachments for posts. Upload your media directly in the post composer and it will be included when the post publishes.</p>
                </div>

                <div class="faq__item">
                    <h3 class="faq__q">What industries does PULSE work for?</h3>
                    <p class="faq__a">PULSE is built for every type of business — from solo content creators and real estate agents to hotels, restaurants, law firms, fitness studios, and beyond. If you have an audience on social media, PULSE can help you reach them consistently.</p>
                </div>

                <div class="faq__item">
                    <h3 class="faq__q">How do I get support if I have a problem?</h3>
                    <p class="faq__a">Our support team is available through the Help Desk inside your dashboard. You can also <a href="{{ route('contact') }}">contact us here</a> and we will get back to you promptly.</p>
                </div>

            </div>
        </div>

        <div class="faq__editorial__cta">
            <p>Still have questions?</p>
            <a href="{{ route('contact') }}" class="btn btn--industries-primary">Get in Touch →</a>
            <a href="{{ route('pricing') }}" class="btn btn--industries-ghost">View Pricing</a>
        </div>
    </div>
</section>

@endsection
