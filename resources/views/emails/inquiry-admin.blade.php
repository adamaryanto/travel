<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Inquiry baru</title>
</head>
<body style="margin:0;padding:24px;background:#f7f8f8;font-family:Arial,sans-serif;color:#162328;">
    <div style="max-width:600px;margin:0 auto;background:#ffffff;border-radius:16px;padding:28px;border:1px solid #e5ebe8;">
        <p style="margin:0 0 6px;color:#f4a261;font-size:12px;font-weight:bold;letter-spacing:1.5px;text-transform:uppercase;">ValteraTravel</p>
        <h1 style="margin:0 0 18px;font-size:24px;">Inquiry baru masuk</h1>
        <p style="margin:0 0 20px;color:#6b7c7a;font-size:14px;">Ada permintaan informasi baru yang perlu ditindaklanjuti.</p>

        <table style="width:100%;border-collapse:collapse;font-size:14px;">
            <tr><td style="padding:8px 0;color:#6b7c7a;width:130px;">Nama</td><td style="padding:8px 0;"><strong>{{ $inquiry->name }}</strong></td></tr>
            <tr><td style="padding:8px 0;color:#6b7c7a;">Email</td><td style="padding:8px 0;">{{ $inquiry->email }}</td></tr>
            <tr><td style="padding:8px 0;color:#6b7c7a;">Telepon</td><td style="padding:8px 0;">{{ $inquiry->phone ?: '—' }}</td></tr>
            <tr><td style="padding:8px 0;color:#6b7c7a;">Paket</td><td style="padding:8px 0;">{{ $inquiry->package?->name ?: 'Permintaan umum' }}</td></tr>
            <tr><td style="padding:8px 0;color:#6b7c7a;">Waktu</td><td style="padding:8px 0;">{{ $inquiry->created_at?->format('d M Y H:i') }} WIB</td></tr>
            <tr><td style="padding:8px 0;color:#6b7c7a;vertical-align:top;">Pesan</td><td style="padding:8px 0;white-space:pre-line;">{{ $inquiry->message }}</td></tr>
        </table>

        <p style="margin:24px 0 0;">
            <a href="{{ route('admin.inquiries.show', $inquiry) }}" style="display:inline-block;padding:12px 20px;border-radius:10px;background:#0f6b6e;color:#ffffff;text-decoration:none;font-weight:bold;">Lihat &amp; tanggapi inquiry</a>
        </p>
    </div>
</body>
</html>
