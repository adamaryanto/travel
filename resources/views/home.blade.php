@extends('layouts.app')

@section('title', $landing['brand'])

@section('content')
<section class="relative">
    <div class="absolute inset-0">
        <img src="{{ \App\Models\SiteSetting::imageUrl($landing['hero_image']) }}" alt="" class="h-full w-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-b from-ink/70 via-ink/40 to-ink/80"></div>
    </div>
    <div class="relative mx-auto max-w-7xl px-5 pb-40 pt-36 text-white md:pb-44 md:pt-44">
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

<div class="relative z-10 mx-auto -mt-28 max-w-6xl px-5">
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
                    <span id="budget-label" class="text-sea">Rp35.000.000</span>
                </span>
                <input id="search-budget" name="max_price" type="range" min="2000000" max="35000000" step="500000" value="35000000" class="mt-4 w-full accent-[#0f6b6e]">
            </label>
            <button type="submit" class="rounded-xl bg-coral px-8 py-3.5 font-semibold text-white transition hover:brightness-95">{{ __('Cari') }}</button>
        </div>
    </form>
</div>

<section id="paket" class="mx-auto max-w-7xl px-5 py-24">
    <div class="flex flex-wrap items-end justify-between gap-6">
        <div>
            <p class="text-sm font-semibold uppercase tracking-widest text-coral">{{ __('Paket pilihan') }}</p>
            <h2 class="mt-2 text-4xl font-semibold md:text-5xl">{{ __('Paket yang paling diminati') }}</h2>
        </div>
        <a href="{{ route('packages.index') }}" class="font-semibold text-sea hover:underline">{{ __('Lihat semua →') }}</a>
    </div>
    <div class="mt-12">
        <p id="search-empty" class="hidden py-24 text-center text-ink/60">{{ __('Belum ada paket yang cocok.') }}</p>
        <div id="package-grid" class="grid gap-7 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($packages as $package)
                <article class="package-card group overflow-hidden rounded-3xl bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-xl" data-keyword="{{ strtolower($package->name . ' ' . $package->location . ' ' . $package->country . ' ' . $package->highlights) }}" data-price="{{ $package->price_per_person }}">
                    <a href="{{ route('packages.show', $package) }}" class="relative block aspect-[4/3] overflow-hidden">
                        <img src="{{ $package->image_url }}" alt="{{ $package->name }}" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                        <span class="absolute left-4 top-4 rounded-full bg-white px-3 py-1 text-xs font-bold">{{ $package->duration_days }} {{ __('hari') }}</span>
                    </a>
                    <div class="p-6">
                        <p class="text-sm text-ink/60">{{ $package->location }}, {{ $package->country }}</p>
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

<section id="destinasi" class="bg-white py-24">
    <div class="mx-auto max-w-7xl px-5">
        <div class="flex flex-wrap items-end justify-between gap-6">
            <div>
                <p class="text-sm font-semibold uppercase tracking-widest text-coral">{{ __($landing['destinations']['kicker']) }}</p>
                <h2 class="mt-2 text-4xl font-semibold md:text-5xl">{{ __($landing['destinations']['title']) }}</h2>
            </div>
            <a href="{{ route('destinations') }}" class="font-semibold text-sea hover:underline">{{ __('Lihat semua →') }}</a>
        </div>
        <div class="mt-12">
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($landing['destinations']['items'] as $destination)
                    <a href="{{ route('destinations') }}" class="group relative block aspect-[3/4] overflow-hidden rounded-3xl">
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

<section id="kenapa" class="bg-sea-dark py-20 text-white">
    <div class="mx-auto max-w-7xl px-5">
        <h2 class="max-w-xl text-4xl font-semibold md:text-5xl">{{ __($landing['why']['title']) }}</h2>
        <div class="mt-12 grid gap-10 md:grid-cols-3">
            @foreach ($landing['why']['items'] as $item)
                <div>
                    <h3 class="text-2xl font-semibold">{{ __($item['title']) }}</h3>
                    <p class="mt-2 text-white/70">{{ __($item['description']) }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section id="cara" class="py-24">
    <div class="mx-auto max-w-7xl px-5">
        <h2 class="max-w-xl text-4xl font-semibold md:text-5xl">{{ __($landing['steps']['title']) }}</h2>
        <div class="mt-14 grid gap-8 md:grid-cols-4">
            @foreach ($landing['steps']['items'] as $item)
                <div>
                    <div class="grid h-12 w-12 place-items-center rounded-full bg-white text-lg font-bold text-sea" style="font-family: var(--font-serif)">{{ $loop->iteration }}</div>
                    <h3 class="mt-5 text-xl font-semibold">{{ __($item['title']) }}</h3>
                    <p class="mt-2 text-ink/65">{{ __($item['description']) }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section id="faq" class="mx-auto max-w-3xl px-5 pb-24">
    <h2 class="text-center text-4xl font-semibold md:text-5xl">{{ __($landing['faq']['title']) }}</h2>
    <div class="mt-10 divide-y divide-ink/10 rounded-3xl bg-white px-6">
        @foreach ($landing['faq']['items'] as $faq)
            <div class="faq-item">
                <button type="button" class="faq-button flex w-full items-center justify-between py-5 text-left font-semibold" aria-expanded="{{ $loop->first ? 'true' : 'false' }}">
                    {{ __($faq['question']) }}
                    <span class="ml-4 text-2xl text-sea transition {{ $loop->first ? 'rotate-45' : '' }}">+</span>
                </button>
                <p class="faq-answer pb-5 text-ink/70 {{ $loop->first ? '' : 'hidden' }}">{{ __($faq['answer']) }}</p>
            </div>
        @endforeach
    </div>
</section>

<section class="mx-auto max-w-7xl px-5 pb-24">
    <div class="rounded-3xl bg-sea-dark p-10 text-center text-white md:p-16">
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
        budgetLabel.textContent = 'Rp' + Number(budget.value).toLocaleString('id-ID');
    });
    document.querySelectorAll('.faq-button').forEach(function (button) {
        button.addEventListener('click', function () {
            var item = button.closest('.faq-item');
            var willOpen = button.getAttribute('aria-expanded') !== 'true';
            document.querySelectorAll('.faq-item').forEach(function (other) {
                other.querySelector('.faq-button').setAttribute('aria-expanded', 'false');
                other.querySelector('.faq-button span').classList.remove('rotate-45');
                other.querySelector('.faq-answer').classList.add('hidden');
            });
            if (willOpen) {
                button.setAttribute('aria-expanded', 'true');
                button.querySelector('span').classList.add('rotate-45');
                item.querySelector('.faq-answer').classList.remove('hidden');
            }
        });
    });
</script>
@endpush
