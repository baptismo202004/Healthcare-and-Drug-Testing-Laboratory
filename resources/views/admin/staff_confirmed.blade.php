<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Staff Confirmation</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #f0fdf4; font-family: system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Cantarell, Noto Sans, Helvetica, Arial, 'Apple Color Emoji', 'Segoe UI Emoji'; }
    .card { max-width: 560px; margin: 10vh auto; border-radius: 16px; border: 1px solid #d1fae5; }
    .card-header { background: linear-gradient(135deg, #10b981, #059669); color: #fff; border: none; border-radius: 16px 16px 0 0; }
    .icon { font-size: 42px; line-height: 1; }
  </style>
</head>
<body>
  <div class="card shadow-sm">
    <div class="card-header text-center py-4">
      <h4 class="mb-0">Staff Email Confirmation</h4>
    </div>
    <div class="card-body p-4 text-center">
      @if(($status ?? '') === 'success')
        <div class="text-success mb-3 icon">✓</div>
        <h5 class="fw-bold">Your staff account has been activated.</h5>
        <p class="text-muted mb-4">You can now sign in using your email and the password set by the admin.</p>
        <a href="{{ route('login') }}" class="btn btn-success">Go to Login</a>
      @elseif(($status ?? '') === 'already')
        <div class="text-warning mb-3 icon">!</div>
        <h5 class="fw-bold">This email is already registered.</h5>
        <p class="text-muted mb-4">If you forgot your password, you can reset it from the login page.</p>
        <a href="{{ route('login') }}" class="btn btn-success">Go to Login</a>
      @else
        <div class="text-danger mb-3 icon">✕</div>
        <h5 class="fw-bold">Invalid or expired link/OTP.</h5>
        <p class="text-muted mb-4">The verification token may have expired or was already used. Please contact your administrator for a new invitation.</p>
      @endif
    </div>
  </div>
</body>
</html>
