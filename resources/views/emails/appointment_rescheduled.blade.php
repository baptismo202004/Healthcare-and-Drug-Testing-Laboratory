<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Appointment Rescheduled</title>
</head>
<body style="font-family: Arial, Helvetica, sans-serif; color:#111;">
  <div style="max-width:600px;margin:0 auto;border:1px solid #eee;border-radius:10px;overflow:hidden">
    <div style="background:#6ECB34;color:#fff;padding:16px 20px;font-size:18px;font-weight:700;">
      HealthCare Diagnostic — Appointment Rescheduled
    </div>
    <div style="padding:20px;">
      <p>Hi {{ $patient_name }},</p>
      <p>Your appointment has been successfully rescheduled.</p>
      <p>
        <strong>Reference:</strong> {{ $base_reference }}<br>
        <strong>New Schedule:</strong> {{ $appointmentDateTime }}
      </p>
      <p>If this was not you or if you need to make changes again, please log in to your patient portal.</p>
      <p>Thank you,<br>HealthCare Diagnostic</p>
    </div>
  </div>
</body>
</html>
