@php
    $hmenu = App\Models\Menu::where('code', 'header_menu')->first();
    $pages = $hmenu ? $hmenu->items()->get() : [];

    $selectedLang = App\Models\Language::where('code', session('lang'))->first();

    /**
     * Resolve the href and active-state class for a menu item.
     * Items with url='/' link to route('home'); all others use route('pages', [url]).
     * Items with link_type=2 use the url directly (external / absolute).
     */
    function menuItemHref($data): string {
        if ($data->link_type == 2) return $data->url ?? '';
        if ($data->url === '/')   return route('home');
        return route('pages', [$data->url]);
    }
    function menuItemActive($data): ?string {
        if ($data->link_type == 2) return null;
        if ($data->url === '/') return Route::currentRouteName() === 'home' ? 'active' : null;
        $href = route('pages', [$data->url]);
        // Also mark active for named routes that share the same URL (e.g. industries, faq)
        return $href == url()->current() ? 'active' : null;
    }
@endphp
<!--==========================  Offcanvas Section Start  ==========================-->
<div class="offcanvas__area">
    <div class="offcanvas__topbar">
        <span class="menu__close"><i class="las la-times"></i></span>
    </div>
    <div class="offcanvas__main">
        <div class="offcanvas__widgets">
            <div class="offcanvas__login">
                @guest
                <a href="{{ route('user.login') }}"><i class="fa-regular fa-user"></i> @lang('Login')</a>
                @else
                <a href="{{ route('user.home') }}"><i class="fa-solid fa-house"></i> @lang('Dashboard')</a>
                @endguest
            </div>
            <a
                class="pulse-support-link pulse-support-link--mobile"
                href="https://spark.bdrt.net/client-support/11f2fff5-4f4a-43c0-aa0b-0ebbfa1fe9a4"
                target="_blank"
                rel="noopener noreferrer"
                aria-label="Ask Your Support for help with the Pulse by VOXA House website"
            >Ask Your Support</a>
        </div>
        <div class="offcanvas__menu">
            <ul>
                @if($pages)
                    @foreach($pages as $data)
                        <li>
                            @if($data->link_type == 2)
                                <a href="{{ $data->url ?? '' }}" target="_blank">{{__($data->title)}}</a>
                            @else
                                <a href="{{ menuItemHref($data) }}" class="{{ menuItemActive($data) }}">{{__($data->title)}}</a>
                            @endif
                        </li>
                    @endforeach
                @endif
            </ul>
        </div>
    </div>
</div>
<!--==========================  Offcanvas Section End  ==========================-->


<!-- ==================== Header Start Here ==================== -->
@php
    $pagesList = $pages ? collect($pages)->values() : collect();
    $splitAt = (int) ceil($pagesList->count() / 2);
    $pagesLeft = $pagesList->slice(0, $splitAt);
    $pagesRight = $pagesList->slice($splitAt);
@endphp
<header class="header__area header__area--split @if(request()->routeIs('home') || request()->routeIs('industries') || request()->routeIs('action-plan')) header__area--transparent @endif">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="header__main header__main--split">
                    <div class="header__menu header__menu--left">
                        <ul>
                            @foreach($pagesLeft as $data)
                                <li>
                                    @if($data->link_type == 2)
                                        <a href="{{ $data->url ?? '' }}" target="_blank">{{__($data->title)}}</a>
                                    @else
                                        <a href="{{ menuItemHref($data) }}" class="{{ menuItemActive($data) }}">{{__($data->title)}}</a>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="header__logo header__logo--center">
                        <a href="{{ route('home') }}"><img class="pt-[3px] pb-[3px] pl-[45px] pr-[45px]" src="{{ siteLogo() }}" alt="@lang('Logo')"></a>
                    </div>
                    <div class="header__pulse">
                        <img class="header__pulse__word pt-[0px] pb-[0px] ml-[26px] mr-[26px]" src="{{ asset('assets/images/frontend/brand/pulse-wordmark.png') }}" alt="@lang('Pulse')">
                    </div>
                    <div class="header__menu header__menu--right">
                        <ul>
                            @foreach($pagesRight as $data)
                                <li>
                                    @if($data->link_type == 2)
                                        <a href="{{ $data->url ?? '' }}" target="_blank">{{__($data->title)}}</a>
                                    @else
                                        <a href="{{ menuItemHref($data) }}" class="{{ menuItemActive($data) }}">{{__($data->title)}}</a>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="header__widgets header__widgets--split">
                        <ul class="header__social">
                            <li><a href="#" target="_blank" aria-label="Instagram"><img src="{{ asset('assets/images/frontend/social/instagram.png') }}" alt="Instagram"></a></li>
                            <li><a href="#" target="_blank" aria-label="X"><img src="{{ asset('assets/images/frontend/social/x.png') }}" alt="X"></a></li>
                            <li><a href="#" target="_blank" aria-label="TikTok"><img src="{{ asset('assets/images/frontend/social/tiktok.png') }}" alt="TikTok"></a></li>
                            <li><a href="#" target="_blank" aria-label="LinkedIn"><img src="{{ asset('assets/images/frontend/social/linkedin.png') }}" alt="LinkedIn"></a></li>
                            <li><a href="#" target="_blank" aria-label="Facebook"><img src="{{ asset('assets/images/frontend/social/facebook.png') }}" alt="Facebook"></a></li>
                            <li><a href="#" target="_blank" aria-label="YouTube"><img src="{{ asset('assets/images/frontend/social/youtube.png') }}" alt="YouTube"></a></li>
                        </ul>
                        <div class="header__login">
                            @guest
                                <a href="{{ route('user.login') }}"><i class="fa-regular fa-user"></i></a>
                            @else
                                <a href="{{ route('user.home') }}"><i class="fa-solid fa-house"></i></a>
                            @endguest
                        </div>
                        <a
                            class="pulse-support-link"
                            href="https://spark.bdrt.net/client-support/11f2fff5-4f4a-43c0-aa0b-0ebbfa1fe9a4"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="Ask Your Support for help with the Pulse by VOXA House website"
                        >Ask Your Support</a>
                    </div>
                    <span class="menu__open"><i class="fa-solid fa-bars"></i></span>
                </div>
            </div>
        </div>
    </div>
</header>
<!-- ==================== Header End Here ==================== -->

<!-- ==================== Mobile Bottom Nav Start ==================== -->
@php
    $navIcons = [
        '/'           => 'fa-solid fa-house',
        'industries'  => 'fa-solid fa-briefcase',
        'action-plan' => 'fa-solid fa-rocket',
        'pricing'     => 'fa-solid fa-tag',
        'about'       => 'fa-solid fa-circle-info',
        'about-us'    => 'fa-solid fa-circle-info',
        'blog'        => 'fa-solid fa-newspaper',
        'articles'    => 'fa-solid fa-newspaper',
        'contact'     => 'fa-solid fa-envelope',
        'faq'         => 'fa-solid fa-circle-question',
        'services'    => 'fa-solid fa-star',
    ];
    $bottomNavPages = collect($pages)->values()->take(4);
@endphp
<nav class="mobile-bottom-nav" aria-label="Site navigation">
    @foreach($bottomNavPages as $data)
    @php
        $bnIcon   = $navIcons[$data->url] ?? 'fa-solid fa-circle-dot';
        $bnActive = ($data->url === '/')
            ? (Route::currentRouteName() === 'home' ? 'active' : '')
            : (url()->current() === route('pages', [$data->url]) ? 'active' : '');
    @endphp
    <a class="mobile-bottom-nav__item {{ $bnActive }}"
       href="{{ menuItemHref($data) }}"
       @if($data->link_type == 2) target="_blank" @endif>
        <i class="{{ $bnIcon }}"></i>
        <span>{{ __($data->title) }}</span>
    </a>
    @endforeach
    <a class="mobile-bottom-nav__item {{ in_array(Route::currentRouteName(), ['user.home','user.profile']) ? 'active' : '' }}"
       href="{{ auth()->check() ? route('user.home') : route('user.login') }}">
        @if(auth()->check())
            <i class="fa-solid fa-user-check"></i>
            <span>@lang('Account')</span>
        @else
            <i class="fa-regular fa-user"></i>
            <span>@lang('Login')</span>
        @endif
    </a>
</nav>
<!-- ==================== Mobile Bottom Nav End ==================== -->
