{{-- resources/views/dashboard.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - HealthCare Diagnostic</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
    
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
      --text-light: #e2e8f0;
      --text-dark: var(--dark);
      --card-bg: rgba(255, 255, 255, 0.8);
    }
    
    * { 
      box-sizing: border-box; 
      margin: 0;
      padding: 0;
    }
    
    body {
      font-family: 'Inter', sans-serif;
      background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 50%, #bbf7d0 100%);
      color: var(--dark);
      min-height: 100vh;
      overflow-x: hidden;
      position: relative;
    }
    
    /* Animated background circles */
    body::before,
    body::after {
      content: '';
      position: fixed;
      border-radius: 50%;
      filter: blur(100px);
      opacity: 0.3;
      z-index: 0;
      animation: float 20s infinite ease-in-out;
    }
    
    body::before {
      width: 500px;
      height: 500px;
      background: linear-gradient(135deg, #10b981, #34d399);
      top: -250px;
      right: -250px;
    }
    
    body::after {
      width: 400px;
      height: 400px;
      background: linear-gradient(135deg, #6ee7b7, #a7f3d0);
      bottom: -200px;
      left: -200px;
      animation-delay: -10s;
    }
    
    @keyframes float {
      0%, 100% { transform: translate(0, 0) rotate(0deg); }
      33% { transform: translate(30px, -30px) rotate(120deg); }
      66% { transform: translate(-20px, 20px) rotate(240deg); }
    }
    
    body.dark-mode { 
      background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); 
      color: #e2e8f0; 
    }
    
    body.dark-mode::before {
      background: linear-gradient(135deg, #059669, #047857);
      opacity: 0.2;
    }
    
    body.dark-mode::after {
      background: linear-gradient(135deg, #047857, #065f46);
      opacity: 0.15;
    }
    
    /* Sidebar - Modern Glass Effect */
    aside {
      position: fixed;
      top: 0;
      left: 0;
      height: 100vh;
      width: 260px;
      background: rgba(255, 255, 255, 0.7);
      backdrop-filter: blur(20px);
      border-right: 1px solid rgba(16, 185, 129, 0.1);
      color: var(--dark);
      padding: 30px 20px;
      display: flex;
      flex-direction: column;
      overflow-y: auto;
      z-index: 1000;
      box-shadow: 4px 0 30px rgba(0, 0, 0, 0.05);
    }
    
    body.dark-mode aside {
      background: rgba(15, 23, 42, 0.8);
      border-right: 1px solid rgba(16, 185, 129, 0.2);
      color: var(--text-light);
    }
    
    aside h2 {
      margin: 0 0 40px;
      text-align: center;
      color: var(--primary);
      font-size: 1.6rem;
      font-weight: 900;
      letter-spacing: -0.5px;
      padding-bottom: 25px;
      border-bottom: 2px solid rgba(16, 185, 129, 0.2);
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 12px;
    }
    
    aside h2 i {
      font-size: 1.8rem;
    }
    
    .nav-link {
      display: flex;
      align-items: center;
      gap: 14px;
      color: var(--gray);
      padding: 16px 18px;
      margin-bottom: 8px;
      border-radius: 14px;
      text-decoration: none;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      font-weight: 500;
      font-size: 0.95rem;
      position: relative;
      overflow: hidden;
    }
    
    .nav-link::before {
      content: '';
      position: absolute;
      left: 0;
      top: 0;
      height: 100%;
      width: 4px;
      background: var(--primary);
      transform: scaleY(0);
      transition: transform 0.3s ease;
      border-radius: 0 4px 4px 0;
    }
    
    .nav-link:hover {
      background: rgba(16, 185, 129, 0.1);
      color: var(--primary);
      transform: translateX(4px);
    }
    
    .nav-link:hover::before {
      transform: scaleY(1);
    }
    
    .nav-link.active {
      background: linear-gradient(135deg, rgba(16, 185, 129, 0.15), rgba(52, 211, 153, 0.1));
      color: var(--primary);
      font-weight: 600;
      box-shadow: 0 4px 12px rgba(16, 185, 129, 0.15);
    }
    
    .nav-link.active::before {
      transform: scaleY(1);
    }
    
    .nav-link i {
      font-size: 1.2rem;
      width: 24px;
      text-align: center;
    }
    
    body.dark-mode .nav-link {
      color: #94a3b8;
    }
    
    body.dark-mode .nav-link:hover,
    body.dark-mode .nav-link.active {
      color: var(--primary-light);
    }
    
    /* Header - Glass Morphism */
    header {
      position: fixed;
      top: 0;
      left: 260px;
      right: 0;
      background: rgba(255, 255, 255, 0.8);
      backdrop-filter: blur(20px);
      border-bottom: 1px solid rgba(16, 185, 129, 0.1);
      padding: 20px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      z-index: 900;
      box-shadow: 0 4px 30px rgba(0, 0, 0, 0.05);
    }
    
    body.dark-mode header { 
      background: rgba(15, 23, 42, 0.8); 
      border-color: rgba(16, 185, 129, 0.2); 
    }
    
    header h3 {
      font-size: 1.5rem;
      font-weight: 700;
      color: var(--dark);
      margin: 0;
    }
    
    body.dark-mode header h3 {
      color: var(--text-light);
    }
    
    .user-menu { 
      position: relative; 
      cursor: pointer; 
    }
    
    .user-menu button {
      background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
      border: none;
      color: white;
      font: inherit;
      display: flex;
      align-items: center;
      gap: 10px;
      cursor: pointer;
      padding: 12px 20px;
      border-radius: 12px;
      font-weight: 600;
      font-size: 0.9rem;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
    }
    
    .user-menu button:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
    }
    
    .dropdown {
      position: absolute;
      right: 0;
      top: 120%;
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      border: 1px solid rgba(16, 185, 129, 0.1);
      border-radius: 12px;
      box-shadow: 0 10px 40px rgba(0,0,0,0.15);
      display: none;
      min-width: 180px;
      z-index: 20;
      overflow: hidden;
    }
    
    body.dark-mode .dropdown { 
      background: rgba(30, 41, 59, 0.95); 
      border-color: rgba(16, 185, 129, 0.2); 
    }
    
    .dropdown a {
      display: block;
      padding: 14px 20px;
      color: var(--text-dark);
      text-decoration: none;
      transition: all 0.2s;
      font-weight: 500;
    }
    
    body.dark-mode .dropdown a { 
      color: var(--text-light); 
    }
    
    .dropdown a:hover { 
      background: var(--primary); 
      color: #fff; 
    }
    
    .dropdown.show { 
      display: block; 
      animation: slideDown 0.3s ease;
    }
    
    @keyframes slideDown {
      from {
        opacity: 0;
        transform: translateY(-10px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    
    /* Main Content */
    main {
      margin-left: 260px;
      padding: 100px 40px 40px;
      position: relative;
      z-index: 1;
    }
    
    /* Welcome Card with Gradient */
    .welcome-card {
      background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
      border-radius: 24px;
      padding: 40px;
      margin-bottom: 30px;
      color: white;
      box-shadow: 0 20px 60px rgba(16, 185, 129, 0.3);
      position: relative;
      overflow: hidden;
    }
    
    .welcome-card::before {
      content: '';
      position: absolute;
      top: -50%;
      right: -10%;
      width: 300px;
      height: 300px;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 50%;
      filter: blur(60px);
    }
    
    .welcome-card h2 {
      font-size: 2rem;
      font-weight: 800;
      margin-bottom: 8px;
      position: relative;
      z-index: 1;
    }
    
    .welcome-card p {
      font-size: 1.1rem;
      opacity: 0.9;
      position: relative;
      z-index: 1;
      margin: 0;
    }
    
    /* Stats Cards - Modern Design */
    .stats-grid {
      display: inline-grid;
      grid-template-columns: repeat(auto-fill, minmax(200px, 280px));
      gap: 16px;
      margin-bottom: 30px;
      justify-content: start;
      vertical-align: top;
      margin-right: 16px;
    }
    
    .stat-card {
      background: rgba(255, 255, 255, 0.8);
      backdrop-filter: blur(20px);
      border-radius: 20px;
      padding: 28px;
      border: 1px solid rgba(16, 185, 129, 0.1);
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.05);
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      position: relative;
      overflow: hidden;
    }
    
    body.dark-mode .stat-card {
      background: rgba(30, 41, 59, 0.8);
      border-color: rgba(16, 185, 129, 0.2);
    }
    
    .stat-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 4px;
      background: linear-gradient(90deg, var(--primary), var(--primary-light));
      transform: scaleX(0);
      transform-origin: left;
      transition: transform 0.4s ease;
    }
    
    .stat-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 20px 60px rgba(16, 185, 129, 0.2);
    }
    
    .stat-card:hover::before {
      transform: scaleX(1);
    }
    
    .stat-icon {
      width: 60px;
      height: 60px;
      border-radius: 16px;
      background: linear-gradient(135deg, var(--primary-light), var(--primary));
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 20px;
      font-size: 1.8rem;
      color: white;
      box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
    }
    
    .stat-card h3 {
      font-size: 0.95rem;
      font-weight: 600;
      color: var(--gray);
      margin-bottom: 12px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }
    
    body.dark-mode .stat-card h3 {
      color: #94a3b8;
    }
    
    .stat-value {
      font-size: 2.2rem;
      font-weight: 800;
      color: var(--dark);
      margin-bottom: 8px;
    }
    
    body.dark-mode .stat-value {
      color: var(--text-light);
    }
    
    .stat-label {
      font-size: 0.9rem;
      color: var(--gray);
      font-weight: 500;
    }
    
    body.dark-mode .stat-label {
      color: #94a3b8;
    }
    
    /* Dashboard Cards - Adjusted Size */
    .dashboard-grid {
      display: inline-grid;
      grid-template-columns: repeat(auto-fill, minmax(200px, 280px));
      gap: 16px;
      margin-top: 50px;
      justify-content: start;
      vertical-align: top;
    }
    
    .dashboard-card {
      background: rgba(255, 255, 255, 0.8);
      backdrop-filter: blur(20px);
      border-radius: 16px;
      padding: 16px;
      cursor: pointer;
      border: 1px solid rgba(16, 185, 129, 0.1);
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.05);
      transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
      display: flex;
      flex-direction: column;
      align-items: flex-start;
      position: relative;
      overflow: hidden;
      min-height: 120px;
    }
    
    body.dark-mode .dashboard-card {
      background: rgba(30, 41, 59, 0.8);
      border-color: rgba(16, 185, 129, 0.2);
    }
    
    .dashboard-card::after {
      content: '';
      position: absolute;
      bottom: 0;
      right: 0;
      width: 120px;
      height: 120px;
      background: radial-gradient(circle, rgba(16, 185, 129, 0.1), transparent);
      transform: translate(50%, 50%);
      transition: all 0.4s ease;
    }
    
    .dashboard-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 16px 40px rgba(16, 185, 129, 0.2);
      border-color: var(--primary);
    }
    
    .dashboard-card:hover::after {
      transform: translate(30%, 30%) scale(1.5);
    }
    
    .card-icon {
      font-size: 1.6rem;
      margin-bottom: 12px;
      color: var(--primary);
      position: relative;
      z-index: 1;
    }
    
    .dashboard-card h6 {
      font-size: 1rem;
      font-weight: 700;
      margin-bottom: 8px;
      color: var(--dark);
      position: relative;
      z-index: 1;
    }
    
    body.dark-mode .dashboard-card h6 {
      color: var(--text-light);
    }
    
    .card-badge {
      background: linear-gradient(135deg, var(--primary-light), var(--primary));
      color: white;
      padding: 4px 12px;
      border-radius: 16px;
      font-size: 0.8rem;
      font-weight: 700;
      margin: 8px 0;
      display: inline-block;
      box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
      position: relative;
      z-index: 1;
    }
    
    .dashboard-card small {
      font-size: 0.85rem;
      color: var(--gray);
      line-height: 1.4;
      position: relative;
      z-index: 1;
    }
    
    body.dark-mode .dashboard-card small {
      color: #94a3b8;
    }
    
    .queue-info {
      margin-top: 12px;
      position: relative;
      z-index: 1;
    }
    
    .queue-number {
      font-size: 2rem;
      font-weight: 900;
      color: var(--primary);
      margin-bottom: 6px;
      text-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
    }
    
    .no-queue small {
      display: block;
      margin-top: 6px;
      line-height: 1.5;
      font-size: 0.85rem;
    }
    
    /* Profile Form Styling */
    .profile-form-card {
      background: rgba(255, 255, 255, 0.8);
      backdrop-filter: blur(20px);
      border-radius: 24px;
      padding: 40px;
      border: 1px solid rgba(16, 185, 129, 0.1);
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
    }
    
    body.dark-mode .profile-form-card {
      background: rgba(30, 41, 59, 0.8);
      border-color: rgba(16, 185, 129, 0.2);
    }
    
    .alert {
      border-radius: 16px;
      border: none;
      padding: 20px 24px;
      margin-bottom: 30px;
      backdrop-filter: blur(10px);
    }
    
    .alert-warning {
      background: rgba(255, 193, 7, 0.15);
      color: #856404;
      border-left: 4px solid #ffc107;
    }
    
    body.dark-mode .alert-warning {
      background: rgba(255, 193, 7, 0.2);
      color: #ffd54f;
    }
    
    .alert h5 {
      font-size: 1.2rem;
      font-weight: 700;
      margin-bottom: 8px;
    }
    
    .form-label {
      font-weight: 600;
      margin-bottom: 10px;
      display: block;
      color: var(--dark);
      font-size: 0.9rem;
    }
    
    body.dark-mode .form-label {
      color: var(--text-light);
    }
    
    .form-control,
    .form-select {
      width: 100%;
      padding: 14px 16px;
      border: 2px solid rgba(16, 185, 129, 0.2);
      border-radius: 12px;
      margin-bottom: 20px;
      font-size: 0.95rem;
      transition: all 0.3s ease;
      background: rgba(255, 255, 255, 0.5);
    }
    
    body.dark-mode .form-control,
    body.dark-mode .form-select {
      background: rgba(15, 23, 42, 0.5);
      border-color: rgba(16, 185, 129, 0.3);
      color: var(--text-light);
    }
    
    .form-control:focus,
    .form-select:focus {
      border-color: var(--primary);
      box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
      outline: none;
      background: white;
    }
    
    body.dark-mode .form-control:focus,
    body.dark-mode .form-select:focus {
      background: rgba(15, 23, 42, 0.8);
    }
    
    .btn-success {
      background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
      border: none;
      padding: 14px 32px;
      border-radius: 12px;
      font-weight: 700;
      font-size: 1rem;
      transition: all 0.3s ease;
      box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
    }
    
    .btn-success:hover {
      transform: translateY(-2px);
      box-shadow: 0 12px 30px rgba(16, 185, 129, 0.4);
    }
    
    /* Table Styling */
    .table {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0;
    }
    
    .table th {
      background: linear-gradient(135deg, rgba(16, 185, 129, 0.1), rgba(52, 211, 153, 0.05));
      font-weight: 700;
      text-transform: uppercase;
      font-size: 0.85rem;
      letter-spacing: 0.5px;
      padding: 16px;
      border: none;
    }
    
    .table td {
      padding: 16px;
      border-bottom: 1px solid rgba(16, 185, 129, 0.1);
    }
    
    body.dark-mode .table td {
      border-color: rgba(16, 185, 129, 0.2);
    }
    
    .table tbody tr {
      transition: all 0.2s ease;
    }
    
    .table tbody tr:hover {
      background: rgba(16, 185, 129, 0.05);
    }
    
    body.dark-mode .table tbody tr:hover {
      background: rgba(16, 185, 129, 0.1);
    }
    
    /* Modal Styling */
    .modal-content {
      border: none;
      border-radius: 24px;
      overflow: hidden;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
      animation: modalSlideIn 0.3s ease-out;
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
    }
    
    body.dark-mode .modal-content {
      background: rgba(30, 41, 59, 0.95);
      color: var(--text-light);
    }
    
    .modal-header {
      background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
      color: white;
      border: none;
      padding: 24px 30px;
    }
    
    .modal-title {
      font-size: 1.4rem;
      font-weight: 700;
    }
    
    .modal-body {
      padding: 30px;
    }
    
    body.dark-mode .modal-body p {
      color: #94a3b8;
    }
    
    @keyframes modalSlideIn {
      from {
        opacity: 0;
        transform: translateY(-20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    
    .btn-secondary {
      background: #e5e7eb;
      color: #374151;
      border: none;
      transition: all 0.3s ease;
      font-weight: 600;
    }
    
    .btn-secondary:hover {
      background: #d1d5db;
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    
    body.dark-mode .btn-secondary {
      background: #374151;
      color: #e5e7eb;
    }
    
    body.dark-mode .btn-secondary:hover {
      background: #4b5563;
    }
    
    .btn-danger {
      transition: all 0.3s ease;
    }
    
    .btn-danger:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(239, 68, 68, 0.4);
    }
    
    .btn-sm {
      padding: 8px 16px;
      font-size: 0.85rem;
      border-radius: 8px;
    }
    
    /* Disabled state */
    a.disabled {
      pointer-events: none;
      opacity: 0.6;
    }
    
    /* Responsive Design */
    @media (max-width: 768px) {
      aside {
        width: 220px;
      }
      
      header {
        left: 220px;
        padding: 15px 20px;
      }
      
      main {
        margin-left: 220px;
        padding: 90px 20px 20px;
      }
      
      .stats-grid,
      .dashboard-grid {
        grid-template-columns: 1fr;
      }
      
      .welcome-card {
        padding: 30px;
      }
      
      .welcome-card h2 {
        font-size: 1.6rem;
      }
    }
  </style>
</head>
<body>
  <!-- Sidebar -->
  <aside>
    <h2>
      <i class="fa-solid fa-flask"></i>
      Lab Portal
    </h2>
    <a class="nav-link active" href="{{ url('patient/dashboard') }}">
      <i class="fa-solid fa-house"></i> Dashboard
    </a>
    <a class="nav-link" href="{{ url('patient/book_test') }}">
      <i class="fa-solid fa-vial"></i> Book Test
    </a>
    <a class="nav-link" href="{{ url('patient/appointments') }}">
      <i class="fa-solid fa-calendar-check"></i> Appointments
    </a>
    <a class="nav-link" href="{{ url('patient/payment') }}">
      <i class="fa-solid fa-credit-card"></i> Payment History
    </a>
    <a class="nav-link" href="{{ url('patient/profile') }}">
      <i class="fa-solid fa-user"></i> Profile
    </a>
  </aside>

  <!-- Header -->
  <header>
    <h3>Dashboard</h3>
    <div class="user-menu">
      <button id="userMenuBtn">
        <i class="fa-solid fa-user-circle"></i>
        {{ Auth::user()->name ?? 'User' }}
        <i class="fa-solid fa-caret-down"></i>
      </button>
      <div class="dropdown" id="userDropdown">
        <a href="#" id="logoutDropdown" data-bs-toggle="modal" data-bs-target="#logoutModal">
          <i class="fa-solid fa-right-from-bracket"></i> Logout
        </a>
      </div>
    </div>
  </header>

  <!-- Main Content -->
  <main>
    @if (empty(Auth::user()->name) || empty(Auth::user()->age) || empty(Auth::user()->gender) || empty(Auth::user()->phone))
      <!-- Profile Completion -->
      <div class="profile-form-card">
        <div class="alert alert-warning">
          <h5><i class="fa-solid fa-exclamation-triangle"></i> Complete Your Profile</h5>
          <p>Please complete your profile information to access all features.</p>
        </div>
        
        <form method="POST" action="{{ route('profile.update') }}" class="row g-3">
          @csrf
          <div class="col-md-6">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', Auth::user()->name) }}" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Age</label>
            <input type="number" name="age" class="form-control" value="{{ old('age', Auth::user()->age) }}" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Gender</label>
            <select name="gender" class="form-select" required>
              <option value="">Select Gender</option>
              <option value="Male" {{ old('gender', Auth::user()->gender) == 'Male' ? 'selected' : '' }}>Male</option>
              <option value="Female" {{ old('gender', Auth::user()->gender) == 'Female' ? 'selected' : '' }}>Female</option>
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label">Phone Number</label>
            <input type="text" name="phone" class="form-control" value="{{ old('phone', Auth::user()->phone) }}" required>
          </div>
          <div class="col-12">
            <button type="submit" class="btn btn-success btn-lg">
              <i class="fa-solid fa-save"></i> Save Profile
            </button>
          </div>
        </form>
      </div>
    @else
      <!-- Welcome Card -->
      <div class="welcome-card">
        <h2>Welcome back, {{ Auth::user()->name }}! 👋</h2>
        <p>Here's your health dashboard overview</p>
      </div>

      <!-- Stats Grid -->
      <div class="stats-grid">
        <div class="stat-card">
          <div class="stat-icon">
            <i class="fa-solid fa-clock"></i>
          </div>
          <h3>Queue Status</h3>
          @if(!empty($latestQueue))
            <div class="stat-value">#{{ $latestQueue->queue_number }}</div>
            <div class="stat-label">{{ $latestQueue->estimated_time ?? 'Soon' }}</div>
          @else
            <div class="stat-value">—</div>
            <div class="stat-label">No active queue</div>
          @endif
        </div>
      </div>

      <!-- Dashboard Actions - Adjusted Size Cards -->
      <div class="dashboard-grid">
        <div class="dashboard-card" data-bs-toggle="modal" data-bs-target="#resultsModal">
          <div class="card-icon">
            <i class="fa-solid fa-file-medical"></i>
          </div>
          <h6>Test Results</h6>
          <div class="card-badge">{{ $results->count() ?? 0 }} available</div>
          <small>View and download your laboratory test reports</small>
        </div>
      </div>
    @endif
  </main>

  <!-- Results Modal -->
  <div class="modal fade" id="resultsModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">
            <i class="fa-solid fa-file-medical"></i> Test Results
          </h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          @if (!empty($results) && $results->count() > 0)
            <table class="table">
              <thead>
                <tr>
                  <th>Patient Name</th>
                  <th>Date</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($results as $result)
                <tr>
                  <td>{{ $result->patient_name ?? Auth::user()->name }}</td>
                  <td>{{ \Carbon\Carbon::parse($result->created_at)->format('F j, Y') }}</td>
                  <td>
                    @if($result->file_path)
                      @php $already = !empty($downloadedIds ?? []) && in_array($result->id, $downloadedIds); @endphp
                      @if($already)
                        <span class="text-muted">
                          <i class="fa-solid fa-check-circle"></i> Downloaded
                        </span>
                      @else
                        <a href="#" 
                           class="btn btn-sm btn-info send-email-btn" 
                           data-result-id="{{ $result->id }}">
                          <i class="fa-solid fa-envelope"></i> Send to Email
                        </a>
                      @endif
                    @else
                      <span class="text-muted">No file available</span>
                    @endif
                  </td>
                </tr>
                @endforeach
              </tbody>
            </table>
          @else
            <div class="text-center py-5">
              <i class="fa-solid fa-file-medical" style="font-size: 4rem; color: var(--gray); opacity: 0.3; margin-bottom: 20px;"></i>
              <p class="text-muted" style="font-size: 1.1rem;">No test results found.</p>
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>

  <!-- Logout Modal -->
  <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content" style="border: none; border-radius: 20px; overflow: hidden;">
        <div class="modal-header" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white; border: none; padding: 30px; text-align: center; display: block;">
          <div style="margin-bottom: 15px;">
            <i class="fa-solid fa-right-from-bracket" style="font-size: 3rem; opacity: 0.9;"></i>
          </div>
          <h5 class="modal-title" id="logoutModalLabel" style="font-size: 1.5rem; font-weight: 700; margin: 0;">Confirm Logout</h5>
        </div>
        <div class="modal-body" style="padding: 35px 30px; text-align: center;">
          <p style="font-size: 1.05rem; color: var(--gray); margin: 0; line-height: 1.6;">
            Are you sure you want to logout from your account?
          </p>
        </div>
        <div class="modal-footer" style="border: none; padding: 20px 30px 30px; gap: 12px; justify-content: center;">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="padding: 12px 30px; border-radius: 12px; font-weight: 600; min-width: 120px;">
            <i class="fa-solid fa-xmark"></i> Cancel
          </button>
          <a href="{{ route('patient.logout') }}" class="btn btn-danger" style="padding: 12px 30px; border-radius: 12px; font-weight: 600; min-width: 120px; background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); border: none; text-decoration: none;">
            <i class="fa-solid fa-right-from-bracket"></i> Logout
          </a>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    // User dropdown
    const userMenuBtn = document.getElementById('userMenuBtn');
    const userDropdown = document.getElementById('userDropdown');
    
    userMenuBtn.addEventListener('click', () => {
      userDropdown.classList.toggle('show');
    });
    
    window.addEventListener('click', (e) => {
      if (!userMenuBtn.contains(e.target) && !userDropdown.contains(e.target)) {
        userDropdown.classList.remove('show');
      }
    });


    // Send to Email functionality
    document.querySelectorAll('.send-email-btn').forEach(button => {
      button.addEventListener('click', function(e) {
        e.preventDefault();
        const resultId = this.dataset.resultId;
        const url = `/patient/lab-results/${resultId}/send-email`;

        Swal.fire({
          title: 'Confirm Email',
          text: "Send this lab result to your registered email?",
          icon: 'question',
          showCancelButton: true,
          confirmButtonColor: '#10b981',
          cancelButtonColor: '#6c757d',
          confirmButtonText: 'Yes, send it!'
        }).then((result) => {
          if (result.isConfirmed) {
            Swal.fire({
              title: 'Sending Email...',
              text: 'Please wait a moment.',
              allowOutsideClick: false,
              didOpen: () => {
                Swal.showLoading();
              }
            });

            fetch(url, {
              method: 'POST',
              headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
              }
            })
            .then(response => response.json())
            .then(data => {
              if (data.success) {
                Swal.fire('Sent!', 'The lab result has been sent to your email.', 'success');
              } else {
                Swal.fire('Failed!', data.message || 'Could not send the email.', 'error');
              }
            })
            .catch(error => {
              Swal.fire('Error!', 'An unexpected error occurred.', 'error');
            });
          }
        });
      });
    });

    // SweetAlert for flash messages
    (function(){
      const success = @json(session('success'));
      const error = @json(session('error'));
      
      if (success) {
        Swal.fire({
          icon: 'success',
          title: 'Success',
          text: success,
          confirmButtonText: 'OK',
          confirmButtonColor: '#10b981',
          background: document.body.classList.contains('dark-mode') ? 'rgba(30, 41, 59, 0.95)' : '#fff',
          color: document.body.classList.contains('dark-mode') ? '#e2e8f0' : '#0f172a'
        });
      } else if (error) {
        Swal.fire({
          icon: 'error',
          title: 'Error',
          text: error,
          confirmButtonText: 'OK',
          confirmButtonColor: '#10b981',
          background: document.body.classList.contains('dark-mode') ? 'rgba(30, 41, 59, 0.95)' : '#fff',
          color: document.body.classList.contains('dark-mode') ? '#e2e8f0' : '#0f172a'
        });
      }
    })();

    // Add focus styles for accessibility
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Tab') {
        document.body.classList.add('keyboard-navigation');
      }
    });
    
    document.addEventListener('mousedown', function() {
      document.body.classList.remove('keyboard-navigation');
    });
  </script>
</body>
</html>