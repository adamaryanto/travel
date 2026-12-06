@php
    $seconds = $otpSeconds ?? 120;
    $lockSeconds = $lockSeconds ?? 0;
    $activeSeconds = $lockSeconds > 0 ? $lockSeconds : $seconds;
    $initialLabel = $activeSeconds > 0 ? sprintf('%02d:%02d', floor($activeSeconds / 60), $activeSeconds % 60) : 'Kirim OTP';
@endphp
<form method="POST" action="{{ route('verification.verify') }}" novalidate class="mt-8 grid gap-5">
    @csrf
    <label class="block">
        <span class="text-sm font-semibold">Kode OTP (6 digit)</span>
        <div class="mt-1.5 flex gap-3">
            <input type="text" name="otp" inputmode="numeric" maxlength="6" required autocomplete="one-time-code" value="{{ old('otp') }}" placeholder="000000" class="min-w-0 flex-1 rounded-xl border border-ink/15 bg-white px-4 py-3 tracking-widest outline-none focus:border-sea focus:ring-2 focus:ring-sea/20">
            <button type="submit" id="otp-resend" formaction="{{ route('verification.resend') }}" formnovalidate data-seconds="{{ $activeSeconds }}" data-locked="{{ $lockSeconds > 0 ? '1' : '0' }}" @if ($activeSeconds > 0) disabled @endif class="shrink-0 rounded-xl border border-sea/30 px-4 py-3 text-sm font-semibold text-sea transition hover:bg-sand disabled:cursor-not-allowed disabled:opacity-60">{{ $initialLabel }}</button>
        </div>
    </label>
    @if ($lockSeconds > 0)
        <p class="text-sm text-coral">Terlalu banyak permintaan OTP. Akun ini bisa kirim lagi setelah hitungan di atas selesai.</p>
    @endif
    <button type="submit" class="rounded-xl bg-sea py-3.5 font-semibold text-white transition hover:brightness-95">Verifikasi &amp; masuk</button>
</form>
<script>
    (function () {
        var button = document.getElementById('otp-resend');
        if (! button) return;

        var remaining = Number(button.getAttribute('data-seconds') || 0);
        var locked = button.getAttribute('data-locked') === '1';

        function tick() {
            if (remaining <= 0) {
                button.disabled = false;
                button.textContent = 'Kirim OTP';
                return;
            }

            var minutes = String(Math.floor(remaining / 60)).padStart(2, '0');
            var seconds = String(remaining % 60).padStart(2, '0');
            button.disabled = true;
            button.textContent = minutes + ':' + seconds;
            remaining--;
            setTimeout(tick, 1000);
        }

        if (locked) {
            var note = button.closest('form').querySelector('p.text-coral');
            if (note) note.setAttribute('data-lock-note', '1');
        }

        tick();
    })();
</script>
