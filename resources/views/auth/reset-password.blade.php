<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <title>Reset Password - HealthCare Diagnostic & Drug Testing</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  
  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');

    :root {
      --primary: #10b981;
      --primary-dark: #059669;
      --primary-light: #34d399;
      --dark: #0f172a;
      --gray: #64748b;
      --light: #f8fafc;
    }

    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
      font-family: 'Inter', sans-serif;
      background: linear-gradient(135deg, #f8fafc 0%, #e0f2fe 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      overflow-x: hidden;
      transition: background 0.3s ease;
    }

    body.dark-mode { background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); }

    body::before { content: ""; position: fixed; top: -50%; right: -20%; width: 100%; height: 100%; background: radial-gradient(circle, rgba(16, 185, 129, 0.08) 0%, transparent 70%); border-radius: 50%; z-index: -1; animation: float 20s infinite ease-in-out; }
    body::after  { content: ""; position: fixed; bottom: -50%; left: -20%; width: 100%; height: 100%; background: radial-gradient(circle, rgba(6, 182, 212, 0.06) 0%, transparent 70%); border-radius: 50%; z-index: -1; animation: float 25s infinite ease-in-out reverse; }
    @keyframes float { 0%, 100% { transform: translate(0, 0) scale(1); } 50% { transform: translate(50px, 50px) scale(1.1); } }
    @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }

    .container-wrapper { max-width: 500px; width: 100%; padding: 20px; animation: fadeInUp 0.6s ease-out; }
    .card-modern {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      border-radius: 30px;
      padding: 50px 40px;
      box-shadow: 0 20px 60px rgba(16, 185, 129, 0.15);
      border: 1px solid rgba(16, 185, 129, 0.1);
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }
    body.dark-mode .card-modern { background: rgba(30, 41, 59, 0.95); border-color: rgba(16, 185, 129, 0.2); }
    .card-modern::before { content: ""; position: absolute; top: -50%; right: -50%; width: 200px; height: 200px; background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); border-radius: 50%; opacity: 0.05; animation: pulse 3s infinite ease-in-out; }
    @keyframes pulse { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.1); } }

    .logo-container { text-align: center; margin-bottom: 30px; position: relative; z-index: 1; }
    .logo-icon { width: 80px; height: 80px; background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); border-radius: 20px; display: flex; align-items: center; justify-content: center; margin: 0 auto; box-shadow: 0 10px 30px rgba(16, 185, 129, 0.3); transition: transform 0.3s ease; }
    .logo-icon:hover { transform: translateY(-5px) rotate(5deg); }
    .logo-icon i { font-size: 40px; color: white; }

    .header-title { font-size: 2rem; font-weight: 800; color: var(--dark); margin: 20px 0 10px 0; letter-spacing: -1px; position: relative; z-index: 1; }
    body.dark-mode .header-title { color: #e2e8f0; }
    .header-subtitle { font-size: 1rem; color: var(--gray); line-height: 1.6; position: relative; z-index: 1; }
    body.dark-mode .header-subtitle { color: #94a3b8; }

    .form-container { margin-top: 35px; position: relative; z-index: 1; }
    .form-group { margin-bottom: 25px; }
    .form-label { display: block; font-size: 0.95rem; font-weight: 600; color: var(--dark); margin-bottom: 8px; }
    body.dark-mode .form-label { color: #e2e8f0; }
    .input-wrapper { position: relative; }
    .input-icon { position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: var(--primary); font-size: 18px; }
    .form-input { width: 100%; padding: 14px 16px 14px 48px; border: 2px solid rgba(16, 185, 129, 0.2); border-radius: 14px; font-size: 1rem; background: rgba(16, 185, 129, 0.05); transition: all 0.3s ease; color: var(--dark); }
    body.dark-mode .form-input { background: rgba(15, 23, 42, 0.5); border-color: rgba(16, 185, 129, 0.3); color: #e2e8f0; }
    .form-input:focus { outline: none; border-color: var(--primary); background: white; box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1); }
    body.dark-mode .form-input:focus { background: rgba(30, 41, 59, 0.8); }
    .form-input::placeholder { color: #94a3b8; }
    .error-message { margin-top: 8px; font-size: 0.875rem; color: #ef4444; display: flex; align-items: center; gap: 6px; }
    .btn-submit { width: 100%; padding: 16px 32px; background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); color: white; border: none; border-radius: 14px; font-size: 1rem; font-weight: 600; cursor: pointer; transition: all 0.3s ease; box-shadow: 0 8px 24px rgba(16, 185, 129, 0.3); display: flex; align-items: center; justify-content: center; gap: 10px; }
    .btn-submit:hover { transform: translateY(-3px); box-shadow: 0 12px 32px rgba(16, 185, 129, 0.4); }
    .btn-submit:active { transform: translateY(-1px); }
    .back-link { text-align: center; margin-top: 25px; position: relative; z-index: 1; }
    .back-link a { color: var(--primary); text-decoration: none; font-weight: 600; font-size: 0.95rem; transition: all 0.3s ease; display: inline-flex; align-items: center; gap: 8px; }
    .back-link a:hover { color: var(--primary-dark); transform: translateX(-3px); }
    .dark-toggle-btn { position: fixed; top: 30px; right: 30px; width: 50px; height: 50px; background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); border: none; border-radius: 50%; color: white; font-size: 20px; cursor: pointer; box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4); transition: all 0.3s ease; z-index: 1000; }
    .dark-toggle-btn:hover { transform: translateY(-3px) rotate(15deg); box-shadow: 0 10px 28px rgba(16, 185, 129, 0.5); }
    @media (max-width: 576px) { .card-modern { padding: 40px 30px; } .header-title { font-size: 1.75rem; } .logo-icon { width: 70px; height: 70px; } .logo-icon i { font-size: 35px; } }
  </style>
</head>

<body>
  <!-- Dark Mode Toggle -->
  <button class="dark-toggle-btn" id="darkModeToggle" title="Toggle theme">
    <i class="fas fa-moon"></i>
  </button>

  <div class="container-wrapper">
    <div class="card-modern">
      <div class="logo-container">
        <div class="logo-icon">
          <i class="fas fa-lock"></i>
        </div>
        <h1 class="header-title">Set a New Password</h1>
        <p class="header-subtitle">Enter your email and create a new password to access your account.</p>
      </div>

      <div class="form-container">
        <form action="{{ route('password.update') }}" method="POST">
          @csrf
          <input type="hidden" name="token" value="{{ $token }}">

          <div class="form-group">
            <label for="email" class="form-label">Email Address</label>
            <div class="input-wrapper">
              <i class="fas fa-envelope input-icon"></i>
              <input type="email" name="email" id="email" value="{{ request('email', old('email')) }}" class="form-input" placeholder="you@example.com" required autofocus />
            </div>
            @error('email')
              <div class="error-message"><i class="fas fa-exclamation-circle"></i><span>{{ $message }}</span></div>
            @enderror
          </div>

          <div class="form-group">
            <label for="password" class="form-label">New Password</label>
            <div class="input-wrapper">
              <i class="fas fa-key input-icon"></i>
              <input type="password" name="password" id="password" class="form-input" placeholder="Enter new password" required />
            </div>
            @error('password')
              <div class="error-message"><i class="fas fa-exclamation-circle"></i><span>{{ $message }}</span></div>
            @enderror
          </div>

          <div class="form-group">
            <label for="password_confirmation" class="form-label">Confirm Password</label>
            <div class="input-wrapper">
              <i class="fas fa-check input-icon"></i>
              <input type="password" name="password_confirmation" id="password_confirmation" class="form-input" placeholder="Re-enter new password" required />
            </div>
          </div>

          <div class="form-group">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="showResetPass">
              <label class="form-check-label" for="showResetPass">Show Password</label>
            </div>
          </div>

          <button type="submit" class="btn-submit">
            <i class="fas fa-rotate"></i>
            Reset Password
          </button>
        </form>

        <div class="back-link">
          <a href="{{ route('index', ['openLogin' => 1]) }}">
            <i class="fas fa-arrow-left"></i>
            Back to Login
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Dark mode toggle functionality
    const darkModeToggle = document.getElementById('darkModeToggle');
    const darkModeIcon = darkModeToggle.querySelector('i');
    const darkMode = localStorage.getItem('darkMode');
    if (darkMode === 'enabled') { document.body.classList.add('dark-mode'); darkModeIcon.classList.remove('fa-moon'); darkModeIcon.classList.add('fa-sun'); }
    darkModeToggle.addEventListener('click', function() {
      document.body.classList.toggle('dark-mode');
      if (document.body.classList.contains('dark-mode')) { darkModeIcon.classList.remove('fa-moon'); darkModeIcon.classList.add('fa-sun'); localStorage.setItem('darkMode', 'enabled'); }
      else { darkModeIcon.classList.remove('fa-sun'); darkModeIcon.classList.add('fa-moon'); localStorage.setItem('darkMode', 'disabled'); }
    });

    // Submit animation
    document.querySelector('form').addEventListener('submit', function() {
      const btn = this.querySelector('.btn-submit');
      btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Resetting...';
      btn.disabled = true;
    });

    const showResetPass = document.getElementById('showResetPass');
    if (showResetPass) {
      showResetPass.addEventListener('change', function() {
        const type = this.checked ? 'text' : 'password';
        const p1 = document.getElementById('password');
        const p2 = document.getElementById('password_confirmation');
        if (p1) p1.type = type;
        if (p2) p2.type = type;
      });
    }
  </script>
</body>

</html>
