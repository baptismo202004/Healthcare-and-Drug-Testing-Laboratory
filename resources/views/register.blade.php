<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Register - HealthCare Diagnostic</title>
  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
    :root {
      --primary: #10b981;
      --primary-dark: #059669;
      --primary-light: #34d399;
      --accent: #6ee7b7;
      --dark: #0f172a;
      --dark-lighter: #1e293b;
      --gray: #64748b;
      --light: #f8fafc;
      --white: #ffffff;
      --shadow: 0 10px 40px rgba(16, 185, 129, 0.1);
      --shadow-lg: 0 20px 60px rgba(16, 185, 129, 0.15);
    }

    /* Base */
    body {
      font-family: 'Inter', sans-serif;
      background: linear-gradient(135deg, #f8fafc 0%, #e0f2fe 100%);
      color: var(--dark);
      overflow-x: hidden;
      position: relative;
      transition: background 0.3s ease, color 0.3s ease;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    /* Animated background elements */
    body::before {
      content: "";
      position: fixed;
      top: -50%;
      right: -20%;
      width: 100%;
      height: 100%;
      background: radial-gradient(circle, rgba(16, 185, 129, 0.08) 0%, transparent 70%);
      border-radius: 50%;
      z-index: -1;
      animation: float 20s infinite ease-in-out;
    }

    body::after {
      content: "";
      position: fixed;
      bottom: -50%;
      left: -20%;
      width: 100%;
      height: 100%;
      background: radial-gradient(circle, rgba(6, 182, 212, 0.06) 0%, transparent 70%);
      border-radius: 50%;
      z-index: -1;
      animation: float 25s infinite ease-in-out reverse;
    }

    @keyframes float {
      0%, 100% { transform: translate(0, 0) scale(1); }
      50% { transform: translate(50px, 50px) scale(1.1); }
    }

    /* Header (match index) */
    header {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      padding: 20px 0;
      position: sticky;
      top: 0;
      z-index: 1000;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
      border-bottom: 1px solid rgba(16, 185, 129, 0.1);
    }
    .header-container {
      max-width: 1400px;
      margin: 0 auto;
      padding: 0 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .header-left {
      display: flex;
      align-items: center;
      gap: 20px;
    }
    .logo {
      width: 70px;
      height: 70px;
      background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
      border-radius: 18px;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 8px 24px rgba(16, 185, 129, 0.3);
      transition: transform 0.3s ease;
    }
    .logo:hover { transform: translateY(-3px) rotate(5deg); }
    .logo i { font-size: 32px; color: white; }
    .header-text h2 {
      font-size: 1.4rem;
      font-weight: 700;
      color: var(--dark);
      margin: 0;
      letter-spacing: -0.5px;
    }
    .header-text p {
      font-size: 0.9rem;
      color: var(--gray);
      margin: 4px 0 0 0;
      font-weight: 400;
    }
    nav.navbar { background: transparent; padding: 0; }
    .navbar-nav { gap: 8px; }
    .navbar-nav .nav-link {
      color: var(--dark) !important;
      padding: 10px 20px;
      border-radius: 12px;
      font-weight: 500;
      font-size: 0.95rem;
      transition: all 0.3s ease;
      position: relative;
    }
    .navbar-nav .nav-link:hover {
      background: rgba(16, 185, 129, 0.1);
      color: var(--primary) !important;
      transform: translateY(-2px);
    }
    .navbar-nav .nav-link.active {
      background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
      color: white !important;
      box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
    }
    .nav-link.btn-primary-custom {
      background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
      color: white !important;
      font-weight: 600;
      box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
    }
    .nav-link.btn-primary-custom:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(16, 185, 129, 0.4);
    }

    /* Main container to align with index spacing */
    main {
      max-width: 1400px;
      margin: 0 auto;
      padding: 0 40px;
      width: 100%;
    }

    /* Register card (match index card look) */
    .login-form {
      max-width: 900px;
      margin: 80px auto;
      background: white;
      padding: 40px;
      border-radius: 24px;
      color: var(--dark);
      border: 1px solid rgba(16, 185, 129, 0.1);
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .login-form:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 40px rgba(16, 185, 129, 0.15);
      border-color: var(--primary);
    }
    .text {
      text-align: center;
      font-size: 28px;
      margin-bottom: 30px;
      font-weight: 800;
      letter-spacing: -0.5px;
      color: var(--dark);
    }
    .form-grid {
      display: flex;
      gap: 40px;
      flex-wrap: wrap;
    }
    .form-column {
      flex: 1;
      min-width: 300px;
      display: flex;
      flex-direction: column;
      gap: 15px;
    }
    .field { position: relative; }
    .field i.fas {
      position: absolute;
      top: 50%;
      left: 16px;
      transform: translateY(-50%);
      color: var(--primary);
      font-size: 16px;
      z-index: 1;
    }
    .field input,
    .field select {
      width: 100%;
      padding: 14px 16px 14px 45px;
      background-color: rgba(16, 185, 129, 0.05);
      border: 2px solid rgba(16, 185, 129, 0.2);
      border-radius: 12px;
      font-size: 0.95rem;
      color: var(--dark);
      transition: all 0.3s ease;
    }
    .field input:focus,
    .field select:focus {
      outline: none;
      border-color: var(--primary);
      background-color: white;
      box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
    }
    .role-selection-container { position: relative; }
    .role-selection-container i.fas {
      position: absolute;
      top: 50%;
      left: 16px;
      transform: translateY(-50%);
      color: var(--primary);
    }
    .show-password {
      color: var(--dark);
      font-size: 14px;
      margin-top: -10px;
    }
    .text-danger { font-size: 13px; }
    button[type="submit"] {
      width: 100%;
      padding: 14px 28px;
      background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
      border: none;
      border-radius: 12px;
      font-weight: 600;
      margin-top: 20px;
      color: #fff;
      font-size: 1rem;
      box-shadow: 0 4px 16px rgba(16, 185, 129, 0.3);
      transition: all 0.3s ease;
    }
    button[type="submit"]:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 24px rgba(16, 185, 129, 0.4);
    }
    .link {
      margin-top: 15px;
      text-align: center;
      color: var(--gray);
    }
    .link a {
      color: var(--primary);
      text-decoration: none;
      font-weight: 600;
    }
    /* Responsive tweaks */
    @media (max-width: 768px) {
      main { padding: 0 20px; }
      .login-form { margin: 40px auto; padding: 24px; }
      .form-grid { gap: 20px; }
    }
  </style>
</head>
<body>
<!-- Header -->
<header>
  <div class="header-container">
    <div class="header-left">
      <div class="logo">
        <i class="fa-solid fa-flask"></i>
      </div>
      <div class="header-text">
        <h2>HealthCare Diagnostic Lab</h2>
        <p>Your Health, Our Priority</p>
      </div>
    </div>
    <nav class="navbar navbar-expand-lg">
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Home</a></li>
          <li class="nav-item"><a class="nav-link {{ request()->is('about') ? 'active' : '' }}" href="{{ url('/about') }}">About</a></li>
          <li class="nav-item"><a class="nav-link {{ request()->is('service') ? 'active' : '' }}" href="{{ url('/service') }}">Services</a></li>
          <li class="nav-item"><a class="nav-link {{ request()->is('contact') ? 'active' : '' }}" href="{{ url('/contact') }}">Contact</a></li>
          <li class="nav-item"><a class="nav-link {{ request()->is('patient/online_results') ? 'active' : '' }}" href="{{ url('/patient/online_results') }}">Online Results</a></li>
          <li class="nav-item"><a class="nav-link btn-primary-custom {{ request()->is('login') ? 'active' : '' }}" href="{{ url('/login') }}">Sign In</a></li>
        </ul>
      </div>
    </nav>
  </div>
</header>

  <!-- Form Container -->
  <main>
  <div class="login-form">
    <div style="text-align: center; margin-bottom: 20px;">
      <img src="{{ asset('image/logo.png') }}" alt="HealthCare Logo" style="max-height: 100px; width: auto; border-radius: 50%;">
    </div>
    <div class="text">REGISTER</div>
    <form method="POST" action="{{ route('register.submit') }}" autocomplete="off" id="registerForm">
      @csrf

      <!-- Dummy fields to defeat Chrome autofill -->
      <input type="text" name="fakeuser" style="display:none">
      <input type="password" name="fakepass" style="display:none">

      <div class="form-grid">
        <!-- Column 1 -->
        <div class="form-column">
          <div class="field"><i class="fas fa-user"></i><input type="text" name="name" placeholder="Full Name" required></div>
          <div class="field"><i class="fas fa-phone"></i><input type="tel" name="phone" placeholder="Phone Number" required></div>
          <div class="field"><i class="fas fa-calendar"></i><input type="date" name="birthdate" id="birthdate" required></div>
          <div class="field"><i class="fas fa-hourglass-half"></i><input type="number" id="age" name="age" placeholder="Age" readonly></div>
          <div class="field">
            <i class="fas fa-venus-mars"></i>
            <select name="gender" required>
              <option value="">Select Gender</option>
              <option value="Male">Male</option>
              <option value="Female">Female</option>
              <option value="Prefer not to say">Prefer not to say</option>
            </select>
          </div>
          <div class="field"><i class="fas fa-map-marker-alt"></i><input type="text" name="street" placeholder="Street" required></div>
          <div class="field"><i class="fas fa-map"></i><input type="text" name="region" placeholder="Region" required></div>
        </div>

        <!-- Column 2 -->
        <div class="form-column">
          <div class="field"><i class="fas fa-envelope"></i><input type="email" name="email" placeholder="Email" required autocomplete="off"></div>
          <div class="field"><i class="fas fa-city"></i><input type="text" name="city" placeholder="City" required></div>
          <div class="field"><i class="fas fa-mail-bulk"></i><input type="text" name="zip_code" placeholder="Postal Code" required></div>
          <div class="field">
            <i class="fas fa-lock"></i>
            <input type="password" id="password" name="password" placeholder="Password" required minlength="8" autocomplete="new-password">
            <small id="passwordHelp" class="text-danger" style="display: none;">Password must be at least 8 characters</small>
          </div>
          <div class="field">
            <i class="fas fa-lock"></i>
            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirm Password" required minlength="8" autocomplete="new-password">
          </div>
          <div class="show-password">
            <input type="checkbox" id="showPass" onclick="togglePassword()"> Show Password
          </div>
          <div class="field role-selection-container">
            <i class="fas fa-user-tag"></i>
            <select name="role" required>
            
              <option value="patient">Patient</option>
            </select>
          </div>
        </div>
      </div>

      <button type="submit">REGISTER</button>
      <div class="link">Already have an account? <a href="{{ url('/login') }}">Sign In</a></div>
    </form>
  </div>
  </main>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    function togglePassword() {
      const pass = document.getElementById("password");
      const passConf = document.getElementById("password_confirmation");
      const type = pass.type === "password" ? "text" : "password";
      pass.type = type;
      passConf.type = type;
    }

    document.getElementById("birthdate").addEventListener("change", function () {
      const birthdate = new Date(this.value);
      const today = new Date();
      let age = today.getFullYear() - birthdate.getFullYear();
      const m = today.getMonth() - birthdate.getMonth();
      if (m < 0 || (m === 0 && today.getDate() < birthdate.getDate())) {
        age--;
      }
      document.getElementById("age").value = age;
    });

    document.getElementById("registerForm").addEventListener("submit", function (e) {
      const password = document.getElementById("password").value;
      if (password.length < 8) {
        e.preventDefault();
        document.getElementById("passwordHelp").style.display = "block";
      }
    });
  </script>

</body>
</html>
