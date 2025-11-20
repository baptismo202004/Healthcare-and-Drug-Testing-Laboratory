<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Reschedule Requests</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet" />
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
    :root { --primary:#6ECB34; --primary-dark:#559C28; --secondary:#f9fafb; --dark-bg:#1F2937; --dark-card:#374151; --text-light:#fff; --text-dark:#1F2937; }
    body { margin:0; font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif; background:var(--secondary); color:var(--text-dark); display:flex; min-height:100vh; }
    aside { background:var(--dark-bg); color:var(--text-light); width:320px; padding:20px; display:flex; flex-direction:column; position:fixed; top:0; left:0; height:100vh; overflow-y:auto; z-index:11; }
    aside h2 { margin:0 0 20px; text-align:center; color:var(--primary); font-size:1.4rem; }
    .btn-custom { background-color:var(--primary); color:#fff !important; border:none; transition:background .3s, transform .2s; }
    .btn-custom:hover { background-color:var(--primary-dark); transform: translateY(-2px); }
    .btn-custom.active { background-color:var(--primary-dark); box-shadow:0 0 8px rgba(0,0,0,.3); }
    header { position:fixed; top:0; left:320px; right:0; background:#fff; border-bottom:1px solid #ddd; padding:15px 25px; display:flex; justify-content:space-between; align-items:center; z-index:10; }
    body.dark-mode header { background: var(--dark-card); border-color: #444; }
    main { flex-grow:1; padding:100px 40px 40px; margin-left:320px; }
    .user-menu { position: relative; cursor: pointer; }
    .user-menu button { background: none; border: none; color: inherit; font: inherit; display: flex; align-items: center; gap: 8px; cursor: pointer; }
    .dropdown { position: absolute; right: 0; top: 120%; background: #fff; border: 1px solid #ddd; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); display: none; min-width: 150px; z-index: 20; }
    .dropdown a { display: block; padding: 10px 15px; color: var(--text-dark); text-decoration: none; transition: background 0.2s; }
    body.dark-mode .dropdown { background: var(--dark-card); border-color: #444; }
    .dropdown a:hover { background: var(--primary); color: #fff; }
    .dropdown.show { display: block; }

    /* Modern green dashboard overrides */
    body { font-family: 'Inter', sans-serif; background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 50%, #bbf7d0 100%); position: relative; overflow-x: hidden; }
    body::before, body::after { content: ''; position: fixed; border-radius: 50%; filter: blur(100px); opacity: 0.3; z-index: 0; animation: float 20s infinite ease-in-out; }
    body::before { width: 500px; height: 500px; background: linear-gradient(135deg, #10b981, #34d399); top: -250px; right: -250px; }
    body::after { width: 400px; height: 400px; background: linear-gradient(135deg, #6ee7b7, #a7f3d0); bottom: -200px; left: -200px; animation-delay: -10s; }
    @keyframes float { 0%, 100% { transform: translate(0, 0) rotate(0deg); } 33% { transform: translate(30px, -30px) rotate(120deg); } 66% { transform: translate(-20px, 20px) rotate(240deg); } }

    aside { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(20px); color: #0f172a; width: 320px; padding: 30px 18px; border-right: 1px solid rgba(16, 185, 129, 0.1); box-shadow: 4px 0 30px rgba(0,0,0,0.05); }
    aside h2 { margin: 0 0 35px; text-align: center; color: #10b981; font-size: 1.5rem; font-weight: 900; letter-spacing: -0.5px; padding-bottom: 25px; border-bottom: 2px solid rgba(16, 185, 129, 0.2); display: flex; align-items: center; justify-content: center; gap: 12px; line-height: 1.3; }
    aside p.fw-bold { color: #64748b; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 1px; margin: 20px 0 10px; font-weight: 700; padding: 0 4px; }

    .btn-custom { background: transparent; color: #64748b !important; border: none; transition: all 0.3s cubic-bezier(0.4,0,0.2,1); display: flex; align-items: center; gap: 12px; padding: 14px 16px; margin-bottom: 6px; border-radius: 12px; font-weight: 500; font-size: 0.9rem; position: relative; overflow: hidden; text-align: left; white-space: normal; min-height: 48px; }
    .btn-custom::before { content: ''; position: absolute; left: 0; top: 0; height: 100%; width: 4px; background: #10b981; transform: scaleY(0); transition: transform 0.3s ease; border-radius: 0 4px 4px 0; }
    .btn-custom:hover { background: rgba(16,185,129,0.1); color: #10b981 !important; transform: translateX(4px); }
    .btn-custom:hover::before, .btn-custom.active::before { transform: scaleY(1); }
    .btn-custom.active { background: linear-gradient(135deg, rgba(16,185,129,0.15), rgba(52,211,153,0.1)); color: #10b981 !important; font-weight: 600; box-shadow: 0 4px 12px rgba(16,185,129,0.15); }
    .btn-custom i { font-size: 1.15rem; width: 22px; text-align: center; flex-shrink: 0; }
    .btn-custom > span { flex: 1; display: flex; align-items: center; gap: 12px; }
    .btn-custom > span > span { flex: 1; }
    .btn-custom[data-bs-toggle="collapse"] { justify-content: space-between; }
    .btn-custom[data-bs-toggle="collapse"] .fa-chevron-down { transition: transform 0.3s ease; font-size: 0.8rem; margin-left: auto; }
    .btn-custom[data-bs-toggle="collapse"]:not(.collapsed) .fa-chevron-down { transform: rotate(180deg); }

    header { left: 320px; background: rgba(255,255,255,0.8); backdrop-filter: blur(20px); border-bottom: 1px solid rgba(16,185,129,0.1); padding: 20px 40px; box-shadow: 0 4px 30px rgba(0,0,0,0.05); z-index: 900; }
    main { margin-left: 320px; }
    .card { background: rgba(255,255,255,0.8); backdrop-filter: blur(20px); border-radius: 24px; border: 1px solid rgba(16,185,129,0.1); box-shadow: 0 20px 60px rgba(0,0,0,0.08); overflow: hidden; }
    .card-header { background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: #fff; padding: 24px 30px; font-size: 1.2rem; font-weight: 700; border: none; text-align: left; }
    .card-body { padding: 30px; }
    .form-label { font-weight: 600; margin-bottom: 10px; color: #0f172a; }
    .form-control, .form-select { border: 2px solid rgba(16,185,129,0.2); border-radius: 12px; background: rgba(255,255,255,0.5); }
    .form-control:focus, .form-select:focus { border-color: #10b981; box-shadow: 0 0 0 4px rgba(16,185,129,0.1); }
    .btn { border-radius: 12px; font-weight: 600; transition: all 0.3s ease; }
    .btn-primary { background: linear-gradient(135deg, #10b981, #059669); border: none; box-shadow: 0 4px 12px rgba(16,185,129,0.3); }
    .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(16,185,129,0.4); }
    .btn-secondary { background: #e5e7eb; color: #374151; border: none; }
    .btn-secondary:hover { background: #d1d5db; transform: translateY(-2px); }

    /* Modal Styling to match Admin Dashboard */
    .modal-content {
      border: none;
      border-radius: 24px;
      overflow: hidden;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
    }
    .modal-header {
      background: linear-gradient(135deg, #10b981 0%, #059669 100%);
      color: white;
      border: none;
      padding: 24px 30px;
    }
    .modal-title { font-size: 1.3rem; font-weight: 700; }
    .modal-body { padding: 30px; }
    .modal-footer { padding: 20px 30px; border: none; }
    .btn-close { filter: brightness(0) invert(1); }
    .user-menu button { background: linear-gradient(135deg, #10b981 0%, #059669 100%); border: none; color: white; display: flex; align-items: center; gap: 10px; padding: 12px 20px; border-radius: 12px; font-weight: 600; box-shadow: 0 4px 15px rgba(16,185,129,0.3); }
    .user-menu button:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(16,185,129,0.4); }
    @media (max-width: 768px) { aside { width: 240px; padding: 25px 14px; } header { left: 240px; padding: 15px 20px; } main { margin-left: 240px; padding: 90px 20px 20px; } }

    /* Modern green table styling */
    .table-modern {
      --tbl-bg: rgba(255,255,255,0.8);
      --tbl-border: rgba(16,185,129,0.15);
      --tbl-hover: rgba(16,185,129,0.08);
      background: var(--tbl-bg);
      border-collapse: separate;
      border-spacing: 0;
      border: 1px solid var(--tbl-border);
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 8px 24px rgba(0,0,0,0.06);
    }
    .table-modern thead th {
      background: linear-gradient(135deg, #10b981 0%, #059669 100%);
      color: #fff;
      border: none !important;
      padding: 14px 16px;
      font-weight: 700;
      letter-spacing: .2px;
    }
    .table-modern tbody td {
      background: rgba(255,255,255,0.6);
      border-color: var(--tbl-border) !important;
      padding: 14px 16px;
      vertical-align: middle;
    }
    .table-modern tbody tr:hover td { background: var(--tbl-hover); }
    .table-modern tbody tr:last-child td:first-child { border-bottom-left-radius: 16px; }
    .table-modern tbody tr:last-child td:last-child { border-bottom-right-radius: 16px; }
    .table-modern .btn { border-radius: 10px; }
    .table-modern .btn-success { background: linear-gradient(135deg,#10b981,#059669); border: none; }
    .table-modern .btn-danger { background: linear-gradient(135deg,#ef4444,#dc2626); border: none; }
    .table-modern .badge { padding: .55em .75em; border-radius: 10px; font-weight: 700; }
    body.dark-mode .table-modern { --tbl-bg: rgba(30,41,59,0.7); --tbl-border: rgba(16,185,129,0.25); --tbl-hover: rgba(16,185,129,0.12); }
    body.dark-mode .table-modern tbody td { background: rgba(30,41,59,0.6); color: #e5e7eb; }

    .swal-success-popup { background: linear-gradient(135deg, #ffffff, #f0fff4); border-radius: 16px; padding: 22px 26px; color: #0f172a; box-shadow: 0 18px 45px rgba(86, 204, 52, 0.25); }
    .swal-error-popup { background: linear-gradient(135deg, #fff5f5, #fee2e2); border-radius: 16px; padding: 22px 26px; color: #0f172a; box-shadow: 0 18px 45px rgba(239, 68, 68, 0.25); }
    .swal-success-title { font-size: 1.1rem; font-weight: 800; color: #059669; letter-spacing: .2px; }
    .swal-error-title { font-size: 1.1rem; font-weight: 800; color: #dc2626; letter-spacing: .2px; }
  </style>
</head>
<body>
  <aside>
    <h2><i class="fa-solid fa-screwdriver-wrench"></i> Admin Functions</h2>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-custom w-100 mb-3 {{ Request::routeIs('admin.dashboard') ? 'active' : '' }}">
      <i class="fa-solid fa-gauge"></i> Dashboard
    </a>

    @php $patientMenuOpen = Request::routeIs('admin.new_patient') || Request::routeIs('admin.old_patient'); @endphp
    <button class="btn btn-custom w-100 mb-2 d-flex justify-content-between align-items-center" type="button" data-bs-toggle="collapse" data-bs-target="#patientServicesMenu" aria-expanded="{{ $patientMenuOpen ? 'true' : 'false' }}" aria-controls="patientServicesMenu">
      <span><i class="fa-solid fa-user-gear"></i> Register/ Manage Patients</span>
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

    <button class="btn btn-custom w-100 mb-2 d-flex justify-content-between align-items-center" type="button" data-bs-toggle="collapse" data-bs-target="#staffServicesMenu" aria-expanded="false" aria-controls="staffServicesMenu">
      <span><i class="fa-solid fa-id-badge"></i> Staff Registration & Management</span>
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
    <button class="btn btn-custom w-100 mb-2" data-bs-toggle="modal" data-bs-target="#releaseDateModal"><i class="fa-solid fa-calendar-days"></i> Set Release Date</button>
    <button class="btn btn-custom w-100 mb-2" data-bs-toggle="modal" data-bs-target="#additionalCopyModal"><i class="fa-solid fa-file-invoice"></i> Request Additional Hardcopy</button>

    <p class="fw-bold mb-2">Lab Results Management</p>
    <a href="{{ route('admin.lab_results.index') }}" class="btn btn-custom w-100 mb-2 {{ Request::routeIs('admin.lab_results.*') ? 'active' : '' }}"><i class="fa-solid fa-vials"></i> Manage Lab Results</a>
    <a href="{{ route('admin.services.index') }}" class="btn btn-custom w-100 mb-3 {{ Request::routeIs('admin.services.index') ? 'active' : '' }}"><i class="fa-solid fa-flask"></i> Manage Lab Services</a>

    <button class="btn btn-custom w-100 mb-2 d-flex justify-content-between align-items-center" type="button" data-bs-toggle="collapse" data-bs-target="#paymentsMenu" aria-expanded="false" aria-controls="paymentsMenu">
      <span><i class="fa-solid fa-id-badge"></i> Payments</span>
      <i class="fa-solid fa-chevron-down"></i>
    </button>
    <div id="paymentsMenu" class="collapse">
      <a href="{{ route('admin.payments') }}" class="btn btn-custom w-100 mb-2 {{ Request::routeIs('admin.payments') && request('tab') !== 'history' ? 'active' : '' }}"><i class="fa-solid fa-receipt"></i> Confirm Payments</a>
      <a href="{{ route('admin.payments', ['tab' => 'history']) }}" class="btn btn-custom w-100 mb-3 {{ Request::routeIs('admin.payments') && request('tab') === 'history' ? 'active' : '' }}"><i class="fa-solid fa-clock-rotate-left"></i> Payment History</a>
      <a href="{{ route('admin.cashier.settle_form') }}" class="btn btn-custom w-100 mb-3 {{ Request::routeIs('admin.cashier.settle_form') ? 'active' : '' }}"><i class="fa-solid fa-cash-register"></i> Cashier Settlement</a>
    </div>
    <a href="{{ route('admin.reschedules.index') }}" class="btn btn-custom w-100 mb-3 {{ Request::routeIs('admin.reschedules.index') ? 'active' : '' }}"><i class="fa-solid fa-calendar-day"></i> Reschedule Requests</a>
  </aside>

  <header>
    <h3>Reschedule Requests</h3>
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

  <main>
  <div class="container py-4">
    <div class="d-flex align-items-center justify-content-between mb-3">
      <h3 class="mb-0">Reschedule Requests</h3>
    </div>

    @if (session('success'))
      <div class="alert alert-success js-removable-alert">{{ session('success') }}</div>
    @endif
    @if (session('error'))
      <div class="alert alert-danger js-removable-alert">{{ session('error') }}</div>
    @endif

    <div class="card">
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-striped align-middle">
            <thead class="table-success">
              <tr>
                <th>#</th>
                <th>Patient</th>
                <th>Base Reference</th>
                <th>From Date</th>
                <th>Requested New Date</th>
                <th>Status</th>
                <th>Reason</th>
                <th>Submitted</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($requests as $i => $r)
                <tr>
                  <td>{{ $i + 1 }}</td>
                  <td>
                    <div class="fw-semibold">{{ $r->patient_name ?? 'Patient' }}</div>
                    <div class="small text-muted">{{ $r->patient_email }}</div>
                  </td>
                  <td>{{ $r->base_reference }}</td>
                  <td>{{ \Carbon\Carbon::parse($r->from_date)->format('M d, Y') }}</td>
                  <td>{{ \Carbon\Carbon::parse($r->new_date)->format('M d, Y') }}</td>
                  <td>
                    @php $badge = match (strtolower($r->status)) { 'pending' => 'warning text-dark', 'approved' => 'success', 'rejected' => 'danger', default => 'secondary' }; @endphp
                    <span class="badge bg-{{ $badge }}">{{ ucfirst($r->status) }}</span>
                  </td>
                  <td style="max-width: 260px;">{{ $r->reason }}</td>
                  <td>{{ \Carbon\Carbon::parse($r->created_at)->format('M d, Y h:i A') }}</td>
                  <td>
                    @if (strtolower($r->status) === 'pending')
                      <div class="d-flex gap-2">
                        <form method="POST" action="{{ route('admin.reschedules.approve', $r->id) }}">
                          @csrf
                          <button class="btn btn-success btn-sm">Approve</button>
                        </form>
                        <form method="POST" action="{{ route('admin.reschedules.reject', $r->id) }}">
                          @csrf
                          <button class="btn btn-danger btn-sm">Reject</button>
                        </form>
                      </div>
                    @else
                      <span class="text-muted">—</span>
                    @endif
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="9" class="text-center text-muted">No reschedule requests yet.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  </main>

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

  <div class="modal fade" id="releaseDateModal" tabindex="-1" aria-labelledby="releaseDateModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <form action="{{ route('admin.lab_results.setReleaseDate') }}" method="POST">
        @csrf
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="releaseDateModalLabel">Set Release Date</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <label for="release_patient_search" class="form-label">Search Patient</label>
            <input type="text" id="release_patient_search" class="form-control mb-2" placeholder="Type to filter patients by name">
            @php $patientsList = isset($patients) ? $patients : collect([]); @endphp
            @php $patientNames = []; foreach($patientsList as $p){ $patientNames[] = is_object($p) ? $p->name : ($p['name'] ?? ''); } @endphp
            <label for="release_patient_select" class="form-label">Select Patient</label>
            <select name="patient_name" id="release_patient_select" class="form-control" required></select>
            <div class="alert alert-info mt-3 d-none" role="alert">Release date will be set automatically (next day; weekends and configured holidays skipped). Please set the time below.</div>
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

  <div class="modal fade" id="additionalCopyModal" tabindex="-1" aria-labelledby="additionalCopyModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <form method="POST" action="{{ route('admin.request_additional_hardcopy') }}">
        @csrf
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="additionalCopyModalLabel">Request Additional Hardcopy</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <label for="hardcopy_patient_id" class="form-label">Select Patient</label>
            <select name="patient_id" id="hardcopy_patient_id" class="form-select" required>
              <option value="">-- Select Patient --</option>
              @foreach($patientsList as $p)
                <option value="{{ is_object($p) ? $p->id : $p['id'] ?? '' }}">{{ is_object($p) ? ($p->id.' - '.$p->name) : (($p['id'] ?? '').' - '.($p['name'] ?? '')) }}</option>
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
    document.addEventListener('DOMContentLoaded', function(){
      var removable = document.querySelectorAll('.js-removable-alert');
      removable.forEach(function(el){ el.parentNode && el.parentNode.removeChild(el); });

      var successMsg = @json(session('success'));
      var errorMsg = @json(session('error'));
      var validationErrors = @json($errors->any() ? $errors->all() : []);

      if (successMsg) {
        Swal.fire({
          icon: 'success',
          iconHtml: '<i class="fa-solid fa-circle-check"></i>',
          title: 'Success',
          text: successMsg,
          timer: 2200,
          timerProgressBar: true,
          showConfirmButton: false,
          backdrop: 'rgba(15, 16, 18, 0.45)',
          buttonsStyling: false,
          customClass: { popup: 'swal-success-popup', title: 'swal-success-title' },
          showClass: { popup: 'animate__animated animate__fadeInDown' },
          hideClass: { popup: 'animate__animated animate__fadeOutUp' }
        });
      }

      if (errorMsg) {
        Swal.fire({
          icon: 'error',
          iconHtml: '<i class="fa-solid fa-circle-xmark"></i>',
          title: 'Error',
          text: errorMsg,
          confirmButtonText: 'Close',
          backdrop: 'rgba(15, 16, 18, 0.45)',
          buttonsStyling: false,
          customClass: { popup: 'swal-error-popup', title: 'swal-error-title', confirmButton: 'btn btn-danger' },
          showClass: { popup: 'animate__animated animate__fadeInDown' },
          hideClass: { popup: 'animate__animated animate__fadeOutUp' }
        });
      }

      if (Array.isArray(validationErrors) && validationErrors.length) {
        var listHtml = '<ul style="text-align:left;margin:0;padding-left:18px;">' + validationErrors.map(function(e){ return '<li>' + e + '</li>'; }).join('') + '</ul>';
        Swal.fire({
          icon: 'error',
          iconHtml: '<i class="fa-solid fa-circle-xmark"></i>',
          title: 'Please fix the following',
          html: listHtml,
          confirmButtonText: 'Close',
          backdrop: 'rgba(15, 16, 18, 0.45)',
          buttonsStyling: false,
          customClass: { popup: 'swal-error-popup', title: 'swal-error-title', confirmButton: 'btn btn-danger' },
          showClass: { popup: 'animate__animated animate__fadeInDown' },
          hideClass: { popup: 'animate__animated animate__fadeOutUp' }
        });
      }
    });
  </script>
  <script>
    (function(){
      var userMenuBtn = document.getElementById('userMenuBtn');
      var userDropdown = document.getElementById('userDropdown');
      if (userMenuBtn && userDropdown) {
        userMenuBtn.addEventListener('click', function(){ userDropdown.classList.toggle('show'); });
        window.addEventListener('click', function(e){ if (!userMenuBtn.contains(e.target) && !userDropdown.contains(e.target)) userDropdown.classList.remove('show'); });
      }
    })();

    (function(){
      var modalEl = document.getElementById('releaseDateModal');
      if (!modalEl) return;
      var allNames = @json($patientNames ?? []);
      var searchEl = modalEl.querySelector('#release_patient_search');
      var selectEl = modalEl.querySelector('#release_patient_select');

      function renderOptions(names){
        if (!selectEl) return;
        selectEl.innerHTML = '';
        names.forEach(function(n){
          var opt = document.createElement('option');
          opt.value = n;
          opt.textContent = n;
          selectEl.appendChild(opt);
        });
      }

      modalEl.addEventListener('shown.bs.modal', function(){
        if (searchEl) searchEl.value = '';
        renderOptions([]);
        if (searchEl) searchEl.focus();
      });

      if (searchEl) {
        searchEl.addEventListener('input', function(){
          var q = (this.value || '').toLowerCase().trim();
          if (!q) { renderOptions([]); return; }
          var filtered = allNames.filter(function(n){ return (n||'').toLowerCase().includes(q); });
          renderOptions(filtered);
        });
      }
      if (selectEl) { selectEl.addEventListener('change', function(){ if (searchEl) searchEl.value = ''; renderOptions([]); }); }
    })();
  </script>
</body>
</html>
