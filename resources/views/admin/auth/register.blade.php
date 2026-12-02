<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar admin — ValteraTravel</title>
    <link rel="icon" href="{{ asset('favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}?v={{ filemtime(public_path('css/landing.css')) }}">
</head>
<body class="bg-white text-ink">
<div class="grid min-h-screen md:grid-cols-2">
    <div class="relative hidden overflow-hidden md:block">
        <img src="https://images.unsplash.com/photo-1555400038-63f5ba517a47?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&q=80&w=1800" alt="" class="absolute inset-0 h-full w-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-b from-ink/70 via-ink/40 to-ink/80"></div>
        <div class="relative flex min-h-screen items-start p-10 text-white md:p-16" style="flex-direction: column">
            <p class="max-w-lg text-4xl font-semibold leading-[1.05] md:text-5xl" style="font-family: var(--font-serif)">Kelola paket dan inquiry ValteraTravel dalam satu tempat.</p>
            <p class="mt-5 max-w-md text-lg text-white/80">Pantau permintaan informasi, atur paket wisata, dan tindak lanjut penawaran dengan mudah.</p>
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

            <h1 class="mt-10 text-4xl font-semibold">Daftar admin</h1>
            <p class="mt-2 text-ink/60">Buat akun untuk mengelola paket dan inquiry.</p>

            @if ($errors->any())
                <div role="alert" class="mt-6 rounded-xl bg-coral/10 px-4 py-3 text-sm font-medium text-coral">
                    <ul class="mt-1" style="list-style: disc; padding-left: 20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register.submit') }}" class="mt-8 grid gap-5">
                @csrf
                <label class="block">
                    <span class="text-sm font-semibold">Nama lengkap</span>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" class="mt-1.5 w-full rounded-xl border border-ink/15 bg-white px-4 py-3 outline-none focus:border-sea focus:ring-2 focus:ring-sea/20" placeholder="Masukkan nama lengkap">
                </label>
                <label class="block">
                    <span class="text-sm font-semibold">Email</span>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="username" class="mt-1.5 w-full rounded-xl border border-ink/15 bg-white px-4 py-3 outline-none focus:border-sea focus:ring-2 focus:ring-sea/20" placeholder="email@example.com">
                </label>
                <label class="block">
                    <span class="text-sm font-semibold">Password</span>
                    <input type="password" id="password" name="password" required autocomplete="new-password" class="mt-1.5 w-full rounded-xl border border-ink/15 bg-white px-4 py-3 outline-none focus:border-sea focus:ring-2 focus:ring-sea/20" placeholder="Minimal 8 karakter">
                </label>
                <label class="block">
                    <span class="text-sm font-semibold">Konfirmasi password</span>
                    <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password" class="mt-1.5 w-full rounded-xl border border-ink/15 bg-white px-4 py-3 outline-none focus:border-sea focus:ring-2 focus:ring-sea/20" placeholder="Ulangi password">
                </label>
                <button type="submit" class="rounded-xl bg-sea py-3.5 font-semibold text-white transition hover:brightness-95">Daftar</button>
            </form>

            <p class="mt-8 text-center text-sm text-ink/60">Sudah punya akun? <a href="{{ route('admin.login') }}" class="font-semibold text-sea underline-offset-4 hover:underline">Masuk</a></p>

            <p class="mt-4 text-sm text-ink/60"><a href="{{ route('home') }}" class="text-sea underline-offset-4 hover:underline">Kembali ke situs</a></p>
        </div>
    </div>
</div>
</body>
</html>
