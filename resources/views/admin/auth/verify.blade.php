<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verifikasi email — ValteraTravel</title>
    <link rel="icon" href="{{ asset('favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}?v={{ filemtime(public_path('css/landing.css')) }}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-white text-ink">
<div class="grid min-h-screen md:grid-cols-2">
    <div class="relative hidden overflow-hidden md:block">
        <img src="https://images.unsplash.com/photo-1555400038-63f5ba517a47?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=1800" alt="" class="absolute inset-0 h-full w-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-b from-ink/70 via-ink/40 to-ink/80"></div>
        <div class="relative flex min-h-screen items-start p-10 text-white md:p-16" style="flex-direction: column">
            <p class="max-w-lg text-4xl font-semibold leading-[1.05] md:text-5xl" style="font-family: var(--font-serif)">Satu langkah lagi sebelum mulai menjelajah.</p>
            <p class="mt-5 max-w-md text-lg text-white/80">Masukkan kode OTP yang kami kirim ke email Anda untuk mengaktifkan akun.</p>
        </div>
    </div>

    <div class="flex min-h-screen items-center justify-center bg-white px-5 py-12 text-ink">
        <div class="w-full max-w-md">
            <div class="flex items-center gap-2 text-xl font-semibold" style="font-family: var(--font-serif)">
                <span class="grid h-8 w-8 place-items-center rounded-full bg-sea">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.2"><path d="M21 3L3 10.5l7 3 3 7z" stroke-linejoin="round"></path></svg>
                </span>
                ValteraTravel
            </div>

            <h1 class="mt-10 text-4xl font-semibold">Verifikasi email</h1>
            <p class="mt-2 text-ink/60">Kode OTP dikirim ke <strong>{{ $email }}</strong>. Berlaku selama 2 menit.</p>

            @include('admin.auth._otp_form')

            <p class="mt-8 text-center text-sm text-ink/60"><a href="{{ route('verification.reset') }}" class="text-sea underline-offset-4 hover:underline">Daftar ulang dengan email lain</a></p>
        </div>
    </div>
</div>
@if ($errors->any() || session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof Swal === 'undefined') return;
            @if (session('success'))
                Swal.fire({ icon: 'success', title: 'Berhasil!', text: @json(session('success')), confirmButtonColor: '#0f6b6e' });
            @endif
            @if ($errors->any())
                Swal.fire({ icon: 'error', title: 'Gagal', text: @json($errors->first()), confirmButtonColor: '#0f6b6e' });
            @endif
        });
    </script>
@endif
</body>
</html>
