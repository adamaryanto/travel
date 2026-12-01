@extends('layouts.app')

@section('title', 'Destinasi — '.$landing['brand'])

@section('content')
<section class="mx-auto max-w-7xl px-5 py-20">
    <p class="text-sm font-semibold uppercase tracking-widest text-coral">{{ __($landing['destinations']['kicker']) }}</p>
    <h1 class="mt-2 text-4xl font-semibold md:text-5xl">{{ __('Jelajahi destinasi') }}</h1>

    <div class="mt-14 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($landing['destinations']['items'] as $destination)
            <a href="{{ route('packages.index') }}" class="group relative block aspect-[3/4] overflow-hidden rounded-3xl">
                <img src="{{ \App\Models\SiteSetting::imageUrl($destination['image']) }}" alt="{{ $destination['name'] }}" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                <div class="absolute inset-0 bg-gradient-to-t from-ink/80 via-transparent to-transparent"></div>
                <div class="absolute inset-x-0 bottom-0 p-5 text-white">
                    <p class="text-xs uppercase tracking-widest text-white/80">{{ __($destination['region']) }}</p>
                    <h2 class="text-2xl font-semibold">{{ __($destination['name']) }}</h2>
                </div>
            </a>
        @endforeach
    </div>
</section>
@endsection
