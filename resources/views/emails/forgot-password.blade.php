<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sleepy Panda - Reset Password</title>
</head>
<body style="font-family: Arial, Helvetica, sans-serif; background:#15172b; color:#ffffff; padding:24px;">
    <div style="max-width: 560px; margin: 0 auto; background:#1b1f3b; border:1px solid rgba(255,255,255,.12); border-radius:12px; padding:22px;">
        <h2 style="margin:0 0 8px 0;">Sleepy Panda</h2>
        <p style="margin:0 0 14px 0; color:#a7acc7;">Permintaan reset password diterima untuk akun <strong style="color:#fff;">{{ $email }}</strong>.</p>

        <div style="background:#23264a; border-radius:10px; padding:14px; margin:14px 0;">
            <p style="margin:0 0 8px 0;">OTP Anda:</p>
            <div style="font-size:26px; font-weight:bold; letter-spacing:2px;">{{ $otp }}</div>
        </div>

        <div style="background:#23264a; border-radius:10px; padding:14px; margin:14px 0;">
            <p style="margin:0 0 8px 0;">Password (hasil decrypt):</p>
            <div style="font-size:18px; font-weight:bold;">{{ $password }}</div>
        </div>

        <p style="margin:0; color:#a7acc7; font-size: 13px;">Jika Anda tidak merasa melakukan permintaan ini, abaikan email ini.</p>
    </div>
</body>
</html>
