@extends('layouts.app')

@section('title', $categoryLabel.' — '.$landing['brand'])

@section('content')
<section class="mx-auto max-w-7xl px-5 py-20">
    <a href="{{ route('home') }}" class="vt-back-link-category" style="display: inline-flex; align-items: center; gap: 8px; margin-bottom: 20px; color: #0f6b6e; font-size: 14px; font-weight: 600; text-decoration: none;">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5m7-7-7 7 7 7"></path></svg>
        {{ __('Kembali') }}
    </a>
    <p class="text-sm font-semibold uppercase tracking-widest text-coral">{{ __('Kategori paket') }}</p>
    <h1 class="mt-2 text-4xl font-semibold md:text-5xl" data-reveal>{{ $categoryLabel }}</h1>
    <p class="mt-3 max-w-2xl text-ink/65" data-reveal>{{ $categoryModel->description ?: __('Jelajahi paket dalam kategori ini.') }}</p>

    <div class="mt-12 rounded-3xl bg-white p-5 shadow-2xl shadow-ink/20">
        <div class="grid gap-4 md:grid-cols-4">
            <label class="block">
                <span class="text-xs font-semibold uppercase tracking-wider text-ink/50">{{ __('Kata kunci') }}</span>
                <input id="filter-keyword" type="text" value="{{ request('keyword') }}" placeholder="{{ __('Bali, Jepang, Komodo...') }}" class="mt-1.5 w-full rounded-xl border border-ink/15 bg-white px-4 py-3 outline-none focus:border-sea focus:ring-2 focus:ring-sea/20">
            </label>
            <label class="block">
                <span class="text-xs font-semibold uppercase tracking-wider text-ink/50">{{ __('Wilayah') }}</span>
                <select id="filter-region" class="mt-1.5 w-full rounded-xl border border-ink/15 bg-white px-4 py-3 outline-none focus:border-sea focus:ring-2 focus:ring-sea/20">
                    <option value="">{{ __('Semua') }}</option>
                    @foreach ($packages->pluck('location')->unique() as $location)
                        <option value="{{ $location }}">{{ $location }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block">
                <span class="text-xs font-semibold uppercase tracking-wider text-ink/50">{{ __('Bulan keberangkatan') }}</span>
                <select id="filter-month" class="mt-1.5 w-full rounded-xl border border-ink/15 bg-white px-4 py-3 outline-none focus:border-sea focus:ring-2 focus:ring-sea/20">
                    <option value="">{{ __('Fleksibel') }}</option>
                    @foreach (['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'] as $month)
                        <option value="{{ $loop->iteration }}">{{ __($month) }}</option>
                    @endforeach
                </select>
            </label>
            <label class="block">
                <span class="text-xs font-semibold uppercase tracking-wider text-ink/50">{{ __('Urutkan') }}</span>
                <select id="filter-sort" class="mt-1.5 w-full rounded-xl border border-ink/15 bg-white px-4 py-3 outline-none focus:border-sea focus:ring-2 focus:ring-sea/20">
                    <option value="popular">{{ __('Paling diminati') }}</option>
                    <option value="price_asc">{{ __('Harga terendah') }}</option>
                    <option value="price_desc">{{ __('Harga tertinggi') }}</option>
                    <option value="name_asc">{{ __('Nama (A–Z)') }}</option>
                </select>
            </label>
        </div>
    </div>

    <input type="hidden" id="filter-max-price" value="{{ request('max_price', $landing['budget']['max']) }}">

    <p class="mt-12 text-sm text-ink/60"><span id="package-count">{{ $packages->count() }}</span> {{ __('paket ditemukan') }}</p>
    <p id="package-empty" class="hidden py-12 text-center text-ink/60">{{ __('Belum ada paket yang cocok.') }}</p>

    <div id="package-grid" class="mt-10 grid gap-7 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($packages as $package)
            <article class="package-card group overflow-hidden rounded-3xl bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-xl"
                     data-reveal data-reveal-delay="{{ $loop->iteration * 70 }}"
                     data-keyword="{{ strtolower($package->name.' '.$package->location.' '.$package->country.' '.$package->highlights) }}"
                     data-location="{{ $package->location }}"
                     data-price="{{ $package->price_per_person }}"
                     data-name="{{ strtolower($package->name) }}"
                     data-months="{{ $package->departure_dates ? implode(',', array_unique(array_map(fn ($date) => (int) substr($date, 5, 2), $package->departure_dates))) : '' }}">
                <a href="{{ route('packages.show', $package) }}" class="relative block aspect-[4/3] overflow-hidden">
                    <img src="{{ $package->image_url }}" alt="{{ $package->name }}" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                    <span class="absolute left-4 top-4 rounded-full bg-white px-3 py-1 text-xs font-bold">{{ $package->duration_days }} {{ __('hari') }}</span>
                </a>
                <div class="p-6">
                    <p class="text-sm text-ink/60">{{ __($package->location) }}, {{ __($package->country) }}</p>
                    <h2 class="mt-2 text-2xl font-semibold">{{ __($package->name) }}</h2>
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
@endsection

@push('scripts')
<script>
    var grid = document.getElementById('package-grid');
    var cards = Array.from(grid.querySelectorAll('.package-card'));
    var count = document.getElementById('package-count');
    var empty = document.getElementById('package-empty');

    function applyFilters() {
        var keyword = document.getElementById('filter-keyword').value.trim().toLowerCase();
        var region = document.getElementById('filter-region').value;
        var month = document.getElementById('filter-month').value;
        var sort = document.getElementById('filter-sort').value;
        var maxPrice = Number(document.getElementById('filter-max-price').value) || 35000000;

        var shown = cards.filter(function (card) {
            var months = (card.getAttribute('data-months') || '').split(',');
            return card.getAttribute('data-keyword').indexOf(keyword) !== -1
                && (! region || card.getAttribute('data-location') === region)
                && (! month || months.indexOf(month) !== -1)
                && Number(card.getAttribute('data-price')) <= maxPrice;
        });

        if (sort === 'price_asc') shown.sort(function (a, b) { return Number(a.dataset.price) - Number(b.dataset.price); });
        if (sort === 'price_desc') shown.sort(function (a, b) { return Number(b.dataset.price) - Number(a.dataset.price); });
        if (sort === 'name_asc') shown.sort(function (a, b) { return a.dataset.name.localeCompare(b.dataset.name); });

        cards.forEach(function (card) { card.classList.toggle('hidden', shown.indexOf(card) === -1); });
        shown.forEach(function (card) { grid.appendChild(card); });
        count.textContent = shown.length;
        empty.classList.toggle('hidden', shown.length !== 0);
    }

    ['filter-keyword', 'filter-region', 'filter-month', 'filter-sort'].forEach(function (id) {
        document.getElementById(id).addEventListener('input', applyFilters);
    });
    applyFilters();
</script>
@endpush
