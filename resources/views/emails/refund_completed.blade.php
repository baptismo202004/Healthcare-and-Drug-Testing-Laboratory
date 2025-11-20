<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Refund Completed</title>
</head>
<body style="font-family: Arial, Helvetica, sans-serif; color:#111;">
  <div style="max-width:600px;margin:0 auto;border:1px solid #eee;border-radius:10px;overflow:hidden">
    <div style="background:#6ECB34;color:#fff;padding:16px 20px;font-size:18px;font-weight:700;">
      HealthCare Diagnostic — Refund Completed
    </div>
    <div style="padding:20px;">
      <p>Hi {{ $patient_name }},</p>
      <p>We have processed your refund for your cancelled appointment on <strong>{{ $appointmentDate }}</strong>.</p>
      <p>
        <strong>Base Reference:</strong> {{ $base_reference }}<br>
        <strong>Refund Amount:</strong> ₱{{ number_format((float)($refund_amount ?? 0), 2) }}<br>
        <strong>Refund Reference:</strong> {{ $refund_reference }}
      </p>
      @if(!empty($notes))
        <p><strong>Notes:</strong> {{ $notes }}</p>
      @endif
      <p>If you have any questions, feel free to reply to this email.</p>
      <p>Thank you,<br>HealthCare Diagnostic</p>
    </div>
  </div>
</body>
</html>
