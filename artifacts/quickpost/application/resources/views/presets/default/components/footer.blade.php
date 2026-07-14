@php
    $socialLinks    = getContent('social_icon.element', false, 6);
    $contact        = getContent('contact_us.content', true);
    $newsletter     = getContent('subscribe.content', true);
    $footerPolicies = App\Models\Frontend::where('data_keys', 'policy_pages.element')->get();
@endphp
<!--== Footer V2 — Voxa House Editorial ==-->
<footer class="footer__area">
    <div class="footer__v2">
        <div class="container">

            <div class="footer__v2__main">

                {{-- ── Brand column ── --}}
                <div class="footer__v2__brand">
                    <a href="{{ route('home') }}" class="footer__v2__brand__logo">
                        <img src="{{ siteLogo('white') }}" alt="Voxa House">
                    </a>
                    <p class="footer__v2__brand__tagline">
                        {{ __($contact->data_values->short_details ?? 'The creator network for modern brands.') }}
                    </p>
                    <div class="footer__v2__brand__social">
                        @forelse($socialLinks as $item)
                            <a href="{{ $item->data_values->url }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="footer__v2__social__link">
                                @php echo $item->data_values->social_icon @endphp
                            </a>
                        @empty
                        @endforelse
                    </div>
                </div>

                {{-- ── PULSE Links ── --}}
                <div class="footer__v2__col" id="footer-col-pulse">
                    <button class="footer__v2__acc-btn" aria-expanded="false" aria-controls="footer-acc-pulse">
                        <span>PULSE</span>
                        <i class="fa-solid fa-chevron-down footer__v2__acc-icon"></i>
                    </button>
                    <p class="footer__v2__col__title">PULSE</p>
                    <div class="footer__v2__acc-content" id="footer-acc-pulse">
                        <ul class="footer__v2__col__list">
                            <li><a href="{{ route('home') }}">Home</a></li>
                            <li><a href="{{ route('features') }}">Features</a></li>
                            <li><a href="{{ route('pricing') }}">Pricing</a></li>
                            <li><a href="{{ route('industries') }}">Industries</a></li>
                            <li><a href="{{ route('faq') }}">FAQ</a></li>
                            <li><a href="{{ route('contact') }}">Contact</a></li>
                            <li><a href="{{ route('action-plan') }}">Action Plan</a></li>
                        </ul>
                    </div>
                </div>

                {{-- ── VOXA House Services ── --}}
                <div class="footer__v2__col" id="footer-col-services">
                    <button class="footer__v2__acc-btn" aria-expanded="false" aria-controls="footer-acc-services">
                        <span>Services</span>
                        <i class="fa-solid fa-chevron-down footer__v2__acc-icon"></i>
                    </button>
                    <p class="footer__v2__col__title">Services</p>
                    <div class="footer__v2__acc-content" id="footer-acc-services">
                        <ul class="footer__v2__col__list">
                            <li><a href="{{ route('action-plan') }}">Social Media Action Plan</a></li>
                            <li><a href="{{ route('features') }}">Content Strategy</a></li>
                            <li><a href="{{ route('features') }}">Platform Management</a></li>
                            <li><a href="{{ route('features') }}">Community Growth</a></li>
                            <li><a href="{{ route('features') }}">Analytics &amp; Reporting</a></li>
                            <li><a href="{{ route('features') }}">Multi-Platform Publishing</a></li>
                        </ul>
                    </div>
                </div>

                {{-- ── Industries ── --}}
                <div class="footer__v2__col" id="footer-col-industries">
                    <button class="footer__v2__acc-btn" aria-expanded="false" aria-controls="footer-acc-industries">
                        <span>Industries</span>
                        <i class="fa-solid fa-chevron-down footer__v2__acc-icon"></i>
                    </button>
                    <p class="footer__v2__col__title">Industries</p>
                    <div class="footer__v2__acc-content" id="footer-acc-industries">
                        <ul class="footer__v2__col__list">
                            <li><a href="{{ route('industries') }}">Restaurants</a></li>
                            <li><a href="{{ route('industries') }}">Real Estate</a></li>
                            <li><a href="{{ route('industries') }}">Hotels &amp; Hospitality</a></li>
                            <li><a href="{{ route('industries') }}">Contractors</a></li>
                            <li><a href="{{ route('industries') }}">Content Creators</a></li>
                            <li><a href="{{ route('industries') }}">Small Business</a></li>
                        </ul>
                    </div>
                </div>

                {{-- ── Company ── --}}
                <div class="footer__v2__col" id="footer-col-company">
                    <button class="footer__v2__acc-btn" aria-expanded="false" aria-controls="footer-acc-company">
                        <span>Company</span>
                        <i class="fa-solid fa-chevron-down footer__v2__acc-icon"></i>
                    </button>
                    <p class="footer__v2__col__title">Company</p>
                    <div class="footer__v2__acc-content" id="footer-acc-company">
                        <ul class="footer__v2__col__list">
                            <li><a href="{{ route('contact') }}">About</a></li>
                            <li><a href="{{ route('contact') }}">Careers</a></li>
                            <li><a href="{{ route('contact') }}">Blog</a></li>
                            <li><a href="{{ route('contact') }}">Press</a></li>
                            <li><a href="{{ route('contact') }}">Partners</a></li>
                        </ul>
                    </div>
                </div>

                {{-- ── Legal ── --}}
                <div class="footer__v2__col" id="footer-col-legal">
                    <button class="footer__v2__acc-btn" aria-expanded="false" aria-controls="footer-acc-legal">
                        <span>Legal</span>
                        <i class="fa-solid fa-chevron-down footer__v2__acc-icon"></i>
                    </button>
                    <p class="footer__v2__col__title">Legal</p>
                    <div class="footer__v2__acc-content" id="footer-acc-legal">
                        <ul class="footer__v2__col__list">
                            @forelse($footerPolicies as $policy)
                                <li>
                                    <a href="{{ route('policy.pages', [slug($policy->data_values->title ?? 'policy'), $policy->id]) }}">
                                        {{ __($policy->data_values->title ?? 'Policy') }}
                                    </a>
                                </li>
                            @empty
                                <li><a href="#">Privacy Policy</a></li>
                                <li><a href="#">Terms of Service</a></li>
                            @endforelse
                            <li><a href="{{ route('cookie.policy') }}">Cookie Policy</a></li>
                        </ul>
                    </div>
                </div>

            </div>{{-- /.footer__v2__main --}}

            {{-- ── Bottom bar: copyright + newsletter ── --}}
            <div class="footer__v2__bottom">
                <div class="footer__v2__copyright">
                    @php echo $contact->data_values->website_footer ?? '&copy; ' . date('Y') . ' Voxa House. All rights reserved.'; @endphp
                </div>
                <form action="{{ route('subscribers') }}" method="POST" class="footer__v2__newsletter">
                    @csrf
                    <input type="email"
                           name="email"
                           class="footer__v2__newsletter__input"
                           placeholder="Your email address"
                           required>
                    <button type="submit" class="footer__v2__newsletter__btn">Subscribe</button>
                </form>
            </div>

        </div>{{-- /.container --}}
    </div>{{-- /.footer__v2 --}}
</footer>
<!--== / Footer V2 ==-->
