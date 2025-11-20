<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reset Your Password</title>
  <style>
    body { font-family: Arial, Helvetica, sans-serif; background: #f6f9fc; margin: 0; padding: 24px; color: #0f172a; }
    .card { max-width: 520px; margin: 0 auto; background: #ffffff; border-radius: 16px; padding: 28px; box-shadow: 0 10px 30px rgba(16,185,129,0.12); border: 1px solid rgba(16,185,129,0.12); }
    .icon { width: 56px; height: 56px; border-radius: 14px; background: linear-gradient(135deg,#10b981,#059669); display: flex; align-items: center; justify-content: center; color:#fff; font-weight: 800; font-size: 24px; }
    .title { margin: 16px 0 8px; font-size: 22px; font-weight: 800; }
    .subtitle { margin: 0 0 20px; color: #64748b; font-size: 14px; }
    .btn { display: inline-block; background: linear-gradient(135deg,#10b981,#059669); color: #fff !important; text-decoration: none; padding: 12px 22px; border-radius: 12px; font-weight: 700; box-shadow: 0 8px 22px rgba(16,185,129,0.35); }
    .note { margin-top: 18px; font-size: 12px; color: #64748b; }
    .footer { margin-top: 28px; font-size: 12px; color: #94a3b8; text-align: center; }
    a { color: #10b981; }
  </style>
</head>
<body>
  <div class="card">
    <div class="icon">🔒</div>
    <div class="title">Reset your password</div>
    <div class="subtitle">Hello {{ $name ?? 'there' }}, click the button below to create a new password for your account.</div>

    <p style="margin: 0 0 22px;">
      <a href="{{ $url }}" class="btn">Reset Password</a>
    </p>

    <p class="note">If the button doesn't work, copy and paste this link into your browser:</p>
    <p class="note" style="word-break: break-all;">{{ $url }}</p>

    <div class="footer">
      This link will expire in 60 minutes. If you didn't request a reset, you can safely ignore this email.
    </div>
  </div>
</body>
</html>
