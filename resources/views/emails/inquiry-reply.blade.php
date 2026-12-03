<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Balasan inquiry</title>
</head>
<body style="margin:0;padding:24px;background:#f7f8f8;font-family:Arial,sans-serif;color:#162328;">
    <div style="max-width:600px;margin:0 auto;background:#ffffff;border-radius:16px;padding:28px;border:1px solid #e5ebe8;">
        <p style="margin:0 0 6px;color:#f4a261;font-size:12px;font-weight:bold;letter-spacing:1.5px;text-transform:uppercase;">ValteraTravel</p>
        <h1 style="margin:0 0 18px;font-size:24px;">Halo, {{ $inquiry->name }}!</h1>
        <p style="margin:0 0 18px;font-size:14px;line-height:1.7;">Staf kami sudah menanggapi inquiry Anda. Berikut balasannya:</p>

        <div style="padding:18px;border-radius:12px;background:#0f6b6e;color:#ffffff;font-size:14px;line-height:1.7;white-space:pre-line;">{{ $inquiry->reply_message }}</div>

        <div style="margin-top:18px;padding:18px;border-radius:12px;background:#f3f7f5;border:1px solid #e5ebe8;font-size:13px;color:#6b7c7a;">
            <p style="margin:0 0 8px;"><strong>Pesan Anda sebelumnya:</strong></p>
            <p style="margin:0;white-space:pre-line;">{{ $inquiry->message }}</p>
            <p style="margin:12px 0 0;"><strong>Paket:</strong> {{ $inquiry->package?->name ?: 'Permintaan umum' }}</p>
        </div>

        <p style="margin:22px 0 0;color:#6b7c7a;font-size:13px;">Jika ada pertanyaan lanjutan, silakan balas email ini atau kirim inquiry baru di website kami.</p>
    </div>
</body>
</html>
