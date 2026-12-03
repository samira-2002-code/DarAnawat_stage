<header class="absolute inset-x-0 top-0 z-50">
    @php
        $homeUrl = route('home');
        $isHome = request()->routeIs('home');
    @endphp

    <nav class="section-shell flex items-center justify-between py-6 text-white/90 md:flex-wrap md:gap-y-4 xl:flex-nowrap xl:gap-y-0">
        <a href="{{ $isHome ? '#home' : $homeUrl . '#home' }}" class="flex items-center gap-3 text-lg font-semibold tracking-[0.25em] text-white uppercase md:order-1">
            <span class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-white/40 bg-white/5 text-xs font-medium tracking-[0.2em] text-[#ebd3a4]">DA</span>
            <span class="hidden sm:inline">Dar Anawat</span>
        </a>

        <div class="hidden items-center gap-2 text-sm font-medium uppercase tracking-[0.06em] text-white/80 md:order-3 md:w-full md:justify-center xl:order-2 xl:w-auto 2xl:gap-5 2xl:tracking-[0.2em] md:flex">
            <a href="{{ $isHome ? '#home' : $homeUrl . '#home' }}" class="whitespace-nowrap transition hover:text-[#ebd3a4]">{{ __('navigation.home') }}</a>
            <a href="{{ $isHome ? '#about' : $homeUrl . '#about' }}" class="whitespace-nowrap transition hover:text-[#ebd3a4]">{{ __('navigation.about') }}</a>
            <a href="{{ route('chambres') }}" class="whitespace-nowrap">{{ __('navigation.rooms') }}</a>
            <a href="{{ $isHome ? '#experiences' : $homeUrl . '#experiences' }}" class="whitespace-nowrap transition hover:text-[#ebd3a4]">{{ __('navigation.experiences') }}</a>
            <a href="{{ $isHome ? '#discover' : $homeUrl . '#discover' }}" class="whitespace-nowrap transition hover:text-[#ebd3a4]">{{ __('navigation.morocco') }}</a>
        </div>

        <div class="flex items-center gap-3 md:order-2 md:gap-2 xl:order-3 xl:gap-3">
            @auth
                <a href="{{ auth()->user()->isOwner() ? route('owner.dashboard') : route('payments.index') }}" class="whitespace-nowrap text-xs font-semibold text-white/90 transition hover:text-[#ebd3a4]">
                    {{ auth()->user()->isOwner() ? __('site.owner.dashboard_title') : __('site.payment.account_title') }}
                </a>
                <form action="{{ route('logout') }}" method="POST" class="shrink-0">
                    @csrf
                    <button type="submit" class="text-xs font-semibold text-white/90 transition hover:text-[#ebd3a4]">{{ __('site.auth.logout') }}</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="whitespace-nowrap text-xs font-semibold text-white/90 transition hover:text-[#ebd3a4]">{{ __('site.auth.login_link') }}</a>
            @endauth
            <div class="flex items-center gap-1.5 text-xs font-medium tracking-[0.12em] text-white/80 sm:gap-2" role="group" aria-label="{{ __('navigation.language_selector') }}">
                @foreach (['fr' => 'FR', 'en' => 'EN', 'es' => 'ES', 'ar' => 'AR'] as $locale => $label)
                    <a href="{{ route('language.switch', ['locale' => $locale]) }}" lang="{{ $locale }}" hreflang="{{ $locale }}" @if (app()->isLocale($locale)) aria-current="page" @endif class="transition hover:text-[#ebd3a4] {{ app()->isLocale($locale) ? 'text-[#ebd3a4]' : '' }}">{{ $label }}</a>
                    @if (! $loop->last)<span aria-hidden="true">|</span>@endif
                @endforeach
            </div>
            <a href="{{ route('reservations.create') }}" class="gold-button !hidden sm:!inline-flex">{{ __('navigation.book') }}</a>
        </div>
    </nav>
</header>
