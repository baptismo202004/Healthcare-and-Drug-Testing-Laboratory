<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Lab Services - Admin</title>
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
    body { margin:0; font-family: 'Inter', sans-serif; background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 50%, #bbf7d0 100%); color:var(--text-dark); display:flex; min-height:100vh; position: relative; overflow-x: hidden; }
    body::before, body::after { content: ''; position: fixed; border-radius: 50%; filter: blur(100px); opacity: 0.3; z-index: 0; animation: float 20s infinite ease-in-out; }
    body::before { width: 500px; height: 500px; background: linear-gradient(135deg, #10b981, #34d399); top: -250px; right: -250px; }
    body::after { width: 400px; height: 400px; background: linear-gradient(135deg, #6ee7b7, #a7f3d0); bottom: -200px; left: -200px; animation-delay: -10s; }
    @keyframes float { 0%, 100% { transform: translate(0, 0) rotate(0deg); } 33% { transform: translate(30px, -30px) rotate(120deg); } 66% { transform: translate(-20px, 20px) rotate(240deg); } }
    aside { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(20px); color: var(--dark); width: 320px; padding: 30px 18px; display: flex; flex-direction: column; position: fixed; top: 0; left: 0; height: 100vh; overflow-y: auto; overflow-x: hidden; z-index: 1000; border-right: 1px solid rgba(16, 185, 129, 0.1); box-shadow: 4px 0 30px rgba(0, 0, 0, 0.05); }
    body.dark-mode aside { background: rgba(15, 23, 42, 0.8); border-right: 1px solid rgba(16, 185, 129, 0.2); color: var(--text-light); }
    aside h2 { margin: 0 0 35px; text-align: center; color: var(--primary); font-size: 1.5rem; font-weight: 900; letter-spacing: -0.5px; padding-bottom: 25px; border-bottom: 2px solid rgba(16, 185, 129, 0.2); display: flex; align-items: center; justify-content: center; gap: 12px; line-height: 1.3; }
    aside p.fw-bold { color: var(--gray); font-size: 0.7rem; text-transform: uppercase; letter-spacing: 1px; margin: 20px 0 10px; font-weight: 700; padding: 0 4px; }
    body.dark-mode aside p.fw-bold { color: #94a3b8; }
    .btn-custom { background: transparent; color: var(--gray) !important; border: none; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); display: flex; align-items: center; gap: 12px; padding: 14px 16px; margin-bottom: 6px; border-radius: 12px; font-weight: 500; font-size: 0.9rem; position: relative; overflow: hidden; text-align: left; text-decoration: none; white-space: normal; line-height: 1.4; min-height: 48px; }
    .btn-custom::before { content: ''; position: absolute; left: 0; top: 0; height: 100%; width: 4px; background: var(--primary); transform: scaleY(0); transition: transform 0.3s ease; border-radius: 0 4px 4px 0; }
    .btn-custom:hover { background: rgba(16, 185, 129, 0.1); color: var(--primary) !important; transform: translateX(4px); }
    .btn-custom:hover::before { transform: scaleY(1); }
    .btn-custom.active { background: linear-gradient(135deg, rgba(16, 185, 129, 0.15), rgba(52, 211, 153, 0.1)); color: var(--primary) !important; font-weight: 600; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.15); }
    .btn-custom.active::before { transform: scaleY(1); }
    .btn-custom i { font-size: 1.15rem; width: 22px; text-align: center; flex-shrink: 0; }
    .btn-custom > span { flex: 1; display: flex; align-items: center; gap: 12px; word-break: break-word; }
    .btn-custom > span > span { flex: 1; }
    .btn-custom[data-bs-toggle="collapse"] { justify-content: space-between; }
    .btn-custom[data-bs-toggle="collapse"] .fa-chevron-down { transition: transform 0.3s ease; font-size: 0.8rem; flex-shrink: 0; margin-left: auto; }
    .btn-custom[data-bs-toggle="collapse"]:not(.collapsed) .fa-chevron-down { transform: rotate(180deg); }
    .user-menu { position: relative; }
    .user-menu button { background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); border: none; color: white; font: inherit; display: flex; align-items: center; gap: 10px; cursor: pointer; padding: 12px 20px; border-radius: 12px; font-weight: 600; font-size: 0.9rem; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3); }
    .user-menu button:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4); }
    .dropdown { position: absolute; right: 0; top: 120%; background: #fff; border: 1px solid #ddd; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); display: none; min-width: 150px; z-index: 20; }
    .dropdown a { display: block; padding: 10px 15px; color: var(--text-dark); text-decoration: none; transition: background 0.2s; }
    .dropdown a:hover { background: var(--primary); color: #fff; }
    .dropdown.show { display: block; }
    header { position: fixed; top: 0; left: 320px; right: 0; background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(20px); border-bottom: 1px solid rgba(16, 185, 129, 0.1); padding: 20px 40px; display: flex; justify-content: space-between; align-items: center; z-index: 900; box-shadow: 0 4px 30px rgba(0, 0, 0, 0.05); }
    main { flex-grow:1; padding:100px 40px 40px; margin-left:320px; position: relative; z-index: 1; background: transparent; }
    .card { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(20px); border-radius: 24px; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08); margin-bottom: 30px; border: 1px solid rgba(16, 185, 129, 0.1); overflow: hidden; }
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
    .modal { z-index: 2000; }
    .modal-backdrop { z-index: 1990; }
    .btn-close { filter: brightness(0) invert(1); }
    @media (max-width: 768px) { aside { width: 240px; padding: 25px 14px; } header { left: 240px; padding: 15px 20px; } main { margin-left: 240px; padding: 90px 20px 20px; } }
    .swal-success-popup { background: linear-gradient(135deg, #ffffff, #f0fff4); border-radius: 16px; padding: 22px 26px; color: var(--text-dark); box-shadow: 0 18px 45px rgba(86, 204, 52, 0.25); }
    .swal-error-popup { background: linear-gradient(135deg, #fff5f5, #fee2e2); border-radius: 16px; padding: 22px 26px; color: var(--text-dark); box-shadow: 0 18px 45px rgba(239, 68, 68, 0.25); }
    .swal-success-title { font-size: 1.1rem; font-weight: 800; color: var(--primary-dark); letter-spacing: .2px; }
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

  <header>
    <h3>Manage Lab Services</h3>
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

  <main id="main-content">
    

    <div class="card">
      <div class="card-header"><i class="fa-solid fa-plus"></i> Add New Service</div>
      <div class="card-body">
        <form method="POST" action="{{ route('admin.services.store') }}" class="row g-2">
          @csrf
          <div class="col-md-4">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" required>
          </div>
          <div class="col-md-3">
            <label class="form-label">Price (PHP)</label>
            <input type="number" name="price" class="form-control" min="0" step="0.01" required>
          </div>
          <div class="col-md-3">
            <label class="form-label">Category</label>
            <input type="text" name="category" class="form-control" required>
          </div>
          <div class="col-md-2 d-flex align-items-end">
            <button class="btn btn-primary w-100" type="submit">Add</button>
          </div>
        </form>
      </div>
    </div>

    <div class="card">
      <div class="card-header"><i class="fa-solid fa-list"></i> Services</div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-striped align-middle">
            <thead class="table-success">
              <tr>
                <th>#</th>
                <th>Name</th>
                <th>Price</th>
                <th>Category</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @forelse($services as $svc)
                <tr>
                  <td>{{ $svc->id }}</td>
                  <td>{{ $svc->name }}</td>
                  <td class="text-end">₱{{ number_format($svc->price, 2) }}</td>
                  <td>{{ $svc->category }}</td>
                  <td class="d-flex gap-1">
                    <button type="button"
                            class="btn btn-primary btn-sm js-edit-service"
                            title="Edit"
                            data-id="{{ $svc->id }}"
                            data-name="{{ $svc->name }}"
                            data-price="{{ $svc->price }}"
                            data-category="{{ $svc->category }}">
                      <i class="fa-solid fa-pen"></i>
                    </button>
                    <form method="POST" action="{{ route('admin.services.destroy', $svc->id) }}" class="js-delete-service" data-name="{{ $svc->name }}">
                      @csrf
                      @method('DELETE')
                      <button class="btn btn-danger btn-sm" title="Delete"><i class="fa-solid fa-trash"></i></button>
                    </form>
                  </td>
                </tr>
              @empty
                <tr><td colspan="5" class="text-center">No services found.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </main>
  
  <div class="modal fade" id="editServiceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title"><i class="fa-solid fa-pen"></i> Edit Service</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="editServiceForm" method="POST" action="">
          @csrf
          
          @method('PUT')
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label">Name</label>
              <input type="text" class="form-control" name="name" id="esName" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Price (PHP)</label>
              <input type="number" class="form-control" name="price" id="esPrice" min="0" step="0.01" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Category</label>
              <input type="text" class="form-control" name="category" id="esCategory" required>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary">Save changes</button>
          </div>
        </form>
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
            <label for="release_patient_select" class="form-label">Select Patient</label>
            @php
              $namesSource = isset($patients)
                ? (is_object($patients) && method_exists($patients, 'pluck')
                    ? $patients->pluck('name')
                    : collect($patients)->pluck('name'))
                : \App\Models\Patient::orderBy('name')->pluck('name');
              $patientNames = ($namesSource ? $namesSource->filter()->unique()->values()->toArray() : []);
            @endphp
            <select name="patient_name" id="release_patient_select" class="form-control" required></select>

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
            @php $patientsList = isset($patients) ? $patients : (\App\Models\Patient::select('id','name')->orderBy('name')->get() ?? collect([])); @endphp
            <select name="patient_id" id="patient_id" class="form-select" required>
              <option value="">-- Select Patient --</option>
              @foreach($patientsList as $p)
                <option value="{{ is_object($p) ? $p->id : ($p['id'] ?? '') }}">{{ is_object($p) ? ($p->id.' - '.$p->name) : (($p['id'] ?? '').' - '.($p['name'] ?? '')) }}</option>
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
  
  <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content" style="border: none; border-radius: 20px; overflow: hidden;">
        <div class="modal-header" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); color: white; border: none; padding: 30px; text-align: center; display: block;">
          <div style="margin-bottom: 15px;"><i class="fa-solid fa-right-from-bracket" style="font-size: 3rem; opacity: 0.9;"></i></div>
          <h5 class="modal-title" id="logoutModalLabel" style="font-size: 1.5rem; font-weight: 700; margin: 0;">Confirm Logout</h5>
        </div>
        <div class="modal-body text-center" style="padding: 35px 30px;">
          <p style="font-size: 1.05rem; color: var(--gray); margin: 0; line-height: 1.6;">Are you sure you want to log out?</p>
        </div>
        <div class="modal-footer" style="border: none; padding: 20px 30px 30px; gap: 12px; justify-content: center;">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="padding: 12px 30px; border-radius: 12px; font-weight: 600; min-width: 120px;"><i class="fa-solid fa-xmark"></i> Cancel</button>
          <form action="{{ route('staff.logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-danger" style="padding: 12px 30px; border-radius: 12px; font-weight: 600; min-width: 120px; background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); border: none;"><i class="fa-solid fa-right-from-bracket"></i> Logout</button>
          </form>
        </div>
      </div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    (function(){
        const modalEl = document.getElementById('editServiceModal');
        if (!modalEl) return;

        const formEl = document.getElementById('editServiceForm');
        const nameEl = document.getElementById('esName');
        const priceEl = document.getElementById('esPrice');
        const categoryEl = document.getElementById('esCategory');
        const baseUpdateUrl = "{{ url('admin/services') }}";

        const editModal = new bootstrap.Modal(modalEl);
        modalEl.addEventListener('shown.bs.modal', function(){
            if (nameEl) { nameEl.focus(); }
        });

        document.getElementById('main-content').addEventListener('click', function(event) {
            let target = event.target;
            let button = target.closest('.js-edit-service');
            
            if (button) {
                const id = button.getAttribute('data-id');
                const name = button.getAttribute('data-name');
                const price = button.getAttribute('data-price');
                const category = button.getAttribute('data-category');

                if (formEl) {
                    formEl.action = `${baseUpdateUrl}/${id}`;
                }
                if (nameEl) {
                    nameEl.value = name || '';
                }
                if (priceEl) {
                    priceEl.value = price || '';
                }
                if (categoryEl) {
                    categoryEl.value = category || '';
                }

                editModal.show();
            }
        });
    })();
</script>

  <script>
    (function(){
      const userMenuBtn = document.getElementById('userMenuBtn');
      const userDropdown = document.getElementById('userDropdown');
      if (userMenuBtn && userDropdown) {
        userMenuBtn.addEventListener('click', function(){
          userDropdown.classList.toggle('show');
        });
        window.addEventListener('click', function(e){
          if (!userMenuBtn.contains(e.target) && !userDropdown.contains(e.target)) {
            userDropdown.classList.remove('show');
          }
        });
      }
    })();
  </script>

  <script>
    (function(){
      document.querySelectorAll('.js-delete-service').forEach(function(form){
        form.addEventListener('submit', function(e){
          e.preventDefault();
          var svcName = form.getAttribute('data-name') || 'this service';
          if (typeof Swal === 'undefined') { return form.submit(); }
          Swal.fire({
            icon: 'warning',
            iconHtml: '<i class="fa-solid fa-trash"></i>',
            title: 'Delete service?',
            text: 'This will permanently remove ' + svcName + '.',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete',
            cancelButtonText: 'Cancel',
            reverseButtons: true,
            backdrop: 'rgba(15, 16, 18, 0.45)',
            buttonsStyling: false,
            customClass: {
              popup: 'swal-error-popup',
              title: 'swal-error-title',
              confirmButton: 'btn btn-danger',
              cancelButton: 'btn btn-secondary'
            },
            showClass: { popup: 'animate__animated animate__fadeInDown' },
            hideClass: { popup: 'animate__animated animate__fadeOutUp' }
          }).then(function(result){
            if (result.isConfirmed) form.submit();
          });
        });
      });
    })();
  </script>

  <script>
    (function(){
      var modalEl = document.getElementById('releaseDateModal');
      if (!modalEl) return;
      var allNames = @json($patientNames ?? []);
      var searchEl = modalEl.querySelector('#release_patient_search');
      var selectEl = modalEl.querySelector('#release_patient_select');

      function renderOptions(names){
        if (!selectEl) return;
        selectEl.innerHTML = '';
        if (!names || !names.length) return;
        names.forEach(function(n, idx){
          if (!n) return;
          var opt = document.createElement('option');
          opt.value = n;
          opt.textContent = n;
          if (idx === 0) opt.selected = true;
          selectEl.appendChild(opt);
        });
        try { selectEl.value = names[0]; selectEl.dispatchEvent(new Event('change')); } catch(_) {}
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
          var filtered = (allNames || []).filter(function(n){ return (n||'').toLowerCase().includes(q); });
          renderOptions(filtered);
        });
      }
      if (selectEl) { selectEl.addEventListener('change', function(){ if (searchEl) searchEl.value = ''; renderOptions([]); }); }
    })();
  </script>

  @if(session('success'))
    <script>
      if (typeof Swal !== 'undefined') {
        Swal.fire({
          icon: 'success',
          iconHtml: '<i class="fa-solid fa-circle-check"></i>',
          title: 'Success',
          text: {!! json_encode(session('success')) !!},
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
    </script>
  @endif
  @if($errors->any())
    <script>
      if (typeof Swal !== 'undefined') {
        const errs = {!! json_encode($errors->all()) !!};
        const listHtml = '<ul style="text-align:left;margin:0;padding-left:18px;">' + errs.map(e => `<li>${e}</li>`).join('') + '</ul>';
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
    </script>
  @endif
  @if(session('error'))
    <script>
      if (typeof Swal !== 'undefined') {
        Swal.fire({
          icon: 'error',
          iconHtml: '<i class="fa-solid fa-circle-xmark"></i>',
          title: 'Error',
          text: {!! json_encode(session('error')) !!},
          confirmButtonText: 'Close',
          backdrop: 'rgba(15, 16, 18, 0.45)',
          buttonsStyling: false,
          customClass: { popup: 'swal-error-popup', title: 'swal-error-title', confirmButton: 'btn btn-danger' },
          showClass: { popup: 'animate__animated animate__fadeInDown' },
          hideClass: { popup: 'animate__animated animate__fadeOutUp' }
        });
      }
    </script>
  @endif
</body>
</html>
