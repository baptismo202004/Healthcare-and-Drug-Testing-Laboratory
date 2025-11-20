{{-- resources/views/admin/payments.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Confirm Payments - Admin</title>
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
      display: block;
    }
    /* Animated background circles */
    body::before,
    body::after { content: ''; position: fixed; border-radius: 50%; filter: blur(100px); opacity: 0.3; z-index: 0; animation: float 20s infinite ease-in-out; }
    body::before { width: 500px; height: 500px; background: linear-gradient(135deg, #10b981, #34d399); top: -250px; right: -250px; }
    body::after  { width: 400px; height: 400px; background: linear-gradient(135deg, #6ee7b7, #a7f3d0); bottom: -200px; left: -200px; animation-delay: -10s; }
    @keyframes float { 0%, 100% { transform: translate(0, 0) rotate(0deg); } 33% { transform: translate(30px, -30px) rotate(120deg); } 66% { transform: translate(-20px, 20px) rotate(240deg); } }
    body.dark-mode { background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); color: var(--text-light); }
    body.dark-mode::before { background: linear-gradient(135deg, #059669, #047857); opacity: 0.2; }
    body.dark-mode::after  { background: linear-gradient(135deg, #047857, #065f46); opacity: 0.15; }

    /* Sidebar */
    aside { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(20px); color: var(--dark); width: 320px; padding: 30px 18px; display: flex; flex-direction: column; position: fixed; top: 0; left: 0; height: 100vh; overflow-y: auto; overflow-x: hidden; z-index: 1000; border-right: 1px solid rgba(16, 185, 129, 0.1); box-shadow: 4px 0 30px rgba(0, 0, 0, 0.05); }
    body.dark-mode aside { background: rgba(15, 23, 42, 0.8); border-right: 1px solid rgba(16, 185, 129, 0.2); color: var(--text-light); }
    aside h2 { margin: 0 0 35px; text-align: center; color: var(--primary); font-size: 1.5rem; font-weight: 900; letter-spacing: -0.5px; padding-bottom: 25px; border-bottom: 2px solid rgba(16, 185, 129, 0.2); display: flex; align-items: center; justify-content: center; gap: 12px; line-height: 1.3; }
    aside h2 i { font-size: 1.6rem; flex-shrink: 0; }
    aside p.fw-bold { color: var(--gray); font-size: 0.7rem; text-transform: uppercase; letter-spacing: 1px; margin: 20px 0 10px; font-weight: 700; padding: 0 4px; }
    body.dark-mode aside p.fw-bold { color: #94a3b8; }

    /* Sidebar nav buttons (match dashboard) */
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

    /* Header */
    header { position: fixed; top: 0; left: 320px; right: 0; background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(20px); border-bottom: 1px solid rgba(16, 185, 129, 0.1); padding: 20px 40px; display: flex; justify-content: space-between; align-items: center; z-index: 900; box-shadow: 0 4px 30px rgba(0, 0, 0, 0.05); }
    body.dark-mode header { background: var(--dark-card); border-color: #444; }

    .user-menu { position: relative; cursor: pointer; }
    .user-menu button { background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); border: none; color: white; font: inherit; display: flex; align-items: center; gap: 10px; cursor: pointer; padding: 12px 20px; border-radius: 12px; font-weight: 600; font-size: 0.9rem; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3); }
    .user-menu button:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4); }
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
    main { margin-left: 320px; padding: 100px 40px 40px; min-height: 100vh; position: relative; z-index: 1; }

    /* Card */
    .card { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(20px); border-radius: 24px; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08); margin-bottom: 30px; border: 1px solid rgba(16, 185, 129, 0.1); overflow: hidden; }
    body.dark-mode .card { background: rgba(30, 41, 59, 0.8); border-color: rgba(16, 185, 129, 0.2); }
    .card-header { background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); color: #fff; padding: 24px 30px; font-size: 1.2rem; font-weight: 700; border: none; text-align: left; }
    .card-body { padding: 30px; }
    .btn { transition: all 0.3s ease; font-weight: 600; border-radius: 12px; }
    .btn-primary { background: linear-gradient(135deg, var(--primary), var(--primary-dark)); border: none; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3); }
    .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4); }
    .btn-danger { box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3); }
    .btn-danger:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(239, 68, 68, 0.4); }
    .btn-secondary { background: #e5e7eb; color: #374151; border: none; }
    .btn-secondary:hover { background: #d1d5db; transform: translateY(-2px); }
    body.dark-mode .btn-secondary { background: #374151; color: #e5e7eb; }

    .thumb { max-height: 80px; border-radius: 6px; }

    /* Form styles to match dashboard */
    .form-label { font-weight: 600; margin-bottom: 10px; display: block; color: var(--dark); font-size: 0.95rem; }
    body.dark-mode .form-label { color: var(--text-light); }
    .form-control, .form-select { width: 100%; padding: 14px 16px; border: 2px solid rgba(16, 185, 129, 0.2); border-radius: 12px; margin-bottom: 16px; font-size: 0.95rem; transition: all 0.3s ease; background: rgba(255, 255, 255, 0.5); }
    body.dark-mode .form-control, body.dark-mode .form-select { background: rgba(15, 23, 42, 0.5); border-color: rgba(16, 185, 129, 0.3); color: var(--text-light); }
    .form-control:focus, .form-select:focus { border-color: var(--primary); box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1); outline: none; background: white; }
    body.dark-mode .form-control:focus, body.dark-mode .form-select:focus { background: rgba(15, 23, 42, 0.8); }

    /* Modal styling to match Dashboard */
    .modal-content { border: none; border-radius: 24px; overflow: hidden; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3); background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(20px); }
    body.dark-mode .modal-content { background: rgba(30, 41, 59, 0.95); color: var(--text-light); }
    .modal-header { background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); color: white; border: none; padding: 24px 30px; }
    .modal-title { font-size: 1.3rem; font-weight: 700; }
    .modal-body { padding: 30px; }
    .modal-footer { padding: 20px 30px; border: none; }
    .btn-close { filter: brightness(0) invert(1); }

    /* SweetAlert aesthetics */
    .hc-swal { border-radius: 14px !important; padding: 18px !important; }
    .hc-swal-title { font-weight: 800 !important; letter-spacing: .2px; }
    .hc-swal-confirm { background: var(--primary) !important; color: #fff !important; border-radius: 10px !important; padding: 10px 16px !important; }
    .hc-swal-cancel { background: #9ca3af !important; color: #fff !important; border-radius: 10px !important; padding: 10px 16px !important; }
    .hc-swal-badge { display:inline-block; padding: 4px 10px; border-radius: 999px; background:#eef6e6; color:#2f6b00; font-weight:600; }
    .hc-swal-meta { color:#6b7280; font-size: 12px; }
    /* Space between Swal buttons */
    .swal2-actions { gap: 12px !important; }

    @media (max-width: 768px) {
      aside { width: 240px; padding: 25px 14px; }
      header { left: 240px; padding: 15px 20px; }
      main { margin-left: 240px; padding: 90px 20px 20px; }
    }
  </style>
</head>

<body>
  <!-- Sidebar -->
  <aside>
    <h2><i class="fa-solid fa-screwdriver-wrench"></i> Admin Functions</h2>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-custom w-100 mb-3 {{ Request::routeIs('admin.dashboard') ? 'active' : '' }}">
      <i class="fa-solid fa-gauge"></i> Dashboard
    </a>

    @php $patientMenuOpen = Request::routeIs('admin.new_patient') || Request::routeIs('admin.old_patient'); @endphp
    <button class="btn btn-custom w-100 mb-2 d-flex justify-content-between align-items-center"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#patientServicesMenu"
            aria-expanded="{{ $patientMenuOpen ? 'true' : 'false' }}"
            aria-controls="patientServicesMenu">
      <span><i class="fa-solid fa-user-gear"></i> <span>Register/ Manage Patients</span></span>
      <i class="fa-solid fa-chevron-down"></i>
    </button>
    <div id="patientServicesMenu" class="collapse {{ $patientMenuOpen ? 'show' : '' }}">
      <a href="{{ route('admin.new_patient') }}" class="btn btn-custom w-100 mb-2 {{ Request::routeIs('admin.new_patient') ? 'active' : '' }}">
        <i class="fa-solid fa-user-plus"></i> Register New Patient
      </a>
      <a href="{{ route('admin.old_patient') }}" class="btn btn-custom w-100 mb-3 {{ Request::routeIs('admin.old_patient') ? 'active' : '' }}">
        <i class="fa-solid fa-users"></i> Manage Old Patient
      </a>
    </div>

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
    <a href="{{ route('admin.lab_results.index') }}" class="btn btn-custom w-100 mb-3">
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
    <h3>{{ request('tab') === 'history' ? 'Payment History' : 'Confirm Payments' }}</h3>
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

  <!-- Logout Modal -->
  <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content" style="border: none; border-radius: 20px; overflow: hidden;">
        <div class="modal-header" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white; border: none; padding: 30px; text-align: center; display: block;">
          <div style="margin-bottom: 15px;"><i class="fa-solid fa-right-from-bracket" style="font-size: 3rem; opacity: 0.9;"></i></div>
          <h5 class="modal-title" id="logoutModalLabel" style="font-size: 1.5rem; font-weight: 700; margin: 0;">Confirm Logout</h5>
        </div>
        <div class="modal-body" style="padding: 35px 30px; text-align: center;">
          <p style="font-size: 1.05rem; color: var(--gray); margin: 0; line-height: 1.6;">Are you sure you want to logout from your account?</p>
        </div>
        <div class="modal-footer" style="border: none; padding: 20px 30px 30px; gap: 12px; justify-content: center;">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="padding: 12px 30px; border-radius: 12px; font-weight: 600; min-width: 120px;"><i class="fa-solid fa-xmark"></i> Cancel</button>
          <form method="POST" action="{{ route('admin.logout') }}">@csrf
            <button type="submit" class="btn btn-danger" style="padding: 12px 30px; border-radius: 12px; font-weight: 600; min-width: 120px; background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); border: none;"><i class="fa-solid fa-right-from-bracket"></i> Logout</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Main -->
  <main>
    @if(request('tab') === 'history')
    <div class="card" id="paymentHistorySection">
      <div class="card-header"><i class="fa-solid fa-clock-rotate-left"></i> Payment History</div>
      <div class="card-body">
        @isset($paymentHistory)
        <form method="GET" action="{{ route('admin.payments') }}" class="row g-2 mb-3">
          <input type="hidden" name="tab" value="history">
          <input type="hidden" name="date_field" value="booking_date">
          <div class="col-md-3">
            <label class="form-label">Date</label>
            <input type="date" name="date" class="form-control" value="{{ request('date', \Carbon\Carbon::today()->toDateString()) }}">
          </div>
          <div class="col-md-3 d-flex align-items-end gap-2">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="{{ route('admin.payments', ['tab' => 'history']) }}" class="btn btn-secondary">Reset</a>
          </div>
        </form>
        <div class="table-responsive">
          <table class="table table-striped align-middle">
            <thead class="table-success">
              <tr>
                <th>#</th>
                <th>Patient</th>
                <th>Service</th>
                <th>Booking Date</th>
                <th>Method</th>
                <th>Reference</th>
                <th>Status</th>
                <th>Queue #</th>
                <th>Settled At</th>
                <th>Confirmed At</th>
              </tr>
            </thead>
            <tbody>
              @forelse($paymentHistory as $h)
                <tr>
                  <td>{{ $h->id }}</td>
                  <td>{{ $h->patient->name ?? 'N/A' }}</td>
                  <td>{{ $h->service->name ?? 'N/A' }}</td>
                  <td>{{ optional($h->booking_date)->format('Y-m-d') }}</td>
                  <td>{{ ucfirst($h->payment_method ?? 'n/a') }}</td>
                  <td>{{ $h->reference_number ?? 'N/A' }}</td>
                  <td><span class="badge text-bg-success">{{ $h->payment_status ?? 'Paid' }}</span></td>
                  <td>{{ $h->queue_number ? '#'.$h->queue_number : '—' }}</td>
                  <td>{{ optional($h->settled_at)->format('Y-m-d H:i') ?? '—' }}</td>
                  <td>{{ optional($h->updated_at)->format('Y-m-d H:i') }}</td>
                </tr>
              @empty
                <tr><td colspan="8" class="text-center">No payment history yet.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
        @else
          <div class="text-muted">No payment history data provided.</div>
        @endisset
      </div>
    </div>
    @endif

    {{-- Pending Additional Hardcopy Requests (hidden on history tab) --}}
    @if(request('tab') !== 'history')
    @isset($pendingHardcopies)
    @if($pendingHardcopies->count())
    <div class="card" id="pendingHardcopiesSection">
      <div class="card-header"><i class="fa-solid fa-file-invoice"></i> Pending Additional Hardcopy Requests</div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-striped align-middle">
            <thead class="table-success">
              <tr>
                <th>#</th>
                <th>Patient</th>
                <th>Result</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Requested At</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @foreach($pendingHardcopies as $hc)
                <tr>
                  <td>{{ $hc->id }}</td>
                  <td>{{ $hc->patient->name ?? 'N/A' }}</td>
                  <td>
                    @if($hc->labResult)
                      @php
                        $path = $hc->labResult->file_path;
                        $publicExists = file_exists(public_path($path));
                        $storageExists = \Illuminate\Support\Facades\Storage::disk('public')->exists($path);
                      @endphp
                      @if($publicExists)
                        <a href="{{ asset($path) }}" target="_blank">Result #{{ $hc->labResult->id }}</a>
                      @elseif($storageExists)
                        <a href="{{ Storage::url($path) }}" target="_blank">Result #{{ $hc->labResult->id }}</a>
                      @else
                        <span class="text-danger">File missing</span>
                      @endif
                    @else
                      <span class="text-muted">Not linked</span>
                    @endif
                  </td>
                  <td>₱{{ number_format($hc->amount_paid, 2) }}</td>
                  <td><span class="badge text-bg-warning">{{ $hc->status }}</span></td>
                  <td>{{ optional($hc->created_at)->format('Y-m-d H:i') }}</td>
                  <td class="d-flex gap-1">
                    <form method="POST" action="{{ route('admin.hardcopy.approve', $hc->id) }}" class="js-approve-hardcopy">
                      @csrf
                      <button class="btn btn-success btn-sm"><i class="fa-solid fa-check"></i></button>
                    </form>
                    <form method="POST" action="{{ route('admin.hardcopy.reject', $hc->id) }}" onsubmit="return confirm('Reject this hardcopy request?');">
                      @csrf
                      <button class="btn btn-danger btn-sm"><i class="fa-solid fa-xmark"></i></button>
                    </form>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
    @endif
    @endisset
    @endif

    {{-- Pending Refunds (grouped) --}}
    @if(request('tab') !== 'history')
    @isset($pendingRefundsGrouped)
    @if($pendingRefundsGrouped->count())
    <div class="card" id="pendingRefundsSection">
      <div class="card-header"><i class="fa-solid fa-rotate-left"></i> Refunds</div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-striped align-middle">
            <thead class="table-success">
              <tr>
                <th>Reference</th>
                <th>Patient</th>
                <th>Service/Services</th>
                <th>Appointment Date</th>
                <th>Refund Amount</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @foreach($pendingRefundsGrouped as $r)
                <tr>
                  <td>{{ $r->base_reference ?? '—' }}</td>
                  <td>{{ $r->patient->name ?? 'N/A' }}</td>
                  <td>{{ !empty($r->services) ? implode(', ', $r->services) : 'N/A' }}</td>
                  <td>{{ optional($r->booking_date)->format('Y-m-d') }}</td>
                  <td>₱{{ number_format($r->refund_amount, 2) }}</td>
                  <td>
                    <button type="button"
                            class="btn btn-primary btn-sm js-open-refund-modal"
                            data-bs-toggle="modal"
                            data-bs-target="#refundModal"
                            data-base-reference="{{ $r->base_reference }}"
                            data-appointment-date="{{ optional($r->booking_date)->format('Y-m-d') }}"
                            data-patient="{{ $r->patient->name ?? '' }}"
                            data-amount="{{ number_format($r->refund_amount, 2) }}">
                      <i class="fa-solid fa-pen-to-square"></i> Process
                    </button>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
    @endif
    @endisset
    @endif

    @if(request('tab') !== 'history')
    <div class="card" id="pendingPaymentsSection">
      <div class="card-header"><i class="fa-solid fa-receipt"></i> Pending Payments</div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-striped align-middle">
            <thead class="table-success">
              <tr>
                <th>Reference</th>
                <th>Patient</th>
                <th>Service/Services</th>
                <th>Booking Date</th>
                <th>Method</th>
                <th>Proof</th>
                <th>Status</th>
                <th>Queue #</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @forelse($pendingPaymentsGrouped as $g)
                <tr>
                  <td>{{ $g->base_reference ?? '—' }}</td>
                  <td>{{ $g->patient->name ?? 'N/A' }}</td>
                  <td>{{ !empty($g->services) ? implode(', ', $g->services) : 'N/A' }}</td>
                  <td>{{ optional($g->booking_date)->format('Y-m-d') }}</td>
                  <td>{{ ucfirst($g->payment_method ?? 'n/a') }}</td>
                  <td>
                    @php
                      $path = ltrim($g->payment_proof ?? '', '/');
                      $publicExists = $path ? file_exists(public_path($path)) : false;
                      $clean = $path ? preg_replace('/^storage\//','', $path) : null;
                      $storageExists = $clean ? \Illuminate\Support\Facades\Storage::disk('public')->exists($clean) : false;
                      $url = null;
                      if ($publicExists) { $url = asset($path); }
                      elseif ($storageExists) { $url = \Illuminate\Support\Facades\Storage::url($clean); }
                    @endphp
                    @if ($url)
                      <a href="{{ $url }}" target="_blank">
                        <img src="{{ $url }}" class="thumb" alt="proof">
                      </a>
                    @else
                      <span class="text-muted">None</span>
                    @endif
                  </td>
                  <td><span class="badge text-bg-warning">{{ $g->payment_status }}</span></td>
                  <td>—</td>
                  <td class="d-flex gap-1">
                    <form method="POST" action="{{ route('admin.payments.approve_group', $g->base_reference) }}" class="js-approve-payment">
                      @csrf
                      <button type="submit" class="btn btn-success btn-sm"><i class="fa-solid fa-check"></i></button>
                    </form>
                    <form method="POST" action="{{ route('admin.payments.reject_group', $g->base_reference) }}" class="js-reject-payment">
                      @csrf
                      <button type="submit" class="btn btn-danger btn-sm"><i class="fa-solid fa-xmark"></i></button>
                    </form>
                  </td>
                </tr>
              @empty
                <tr><td colspan="9" class="text-center">No pending payments.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
    @endif
  </main>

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

            <label for="payment_amount" class="form-label">Payment Amount (PHP)</label>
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
  // User dropdown
  const userMenuBtn = document.getElementById('userMenuBtn');
  const userDropdown = document.getElementById('userDropdown');
  userMenuBtn.addEventListener('click', () => userDropdown.classList.toggle('show'));
  window.addEventListener('click', (e) => {
    if (!userMenuBtn.contains(e.target) && !userDropdown.contains(e.target)) userDropdown.classList.remove('show');
  });

  // Patient Records JS toggles removed

  // Release Date Modal: patient search filter
  (function(){
    const modalEl = document.getElementById('releaseDateModal');
    if (!modalEl) return;

    let originalOptions = [];
    modalEl.addEventListener('shown.bs.modal', () => {
      const selectEl = document.getElementById('release_patient_select');
      const searchEl = document.getElementById('release_patient_search');
      if (!selectEl || !searchEl) return;

      // Cache options once per open
      originalOptions = Array.from(selectEl.options).map(opt => ({ value: opt.value, text: opt.text }));

      const applyFilter = () => {
        const q = (searchEl.value || '').toLowerCase().trim();
        // Rebuild options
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
        // Keep first item selected for accessibility
        if (selectEl.options.length) selectEl.selectedIndex = 0;
      };

      // Bind once per show
      searchEl.removeEventListener('input', applyFilter);
      searchEl.addEventListener('input', applyFilter);
      selectEl.addEventListener('change', () => { searchEl.value = ''; applyFilter(); });
      // Initialize empty state
      applyFilter();
    });
  })();

  // Flash messages via SweetAlert (success/error)
  (function(){
    const sessionSuccess = @json(session('success'));
    const sessionError = @json(session('error'));
    if (sessionSuccess) {
      Swal.fire({
        icon: 'success',
        title: 'Success',
        text: sessionSuccess,
        backdrop: 'rgba(15, 16, 18, 0.45)',
        customClass: { popup: 'hc-swal', title: 'hc-swal-title', confirmButton: 'hc-swal-confirm', cancelButton: 'hc-swal-cancel' },
        buttonsStyling: false,
        confirmButtonText: 'OK'
      });
    } else if (sessionError) {
      Swal.fire({
        icon: 'error',
        title: 'Action failed',
        text: sessionError,
        backdrop: 'rgba(15, 16, 18, 0.45)',
        customClass: { popup: 'hc-swal', title: 'hc-swal-title', confirmButton: 'hc-swal-confirm', cancelButton: 'hc-swal-cancel' },
        buttonsStyling: false,
        confirmButtonText: 'OK'
      });
    }
  })();

  // SweetAlert confirmations for Approve/Reject payment
  (function(){
    const bindSwalConfirm = (selector, {title, text, confirmText, confirmColor}) => {
      document.querySelectorAll(selector).forEach(form => {
        form.addEventListener('submit', function(e){
          e.preventDefault();
          Swal.fire({
            icon: 'question',
            title: title,
            text: text,
            showCancelButton: true,
            confirmButtonText: confirmText,
            cancelButtonText: 'Cancel',
            reverseButtons: true,
            backdrop: 'rgba(15, 16, 18, 0.45)',
            customClass: { popup: 'hc-swal', title: 'hc-swal-title', confirmButton: 'hc-swal-confirm', cancelButton: 'hc-swal-cancel' },
            buttonsStyling: false,
          }).then(result => {
            if (result.isConfirmed) {
              form.submit();
            }
          });
        });
      });
    };

    bindSwalConfirm('.js-approve-payment', {
      title: 'Approve this payment?',
      text: 'The booking will be marked as Paid and the ticket will be emailed to the patient.',
      confirmText: 'Yes, approve',
      confirmColor: '#28a745',
    });
    document.querySelectorAll('.js-approve-hardcopy').forEach(function(form){
      form.addEventListener('submit', function(e){
        e.preventDefault();
        Swal.fire({
          icon: 'question',
          title: 'Approve this hardcopy request?',
          text: 'This will mark the request as Approved and proceed with the additional hardcopy.',
          showCancelButton: true,
          confirmButtonText: 'Yes, approve',
          cancelButtonText: 'Cancel',
          reverseButtons: true,
          backdrop: 'rgba(15, 16, 18, 0.45)',
          customClass: { popup: 'hc-swal', title: 'hc-swal-title', confirmButton: 'hc-swal-confirm', cancelButton: 'hc-swal-cancel' },
          buttonsStyling: false,
        }).then(function(result){
          if (result.isConfirmed) {
            var row = form.closest('tr');
            if (row) {
              row.querySelectorAll('a[target="_blank"]').forEach(function(a){
                var w = window.open(a.href, '_blank');
                if (w) {
                  try { w.focus(); } catch(e){}
                  try { setTimeout(function(){ if (w && !w.closed) w.print(); }, 700); } catch(e){}
                }
              });
            }
            form.submit();
          }
        });
      });
    });
    bindSwalConfirm('.js-reject-payment', { 
      title: 'Reject this payment?',
      text: 'The booking will be set back to Pending and marked as Rejected.',
      confirmText: 'Yes, reject',
      confirmColor: '#dc3545',
    });

  })();
  </script>
  <!-- Refund Modal -->
  <div class="modal fade" id="refundModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <form id="refundModalForm" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title"><i class="fa-solid fa-rotate-left"></i> Process Refund</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="mb-2"><strong>Reference:</strong> <span id="rmRef">—</span></div>
            <div class="mb-2"><strong>Appointment Date:</strong> <span id="rmDate">—</span></div>
            <div class="mb-3"><strong>Refund Amount:</strong> ₱<span id="rmAmt">0.00</span></div>

            <input type="hidden" name="appointment_date" id="rmAppointmentDate">
            <input type="hidden" name="base_reference" id="rmBaseReference">

            <div class="mb-3" id="rmRefGroup">
              <label class="form-label">Refund Reference</label>
              <input type="text" name="refund_reference" id="rmRefundReference" class="form-control" placeholder="Provider refund reference" required>
            </div>
            <div class="mb-3" id="rmProofGroup">
              <label class="form-label">Refund Proof (image)</label>
              <input type="file" name="refund_proof" id="rmRefundProof" class="form-control" accept="image/*" required>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary" id="rmSubmitBtn">Submit</button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <script>
    (function(){
      const modalEl = document.getElementById('refundModal');
      if (!modalEl) return;
      const formEl = document.getElementById('refundModalForm');
      const refSpan = document.getElementById('rmRef');
      const dateSpan = document.getElementById('rmDate');
      const amtSpan = document.getElementById('rmAmt');
      const inpDate = document.getElementById('rmAppointmentDate');
      const inpBase = document.getElementById('rmBaseReference');
      const refGroup = document.getElementById('rmRefGroup');
      const refInput = document.getElementById('rmRefundReference');

      // Open modal and populate
      document.querySelectorAll('.js-open-refund-modal').forEach(btn => {
        btn.addEventListener('click', function(){
          const baseRef = this.getAttribute('data-base-reference') || '';
          const apptDate = this.getAttribute('data-appointment-date') || '';
          const amount = this.getAttribute('data-amount') || '0.00';

          refSpan.textContent = baseRef || '—';
          dateSpan.textContent = apptDate || '—';
          amtSpan.textContent = amount;
          inpDate.value = apptDate;
          inpBase.value = baseRef;

          // Only 'Mark Refunded' action remains
          refGroup.style.display = '';
          refInput.required = true;
          formEl.setAttribute('action', `/admin/refunds/${encodeURIComponent(baseRef)}/mark-refunded`);
        });
      });

      // SweetAlert confirm on submit
      formEl.addEventListener('submit', function(e){
        if (typeof Swal === 'undefined') return; // fallback: submit
        e.preventDefault();
        const act = 'Refunded';
        const txt = 'This will set the refund status to Refunded and email the patient.';
        Swal.fire({
          icon: 'question',
          title: `Confirm ${act}?`,
          text: txt,
          showCancelButton: true,
          confirmButtonText: 'Yes, proceed',
          cancelButtonText: 'Cancel',
          reverseButtons: true,
          backdrop: 'rgba(15, 16, 18, 0.45)'
        }).then(res => { if (res.isConfirmed) formEl.submit(); });
      });
    })();
  </script>
</body>
</html>
