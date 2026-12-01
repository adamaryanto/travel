@php
    $isHome = request()->routeIs('home');
    $logoSrc = null;
    if (! empty($landing['logo'])) {
        $logoSrc = str_starts_with($landing['logo'], 'http://') || str_starts_with($landing['logo'], 'https://') || str_starts_with($landing['logo'], '/')
            ? $landing['logo']
            : asset('storage/'.$landing['logo']);
    }
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $landing['brand'])</title>
    <meta name="description" content="{{ __('Jelajahi destinasi dan paket wisata, lalu kirim permintaan informasi. Tim kami akan menghubungi Anda dengan penawaran yang sesuai.') }}">
    <link rel="icon" href="{{ asset('favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
</head>
<body>
<div class="min-h-screen">
    <header class="{{ $isHome ? 'absolute inset-x-0 top-0' : 'bg-white shadow-sm' }} z-30">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-5 {{ $isHome ? 'text-white' : 'text-ink' }}">
            <a href="{{ route('home') }}">
                <span class="flex items-center gap-2 text-xl font-semibold" style="font-family: var(--font-serif)">
                    @if ($logoSrc)
                        <img src="{{ $logoSrc }}" alt="{{ $landing['brand'] }}" style="max-height: 32px; width: auto;">
                    @else
                        <span class="grid h-8 w-8 place-items-center rounded-full bg-coral">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.2"><path d="M21 3L3 10.5l7 3 3 7z" stroke-linejoin="round"></path></svg>
                        </span>
                    @endif
                    {{ $landing['brand'] }}
                </span>
            </a>

            <nav class="hidden items-center gap-8 text-sm font-medium md:flex">
                <a href="{{ route('home') }}" class="hover:opacity-100 {{ $isHome ? 'opacity-100 underline decoration-coral decoration-2 underline-offset-8' : 'opacity-80' }}">{{ __('Beranda') }}</a>
                <a href="{{ route('packages.index') }}" class="opacity-80 hover:opacity-100">{{ __('Paket Wisata') }}</a>
                <a href="{{ route('destinations') }}" class="opacity-80 hover:opacity-100">{{ __('Destinasi') }}</a>
            </nav>

            <div class="hidden items-center gap-3 md:flex">
                <div role="group" aria-label="Bahasa" class="inline-flex rounded-full p-1 text-xs font-bold {{ $isHome ? 'bg-white/15' : 'bg-ink/5' }}">
                    <button type="button" class="lang-btn rounded-full px-3 py-1.5 uppercase transition {{ $locale === 'id' ? 'bg-white text-ink shadow-sm' : ($isHome ? 'text-white/80 hover:text-white' : 'text-ink/60 hover:text-ink') }}" data-lang="id" aria-pressed="{{ $locale === 'id' ? 'true' : 'false' }}">ID</button>
                    <button type="button" class="lang-btn rounded-full px-3 py-1.5 uppercase transition {{ $locale === 'en' ? 'bg-white text-ink shadow-sm' : ($isHome ? 'text-white/80 hover:text-white' : 'text-ink/60 hover:text-ink') }}" data-lang="en" aria-pressed="{{ $locale === 'en' ? 'true' : 'false' }}">EN</button>
                </div>
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="rounded-full px-5 py-2.5 text-sm font-semibold {{ $isHome ? 'bg-white text-ink hover:bg-sand' : 'bg-coral text-white hover:brightness-95' }}">{{ __('Dashboard') }}</a>
                @else
                    <a href="{{ route('admin.login') }}" class="rounded-full px-5 py-2.5 text-sm font-semibold border {{ $isHome ? 'border-white/60 text-white hover:bg-white/10' : 'border-ink/15 text-ink hover:bg-sand' }}">{{ __('Login') }}</a>
                    <a href="{{ route('register') }}" class="rounded-full px-5 py-2.5 text-sm font-semibold {{ $isHome ? 'bg-white text-ink hover:bg-sand' : 'bg-sea text-white hover:brightness-95' }}">{{ __('Daftar') }}</a>
                @endauth
                <a href="{{ route('inquiry.create') }}" class="rounded-full px-5 py-2.5 text-sm font-semibold {{ $isHome ? 'bg-white text-ink hover:bg-sand' : 'bg-coral text-white hover:brightness-95' }}">{{ __('Kontak') }}</a>
            </div>

            <button type="button" class="md:hidden" aria-label="Menu" aria-expanded="false" id="menu-button">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 7h16M4 12h16M4 17h16"></path></svg>
            </button>
        </div>

        <div id="mobile-menu" class="mx-5 hidden rounded-2xl bg-white p-4 text-ink shadow-xl md:hidden">
            <a href="{{ route('home') }}" class="block rounded-lg px-3 py-3 font-medium hover:bg-sand">{{ __('Beranda') }}</a>
            <a href="{{ route('packages.index') }}" class="block rounded-lg px-3 py-3 font-medium hover:bg-sand">{{ __('Paket Wisata') }}</a>
            <a href="{{ route('destinations') }}" class="block rounded-lg px-3 py-3 font-medium hover:bg-sand">{{ __('Destinasi') }}</a>
            <a href="{{ route('inquiry.create') }}" class="block rounded-lg px-3 py-3 font-medium hover:bg-sand">{{ __('Kontak') }}</a>
            @auth
                <a href="{{ route('admin.dashboard') }}" class="block rounded-lg px-3 py-3 font-medium hover:bg-sand">{{ __('Dashboard') }}</a>
            @else
                <a href="{{ route('admin.login') }}" class="block rounded-lg px-3 py-3 font-medium hover:bg-sand">{{ __('Login') }}</a>
                <a href="{{ route('register') }}" class="block rounded-lg px-3 py-3 font-medium hover:bg-sand">{{ __('Daftar') }}</a>
            @endauth
            <div class="px-3 pt-3">
                <div role="group" aria-label="Bahasa" class="inline-flex rounded-full p-1 text-xs font-bold bg-ink/5">
                    <button type="button" class="lang-btn rounded-full px-3 py-1.5 uppercase transition {{ $locale === 'id' ? 'bg-white text-ink shadow-sm' : 'text-ink/60 hover:text-ink' }}" data-lang="id" aria-pressed="{{ $locale === 'id' ? 'true' : 'false' }}">ID</button>
                    <button type="button" class="lang-btn rounded-full px-3 py-1.5 uppercase transition {{ $locale === 'en' ? 'bg-white text-ink shadow-sm' : 'text-ink/60 hover:text-ink' }}" data-lang="en" aria-pressed="{{ $locale === 'en' ? 'true' : 'false' }}">EN</button>
                </div>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="bg-ink py-12 text-sm text-white/70">
        <div class="mx-auto flex max-w-7xl flex-wrap justify-between gap-6 px-5">
            <div>
                <p class="text-xl text-white" style="font-family: var(--font-serif)">{{ $landing['brand'] }}</p>
                <p class="mt-2">{{ __($landing['footer']['tagline']) }}</p>
            </div>
            <div class="space-y-1">
                <p class="font-semibold text-white">{{ __($landing['footer']['contact_title']) }}</p>
                <p>{{ __($landing['footer']['contact_detail']) }}</p>
            </div>
            <p class="self-end">
                <a href="{{ route('admin.login') }}" class="mr-4 underline-offset-4 hover:text-white hover:underline">{{ __('Login Internal') }}</a>
                {{ __($landing['footer']['copyright']) }}
            </p>
        </div>
    </footer>

    <button type="button" id="scroll-top" aria-label="Kembali ke atas" class="fixed z-50 hidden grid h-9 w-9 place-items-center rounded-full bg-ink text-white shadow-lg transition hover:bg-sea" style="right: 16px; bottom: 20px;">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 19V5M5 12l7-7 7 7"></path></svg>
    </button>
</div>

<script>
    var menuButton = document.getElementById('menu-button');
    var mobileMenu = document.getElementById('mobile-menu');
    menuButton.addEventListener('click', function () {
        var open = mobileMenu.classList.toggle('hidden') === false;
        menuButton.setAttribute('aria-expanded', String(open));
    });
    document.querySelectorAll('.lang-btn').forEach(function (button) {
        button.addEventListener('click', function () {
            var lang = button.getAttribute('data-lang');
            if (document.documentElement.lang === lang) return;
            document.cookie = 'lang=' + lang + ';path=/;max-age=31536000';
            window.location.reload();
        });
    });
    var scrollTop = document.getElementById('scroll-top');
    window.addEventListener('scroll', function () {
        scrollTop.classList.toggle('hidden', window.scrollY < 300);
    });
    scrollTop.addEventListener('click', function () {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
</script>
@stack('scripts')
</body>
</html>
