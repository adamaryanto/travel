@extends('layouts.app')

@section('title', __('Kirim permintaan informasi').' — '.$landing['brand'])

@section('content')
@php($selectedPackage = old('package_id', request('package')))
@php($selectedDestination = request('destination'))
<section class="mx-auto max-w-3xl px-5 py-12 md:py-16">
    <h1 class="text-4xl font-semibold md:text-5xl">{{ __('Kirim permintaan informasi') }}</h1>
    <p class="mt-3 text-ink/70">{{ __('Isi formulir berikut. Staf kami akan menghubungi Anda untuk tindak lanjut.') }}</p>

    @if (session('inquiry_success'))
        <p class="mt-6 rounded-xl bg-emerald-100 px-4 py-3 text-sm font-medium text-emerald-800">{{ __(session('inquiry_success')) }}</p>
    @endif

    @if ($errors->any())
        <div role="alert" class="mt-6 rounded-xl bg-coral/10 px-4 py-3 text-sm font-medium text-coral">
            <p>{{ __('Mohon periksa kembali isian berikut:') }}</p>
            <ul class="mt-1" style="list-style: disc; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('inquiry.store') }}" class="mt-10 grid gap-5 rounded-3xl bg-white p-6 shadow-xl shadow-ink/5 md:p-10">
        @csrf
        <label class="block">
            <span class="text-sm font-semibold">{{ __('Nama lengkap *') }}</span>
            <input type="text" name="name" value="{{ old('name', auth()->user()?->name) }}" autocomplete="name" required maxlength="100" class="mt-1.5 w-full rounded-xl border border-ink/15 bg-white px-4 py-3 outline-none focus:border-sea focus:ring-2 focus:ring-sea/20">
        </label>

        <div>
            <div class="grid gap-5 md:grid-cols-2">
                <label class="block">
                    <span class="text-sm font-semibold">{{ __('Email') }}</span>
                    <input type="email" name="email" value="{{ old('email', auth()->user()?->email) }}" autocomplete="email" maxlength="150" class="mt-1.5 w-full rounded-xl border border-ink/15 bg-white px-4 py-3 outline-none focus:border-sea focus:ring-2 focus:ring-sea/20">
                </label>
                <label class="block">
                    <span class="text-sm font-semibold">{{ __('Nomor telepon') }}</span>
                    <input type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel" maxlength="30" class="mt-1.5 w-full rounded-xl border border-ink/15 bg-white px-4 py-3 outline-none focus:border-sea focus:ring-2 focus:ring-sea/20">
                </label>
            </div>
            <p class="mt-2 text-xs text-ink/50">{{ __('Isi minimal salah satu: email atau nomor telepon.') }}</p>
        </div>

        <label class="block">
            <span class="text-sm font-semibold">{{ __('Paket wisata (opsional)') }}</span>
            <select name="package_id" class="mt-1.5 w-full rounded-xl border border-ink/15 bg-white px-4 py-3 outline-none focus:border-sea focus:ring-2 focus:ring-sea/20">
                <option value="">{{ __('Belum memilih paket') }}</option>
                @foreach ($packages as $package)
                    <option value="{{ $package->id }}" @selected((string) $selectedPackage === (string) $package->id)>{{ $package->name }} - {{ $package->location }}</option>
                @endforeach
            </select>
        </label>

        <div class="grid gap-5 md:grid-cols-2">
            <label class="block">
                <span class="text-sm font-semibold">{{ __('Jumlah peserta *') }}</span>
                <input type="number" name="num_travelers" min="1" value="{{ old('num_travelers', 1) }}" class="mt-1.5 w-full rounded-xl border border-ink/15 bg-white px-4 py-3 outline-none focus:border-sea focus:ring-2 focus:ring-sea/20">
            </label>
            <label class="block">
                <span class="text-sm font-semibold">{{ __('Tanggal keberangkatan *') }}</span>
                <input type="date" name="preferred_departure" value="{{ old('preferred_departure') }}" min="{{ date('Y-m-d') }}" class="mt-1.5 w-full rounded-xl border border-ink/15 bg-white px-4 py-3 outline-none focus:border-sea focus:ring-2 focus:ring-sea/20">
            </label>
        </div>

        <label class="block">
            <span class="text-sm font-semibold">{{ __('Destinasi yang diinginkan (opsional)') }}</span>
            <select name="requested_destination" class="mt-1.5 w-full rounded-xl border border-ink/15 bg-white px-4 py-3 outline-none focus:border-sea focus:ring-2 focus:ring-sea/20">
                <option value="">{{ __('Pilih destinasi') }}</option>
                @foreach (['Bali', 'Labuan Bajo', 'Kyoto', 'Santorini'] as $option)
                    <option value="{{ $option }}" @selected($selectedDestination === $option)>{{ $option }}</option>
                @endforeach
                <option value="other" @selected($selectedDestination && ! in_array($selectedDestination, ['Bali', 'Labuan Bajo', 'Kyoto', 'Santorini']))>{{ __('Destinasi lain (tulis sendiri)') }}</option>
            </select>
        </label>

        <label class="block">
            <span class="text-sm font-semibold">{{ __('Estimasi anggaran (IDR, opsional)') }}</span>
            <input type="number" name="estimated_budget" min="0" step="100000" value="{{ old('estimated_budget') }}" class="mt-1.5 w-full rounded-xl border border-ink/15 bg-white px-4 py-3 outline-none focus:border-sea focus:ring-2 focus:ring-sea/20">
        </label>

        <label class="block">
            <span class="text-sm font-semibold">{{ __('Pesan tambahan *') }}</span>
            <textarea name="message" rows="4" required maxlength="2000" placeholder="{{ __('Permintaan khusus, jumlah kamar, dan lainnya') }}" class="mt-1.5 w-full rounded-xl border border-ink/15 bg-white px-4 py-3 outline-none focus:border-sea focus:ring-2 focus:ring-sea/20">{{ old('message', $selectedDestination ? 'Saya tertarik dengan destinasi ' . $selectedDestination . '.' : '') }}</textarea>
        </label>

        <button type="submit" class="rounded-xl bg-coral py-3.5 font-semibold text-white transition hover:brightness-95">{{ __('Kirim inquiry') }}</button>
    </form>
</section>
@endsection
