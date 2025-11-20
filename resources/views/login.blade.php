<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <title>Login - HealthCare Diagnostic & Drug Testing</title>

  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <style>
    :root {
      --primary: #6ECB34;
      --primary-dark: #559C28;
      --secondary: #f9fafb;
      --dark-bg: #1F2937;
      --dark-card: #374151;
      --text-light: #fff;
      --text-dark: #1F2937;
    }

    body {
      margin: 0;
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
      background: var(--secondary);
      color: var(--text-dark);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    body::before {
      content: "";
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: url("{{ asset('image/4.png') }}") no-repeat center center fixed;
      background-size: cover;
      filter: blur(5px) brightness(1.15);
      z-index: -2;
    }

    body::after {
      content: "";
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(255, 255, 255, 0.5);
      z-index: -1;
    }

    /* Header */
    header {
      background: var(--dark-bg);
      color: var(--text-light);
      padding: 15px 25px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: sticky;
      top: 0;
      z-index: 1000;
    }

    header h2 {
      font-size: 1.6rem;
      color: var(--primary);
      margin: 0;
      line-height: 1.2;
    }

    header p {
      margin: 4px 0 0 0;
      font-size: 1rem;
      color: #fff;
    }

    .logo img {
      height: 100px;
      width: 100px;
      border-radius: 50%;
      object-fit: cover;
      background: #023d2dff;
    }

    /* Navbar */
    nav.navbar {
      background: var(--primary-dark);
      position: sticky;
      top: 120px;
      z-index: 1034;
    }

    .navbar-nav .nav-link {
      color: #fff !important;
      padding: 10px 18px;
      border-radius: 8px;
      transition: background 0.3s, transform 0.2s;
    }

    .navbar-nav .nav-link:hover {
      background: var(--primary);
      transform: translateY(-2px);
    }

   /* Login Form Card - Wider */
.login-form {
  width: 45%;           /* make it wider relative to screen */
  max-width: 900px;     /* optional upper limit */
  margin: 80px auto;    /* center horizontally */
  background-color: rgba(0, 0, 0, 0.85);
  padding: 50px 40px;
  border-radius: 12px;
  color: white;
  border: 3px solid hsla(120, 100%, 50%, 0.65);
  position: relative;
  z-index: 4;
  transition: all 0.3s ease;
}

.login-form:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 20px rgba(0, 228, 80, 0.4);
}

    .text {
      text-align: center;
      font-size: 28px;
      margin-bottom: 30px;
      font-weight: bold;
    }

    .field {
      position: relative;
      margin-bottom: 20px;
    }

    .field i.fas {
      position: absolute;
      top: 50%;
      left: 10px;
      transform: translateY(-50%);
      color: #00e450;
      font-size: 16px;
    }

    .field input {
      width: 100%;
      padding: 10px 10px 10px 35px;
      background-color: #1e1e1e;
      color: white;
      border: none;
      border-radius: 4px;
    }

    .show-password {
      color: white;
      font-size: 14px;
      margin-top: -10px;
      margin-bottom: 10px;
    }

    button[type="submit"] {
      width: 100%;
      padding: 12px;
      background-color: #00e450;
      border: none;
      border-radius: 6px;
      font-weight: bold;
      color: #000;
      cursor: pointer;
    }

    button[type="submit"]:hover {
      background-color: #00c43a;
    }

    .link {
      margin-top: 15px;
      text-align: center;
      color: white;
    }
    .link a {
      color: #00e450;
      text-decoration: none;
      font-weight: 600;
    }
    /* SweetAlert2 modern theme (aligned with book_test) */
    .hc-swal {
      border-radius: 18px !important;
      padding: 1.25rem 1.5rem !important;
      box-shadow: 0 18px 45px rgba(0,0,0,0.25) !important;
      background: #ffffff !important;
      color: var(--text-dark) !important;
      backdrop-filter: blur(6px);
    }
    .hc-swal-title { font-weight: 800 !important; letter-spacing: 0.3px; }
    .hc-swal-confirm {
      background: #ff8fb3 !important;
      color: #1f1b1c !important;
      border: none !important;
      border-radius: 999px !important;
      padding: 0.6rem 1.2rem !important;
      box-shadow: 0 8px 18px rgba(255,143,179,0.35) !important;
    }
    .hc-swal-confirm:hover { filter: brightness(0.95); }
  
  </style>
</head>

<body>
  <header>
    <div>
      <h2><i class="fa-solid fa-flask"></i> HEALTH CARE DIAGNOSTIC AND DRUGTESTING LABORATORY</h2>
      <p>"Your Health, Our Priority."</p>
    </div>
    <div class="logo">
      <img src="{{ asset('image/logo.png') }}" alt="HCDL Logo">
    </div>
  </header>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg">
    <div class="container-fluid justify-content-center">
      <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link" href="{{ url('index') }}">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ url('about') }}">About</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ url('contact') }}">Contact</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ url('service') }}">Service</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ url('/patient/online_results') }}">Online Results</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ url('register') }}">Sign Up</a></li>
          <li class="nav-item"><a class="nav-link active" href="{{ url('login') }}">Sign In</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Your original login form -->
  <div class="login-form">
    <div style="text-align: center; margin-bottom: 20px;">
      <img src="{{ asset('image/logo.png') }}" alt="HealthCare Logo" style="max-height: 100px; width: auto; border-radius: 50%;">
    </div>

    <div class="text">Login Form</div>

    {{-- Global alerts for status and errors (fallback, SweetAlert will also show) --}}
    @if (session('status'))
      <div class="alert alert-success d-none">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
      <div class="alert alert-danger d-none">
        {{ $errors->first() }}
      </div>
    @endif
      <form action="{{ route('login.post') }}" method="POST" autocomplete="off">
      @csrf
      <input type="hidden" name="hidden" style="display:none" />

      <label for="email" style="font-weight: 700;">Email:</label>
      <div class="field">
        <i class="fas fa-envelope"></i>
        <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="off" required />
      </div>
      @error('email')
        <div class="text-danger" style="margin-top:-10px; margin-bottom:10px; font-weight:600;">{{ $message }}</div>
      @enderror

      <label for="password" style="font-weight: 700;">Password:</label>
      <div class="field">
        <i class="fas fa-lock"></i>
        <input id="password" type="password" name="password" autocomplete="new-password" required />
        <button type="button" class="btn btn-link p-0" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%);" onclick="togglePassword()">
          <i class="fas fa-eye-slash"></i>
        </button>
      </div>
      @error('password')
        <div class="text-danger" style="margin-top:-10px; margin-bottom:10px; font-weight:600;">{{ $message }}</div>
      @enderror

      <div style="margin-bottom: 10px;">
        <a href="{{ url('forgot-password') }}" style="color: red; font-style: italic; font-weight: 600; text-decoration: underline;">Forgot your password?</a>
      </div>

      <button type="submit">Login</button>

      <div class="link">
        Don't have an account? <a href="{{ url('register') }}">Sign Up</a>
      </div>
    </form>
  </div>

  <script>
    // Helper to show SweetAlert with our theme
    function hcAlert({icon = 'info', title = '', text = ''}) {
      Swal.fire({
        icon,
        title: title || (icon === 'error' ? 'Login Failed' : 'Notice'),
        text: text || '',
        backdrop: 'rgba(15, 16, 18, 0.45)',
        customClass: { popup: 'hc-swal', title: 'hc-swal-title', confirmButton: 'hc-swal-confirm' },
        buttonsStyling: false,
        confirmButtonText: 'OK'
      });
    }

    document.addEventListener('DOMContentLoaded', () => {
      @if ($errors->any())
        hcAlert({ icon: 'error', title: 'Login Failed', text: @json($errors->first()) });
      @endif
      @if (session('status'))
        hcAlert({ icon: 'success', title: 'Success', text: @json(session('status')) });
      @endif
      @if (session('error'))
        hcAlert({ icon: 'error', title: 'Login Failed', text: @json(session('error')) });
      @endif
    });

    function togglePassword() {
      const password = document.getElementById("password");
      const icon = event.currentTarget.querySelector('i');
      if (password.type === "password") {
        password.type = "text";
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
      } else {
        password.type = "password";
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
      }
    }
  </script>
</body>

</html>
