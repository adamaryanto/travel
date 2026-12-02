@extends('layouts.app')

@section('title', $package->name.' — '.$landing['brand'])

@section('content')
<section class="mx-auto max-w-7xl px-5 py-24">
    <a href="{{ route('packages.index') }}" class="font-semibold text-sea hover:underline">← {{ __('Kembali ke paket wisata') }}</a>

    <div class="mt-8 grid gap-10 md:grid-cols-2">
        <div class="overflow-hidden rounded-3xl">
            <img src="{{ $package->image_url }}" alt="{{ $package->name }}" class="aspect-[4/3] h-full w-full object-cover">
        </div>
        <div>
            <p class="text-sm font-semibold uppercase tracking-widest text-coral">{{ __('Paket wisata') }}</p>
            <h1 class="mt-2 text-4xl font-semibold md:text-5xl">{{ __($package->name) }}</h1>
            <p class="mt-3 text-ink/60">{{ __($package->location) }}, {{ __($package->country) }} · {{ $package->duration_days }} {{ __('hari') }}</p>
            <p class="mt-6 leading-relaxed text-ink/75">{{ __($package->highlights) }}</p>
            <p class="mt-6 text-xs text-ink/50">{{ __('Mulai dari / orang') }}</p>
            <p class="text-3xl font-bold text-sea">Rp {{ number_format($package->price_per_person, 0, ',', '.') }}</p>
            @auth
                <a href="{{ route('inquiry.create', ['package' => $package->id]) }}" class="mt-8 inline-block rounded-full bg-coral px-8 py-3.5 font-semibold text-white hover:brightness-95">{{ __('Tanya paket ini') }}</a>
            @else
                <a href="{{ route('admin.login') }}" class="mt-8 inline-block rounded-full bg-coral px-8 py-3.5 font-semibold text-white hover:brightness-95">{{ __('Masuk untuk tanya paket ini') }}</a>
            @endauth
        </div>
    </div>
</section>
@endsection
