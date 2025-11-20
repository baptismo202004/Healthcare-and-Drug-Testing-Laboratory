{{-- resources/views/admin/cashier_settle.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Cashier Settlement & Queueing</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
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
      display: flex;
      min-height: 100vh;
      transition: background 0.3s, color 0.3s;
      position: relative;
      overflow-x: hidden;
    }
    body::before,
    body::after { content: ''; position: fixed; border-radius: 50%; filter: blur(100px); opacity: 0.3; z-index: 0; animation: float 20s infinite ease-in-out; }
    body::before { width: 500px; height: 500px; background: linear-gradient(135deg, #10b981, #34d399); top: -250px; right: -250px; }
    body::after { width: 400px; height: 400px; background: linear-gradient(135deg, #6ee7b7, #a7f3d0); bottom: -200px; left: -200px; animation-delay: -10s; }
    @keyframes float { 0%, 100% { transform: translate(0, 0) rotate(0deg); } 33% { transform: translate(30px, -30px) rotate(120deg); } 66% { transform: translate(-20px, 20px) rotate(240deg); } }
    body.dark-mode { background: var(--dark-bg); color: var(--text-light); }

    /* Sidebar */
    aside { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(20px); color: var(--dark); width: 320px; padding: 30px 18px; display: flex; flex-direction: column; position: fixed; top: 0; left: 0; height: 100vh; overflow-y: auto; overflow-x: hidden; z-index: 1000; border-right: 1px solid rgba(16, 185, 129, 0.1); box-shadow: 4px 0 30px rgba(0, 0, 0, 0.05); }
    aside h2 { margin: 0 0 35px; text-align: center; color: var(--primary); font-size: 1.5rem; font-weight: 900; letter-spacing: -0.5px; padding-bottom: 25px; border-bottom: 2px solid rgba(16, 185, 129, 0.2); display: flex; align-items: center; justify-content: center; gap: 12px; line-height: 1.3; }
    aside p.fw-bold { color: var(--gray); font-size: 0.7rem; text-transform: uppercase; letter-spacing: 1px; margin: 20px 0 10px; font-weight: 700; padding: 0 4px; }

    /* Sidebar buttons */
    .btn-custom { background: transparent; color: var(--gray) !important; border: none; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); display: flex; align-items: center; gap: 12px; padding: 14px 16px; margin-bottom: 6px; border-radius: 12px; font-weight: 500; font-size: 0.9rem; position: relative; overflow: hidden; text-align: left; white-space: normal; min-height: 48px; }
    .btn-custom::before { content: ''; position: absolute; left: 0; top: 0; height: 100%; width: 4px; background: var(--primary); transform: scaleY(0); transition: transform 0.3s ease; border-radius: 0 4px 4px 0; }
    .btn-custom:hover { background: rgba(16, 185, 129, 0.1); color: var(--primary) !important; transform: translateX(4px); }
    .btn-custom.active { background: linear-gradient(135deg, rgba(16, 185, 129, 0.15), rgba(52, 211, 153, 0.1)); color: var(--primary) !important; font-weight: 600; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.15); }
    .btn-custom i { font-size: 1.15rem; width: 22px; text-align: center; flex-shrink: 0; }
    .btn-custom > span { flex: 1; display: flex; align-items: center; gap: 12px; }
    .btn-custom > span > span { flex: 1; }
    .btn-custom[data-bs-toggle="collapse"] { justify-content: space-between; }
    .btn-custom[data-bs-toggle="collapse"] .fa-chevron-down { transition: transform 0.3s ease; font-size: 0.8rem; margin-left: auto; }
    .btn-custom[data-bs-toggle="collapse"]:not(.collapsed) .fa-chevron-down { transform: rotate(180deg); }

    /* Header */
    header { position: fixed; top: 0; left: 320px; right: 0; background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(20px); border-bottom: 1px solid rgba(16, 185, 129, 0.1); padding: 20px 40px; display: flex; justify-content: space-between; align-items: center; z-index: 900; box-shadow: 0 4px 30px rgba(0, 0, 0, 0.05); }
    body.dark-mode header { background: rgba(30, 41, 59, 0.8); border-color: rgba(16, 185, 129, 0.2); color: var(--text-light); }

    .user-menu { position: relative; cursor: pointer; }
    .user-menu button { background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); border: none; color: white; font: inherit; display: flex; align-items: center; gap: 10px; cursor: pointer; padding: 12px 20px; border-radius: 12px; font-weight: 600; box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3); }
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
    main { flex-grow: 1; padding: 100px 40px 40px; margin-left: 320px; position: relative; z-index: 1; }

    /* Card */
    .card { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(20px); border-radius: 24px; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08); margin-bottom: 30px; border: 1px solid rgba(16, 185, 129, 0.1); overflow: hidden; }
    body.dark-mode .card { background: rgba(30, 41, 59, 0.8); border-color: rgba(16, 185, 129, 0.2); }
    .card-header { background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); color: #fff; padding: 24px 30px; font-size: 1.2rem; font-weight: 700; border: none; text-align: left; }
    .card-body { padding: 30px; }
    .form-label { font-weight: 600; margin-bottom: 10px; display: block; color: var(--dark); font-size: 0.95rem; }
    .form-control, .form-select { width: 100%; padding: 14px 16px; border: 2px solid rgba(16, 185, 129, 0.2); border-radius: 12px; margin-bottom: 12px; font-size: 0.95rem; transition: all 0.3s ease; background: rgba(255, 255, 255, 0.5); }
    .form-control:focus, .form-select:focus { border-color: var(--primary); box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1); outline: none; background: #fff; }
    .btn { transition: all 0.3s ease; font-weight: 600; border-radius: 12px; }
    .btn-primary { background: linear-gradient(135deg, var(--primary), var(--primary-dark)); border: none; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3); }
    .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4); }
    @media (max-width: 768px) { aside { width: 240px; padding: 25px 14px; } header { left: 240px; padding: 15px 20px; } main { margin-left: 240px; padding: 90px 20px 20px; } }

    /* SweetAlert aesthetics */
    .hc-swal { border-radius: 14px !important; padding: 18px !important; }
    .hc-swal-title { font-weight: 800 !important; letter-spacing: .2px; }
    .hc-swal-confirm { background: var(--primary) !important; color: #fff !important; border-radius: 10px !important; padding: 10px 16px !important; }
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
            aria-expanded="true"
            aria-controls="paymentsMenu">
      <span><i class="fa-solid fa-money-bill-wave"></i> <span>Payments</span></span>
      <i class="fa-solid fa-chevron-down"></i>
    </button>
    <div id="paymentsMenu" class="collapse show">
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
    <h3>Cashier Settlement & Queueing</h3>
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
  <div class="modal fade" id="logoutModal" tabindex="-1">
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
          <button class="btn btn-secondary" data-bs-dismiss="modal" style="padding: 12px 30px; border-radius: 12px; font-weight: 600; min-width: 120px;"><i class="fa-solid fa-xmark"></i> Cancel</button>
          <form method="POST" action="{{ route('admin.logout') }}">@csrf
            <button type="submit" class="btn btn-danger" style="padding: 12px 30px; border-radius: 12px; font-weight: 600; min-width: 120px; background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); border: none;"><i class="fa-solid fa-right-from-bracket"></i> Logout</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <main>
  <div class="container py-4">

    @if (session('success'))
      <div class="alert alert-success js-removable-alert">{{ session('success') }}</div>
    @elseif (session('error'))
      <div class="alert alert-danger js-removable-alert">{{ session('error') }}</div>
    @endif

    <!-- Patient Records section removed -->
    @if ($errors->any())
      <div class="alert alert-danger js-removable-alert">
        <ul class="mb-0">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif
    <div id="settlementSection">
      <div class="card mb-4">
        <div class="card-body">
          <form method="GET" action="{{ route('admin.cashier.settle_form') }}" class="row g-2 mb-3">
            <div class="col-auto">
              <label class="form-label mb-1">List Date</label>
              <input type="date" name="list_date" value="{{ $listDate }}" class="form-control">
            </div>
            <div class="col-auto align-self-end">
              <button class="btn btn-secondary" type="submit">Filter</button>
            </div>
          </form>
          <div class="table-responsive">
            <table class="table table-striped align-middle">
              <thead class="table-success">
                <tr>
                  <th>Reference</th>
                  <th>Patient</th>
                  <th>Service/Services</th>
                  <th>Appointment Date</th>
                  <th class="text-end">Total</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                @forelse($paidNotQueued as $g)
                  <tr>
                    <td>{{ $g->base_reference }}</td>
                    <td>{{ $g->patient_name }}</td>
                    <td>{{ !empty($g->services) ? implode(', ', $g->services) : '—' }}</td>
                    <td>{{ $g->booking_date }}</td>
                    <td class="text-end">₱{{ number_format($g->total, 2) }}</td>
                    <td>
                      <a class="btn btn-primary btn-sm" href="{{ route('admin.cashier.settle_form', ['base_reference' => $g->base_reference, 'appointment_date' => (is_string($g->booking_date) ? substr($g->booking_date, 0, 10) : $g->booking_date)]) }}">
                        View
                      </a>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="6" class="text-center text-muted">No approved payments without queue numbers for {{ $listDate }}.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
          <div class="text-muted small">List shows approved payments without queue numbers for the selected date.</div>
        </div>
      </div>
   

    @if ($summary && request()->has('base_reference') && request()->has('appointment_date') && (!request()->has('list_date') || request('list_date') === $summary['date']))
      <div class="card mb-4">
        <div class="card-header bg-success text-white">Booking Summary</div>
        <div class="card-body">
          <div class="row mb-2">
            <div class="col-md-4"><strong>Patient:</strong> {{ $summary['patient_name'] }}</div>
            <div class="col-md-4"><strong>Date:</strong> {{ $summary['date'] }}</div>
            <div class="col-md-4"><strong>Base Ref:</strong> {{ $summary['base_reference'] }}</div>
          </div>
          <div class="row mb-2">
            <div class="col-md-3"><strong>Total:</strong> ₱{{ number_format($summary['total'], 2) }}</div>
            <div class="col-md-3"><strong>Downpayment (50%):</strong> ₱{{ number_format($summary['downpayment'], 2) }}</div>
            <div class="col-md-3"><strong>Remaining (50%):</strong> ₱{{ number_format($summary['remaining'], 2) }}</div>
            <div class="col-md-3"><strong>Queue #:</strong> {{ $summary['queue_number'] ?? '—' }}</div>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-header">Booked Services</div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-striped mb-0">
              <thead>
                <tr>
                  <th>Booking ID</th>
                  <th>Ref #</th>
                  <th>Service</th>
                  <th class="text-end">Price</th>
                  <th>Payment</th>
                  <th>Queue</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($bookings as $b)
                  <tr>
                    <td>{{ $b->id }}</td>
                    <td>{{ $b->reference_number }}</td>
                    <td>{{ $b->service_name }}</td>
                    <td class="text-end">₱{{ number_format($b->price, 2) }}</td>
                    <td>{{ $b->payment_status }}</td>
                    <td>{{ $b->queue_number ?? '—' }}</td>
                  </tr>
                @empty
                  <tr><td colspan="6" class="text-center text-muted">No data</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>

      @if (empty($summary['queue_number']))
        <div class="card mt-3">
          <div class="card-body">
            <form method="POST" action="{{ route('admin.cashier.settle') }}" class="row g-3">
              @csrf
              <input type="hidden" name="base_reference" value="{{ $summary['base_reference'] }}">
              <input type="hidden" name="appointment_date" value="{{ $summary['date'] }}">
              <div class="col-md-4">
                <label for="cashier_amount" class="form-label">Amount Received (optional)</label>
                <input type="number" step="0.01" id="cashier_amount" name="cashier_amount" class="form-control" value="{{ number_format($summary['remaining'], 2, '.', '') }}">
                <div class="form-text">Default is remaining balance (50%).</div>
              </div>
              <div class="col-md-4 align-self-end">
                <button class="btn btn-success w-100" type="submit">Settle & Assign Queue</button>
              </div>
            </form>
          </div>
        </div>
      @else
        <div class="alert alert-info mt-3">Already queued: <strong>#{{ $summary['queue_number'] }}</strong></div>
      @endif
    @endif
    </div>
  </div>
  </main>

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
            <button type="submit" class="btn btn-custom">Save & Send SMS</button>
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
            <label for="hardcopy_patient_id" class="form-label">Select Patient</label>
            <select name="patient_id" id="hardcopy_patient_id" class="form-select" required>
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
    // User dropdown
    const userMenuBtn = document.getElementById('userMenuBtn');
    const userDropdown = document.getElementById('userDropdown');
    if (userMenuBtn && userDropdown) {
      userMenuBtn.addEventListener('click', () => userDropdown.classList.toggle('show'));
      window.addEventListener('click', (e) => {
        if (!userMenuBtn.contains(e.target) && !userDropdown.contains(e.target)) userDropdown.classList.remove('show');
      });
    }

    // Patient Records JS toggles removed

    const hardcopyError = @json($errors->first('hardcopy'));
    const otherErrors = @json(collect($errors->all())->reject(fn ($error) => $error === 'No lab result found for the selected patient. Please upload a lab result first.')->values());
    const sessionSuccess = @json(session('success'));
    const sessionError = @json(session('error'));
    const hardcopyMessage = 'Additional hardcopy request submitted and payment recorded!';

    document.querySelectorAll('.js-removable-alert').forEach(el => el.remove());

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
    } else if (Array.isArray(otherErrors) && otherErrors.length) {
      Swal.fire({
        icon: 'error',
        title: 'Please review the form',
        html: otherErrors.join('<br>'),
        confirmButtonColor: '#6ECB34'
      });
    } else if (sessionSuccess) {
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
      } else {
        Swal.fire({
          icon: 'success',
          title: 'Success',
          text: sessionSuccess,
          backdrop: 'rgba(15, 16, 18, 0.45)',
          customClass: { popup: 'hc-swal', title: 'hc-swal-title', confirmButton: 'hc-swal-confirm' },
          buttonsStyling: false,
          confirmButtonText: 'OK'
        });
      }
    } else if (sessionError) {
      Swal.fire({
        icon: 'error',
        title: 'Action failed',
        text: sessionError,
        backdrop: 'rgba(15, 16, 18, 0.45)',
        customClass: { popup: 'hc-swal', title: 'hc-swal-title', confirmButton: 'hc-swal-confirm' },
        buttonsStyling: false,
        confirmButtonText: 'OK'
      });
    }

    const modalEl = document.getElementById('releaseDateModal');
    if (modalEl) {
      modalEl.addEventListener('shown.bs.modal', () => {
        const selectEl = document.getElementById('release_patient_select');
        const searchEl = document.getElementById('release_patient_search');
        if (!selectEl || !searchEl) return;

        const originalOptions = Array.from(selectEl.options).map(opt => ({ value: opt.value, text: opt.text }));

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
        selectEl.addEventListener('change', () => { searchEl.value = ''; });
        applyFilter();
      });
    }
  </script>
</body>
</html>
