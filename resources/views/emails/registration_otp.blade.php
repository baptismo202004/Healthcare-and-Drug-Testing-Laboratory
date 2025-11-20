<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Your Verification Code</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f7f7f7; }
    .card { max-width: 520px; margin: 20px auto; background: #ffffff; border-radius: 8px; padding: 24px; border: 1px solid #e5e7eb; }
    .btn { display: inline-block; background: #16a34a; color: #fff; padding: 10px 16px; border-radius: 6px; text-decoration: none; }
    .code { font-size: 28px; letter-spacing: 4px; font-weight: bold; background: #f3f4f6; padding: 12px 16px; border-radius: 8px; text-align: center; }
    .muted { color: #6b7280; font-size: 13px; }
  </style>
</head>
<body>
  <div class="card">
    <h2 style="margin-top:0;">Email Verification</h2>
    <p>Hi {{ $name }},</p>
    <p>Use the verification code below to complete your registration with HealthCare Diagnostic and Drugtesting Laboratory.</p>
    <div class="code">{{ $otp }}</div>
    <p class="muted">This code will expire in 10 minutes. If you didn't request this, you can safely ignore this email.</p>
    <p class="muted">Do not share this code with anyone.</p>
    <hr style="border:none;border-top:1px solid #e5e7eb;margin:16px 0;" />
    <p class="muted">Thank you,<br>HealthCare Diagnostic and Drugtesting Laboratory</p>
  </div>
</body>
</html>
