<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Your Booking Ticket</title>
  <style>
    body { font-family: Arial, Helvetica, sans-serif; color: #1f2937; }
    .card { border:1px solid #e5e7eb; border-radius:12px; padding:20px; max-width:640px; margin:0 auto; }
    .header { background:#16a34a; color:#fff; padding:14px 18px; border-radius:10px; font-weight:700; }
    .muted { color:#6b7280; }
    .row { margin:10px 0; }
    .badge { display:inline-block; padding:6px 10px; border-radius:999px; background:#d1fae5; color:#065f46; font-weight:600; }
    .divider { height:1px; background:#e5e7eb; margin:16px 0; }
    .footer { font-size:12px; color:#6b7280; margin-top:14px; }
    .note { background:#fff7ed; border:1px solid #fed7aa; padding:12px; border-radius:8px; }
  </style>
</head>
<body>
  <div class="card">
    <div class="header">HealthCare Diagnostic – Booking Ticket</div>

    <p class="row">Hi {{ $patient_name }},</p>

    <p class="row">
      You are already booked for a laboratory test on <strong>{{ $appointmentDate }}</strong>.
      Please arrive a few minutes early to avoid delays.
    </p>

    <div class="divider"></div>

    <p class="row"><strong>Booking Details</strong></p>
    <p class="row"><span class="muted">Service:</span> {{ $service_name }}</p>
    <p class="row"><span class="muted">Reference:</span> <span class="badge">{{ $reference }}</span></p>
    @if(!is_null($downpayment))
      <p class="row"><span class="muted">Downpayment (50%):</span> ₱{{ number_format($downpayment, 2) }}</p>
    @endif

    <div class="divider"></div>

    <div class="note">
      <p style="margin:0 0 6px 0;"><strong>Cashier Confirmation</strong></p>
      <p style="margin:0;">
        Please show this email to the cashier during your visit as proof that you booked and paid 50% for your lab test.
        This ticket contains your reference number and appointment date for verification.
      </p>
    </div>

    <p class="footer">
      If you did not make this booking, please contact our support immediately.
    </p>
  </div>
</body>
</html>
