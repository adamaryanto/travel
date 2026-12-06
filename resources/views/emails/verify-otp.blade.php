<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Verifikasi email</title>
</head>
<body style="margin:0;padding:24px;background:#f7f8f8;font-family:Arial,sans-serif;color:#162328;">
    <div style="max-width:600px;margin:0 auto;background:#ffffff;border-radius:16px;padding:28px;border:1px solid #e5ebe8;">
        <p style="margin:0 0 6px;color:#f4a261;font-size:12px;font-weight:bold;letter-spacing:1.5px;text-transform:uppercase;">ValteraTravel</p>
        <h1 style="margin:0 0 18px;font-size:24px;">Verifikasi email Anda</h1>
        <p style="margin:0 0 18px;font-size:14px;line-height:1.7;">Halo {{ $user->name }}, gunakan kode OTP berikut untuk menyelesaikan pendaftaran:</p>
        <div style="padding:18px;border-radius:12px;background:#0f6b6e;color:#ffffff;font-size:32px;letter-spacing:8px;text-align:center;font-weight:bold;">{{ $otp }}</div>
        <p style="margin:18px 0 0;color:#6b7c7a;font-size:13px;">Kode ini berlaku selama 2 menit. Jangan bagikan kode ini kepada siapa pun.</p>
    </div>
</body>
</html>
