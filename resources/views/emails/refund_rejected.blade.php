<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Refund Update</title>
</head>
<body style="font-family: Arial, Helvetica, sans-serif; color:#111;">
  <div style="max-width:600px;margin:0 auto;border:1px solid #eee;border-radius:10px;overflow:hidden">
    <div style="background:#ef4444;color:#fff;padding:16px 20px;font-size:18px;font-weight:700;">
      HealthCare Diagnostic — Refund Update
    </div>
    <div style="padding:20px;">
      <p>Hi {{ $patient_name ?? 'Patient' }},</p>
      <p>We reviewed your refund request for the cancelled appointment on <strong>{{ $appointmentDate }}</strong>.</p>
      <p>Unfortunately, the refund was not approved at this time.</p>
      @if(!empty($notes))
        <p><strong>Notes:</strong> {{ $notes }}</p>
      @endif
      <p>If you have any questions or believe this is a mistake, please reply to this email.</p>
      <p>Thank you,<br>HealthCare Diagnostic</p>
    </div>
  </div>
</body>
</html>
