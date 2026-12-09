@extends('layouts.app')

@section('title', $landing['brand'])

@section('content')
<section class="relative">
    <div class="absolute inset-0">
        <img src="{{ \App\Models\SiteSetting::imageUrl($landing['hero_image']) }}" alt="" class="h-full w-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-b from-ink/70 via-ink/40 to-ink/80"></div>
    </div>
    <div class="relative mx-auto max-w-7xl px-5 pb-40 pt-36 text-white md:pb-44 md:pt-44" data-reveal>
        <p class="mb-4 inline-block rounded-full border border-white/30 px-4 py-1.5 text-xs font-semibold uppercase tracking-widest backdrop-blur">{{ __('Informasi paket wisata & konsultasi perjalanan') }}</p>
        <h1 class="max-w-3xl text-5xl leading-[1.05] font-semibold md:text-7xl">{{ __('Liburan tanpa ribet, kenangan tanpa batas.') }}</h1>
        <p class="mt-6 max-w-xl text-lg text-white/85">{{ __('Jelajahi destinasi dan paket wisata, lalu kirim permintaan informasi. Tim kami akan menghubungi Anda dengan penawaran yang sesuai.') }}</p>
        <div class="mt-8 flex flex-wrap gap-x-8 gap-y-3 text-sm font-medium">
            <span class="flex items-center gap-2"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#f4a261" stroke-width="3"><path d="M5 13l4 4L19 7"></path></svg>{{ __('Informasi paket jelas') }}</span>
            <span class="flex items-center gap-2"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#f4a261" stroke-width="3"><path d="M5 13l4 4L19 7"></path></svg>{{ __('Itinerary dapat didiskusikan') }}</span>
            <span class="flex items-center gap-2"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#f4a261" stroke-width="3"><path d="M5 13l4 4L19 7"></path></svg>{{ __('Tim siap membantu') }}</span>
        </div>
    </div>
</section>

<div class="relative z-10 mx-auto -mt-28 max-w-6xl px-5" data-reveal>
    <form id="search-form" method="GET" action="{{ route('packages.index') }}" class="rounded-3xl bg-white p-5 shadow-2xl shadow-ink/20 md:p-7">
        <div class="grid gap-4 md:grid-cols-[1.4fr_1fr_1.2fr_auto] md:items-end">
            <label class="block">
                <span class="text-xs font-semibold uppercase tracking-wider text-ink/50">{{ __('Kata kunci') }}</span>
                <input id="search-keyword" name="keyword" type="text" placeholder="{{ __('Bali, Jepang, Komodo...') }}" class="mt-1.5 w-full rounded-xl border border-ink/15 bg-white px-4 py-3 outline-none focus:border-sea focus:ring-2 focus:ring-sea/20">
            </label>
            <label class="block">
                <span class="text-xs font-semibold uppercase tracking-wider text-ink/50">{{ __('Bulan berangkat') }}</span>
                <select id="search-month" name="month" class="mt-1.5 w-full rounded-xl border border-ink/15 bg-white px-4 py-3 outline-none focus:border-sea focus:ring-2 focus:ring-sea/20">
                    <option value="">{{ __('Fleksibel') }}</option>
                    @foreach (['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'] as $month)
                        <option value="{{ $loop->iteration }}">{{ __($month) }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block">
                <span class="flex justify-between text-xs font-semibold uppercase tracking-wider text-ink/50">
                    <span>{{ __('Maks. budget') }}</span>
                    <span id="budget-label" class="text-sea">Rp {{ number_format($landing['budget']['max'], 0, ',', '.') }}</span>
                </span>
                <input id="search-budget" name="max_price" type="range" min="{{ $landing['budget']['min'] }}" max="{{ $landing['budget']['max'] }}" step="{{ $landing['budget']['step'] }}" value="{{ $landing['budget']['max'] }}" class="mt-4 w-full accent-[#0f6b6e]">
            </label>
            <button type="submit" class="rounded-xl bg-coral px-8 py-3.5 font-semibold text-white transition hover:brightness-95">{{ __('Cari') }}</button>
        </div>
    </form>
</div>

<section id="paket" class="mx-auto max-w-7xl px-5 py-24">
    <div class="flex flex-wrap items-end justify-between gap-6">
        <div data-reveal>
            <p class="text-sm font-semibold uppercase tracking-widest text-coral">{{ __('Paket pilihan') }}</p>
            <h2 class="mt-2 text-4xl font-semibold md:text-5xl">{{ __('Paket yang paling diminati') }}</h2>
        </div>
        <a href="{{ route('packages.index') }}" class="font-semibold text-sea hover:underline">{{ __('Lihat semua →') }}</a>
    </div>
    <div class="mt-12 grid gap-7 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($packages as $package)
            <article class="package-card group overflow-hidden rounded-3xl bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-xl" data-reveal data-reveal-delay="{{ $loop->iteration * 70 }}">
                <a href="{{ route('packages.show', $package) }}" class="relative block aspect-[4/3] overflow-hidden">
                    <img src="{{ $package->image_url }}" alt="{{ $package->name }}" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                    <span class="absolute left-4 top-4 rounded-full bg-white px-3 py-1 text-xs font-bold">{{ $package->duration_days }} {{ __('hari') }}</span>
                </a>
                <div class="p-6">
                    <p class="text-sm text-ink/60">{{ __($package->location) }}, {{ __($package->country) }}</p>
                    <h3 class="mt-2 text-2xl font-semibold">{{ __($package->name) }}</h3>
                    <p class="mt-1 line-clamp-2 text-sm text-ink/60">{{ __($package->highlights) }}</p>
                    <div class="mt-6 flex items-end justify-between border-t border-ink/10 pt-5">
                        <div>
                            <p class="text-xs text-ink/50">{{ __('Mulai dari / orang') }}</p>
                            <p class="text-xl font-bold text-sea">Rp {{ number_format($package->price_per_person, 0, ',', '.') }}</p>
                        </div>
                        <a href="{{ route('packages.show', $package) }}" class="rounded-full bg-ink px-5 py-2.5 text-sm font-semibold text-white hover:bg-sea">{{ __('Lihat detail') }}</a>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</section>

@foreach ($categoryList as $categoryItem)
    @php($value = $categoryItem->slug)
    @if ($categories[$value]->isNotEmpty())
        <section id="paket-{{ $value }}" class="py-20 {{ $loop->even ? 'bg-white' : '' }}">
            <div class="mx-auto max-w-7xl px-5">
                <div class="flex flex-wrap items-end justify-between gap-6">
                    <div data-reveal>
                        <p class="text-sm font-semibold uppercase tracking-widest text-coral">{{ __('Featured') }} {{ strtoupper($categoryItem->name) }} {{ __('Packages') }}</p>
                        <h2 class="mt-2 text-4xl font-semibold md:text-5xl">{{ $categoryItem->name }} {{ __('paket pilihan') }}</h2>
                    </div>
                    <a href="{{ route('packages.category', $value) }}" class="font-semibold text-sea hover:underline">{{ __('Lihat semua →') }}</a>
                </div>
                <div class="mt-12 grid gap-7 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($categories[$value] as $package)
                        <article class="package-card group overflow-hidden rounded-3xl bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-xl" data-reveal data-reveal-delay="{{ $loop->iteration * 70 }}">
                            <a href="{{ route('packages.show', $package) }}" class="relative block aspect-[4/3] overflow-hidden">
                                <img src="{{ $package->image_url }}" alt="{{ $package->name }}" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                                <span class="absolute left-4 top-4 rounded-full bg-white px-3 py-1 text-xs font-bold">{{ $package->duration_days }} {{ __('hari') }}</span>
                            </a>
                            <div class="p-6">
                                <p class="text-sm text-ink/60">{{ __($package->location) }}, {{ __($package->country) }}</p>
                                <h3 class="mt-2 text-2xl font-semibold">{{ __($package->name) }}</h3>
                                <p class="mt-1 line-clamp-2 text-sm text-ink/60">{{ __($package->highlights) }}</p>
                                <div class="mt-6 flex items-end justify-between border-t border-ink/10 pt-5">
                                    <div>
                                        <p class="text-xs text-ink/50">{{ __('Mulai dari / orang') }}</p>
                                        <p class="text-xl font-bold text-sea">Rp {{ number_format($package->price_per_person, 0, ',', '.') }}</p>
                                    </div>
                                    <a href="{{ route('packages.show', $package) }}" class="rounded-full bg-ink px-5 py-2.5 text-sm font-semibold text-white hover:bg-sea">{{ __('Lihat detail') }}</a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endforeach

<section id="destinasi" class="bg-white py-24">
    <div class="mx-auto max-w-7xl px-5">
        <div class="flex flex-wrap items-end justify-between gap-6">
        <div data-reveal>
            <p class="text-sm font-semibold uppercase tracking-widest text-coral">{{ __($landing['destinations']['kicker']) }}</p>
                <h2 class="mt-2 text-4xl font-semibold md:text-5xl">{{ __($landing['destinations']['title']) }}</h2>
            </div>
            <a href="{{ route('destinations') }}" class="font-semibold text-sea hover:underline">{{ __('Lihat semua →') }}</a>
        </div>
        <div class="mt-12">
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($landing['destinations']['items'] as $destination)
                    <a href="{{ route('destinations') }}" class="group relative block aspect-[3/4] overflow-hidden rounded-3xl" data-reveal data-reveal-delay="{{ $loop->iteration * 70 }}">
                        <img src="{{ \App\Models\SiteSetting::imageUrl($destination['image']) }}" alt="{{ $destination['name'] }}" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-ink/80 via-transparent to-transparent"></div>
                        <div class="absolute inset-x-0 bottom-0 p-5 text-white">
                            <p class="text-xs uppercase tracking-widest text-white/80">{{ __($destination['region']) }}</p>
                            <h3 class="text-2xl font-semibold">{{ __($destination['name']) }}</h3>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section id="kenapa" class="bg-white py-24">
    <div class="mx-auto max-w-5xl px-5">
        <h2 class="vt-why-title" data-reveal>{{ __($landing['why']['title']) }}</h2>
        <div class="vt-why-grid mt-16">
            @foreach ($landing['why']['items'] as $item)
                <article class="vt-why-card" data-reveal data-reveal-delay="{{ $loop->iteration * 70 }}">
                    <span class="vt-why-icon" aria-hidden="true">
                        @switch($loop->iteration)
                            @case(1)
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20.6 13.4 12 22l-9-9V4a1 1 0 0 1 1-1h9l7.6 7.6a2 2 0 0 1 0 2.8z"></path><circle cx="7.5" cy="7.5" r="1.5"></circle></svg>
                                @break
                            @case(2)
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="16" rx="2"></rect><path d="M16 3v4M8 3v4M3 11h18"></path></svg>
                                @break
                            @case(3)
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 14v-2a8 8 0 0 1 16 0v2"></path><rect x="2" y="14" width="4" height="6" rx="2"></rect><rect x="18" y="14" width="4" height="6" rx="2"></rect><path d="M20 20a4 4 0 0 1-4 2h-2"></path></svg>
                                @break
                            @case(4)
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"></circle><path d="m15.5 8.5-2 5-5 2 2-5z"></path></svg>
                                @break
                            @case(5)
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                                @break
                            @default
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><path d="m9 12 2 2 4-4"></path></svg>
                        @endswitch
                    </span>
                    <h3 class="vt-why-name">{{ __($item['title']) }}</h3>
                    <p class="vt-why-desc">{{ __($item['description']) }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section id="cara" class="py-24">
    <div class="mx-auto max-w-7xl px-5">
        <h2 class="max-w-xl text-4xl font-semibold md:text-5xl" data-reveal>{{ __($landing['steps']['title']) }}</h2>
        <div class="vt-steps mt-14" id="vt-steps">
            <div class="vt-steps-line" aria-hidden="true">
                <div class="vt-steps-line-fill"></div>
            </div>
            <div class="vt-steps-plane" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"></path></svg>
            </div>
            <div class="grid gap-8 md:grid-cols-4">
                @foreach ($landing['steps']['items'] as $item)
                    <div class="vt-step" data-reveal data-reveal-delay="{{ $loop->iteration * 80 }}">
                        <div class="vt-step-number grid h-12 w-12 place-items-center rounded-full bg-white text-lg font-bold text-sea" style="font-family: var(--font-serif)">{{ $loop->iteration }}</div>
                        <h3 class="mt-5 text-xl font-semibold">{{ __($item['title']) }}</h3>
                        <p class="mt-2 text-ink/65">{{ __($item['description']) }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section id="faq" class="mx-auto max-w-7xl px-5 pb-24">
    <div class="vt-faq-wrap">
        <div class="vt-faq-intro" data-reveal>
            <span class="vt-faq-kicker">FAQ</span>
            <h2 class="mt-4 text-4xl font-semibold md:text-5xl">{{ __($landing['faq']['title']) }}</h2>
            <p class="vt-faq-sub">{{ __('Semua yang perlu Anda tahu sebelum mengirim inquiry.') }}</p>
            <span class="vt-faq-mark" aria-hidden="true">“</span>
        </div>
        <div class="vt-faq-list">
            @foreach ($landing['faq']['items'] as $faq)
                <article class="vt-faq-item {{ $loop->first ? 'is-open' : '' }}" data-reveal data-reveal-delay="{{ $loop->iteration * 60 }}">
                    <button type="button" class="vt-faq-button" aria-expanded="{{ $loop->first ? 'true' : 'false' }}">
                        <span class="vt-faq-index">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="vt-faq-question">{{ __($faq['question']) }}</span>
                        <span class="vt-faq-toggle" aria-hidden="true">
                            <svg class="vt-icon-plus" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M12 5v14M5 12h14"></path></svg>
                            <svg class="vt-icon-minus" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M5 12h14"></path></svg>
                        </span>
                    </button>
                    <div class="vt-faq-answer">
                        <div class="vt-faq-answer-inner">{{ __($faq['answer']) }}</div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="mx-auto max-w-7xl px-5 pb-24">
    <div class="rounded-3xl bg-sea-dark p-10 text-center text-white md:p-16" data-reveal>
        <h2 class="text-4xl font-semibold">{{ __('Ceritakan rencana Anda') }}</h2>
        <p class="mx-auto mt-3 max-w-lg text-white/85">{{ __('Kirim permintaan informasi dan staf kami akan menghubungi Anda.') }}</p>
        @auth
            <a href="{{ route('inquiry.create') }}" class="mt-8 inline-block rounded-full bg-coral px-8 py-3.5 font-semibold text-white hover:brightness-95">{{ __('Kirim inquiry') }}</a>
        @else
            <a href="{{ route('admin.login') }}" class="mt-8 inline-block rounded-full bg-coral px-8 py-3.5 font-semibold text-white hover:brightness-95">{{ __('Masuk untuk kirim inquiry') }}</a>
        @endauth
    </div>
</section>
@endsection

@push('scripts')
<script>
    var budget = document.getElementById('search-budget');
    var budgetLabel = document.getElementById('budget-label');
    budget.addEventListener('input', function () {
        budgetLabel.textContent = 'Rp ' + Number(budget.value).toLocaleString('id-ID');
    });
    document.querySelectorAll('.vt-faq-item').forEach(function (item) {
        var button = item.querySelector('.vt-faq-button');
        button.addEventListener('click', function () {
            var willOpen = ! item.classList.contains('is-open');
            document.querySelectorAll('.vt-faq-item').forEach(function (other) {
                other.classList.remove('is-open');
                other.querySelector('.vt-faq-button').setAttribute('aria-expanded', 'false');
            });
            if (willOpen) {
                item.classList.add('is-open');
                button.setAttribute('aria-expanded', 'true');
            }
        });
    });
</script>
<script>
(function () {
    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var reveals = Array.prototype.slice.call(document.querySelectorAll('[data-reveal]'));

    if (reduce || ! ('IntersectionObserver' in window)) {
        reveals.forEach(function (element) {
            element.classList.add('is-revealed');
        });
    } else {
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (! entry.isIntersecting) return;

                var element = entry.target;
                element.style.transitionDelay = (Number(element.getAttribute('data-reveal-delay') || 0)) + 'ms';
                element.classList.add('is-revealed');
                observer.unobserve(element);
            });
        }, { rootMargin: '0px 0px -5% 0px', threshold: 0.05 });

        reveals.forEach(function (element) {
            observer.observe(element);
        });
    }

    var section = document.getElementById('vt-steps');
    if (! section) return;

    var steps = Array.prototype.slice.call(section.querySelectorAll('.vt-step'));
    var circles = steps.map(function (step) { return step.querySelector('.vt-step-number'); });
    var line = section.querySelector('.vt-steps-line');
    var fill = section.querySelector('.vt-steps-line-fill');
    var plane = section.querySelector('.vt-steps-plane');
    var desktop = window.matchMedia('(min-width: 768px)');
    var points = null;
    var activeIndex = -1;

    function measure() {
        return circles.map(function (circle) {
            var x = 0;
            var y = 0;
            var node = circle;

            while (node && node !== section) {
                x += node.offsetLeft + node.offsetWidth / 2 * (node === circle ? 1 : 0);
                y += node.offsetTop + node.offsetHeight / 2 * (node === circle ? 1 : 0);
                node = node.offsetParent;
            }

            return { x: x, y: y };
        });
    }

    function progress() {
        var rect = section.getBoundingClientRect();
        var viewport = window.innerHeight || document.documentElement.clientHeight;
        var distance = rect.height + viewport * 0.55;
        var passed = viewport * 0.8 - rect.top;
        return Math.min(1, Math.max(0, passed / distance));
    }

    function render() {
        var value = progress();
        if (! points) points = measure();
        var first = points[0];
        var last = points[points.length - 1];

        if (desktop.matches) {
            line.style.left = first.x + 'px';
            line.style.top = first.y + 'px';
            line.style.width = Math.max(0, last.x - first.x) + 'px';
            line.style.height = '2px';
            fill.style.width = (value * 100) + '%';
            fill.style.height = '100%';
            plane.style.left = (first.x + (last.x - first.x) * value) + 'px';
            plane.style.top = first.y + 'px';
            plane.style.transform = 'translate(-50%, -50%) rotate(45deg)';
        } else {
            line.style.left = first.x + 'px';
            line.style.top = first.y + 'px';
            line.style.width = '2px';
            line.style.height = Math.max(0, last.y - first.y) + 'px';
            fill.style.width = '100%';
            fill.style.height = (value * 100) + '%';
            plane.style.left = first.x + 'px';
            plane.style.top = (first.y + (last.y - first.y) * value) + 'px';
            plane.style.transform = 'translate(-50%, -50%) rotate(135deg)';
        }

        var index = Math.round(value * (steps.length - 1));
        if (index !== activeIndex) {
            activeIndex = index;
            circles.forEach(function (circle, i) {
                circle.classList.toggle('is-active', i <= index);
            });
        }
    }

    var ticking = false;

    function onScroll() {
        if (ticking) return;
        ticking = true;
        requestAnimationFrame(function () {
            render();
            ticking = false;
        });
    }

    points = measure();
    render();
    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', function () {
        points = measure();
        render();
    }, { passive: true });
    window.addEventListener('load', function () {
        points = measure();
        render();
    });
})();
</script>
@endpush
