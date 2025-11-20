<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Verify Staff Account - OTP</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #f0fdf4; font-family: system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Cantarell, Noto Sans, Helvetica, Arial; }
    .card { max-width: 560px; margin: 10vh auto; border-radius: 16px; border: 1px solid #d1fae5; }
    .card-header { background: linear-gradient(135deg, #10b981, #059669); color: #fff; border: none; border-radius: 16px 16px 0 0; }
  </style>
</head>
<body>
  <div class="card shadow-sm">
    <div class="card-header text-center py-4">
      <h4 class="mb-0">Verify Staff Account</h4>
    </div>
    <div class="card-body p-4">
      <p class="text-muted">We sent a 6-digit OTP to {{ $email ?? 'your email' }}. Enter it below to activate the account. The OTP is valid for 10 minutes.</p>

      @if ($errors->any())
        <div class="alert alert-danger">
          <ul class="mb-0">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form method="POST" action="{{ route('admin.staff.verify.submit', ['token' => $token]) }}">
        @csrf
        <div class="mb-3">
          <label for="otp" class="form-label">One-Time Password</label>
          <input type="text" inputmode="numeric" pattern="\d{6}" maxlength="6" class="form-control" id="otp" name="otp" placeholder="Enter 6-digit OTP" required>
        </div>
        <button type="submit" class="btn btn-success w-100">Verify & Activate</button>
      </form>

      <div class="mt-3 text-center">
        <a class="btn btn-link" href="{{ route('login') }}">Back to Login</a>
      </div>
    </div>
  </div>
</body>
</html>
