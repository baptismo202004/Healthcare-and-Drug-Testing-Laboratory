<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Your Staff Account OTP</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f7f7f7; }
    .card { max-width: 520px; margin: 20px auto; background: #ffffff; border-radius: 8px; padding: 24px; border: 1px solid #e5e7eb; }
    .otp { font-size: 28px; font-weight: 700; letter-spacing: 4px; color: #111827; }
    .btn { display: inline-block; background: #16a34a; color: #fff !important; padding: 12px 18px; border-radius: 8px; text-decoration: none; font-weight: 600; }
    .muted { color: #6b7280; font-size: 13px; }
    .hr { border:none;border-top:1px solid #e5e7eb;margin:16px 0; }
  </style>
</head>
<body>
  <div class="card">
    <h2 style="margin-top:0;">Verify your staff account</h2>
    <p>Hi {{ $name }},</p>
    <p>Use the One-Time Password (OTP) below to verify your staff account. This OTP is valid for 10 minutes.</p>
    <p class="otp">{{ $otp }}</p>
    @if (!empty($verifyUrl))
      <p style="margin: 24px 0;">
        <a href="{{ $verifyUrl }}" class="btn">Open verification page</a>
      </p>
    @endif
    <p class="muted">If the button does not work, open the admin staff verification page and enter the OTP above.</p>
    <div class="hr"></div>
    <p class="muted">Thank you,<br>HealthCare Diagnostic and Drugtesting Laboratory</p>
  </div>
</body>
</html>
