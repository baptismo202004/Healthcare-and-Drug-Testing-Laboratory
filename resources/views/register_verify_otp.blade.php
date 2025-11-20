<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Verify Email - HealthCare Diagnostic</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
    :root { --primary:#10b981; --primary-dark:#059669; --dark:#0f172a; --gray:#64748b; --light:#f8fafc; }
    * { margin:0; padding:0; box-sizing:border-box; }
    body { font-family:'Inter',sans-serif; background:linear-gradient(135deg,#f8fafc 0%,#e0f2fe 100%); color:var(--dark); }
    header { background:rgba(255,255,255,0.95); backdrop-filter:blur(20px); padding:20px 0; position:sticky; top:0; z-index:1000; border-bottom:1px solid rgba(16,185,129,0.1); box-shadow:0 4px 20px rgba(0,0,0,0.05); }
    .header-container { max-width:1400px; margin:0 auto; padding:0 40px; display:flex; justify-content:space-between; align-items:center; }
    .header-left { display:flex; align-items:center; gap:20px; }
    .logo { width:56px; height:56px; background:linear-gradient(135deg,var(--primary) 0%, var(--primary-dark) 100%); border-radius:14px; display:flex; align-items:center; justify-content:center; box-shadow:0 8px 24px rgba(16,185,129,0.3); }
    .logo i { color:#fff; font-size:26px; }
    .header-text h2 { font-size:1.25rem; font-weight:700; margin:0; letter-spacing:-0.3px; color:var(--dark); }
    .header-text p { font-size:0.9rem; color:var(--gray); margin:4px 0 0 0; }
    main { max-width:1400px; margin:0 auto; padding:0 24px; }
    .verify-section { min-height:calc(100vh - 120px); display:flex; align-items:center; justify-content:center; padding:60px 0; }
    .card-modern { background:#fff; border-radius:24px; padding:40px; border:1px solid rgba(16,185,129,0.1); box-shadow:0 4px 20px rgba(0,0,0,0.06); transition:all .3s ease; }
    .card-modern:hover { transform:translateY(-6px); box-shadow:0 20px 50px rgba(16,185,129,0.15); border-color:var(--primary); }
    .card-icon { width:70px; height:70px; background:linear-gradient(135deg,var(--primary) 0%, var(--primary-dark) 100%); border-radius:18px; display:flex; align-items:center; justify-content:center; color:#fff; font-size:32px; margin:0 auto 16px; box-shadow:0 8px 24px rgba(16,185,129,0.3); }
    .verify-title { font-weight:800; color:var(--dark); }
    .verify-sub { color:var(--gray); }
    .form-control { border-radius:12px; border:2px solid rgba(16,185,129,0.2); padding:12px 16px; font-size:1rem; background:rgba(16,185,129,0.05); transition:all .3s ease; }
    .form-control:focus { border-color:var(--primary); box-shadow:0 0 0 4px rgba(16,185,129,0.1); background:#fff; outline:none; }
    .login-form .field { position:relative; margin-bottom:20px; }
    .login-form .field i.fas { position:absolute; top:50%; left:16px; transform:translateY(-50%); color:var(--primary); font-size:16px; }
    .login-form .field input { padding-left:45px; }
    .otp-input { letter-spacing:8px; text-align:center; font-weight:700; font-size:24px; }
    .btn-custom { padding:14px 28px; border-radius:12px; font-weight:700; border:none; display:inline-flex; align-items:center; justify-content:center; gap:10px; transition:all .3s ease; text-decoration:none; }
    .btn-custom-primary { background:linear-gradient(135deg,var(--primary) 0%, var(--primary-dark) 100%); color:#fff; box-shadow:0 4px 16px rgba(16,185,129,0.3); }
    .btn-custom-primary:hover { transform:translateY(-3px); box-shadow:0 8px 24px rgba(16,185,129,0.4); color:#fff; }
    .btn-custom-secondary { background:#fff; color:var(--dark); box-shadow:0 4px 16px rgba(0,0,0,0.08); border:2px solid var(--light); }
    .btn-custom-secondary:hover { transform:translateY(-3px); box-shadow:0 8px 24px rgba(0,0,0,0.12); border-color:var(--primary); color:var(--primary); }
    .form-text { color:var(--gray); }
    @media (max-width:768px){ .header-container{padding:0 20px;} .card-modern{padding:28px;} .otp-input{font-size:22px; letter-spacing:6px;} }
  </style>
</head>
<body>
  <header>
    <div class="header-container">
      <div class="header-left">
        <div class="logo"><i class="fa-solid fa-flask"></i></div>
        <div class="header-text">
          <h2>HealthCare Diagnostic Lab</h2>
          <p>Your Health, Our Priority</p>
        </div>
      </div>
    </div>
  </header>
  <main>
    <section class="verify-section">
      <div class="col-12" style="max-width:520px;width:100%;">
        <div class="card-modern">
          <div class="text-center">
            <div class="card-icon"><i class="fas fa-envelope-open-text"></i></div>
            <h3 class="verify-title mb-2">Verify your email</h3>
            <p class="verify-sub mb-4">We sent a 6-digit verification code to <strong>{{ $email }}</strong>. Enter the code below to complete your registration. The code is valid for 10 minutes.</p>
          </div>
          @if(session('status'))
            <div class="alert alert-success py-2">{{ session('status') }}</div>
          @endif
          @if(session('error'))
            <div class="alert alert-danger py-2">{{ session('error') }}</div>
          @endif
          @if ($errors->any())
            <div class="alert alert-danger py-2">{{ $errors->first() }}</div>
          @endif
          <form method="POST" action="{{ route('register.verify.submit') }}" class="login-form mb-3">
            @csrf
            <div class="field">
              <i class="fas fa-key"></i>
              <input type="text" name="otp" id="otp" class="form-control otp-input text-center" placeholder="Enter 6-digit code" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" required>
            </div>
            <div class="form-text mb-3">Didn't receive a code? You can resend below.</div>
            <button type="submit" class="btn-custom btn-custom-primary w-100">Verify</button>
          </form>
          <form method="POST" action="{{ route('register.resend_otp') }}">
            @csrf
            <button type="submit" class="btn-custom btn-custom-secondary w-100">Resend Code</button>
          </form>
          <div class="mt-3 text-center">
            <a href="{{ route('register.form') }}" class="small">Change email</a>
          </div>
        </div>
      </div>
    </section>
  </main>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      Swal.fire({
        icon: 'info',
        title: 'Verification Code Sent',
        text: 'We sent a 6-digit verification code to your email.',
        confirmButtonColor: '#10b981'
      });
    });
  </script>
 </body>
 </html>
