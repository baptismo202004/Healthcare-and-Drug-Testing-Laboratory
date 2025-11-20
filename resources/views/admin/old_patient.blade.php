{{-- resources/views/admin/old_patient.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Old Patient Services - Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet" />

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
      --text-light: #e2e8f0;
      --text-dark: #0f172a;
      --secondary: #f0fdf4;
      --dark-bg: #1F2937;
      --dark-card: #374151;
    }

    body {
      margin: 0;
      font-family: 'Inter', sans-serif;
      background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 50%, #bbf7d0 100%);
      color: var(--text-dark);
      min-height: 100vh;
      transition: background 0.3s, color 0.3s;
      position: relative;
      overflow-x: hidden;
    }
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
    body::before { width: 500px; height: 500px; background: linear-gradient(135deg, #10b981, #34d399); top: -250px; right: -250px; }
    body::after { width: 400px; height: 400px; background: linear-gradient(135deg, #6ee7b7, #a7f3d0); bottom: -200px; left: -200px; animation-delay: -10s; }
    @keyframes float { 0%, 100% { transform: translate(0, 0) rotate(0deg); } 33% { transform: translate(30px, -30px) rotate(120deg); } 66% { transform: translate(-20px, 20px) rotate(240deg); } }
    body.dark-mode { background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); color: var(--text-light); }
    body.dark-mode::before { background: linear-gradient(135deg, #059669, #047857); opacity: 0.2; }
    body.dark-mode::after { background: linear-gradient(135deg, #047857, #065f46); opacity: 0.15; }

    /* Sidebar */
    aside {
      background: var(--dark-bg);
      color: var(--text-light);
      width: 260px;
      padding: 20px;
      height: 100vh;
      position: fixed;
      top: 0;
      left: 0;
      overflow-y: auto;
    }
    aside h2 {
      margin-bottom: 20px;
      text-align: center;
      font-size: 1.3rem;
      color: var(--primary);
    }
    aside p {
      margin-top: 15px;
      margin-bottom: 8px;
      font-size: 0.85rem;
      color: #ccc;
      text-transform: uppercase;
    }

    .btn-custom {
      background-color: var(--primary);
      color: #fff !important;
      border: none;
      transition: background 0.3s, transform 0.2s;
    }
    .btn-custom:hover { background-color: var(--primary-dark); transform: translateY(-2px); }
    .btn-custom:active { transform: scale(0.96); }
    .btn-custom.active { background-color: var(--primary-dark); box-shadow: 0 0 8px rgba(0,0,0,0.3); }
    .swal2-popup.swal-no-result {
      background: linear-gradient(135deg, #f0fff4, #c6f6d5);
      border-radius: 18px;
      padding: 2.2rem 2.6rem;
      color: #22543d;
      box-shadow: 0 18px 45px rgba(86, 204, 52, 0.35);
    }
    .swal2-popup.swal-no-result .swal2-title {
      font-size: 1.6rem;
      font-weight: 700;
      color: #276749;
    }
    .swal2-popup.swal-no-result .swal2-html-container {
      font-size: 1.05rem;
      margin-top: 1rem;
      color: #2f855a;
    }
    .swal2-confirm.swal-no-result-btn {
      background-color: var(--primary);
      color: #fff;
      border-radius: 999px;
      padding: 0.65rem 1.8rem;
      font-weight: 600;
      box-shadow: 0 8px 22px rgba(86, 204, 52, 0.45);
    }
    .swal2-confirm.swal-no-result-btn:hover {
      background-color: var(--primary-dark);
    }
    .swal2-popup.swal-hardcopy-success {
      background: linear-gradient(135deg, #e6fffa, #b2f5ea);
      border-radius: 20px;
      padding: 2.4rem 2.8rem;
      color: #134e4a;
      box-shadow: 0 20px 50px rgba(13, 148, 136, 0.35);
    }
    .swal2-popup.swal-hardcopy-success .swal2-title {
      font-size: 1.7rem;
      font-weight: 700;
      color: #0f766e;
    }
    .swal2-popup.swal-hardcopy-success .swal2-html-container {
      font-size: 1.05rem;
      margin-top: 0.9rem;
      color: #115e59;
    }
    .swal2-confirm.swal-hardcopy-btn {
      background: linear-gradient(135deg, #0f766e, #14b8a6);
      color: #fff;
      border-radius: 999px;
      padding: 0.7rem 1.9rem;
      font-weight: 600;
      box-shadow: 0 10px 24px rgba(20, 184, 166, 0.45);
    }
    .swal2-confirm.swal-hardcopy-btn:hover {
      background: linear-gradient(135deg, #0f766e, #0d9488);
    }

    /* Header */
    header {
      position: fixed;
      top: 0;
      left: 260px;
      right: 0;
      height: 60px;
      background: #fff;
      border-bottom: 1px solid #ddd;
      padding: 10px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      z-index: 1000;
    }
    body.dark-mode header { background: var(--dark-card); border-color: #444; }

    .user-menu { position: relative; cursor: pointer; }
    .user-menu button {
      background: none;
      border: none;
      color: inherit;
      font: inherit;
      display: flex;
      align-items: center;
      gap: 8px;
      cursor: pointer;
    }
    .dropdown {
      position: absolute;
      right: 0;
      top: 120%;
      background: #fff;
      border: 1px solid #ddd;
      border-radius: 8px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
      display: none;
      min-width: 150px;
      z-index: 20;
    }
    body.dark-mode .dropdown { background: var(--dark-card); border-color: #444; }
    .dropdown a {
      display: block;
      padding: 10px 15px;
      color: var(--text-dark);
      text-decoration: none;
      transition: background 0.2s;
    }
    body.dark-mode .dropdown a { color: var(--text-light); }
    .dropdown a:hover { background: var(--primary); color: #fff; }
    .dropdown.show { display: block; }

    /* Main */
    main {
      margin-left: 260px;
      padding: 80px 30px 30px;
      min-height: 100vh;
    }

    /* Card */
    .card { background: #fff; border-radius: 14px; box-shadow: 0 6px 16px rgba(0,0,0,0.08); margin-bottom: 30px; }
    body.dark-mode .card { background: var(--dark-card); }
    .card-header { background: var(--primary); color: #fff; padding: 18px; font-size: 1.2rem; font-weight: bold; text-align: center; }
    .card-body { padding: 24px; }

    aside { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(20px); color: var(--dark); width: 320px; padding: 30px 18px; display: flex; flex-direction: column; position: fixed; top: 0; left: 0; height: 100vh; overflow-y: auto; overflow-x: hidden; z-index: 1000; border-right: 1px solid rgba(16, 185, 129, 0.1); box-shadow: 4px 0 30px rgba(0, 0, 0, 0.05); }
    body.dark-mode aside { background: rgba(15, 23, 42, 0.8); border-right: 1px solid rgba(16, 185, 129, 0.2); color: var(--text-light); }
    aside h2 { margin: 0 0 35px; text-align: center; color: var(--primary); font-size: 1.5rem; font-weight: 900; letter-spacing: -0.5px; padding-bottom: 25px; border-bottom: 2px solid rgba(16, 185, 129, 0.2); display: flex; align-items: center; justify-content: center; gap: 12px; line-height: 1.3; }
    aside h2 i { font-size: 1.6rem; flex-shrink: 0; }
    aside p.fw-bold { color: var(--gray); font-size: 0.7rem; text-transform: uppercase; letter-spacing: 1px; margin: 20px 0 10px; font-weight: 700; padding: 0 4px; }
    body.dark-mode aside p.fw-bold { color: #94a3b8; }
    .btn-custom { background: transparent; color: var(--gray) !important; border: none; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); display: flex; align-items: center; gap: 12px; padding: 14px 16px; margin-bottom: 6px; border-radius: 12px; font-weight: 500; font-size: 0.9rem; position: relative; overflow: hidden; text-align: left; text-decoration: none; white-space: normal; line-height: 1.4; min-height: 48px; }
    .btn-custom::before { content: ''; position: absolute; left: 0; top: 0; height: 100%; width: 4px; background: var(--primary); transform: scaleY(0); transition: transform 0.3s ease; border-radius: 0 4px 4px 0; }
    .btn-custom:hover { background: rgba(16, 185, 129, 0.1); color: var(--primary) !important; transform: translateX(4px); }
    .btn-custom:hover::before { transform: scaleY(1); }
    .btn-custom:active { transform: scale(0.98) translateX(4px); }
    .btn-custom.active { background: linear-gradient(135deg, rgba(16, 185, 129, 0.15), rgba(52, 211, 153, 0.1)); color: var(--primary) !important; font-weight: 600; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.15); }
    .btn-custom.active::before { transform: scaleY(1); }
    .btn-custom i { font-size: 1.15rem; width: 22px; text-align: center; flex-shrink: 0; }
    .btn-custom > span { flex: 1; display: flex; align-items: center; gap: 12px; word-break: break-word; }
    .btn-custom > span > span { flex: 1; }
    .btn-custom[data-bs-toggle="collapse"] { justify-content: space-between; }
    .btn-custom[data-bs-toggle="collapse"] .fa-chevron-down { transition: transform 0.3s ease; font-size: 0.8rem; flex-shrink: 0; margin-left: auto; }
    .btn-custom[data-bs-toggle="collapse"]:not(.collapsed) .fa-chevron-down { transform: rotate(180deg); }
    .collapse .btn-custom { padding-left: 50px; font-size: 0.875rem; min-height: 44px; }
    header { position: fixed; top: 0; left: 320px; right: 0; background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(20px); border-bottom: 1px solid rgba(16, 185, 129, 0.1); padding: 20px 40px; display: flex; justify-content: space-between; align-items: center; z-index: 900; box-shadow: 0 4px 30px rgba(0, 0, 0, 0.05); }
    main { margin-left: 320px; padding: 100px 40px 40px; min-height: 100vh; position: relative; z-index: 1; }
    .card { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(20px); border-radius: 24px; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08); margin-bottom: 30px; border: 1px solid rgba(16, 185, 129, 0.1); overflow: hidden; }
    body.dark-mode .card { background: rgba(30, 41, 59, 0.8); border-color: rgba(16, 185, 129, 0.2); }
    .card-header { background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); color: #fff; padding: 24px 30px; font-size: 1.2rem; font-weight: 700; border: none; text-align: left; }
    .card-body { padding: 30px; }
    .form-label { font-weight: 600; margin-bottom: 10px; display: block; color: var(--dark); font-size: 0.95rem; }
    body.dark-mode .form-label { color: var(--text-light); }
    .form-control, .form-select { width: 100%; padding: 14px 16px; border: 2px solid rgba(16, 185, 129, 0.2); border-radius: 12px; margin-bottom: 20px; font-size: 0.95rem; transition: all 0.3s ease; background: rgba(255, 255, 255, 0.5); }
    body.dark-mode .form-control, body.dark-mode .form-select { background: rgba(15, 23, 42, 0.5); border-color: rgba(16, 185, 129, 0.3); color: var(--text-light); }
    .form-control:focus, .form-select:focus { border-color: var(--primary); box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1); outline: none; background: white; }
    body.dark-mode .form-control:focus, body.dark-mode .form-select:focus { background: rgba(15, 23, 42, 0.8); }
    .form-control.is-invalid { border-color: #ef4444; }
    .btn { transition: all 0.3s ease; font-weight: 600; border-radius: 12px; padding: 10px 20px; }
    .btn-primary { background: linear-gradient(135deg, var(--primary), var(--primary-dark)); border: none; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3); }
    .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4); }
    .btn-danger { box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3); }
    .btn-danger:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(239, 68, 68, 0.4); }
    .btn-secondary { background: #e5e7eb; color: #374151; border: none; }
    .btn-secondary:hover { background: #d1d5db; transform: translateY(-2px); }
    body.dark-mode .btn-secondary { background: #374151; color: #e5e7eb; }

    /* Modal styling to match Dashboard */
    .modal-content { border: none; border-radius: 24px; overflow: hidden; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3); background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(20px); }
    body.dark-mode .modal-content { background: rgba(30, 41, 59, 0.95); color: var(--text-light); }
    .modal-header { background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); color: white; border: none; padding: 24px 30px; }
    .modal-title { font-size: 1.3rem; font-weight: 700; }
    .modal-body { padding: 30px; }
    .modal-footer { padding: 20px 30px; border: none; }
    .btn-close { filter: brightness(0) invert(1); }
    /* Center + height for Add Services modal only */
    #addServicesModal { z-index: 2000; pointer-events: auto !important; }
    #addServicesModal, #addServicesModal * { pointer-events: auto !important; }
    #addServicesModal .modal-dialog { margin: 1.35rem auto; }
    #addServicesModal .modal-content { max-height: 85vh; position: relative; z-index: 2001; }
    #addServicesModal .modal-body { overflow-y: auto; pointer-events: auto !important; }
    #addServicesModal .form-check,
    #addServicesModal .form-check-input,
    #addServicesModal .form-check-label { pointer-events: auto !important; cursor: pointer; }
    .modal-backdrop.show { z-index: 1990; pointer-events: none; }
    .user-menu button { background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); border: none; color: white; font: inherit; display: flex; align-items: center; gap: 10px; cursor: pointer; padding: 12px 20px; border-radius: 12px; font-weight: 600; font-size: 0.9rem; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3); }
    .user-menu button:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4); }
    @media (max-width: 768px) { aside { width: 240px; padding: 25px 14px; } header { left: 240px; padding: 15px 20px; } main { margin-left: 240px; padding: 90px 20px 20px; } }
  </style>
</head>
<body>

  <!-- Sidebar -->  
  <aside>
    <h2><i class="fa-solid fa-screwdriver-wrench"></i> Admin Functions</h2>

    <a href="{{ route('admin.dashboard') }}" class="btn btn-custom w-100 mb-2 {{ Request::routeIs('admin.dashboard') ? 'active' : '' }}">
      <i class="fa-solid fa-gauge"></i> Dashboard
    </a>
    <button class="btn btn-custom w-100 mb-2 d-flex justify-content-between align-items-center"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#patientServicesMenu"
            aria-expanded="false"
            aria-controls="patientServicesMenu">
      <span><i class="fa-solid fa-user-gear"></i> <span>Register/ Manage Patients</span></span>
      <i class="fa-solid fa-chevron-down"></i>
    </button>
    <div id="patientServicesMenu" class="collapse">
      <a href="{{ route('admin.new_patient') }}" class="btn btn-custom w-100 mb-2 {{ Request::routeIs('admin.new_patient') ? 'active' : '' }}">
        <i class="fa-solid fa-user-plus"></i> Register New Patient
      </a>
      <a href="{{ route('admin.old_patient') }}" class="btn btn-custom w-100 mb-3 {{ Request::routeIs('admin.old_patient') ? 'active' : '' }}">
        <i class="fa-solid fa-users"></i> Manage Old Patient
      </a>
    </div>
    <!-- Patient Records button removed -->


<button class="btn btn-custom w-100 mb-2 d-flex justify-content-between align-items-center"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#staffServicesMenu"
            aria-expanded="false"
            aria-controls="staffServicesMenu">
      <span><i class="fa-solid fa-id-badge"></i> <span>Staff Registration & Management</span></span>
      <i class="fa-solid fa-chevron-down"></i>
    </button>
    <div id="staffServicesMenu" class="collapse">
      <a href="{{ route('admin.new_staff') }}" class="btn btn-custom w-100 mb-2 {{ Request::routeIs('admin.new_staff') ? 'active' : '' }}">
        <i class="fa-solid fa-user-plus"></i> Register New Staff
      </a>
      <a href="{{ route('admin.staff_list') }}" class="btn btn-custom w-100 mb-2 {{ Request::routeIs('admin.staff_list') ? 'active' : '' }}">
        <i class="fa-solid fa-users"></i> Manage Staff
      </a>
    </div>

    <p class="fw-bold mb-2">SMS Notification & Hardcopy Release</p>
    <button class="btn btn-custom w-100 mb-2" data-bs-toggle="modal" data-bs-target="#releaseDateModal">
      <i class="fa-solid fa-calendar-days"></i> Set Release Date
    </button>
    <button class="btn btn-custom w-100 mb-2" data-bs-toggle="modal" data-bs-target="#additionalCopyModal">
      <i class="fa-solid fa-file-invoice"></i> Request Additional Hardcopy
    </button>

    <p class="fw-bold mb-2">Lab Results Management</p>
    <a href="{{ route('admin.lab_results.index') }}" class="btn btn-custom w-100 mb-2 {{ Request::routeIs('admin.lab_results.*') ? 'active' : '' }}">
      <i class="fa-solid fa-vials"></i> Manage Lab Results
    </a>
    <a href="{{ route('admin.services.index') }}" class="btn btn-custom w-100 mb-3 {{ Request::routeIs('admin.services.index') ? 'active' : '' }}">
      <i class="fa-solid fa-flask"></i> Manage Lab Services
    </a>

    <button class="btn btn-custom w-100 mb-2 d-flex justify-content-between align-items-center"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#paymentsMenu"
            aria-expanded="false"
            aria-controls="paymentsMenu">
      <span><i class="fa-solid fa-money-bill-wave"></i> <span>Payments</span></span>
      <i class="fa-solid fa-chevron-down"></i>
    </button>
    <div id="paymentsMenu" class="collapse">
    <a href="{{ route('admin.payments') }}" class="btn btn-custom w-100 mb-2 {{ Request::routeIs('admin.payments') && request('tab') !== 'history' ? 'active' : '' }}">
      <i class="fa-solid fa-receipt"></i> Confirm Payments
    </a>
    <a href="{{ route('admin.payments', ['tab' => 'history']) }}" class="btn btn-custom w-100 mb-3 {{ Request::routeIs('admin.payments') && request('tab') === 'history' ? 'active' : '' }}">
      <i class="fa-solid fa-clock-rotate-left"></i> Payment History
    </a>
    <a href="{{ route('admin.cashier.settle_form') }}" class="btn btn-custom w-100 mb-3 {{ Request::routeIs('admin.cashier.settle_form') ? 'active' : '' }}">
      <i class="fa-solid fa-cash-register"></i> Cashier Settlement
    </a>
    </div>

    <a href="{{ route('admin.reschedules.index') }}" class="btn btn-custom w-100 mb-3 {{ Request::routeIs('admin.reschedules.index') ? 'active' : '' }}">
      <i class="fa-solid fa-calendar-day"></i> Reschedule Requests
    </a>

  </aside>

  <!-- Header -->
  <header>
    <h3>Old Patient Services</h3>
    <div class="user-menu">
      <button id="userMenuBtn">
        <i class="fa-solid fa-user-shield"></i> 
        Hello, {{ Auth::user()->name ?? 'Admin' }}
        <i class="fa-solid fa-caret-down"></i>
      </button>
      <div class="dropdown" id="userDropdown">
        <a href="#" data-bs-toggle="modal" data-bs-target="#logoutModal">Logout</a>
      </div>
    </div>
  </header>

  <!-- Main -->
  <main>
    @php
      $hardcopyError = $errors->first('hardcopy');
      $otherErrors = collect($errors->all())->reject(fn ($error) => $error === 'No lab result found for the selected patient. Please upload a lab result first.');
      $successMessage = session('success');
    @endphp
    @if ($otherErrors->isNotEmpty())
      <div class="alert alert-danger">
        <strong>There were some problems with your input:</strong>
        <ul class="mb-0 mt-2">
          @foreach ($otherErrors as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    @if ($successMessage && $successMessage !== 'Additional hardcopy request submitted and payment recorded!')
      <div class="alert alert-success">{{ $successMessage }}</div>
    @endif

    <!-- Search Patient -->
    <div class="card search-card">
      <div class="card-header"><i class="fa-solid fa-magnifying-glass"></i> Search Old Patient</div>
      <div class="card-body">
        <form action="{{ route('admin.select_old_patient') }}" method="POST">
          @csrf
          <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Search by Name, Email, or PID" required>
            <button type="submit" class="btn btn-primary">Search</button>
          </div>
        </form>
      </div>
    </div>

    <!-- Patient Information -->
    @if(isset($selectedPatient))
    <div class="card selected-patient-card">
      <div class="card-header d-flex justify-content-between align-items-center"><span><i class="fa-solid fa-user"></i> Selected Patient Information</span><button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addServicesModal"><i class="fa-solid fa-pen"></i> Edit</button></div>
      <div class="card-body">
        <p>Name: <strong>{{ $selectedPatient->name }}</strong></p>
        <p>Email: <strong>{{ $selectedPatient->email }}</strong></p>
        <p>Age: <strong>{{ $selectedPatient->age }}</strong></p>
        <p>Gender: <strong>{{ $selectedPatient->gender }}</strong></p>
        <p>Services Availed:
          <strong>
            @if($selectedPatient->services && count($selectedPatient->services) > 0)
              {{ implode(', ', $selectedPatient->services->pluck('name')->toArray()) }}
            @else
              N/A
            @endif
          </strong>
        </p>
      </div>
    </div>
    <div class="modal fade" id="addServicesModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="false" data-bs-focus="true">
      <div class="modal-dialog modal-lg modal-dialog-scrollable modal-dialog-centered" style="--bs-modal-width: 960px; max-width: min(calc(100vw - 64px), 960px);">
        <form method="POST" action="{{ route('admin.store_old_patient_service') }}">
          @csrf
          <input type="hidden" name="patient_id" value="{{ $selectedPatient->id }}">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Add Services</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <label class="form-label">Select Services</label>
              <div class="row row-cols-1 row-cols-md-2 row-cols-xxl-3 g-2 mb-3">
                @foreach($services as $svc)
                  <div class="col">
                    <div class="form-check">
                      <input class="form-check-input service-checkbox" type="checkbox" id="svc_{{ $svc->id }}" name="services[]" value="{{ $svc->id }}" data-price="{{ $svc->price }}">
                      <label class="form-check-label" for="svc_{{ $svc->id }}">{{ $svc->name }} — ₱{{ number_format($svc->price, 2) }}</label>
                    </div>
                  </div>
                @endforeach
              </div>
              <label class="form-label">Amount Given (PHP)</label>
              <input type="number" name="amount_given" class="form-control mb-3" step="0.01" min="0" required>
              <div class="d-flex justify-content-between"><span>Total</span><strong>₱<span id="addsvc_total">0.00</span></strong></div>
              <div class="d-flex justify-content-between"><span>Change</span><strong>₱<span id="addsvc_change">0.00</span></strong></div>
            </div>
            <div class="modal-footer">
              <button type="submit" class="btn btn-primary">Save</button>
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            </div>
          </div>
        </form>
      </div>
    </div>
    @endif

    <!-- Patient Records -->
    <div class="card" id="patientRecordsSection" style="display:none;">
      <div class="card-header"><i class="fa-solid fa-users"></i> Patient Records</div>
      <div class="card-body">
        <form method="GET" action="{{ route('admin.old_patient') }}" class="row g-2 mb-3">
          <div class="col-md-5">
            <input type="text" name="search_name" class="form-control" placeholder="Search by Name" value="{{ request('search_name') }}">
          </div>
          <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">
              <i class="fa-solid fa-search"></i> Search
            </button>
          </div>
        </form>

        <div class="table-responsive">
          <table class="table table-bordered table-striped align-middle">
            <thead class="table-success">
              <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Age</th>
                <th>Gender</th>
                <th>Services Applied</th>
                <th>Application Date</th>
              </tr>
            </thead>
            <tbody>
              @forelse($patients as $patient)
                <tr>
                  <td>{{ $patient->id }}</td>
                  <td>{{ $patient->name }}</td>
                  <td>{{ $patient->age }}</td>
                  <td>{{ $patient->gender }}</td>
                  <td>
                    @if($patient->services && count($patient->services) > 0)
                      {{ implode(', ', $patient->services->pluck('name')->toArray()) }}
                    @else
                      N/A
                    @endif
                  </td>
                  <td>{{ $patient->created_at->format('Y-m-d') }}</td>
                </tr>
              @empty
                <tr>
                  <td colspan="6" class="text-center">No patient records found.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>  
      </div>
    </div>
  </main>
  <!-- Logout Modal -->
  <div class="modal fade" id="logoutModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content" style="border: none; border-radius: 20px; overflow: hidden;">
        <div class="modal-header" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white; border: none; padding: 30px; text-align: center; display: block;">
          <div style="margin-bottom: 15px;"><i class="fa-solid fa-right-from-bracket" style="font-size: 3rem; opacity: 0.9;"></i></div>
          <h5 class="modal-title" style="font-size: 1.5rem; font-weight: 700; margin: 0;">Confirm Logout</h5>
        </div>
        <div class="modal-body" style="padding: 35px 30px; text-align: center;">
          <p style="font-size: 1.05rem; color: var(--gray); margin: 0; line-height: 1.6;">Are you sure you want to logout from your account?</p>
        </div>
        <div class="modal-footer" style="border: none; padding: 20px 30px 30px; gap: 12px; justify-content: center;">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="padding: 12px 30px; border-radius: 12px; font-weight: 600; min-width: 120px;"><i class="fa-solid fa-xmark"></i> Cancel</button>
          <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="btn btn-danger" style="padding: 12px 30px; border-radius: 12px; font-weight: 600; min-width: 120px; background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); border: none;"><i class="fa-solid fa-right-from-bracket"></i> Logout</button>
          </form>
        </div>
      </div>
    </div>
  </div>

<!-- Release Date Modal -->
  <div class="modal fade" id="releaseDateModal" tabindex="-1" aria-labelledby="releaseDateModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="{{ route('admin.lab_results.setReleaseDate') }}" method="POST">
      @csrf
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="releaseDateModalLabel">Set Release Date</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <label for="release_patient_search" class="form-label">Search Patient</label>
          <input type="text" id="release_patient_search" class="form-control mb-2" placeholder="Type to filter patients by name">

          <label for="patient_name" class="form-label">Select Patient</label>
          <select name="patient_name" id="release_patient_select" class="form-control" required>
            @foreach($patients as $patient)
              <option value="{{ $patient->name }}">{{ $patient->name }}</option>
            @endforeach
          </select>
          <div class="alert alert-info mt-3 d-none" role="alert">
            Release date will be set automatically (next day; weekends and configured holidays skipped). Please set the time below.
          </div>
          <label for="release_time" class="form-label mt-2">Release Time</label>
          <input type="time" name="release_time" class="form-control @error('release_time') is-invalid @enderror" step="60" value="{{ old('release_time', '09:00') }}" required>
          @error('release_time')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Save & Send SMS</button>
        </div>
      </div>
    </form>
  </div>
</div>

  <!-- Additional Hardcopy Modal -->
  <div class="modal fade" id="additionalCopyModal" tabindex="-1" aria-labelledby="additionalCopyModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <form method="POST" action="{{ route('admin.request_additional_hardcopy') }}">
        @csrf
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="additionalCopyModalLabel">Request Additional Hardcopy</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <label for="patient_id" class="form-label">Select Patient</label>
            <select name="patient_id" id="patient_id" class="form-select" required>
              <option value="">-- Select Patient --</option>
              @foreach($patients as $p)
                <option value="{{ $p->id }}">{{ $p->id }} - {{ $p->name }}</option>
              @endforeach
            </select>

            <label for="payment_amount" class="form-label mt-3">Payment Amount (PHP)</label>
            <input type="number" class="form-control" name="payment_amount" value="30" min="30" step="1" readonly required>
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-primary">Submit Request</button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    (function(){
      const hardcopyError = @json($hardcopyError ?? null);
      const otherErrors = @json($otherErrors ?? []);
      const sessionSuccess = @json(session('success'));
      const hardcopyMessage = 'Additional hardcopy request submitted and payment recorded!';

      if (hardcopyError) {
        Swal.fire({
          icon: 'warning',
          title: 'No Lab Result Found',
          text: hardcopyError,
          confirmButtonText: 'Got it',
          customClass: {
            popup: 'swal-no-result',
            confirmButton: 'swal-no-result-btn'
          },
          iconHtml: '<i class="fa-solid fa-vial-circle-xmark"></i>',
          showClass: { popup: 'animate__animated animate__fadeInDown' },
          hideClass: { popup: 'animate__animated animate__fadeOutUp' }
        });
        return;
      }

      if (otherErrors && otherErrors.length) {
        Swal.fire({
          icon: 'error',
          title: 'Please review the form',
          html: otherErrors.join('<br>'),
          confirmButtonColor: '#6ECB34'
        });
        return;
      }

      if (!sessionSuccess) return;

      if (sessionSuccess === hardcopyMessage) {
        Swal.fire({
          icon: 'success',
          title: 'Request Complete',
          text: hardcopyMessage,
          confirmButtonText: 'Awesome',
          customClass: {
            popup: 'swal-hardcopy-success',
            confirmButton: 'swal-hardcopy-btn'
          },
          iconHtml: '<i class="fa-solid fa-file-circle-check"></i>',
          showClass: { popup: 'animate__animated animate__fadeInUp' },
          hideClass: { popup: 'animate__animated animate__fadeOutDown' }
        });
        return;
      }

      Swal.fire({
        icon: 'success',
        title: 'Success',
        text: sessionSuccess,
        confirmButtonColor: '#6ECB34'
      });
    })();

    // User dropdown
    const userMenuBtn = document.getElementById('userMenuBtn');
    const userDropdown = document.getElementById('userDropdown');
    userMenuBtn.addEventListener('click', () => { userDropdown.classList.toggle('show'); });
    window.addEventListener('click', (e) => {
      if (!userMenuBtn.contains(e.target) && !userDropdown.contains(e.target)) {
        userDropdown.classList.remove('show');
      }
    });

    // Patient Records toggle
    const patientRecordsBtn = document.getElementById('togglePatientRecords');
    const recordsSection = document.getElementById('patientRecordsSection');
    const searchCard = document.querySelector('.search-card');
    const selectedPatientCard = document.querySelector('.selected-patient-card');

    if (patientRecordsBtn) { patientRecordsBtn.addEventListener('click', () => {
      const isRecordsVisible = recordsSection.style.display === 'block';

      // Hide all sections
      if (searchCard) searchCard.style.display = 'none';
      if (selectedPatientCard) selectedPatientCard.style.display = 'none';
      recordsSection.style.display = 'none';

      // Show only the requested one
      if (!isRecordsVisible) {
        recordsSection.style.display = 'block';
      } else {
        if (searchCard) searchCard.style.display = 'block';
        if (selectedPatientCard) selectedPatientCard.style.display = 'block';
      }
    }); }

    // Release Date Modal: patient search filter (empty by default)
    (function(){
      const modalEl = document.getElementById('releaseDateModal');
      if (!modalEl) return;

      let originalOptions = [];
      modalEl.addEventListener('shown.bs.modal', () => {
        const selectEl = document.getElementById('release_patient_select');
        const searchEl = document.getElementById('release_patient_search');
        if (!selectEl || !searchEl) return;

        originalOptions = Array.from(selectEl.options).map(opt => ({ value: opt.value, text: opt.text }));

        const applyFilter = () => {
          const q = (searchEl.value || '').toLowerCase().trim();
          while (selectEl.firstChild) selectEl.removeChild(selectEl.firstChild);
          if (!q) {
            const ph = document.createElement('option');
            ph.disabled = true;
            ph.selected = true;
            selectEl.appendChild(ph);
            return;
          }
          const filtered = originalOptions.filter(o => o.text.toLowerCase().includes(q));
          filtered.forEach(o => {
            const opt = document.createElement('option');
            opt.value = o.value;
            opt.text = o.text;
            selectEl.appendChild(opt);
          });
          if (selectEl.options.length) selectEl.selectedIndex = 0;
        };

        searchEl.removeEventListener('input', applyFilter);
        searchEl.addEventListener('input', applyFilter);
        selectEl.addEventListener('change', () => { searchEl.value = ''; applyFilter(); });
        // Initialize empty state
        applyFilter();
      });
    })();

    // Add Services Modal: compute total and change
    (function(){
      const modalEl = document.getElementById('addServicesModal');
      if (!modalEl) return;
      const totalEl = document.getElementById('addsvc_total');
      const changeEl = document.getElementById('addsvc_change');
      const amountInput = modalEl.querySelector('input[name="amount_given"]');
      const checkboxes = modalEl.querySelectorAll('.service-checkbox');

      const fmt = (n) => (Number(n) || 0).toFixed(2);
      const compute = () => {
        let total = 0;
        checkboxes.forEach(cb => { if (cb.checked) total += parseFloat(cb.dataset.price || '0'); });
        if (totalEl) totalEl.textContent = fmt(total);
        const amt = parseFloat((amountInput && amountInput.value) ? amountInput.value : '0');
        const change = Math.max(amt - total, 0);
        if (changeEl) changeEl.textContent = fmt(change);
      };

      modalEl.addEventListener('shown.bs.modal', compute);
      checkboxes.forEach(cb => cb.addEventListener('change', compute));
      if (amountInput) amountInput.addEventListener('input', compute);

      modalEl.addEventListener('click', function(e){
        if (e.target.closest('input.form-check-input')) return;
        const row = e.target.closest('.form-check');
        if (!row) return;
        const input = row.querySelector('input.form-check-input');
        if (!input) return;
        input.checked = !input.checked;
        input.dispatchEvent(new Event('change', { bubbles: true }));
        e.preventDefault();
      });
    })();
  </script>
</body>
</html>
