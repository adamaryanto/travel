@extends('layouts.app')

@section('title', __('Riwayat Inquiry').' — '.$landing['brand'])

@section('content')
<section class="mx-auto max-w-4xl px-5 py-12 md:py-16">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl font-semibold md:text-4xl">{{ __('Riwayat Inquiry') }}</h1>
            <p class="mt-2 text-ink/70">{{ __('Daftar permintaan informasi yang dikirim menggunakan email') }} <span class="font-medium text-ink">{{ auth()->user()->email }}</span>.</p>
        </div>
        <a href="{{ route('inquiry.create') }}" class="rounded-full bg-coral px-5 py-2.5 text-sm font-semibold text-white transition hover:brightness-95">{{ __('Buat Inquiry Baru') }}</a>
    </div>

    @if ($inquiries->isEmpty())
        <div class="mt-10 rounded-3xl bg-white p-10 text-center shadow-xl shadow-ink/5">
            <p class="text-lg font-medium text-ink">{{ __('Belum ada riwayat inquiry.') }}</p>
            <p class="mt-2 text-sm text-ink/60">{{ __('Kirim permintaan informasi paket wisata untuk mulai berkonsultasi dengan tim kami.') }}</p>
            <a href="{{ route('inquiry.create') }}" class="mt-6 inline-block rounded-full bg-sea px-6 py-3 text-sm font-semibold text-white transition hover:brightness-95">{{ __('Kirim Inquiry') }}</a>
        </div>
    @else
        <div class="mt-8 grid gap-4">
            @foreach ($inquiries as $inquiry)
                @php
                    $badgeStyle = match ($inquiry->status) {
                        'selesai' => 'background: #dcfce7; color: #166534;',
                        'dihubungi' => 'background: #dbeafe; color: #1e40af;',
                        default => 'background: #fef3c7; color: #92400e;',
                    };
                @endphp
                <article class="rounded-2xl bg-white p-6 shadow-md shadow-ink/5" style="border: 1px solid rgba(22,35,40,0.08);">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <h2 class="text-lg font-semibold text-ink">
                                {{ $inquiry->package ? $inquiry->package->name : __('Permintaan Umum') }}
                            </h2>
                            <p class="mt-1 text-xs text-ink/50">{{ $inquiry->created_at->format('d M Y, H:i') }}</p>
                        </div>
                        <span class="rounded-full px-3 py-1 text-xs font-semibold uppercase" style="{{ $badgeStyle }}">
                            {{ ucfirst($inquiry->status) }}
                        </span>
                    </div>
                    <p class="mt-4 text-sm text-ink/80" style="white-space: pre-line;">{{ $inquiry->message }}</p>
                    @if ($inquiry->phone)
                        <p class="mt-3 text-xs text-ink/50">{{ __('Telepon:') }} {{ $inquiry->phone }}</p>
                    @endif
                </article>
            @endforeach
        </div>
    @endif
</section>
@endsection
