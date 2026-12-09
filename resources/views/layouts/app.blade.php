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
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}?v={{ filemtime(public_path('css/landing.css')) }}">
    <script>
        document.documentElement.classList.add('js-motion');
        window.addEventListener('load', function () {
            setTimeout(function () {
                if (typeof Motion === 'undefined') {
                    document.documentElement.classList.remove('js-motion');
                }
            }, 500);
        });

        (function () {
            var key = 'vtScroll:' + location.pathname;
            var cancelled = false;

            try {
                history.scrollRestoration = 'manual';

                function restore() {
                    if (cancelled) return;
                    var saved = parseInt(sessionStorage.getItem(key) || '0', 10);
                    if (saved > 0) window.scrollTo(0, saved);
                }

                ['wheel', 'touchstart', 'keydown'].forEach(function (event) {
                    window.addEventListener(event, function () { cancelled = true; }, { passive: true });
                });

                document.addEventListener('DOMContentLoaded', function () {
                    requestAnimationFrame(restore);
                });

                window.addEventListener('load', function () {
                    requestAnimationFrame(restore);
                    [100, 600, 1500, 2500].forEach(function (delay) {
                        setTimeout(restore, delay);
                    });
                });

                function save() {
                    if (window.scrollY > 0) {
                        sessionStorage.setItem(key, String(window.scrollY));
                    }
                }

                window.addEventListener('pagehide', save);
                window.addEventListener('beforeunload', save);
            } catch (e) {}
        })();
    </script>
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
                    <div id="profile-menu-wrap" style="position: relative;">
                        <button type="button" id="profile-menu-button" aria-haspopup="true" aria-expanded="false" aria-label="{{ __('Profil') }}" class="flex items-center gap-2 rounded-full p-1.5 pr-3 text-sm font-semibold transition {{ $isHome ? 'bg-white/15 text-white hover:bg-white/25' : 'bg-ink/5 text-ink hover:bg-ink/10' }}">
                            <span class="grid h-8 w-8 place-items-center rounded-full bg-sea text-white">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                            </span>
                            <span style="max-width: 120px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">{{ auth()->user()->name }}</span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"></path></svg>
                        </button>
                        <div id="profile-dropdown" class="hidden" style="position: absolute; right: 0; top: calc(100% + 8px); min-width: 230px; background: #fff; color: #162328; border-radius: 16px; box-shadow: 0 20px 40px rgba(0,0,0,0.14); border: 1px solid rgba(22,35,40,0.08); padding: 8px; z-index: 60;">
                            <div style="padding: 8px 12px; border-bottom: 1px solid rgba(22,35,40,0.08); margin-bottom: 6px;">
                                <p class="text-sm font-semibold" style="margin: 0; color: #162328;">{{ auth()->user()->name }}</p>
                                <p class="text-xs" style="margin: 2px 0 0; color: rgba(22,35,40,0.6); word-break: break-all;">{{ auth()->user()->email }}</p>
                            </div>
                            @if (! auth()->user()->isAdmin())
                                <a href="{{ route('inquiry.history') }}" class="block rounded-xl px-3 py-2 text-sm font-medium text-ink hover:bg-sand" style="text-decoration: none;">{{ __('Riwayat Inquiry') }}</a>
                            @endif
                            @if (auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="block rounded-xl px-3 py-2 text-sm font-medium text-ink hover:bg-sand" style="text-decoration: none;">{{ __('Dashboard Admin') }}</a>
                            @endif
                            <form method="POST" action="{{ route('admin.logout') }}" style="margin-top: 4px; padding-top: 4px; border-top: 1px solid rgba(22,35,40,0.08);">
                                @csrf
                                <button type="submit" class="block w-full rounded-xl px-3 py-2 text-left text-sm font-semibold text-coral hover:bg-sand" style="background: transparent; border: 0; cursor: pointer;">{{ __('Log Out') }}</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('admin.login') }}" class="rounded-full px-5 py-2.5 text-sm font-semibold border {{ $isHome ? 'border-white/60 text-white hover:bg-white/10' : 'border-ink/15 text-ink hover:bg-sand' }}">{{ __('Login') }}</a>
                    <a href="{{ route('register') }}" class="rounded-full px-5 py-2.5 text-sm font-semibold {{ $isHome ? 'bg-white text-ink hover:bg-sand' : 'bg-sea text-white hover:brightness-95' }}">{{ __('Daftar') }}</a>
                @endauth
                {{-- <a href="{{ route('inquiry.create') }}" class="rounded-full px-5 py-2.5 text-sm font-semibold {{ $isHome ? 'bg-white text-ink hover:bg-sand' : 'bg-coral text-white hover:brightness-95' }}">{{ __('Kontak') }}</a> --}}
            </div>

            <button type="button" class="md:hidden" aria-label="Menu" aria-expanded="false" id="menu-button">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 7h16M4 12h16M4 17h16"></path></svg>
            </button>
        </div>

        <div id="mobile-menu" class="mx-5 hidden rounded-2xl bg-white p-4 text-ink shadow-xl md:hidden">
            <a href="{{ route('home') }}" class="block rounded-lg px-3 py-3 font-medium hover:bg-sand">{{ __('Beranda') }}</a>
            <a href="{{ route('packages.index') }}" class="block rounded-lg px-3 py-3 font-medium hover:bg-sand">{{ __('Paket Wisata') }}</a>
            <a href="{{ route('destinations') }}" class="block rounded-lg px-3 py-3 font-medium hover:bg-sand">{{ __('Destinasi') }}</a>
            {{-- <a href="{{ route('inquiry.create') }}" class="block rounded-lg px-3 py-3 font-medium hover:bg-sand">{{ __('Kontak') }}</a> --}}
            @auth
                <div class="px-3 py-2 text-xs font-semibold text-ink/50">{{ auth()->user()->name }}</div>
                @if (! auth()->user()->isAdmin())
                    <a href="{{ route('inquiry.history') }}" class="block rounded-lg px-3 py-3 font-medium hover:bg-sand">{{ __('Riwayat Inquiry') }}</a>
                @endif
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="block rounded-lg px-3 py-3 font-medium hover:bg-sand">{{ __('Dashboard Admin') }}</a>
                @endif
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="block w-full rounded-lg px-3 py-3 text-left font-semibold text-coral hover:bg-sand" style="background: transparent; border: 0; cursor: pointer;">{{ __('Log Out') }}</button>
                </form>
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
                <p class="font-semibold text-white">{{ __('Kategori') }}</p>
                @foreach (App\Models\PackageCategory::where('is_active', true)->orderBy('id')->get() as $categoryItem)
                    <a href="{{ route('packages.category', $categoryItem->slug) }}" class="text-white/70 hover:text-white hover:underline" style="display: block; text-decoration: none;">{{ $categoryItem->name }}</a>
                @endforeach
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
    var profileBtn = document.getElementById('profile-menu-button');
    var profileDropdown = document.getElementById('profile-dropdown');
    if (profileBtn && profileDropdown) {
        profileBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            var open = profileDropdown.classList.toggle('hidden') === false;
            profileBtn.setAttribute('aria-expanded', String(open));
        });
        document.addEventListener('click', function (e) {
            if (!profileDropdown.contains(e.target) && !profileBtn.contains(e.target)) {
                profileDropdown.classList.add('hidden');
                profileBtn.setAttribute('aria-expanded', 'false');
            }
        });
    }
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
<script src="https://cdn.jsdelivr.net/npm/motion@15.0.2/dist/motion.js"></script>
@stack('scripts')
</body>
</html>
