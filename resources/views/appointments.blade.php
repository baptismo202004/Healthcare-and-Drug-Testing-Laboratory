{{-- resources/views/appointments.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Appointments - Lab Portal</title>

  <!-- Bootstrap & FontAwesome -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet" />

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
      /* legacy vars for compatibility */
      --secondary: var(--light);
      --dark-bg: #0f172a;
      --dark-card: rgba(30, 41, 59, 0.8);
      --text-light: #e2e8f0;
      --text-dark: var(--dark);
    }

    body {
      margin: 0;
      font-family: 'Inter', sans-serif;
      background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 50%, #bbf7d0 100%);
      color: var(--dark);
      min-height: 100vh;
      transition: background 0.3s ease, color 0.3s ease;
    }
    body.dark-mode { background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); color: #e2e8f0; }

    /* Sidebar */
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
    body.dark-mode aside { background: rgba(15, 23, 42, 0.8); border-right: 1px solid rgba(16, 185, 129, 0.2); color: var(--text-light); }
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
    .nav-link:hover { background: rgba(16, 185, 129, 0.1); color: var(--primary); transform: translateX(4px); }
    .nav-link:hover::before { transform: scaleY(1); }
    .nav-link.active { background: linear-gradient(135deg, rgba(16, 185, 129, 0.15), rgba(52, 211, 153, 0.1)); color: var(--primary); font-weight: 600; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.15); }
    .nav-link.active::before { transform: scaleY(1); }

    /* Header */
    header {
      position: sticky;
      top: 0;
      left: 260px;
      right: 0;
      background: rgba(255, 255, 255, 0.8);
      backdrop-filter: blur(20px);
      border-bottom: 1px solid rgba(16, 185, 129, 0.1);
      padding: 20px 25px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      z-index: 900;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    }
    body.dark-mode header { background: rgba(15, 23, 42, 0.95); border-color: rgba(16, 185, 129, 0.2); }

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
    main { margin-left: 260px; padding: 100px 40px 40px; }

    /* Card */
    .card { background: white; border-radius: 24px; padding: 0; box-shadow: 0 4px 20px rgba(0,0,0,0.06); border: 1px solid rgba(16, 185, 129, 0.1); overflow: hidden; margin-bottom: 30px; }
    body.dark-mode .card { background: rgba(30, 41, 59, 0.8); border-color: rgba(16, 185, 129, 0.2); }
    .card-header { background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); color: #fff; padding: 18px; font-size: 1.3rem; font-weight: 700; text-align: center; border: none; }
    .card-body { padding: 32px; }

    /* Table */
    .table { margin-bottom: 0; }
    .table-striped tbody tr:nth-of-type(odd) { background-color: #f9f9f9; }
    .table tbody tr:hover { background-color: #e2f0d9; }
    body.dark-mode .table-striped tbody tr:nth-of-type(odd) { background-color: #2d3748; }
    body.dark-mode .table tbody tr:hover { background-color: #374151; }

    /* Alert */
    .alert-info { background-color: #e9f7fe; color: #31708f; border-radius: 8px; padding: 15px; font-weight: 500; }

    /* SweetAlert: Cancel Appointment aesthetics */
    .swal-cancel-popup {
      background: linear-gradient(135deg, #ffffff, #f0fff4);
      border-radius: 18px;
      padding: 22px 26px;
      color: var(--text-dark);
      box-shadow: 0 18px 45px rgba(86, 204, 52, 0.25);
    }
    body.dark-mode .swal-cancel-popup {
      background: linear-gradient(135deg, #1F2937, #374151);
      color: var(--text-light);
      box-shadow: 0 18px 45px rgba(0, 0, 0, 0.45);
    }
    .swal-cancel-title {
      font-size: 1.25rem;
      font-weight: 800;
      color: var(--primary-dark);
      letter-spacing: .2px;
    }
    body.dark-mode .swal-cancel-title { color: #a3e635; }
    .swal-confirm-btn {
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      color: #fff;
      border-radius: 10px;
      border: none;
      padding: 10px 16px;
    }
    .swal-cancel-btn {
      background: #9ca3af;
      color: #fff;
      border-radius: 10px;
      border: none;
      padding: 10px 16px;
    }
    .swal-meta { color:#6b7280; font-size:12px; }
    .swal2-actions { gap: 12px !important; }
  </style>
</head>
<body>
  <!-- Sidebar -->
  <aside>
    <h2><i class="fa-solid fa-flask"></i> Lab Portal</h2>
    <a class="nav-link" href="{{ url('patient/dashboard') }}"><i class="fa-solid fa-house"></i> Dashboard</a>
    <a class="nav-link" href="{{ url('patient/book_test') }}"><i class="fa-solid fa-vial"></i> Book Test</a>
    <a class="nav-link active" href="{{ url('patient/appointments') }}"><i class="fa-solid fa-calendar-check"></i> Appointments</a>
    <a class="nav-link" href="{{ url('patient/payment') }}"><i class="fa-solid fa-credit-card"></i> Payment History</a>
    <a class="nav-link" href="{{ url('patient/profile') }}"><i class="fa-solid fa-user"></i> Profile</a>
  </aside>

  <!-- Header -->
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


  <!-- Main -->
  <main>
    <div class="card">
      <div class="card-header"><i class="fa-solid fa-calendar-check"></i> My Appointments</div>
      <div class="card-body">
        @if ($appointments->isEmpty())
          <div class="alert alert-info text-center">You have no appointments yet.</div>
        @else
          <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
              <thead class="table-success">
                <tr>
                  <th>#</th>
                  <th>Service</th>
                  <th>Price</th>
                  <th>Total</th>
                  <th>Status</th>
                  <th>Queue #</th>
                  <th>Settlement</th>
                  <th>Appointment Date</th>
                  <th>Booked At</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                @php $seenGroups = []; @endphp
                @foreach ($appointments as $index => $row)
                  <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $row->service_name }}</td>
                    @php
                      $total = ($row->price ?? 0); // VAT not displayed; total equals price
                    @endphp
                    <td>₱{{ number_format($row->price, 2) }}</td>
                    <td><strong>₱{{ number_format($total, 2) }}</strong></td>
                    <td>
                      @php
                        $status = ucfirst(strtolower($row->status));
                        $badge = match ($status) {
                          'Pending' => 'info',
                          'Approved' => 'success',
                          'Rejected' => 'danger',
                          default => 'secondary',
                        };
                      @endphp
                      <span class="badge bg-{{ $badge }}">{{ $status }}</span>
                    </td>
                    <td>
                      @if (!empty($row->queue_number))
                        <span class="badge bg-primary">#{{ $row->queue_number }}</span>
                      @else
                        <span class="text-muted">—</span>
                      @endif
                    </td>
                    <td>
                      @if (!empty($row->settled_at))
                        {{ \Carbon\Carbon::parse($row->settled_at)->format('M d, Y h:i A') }}
                      @else
                        <span class="text-muted">Pay remaining 50% at cashier</span>
                      @endif
                    </td>
                    <td>{{ \Carbon\Carbon::parse($row->booking_date)->format('M d, Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($row->booked_at)->format('M d, Y h:i A') }}</td>
                    <td>
                      @php
                        $groupKey = ($row->base_reference ?? '') . '|' . (\Carbon\Carbon::parse($row->booking_date)->format('Y-m-d'));
                        $showActions = empty($seenGroups[$groupKey]);
                        if ($showActions) { $seenGroups[$groupKey] = true; }
                        $canAct = empty($row->queue_number) && empty($row->settled_at) && strtolower($row->status) !== 'cancelled';
                        $pending = !empty(($pendingReschedules[$groupKey] ?? false));
                      @endphp
                      @if ($showActions)
                        @if ($canAct)
                          <div class="d-flex align-items-center gap-2">
                            <form method="POST" action="{{ route('patient.appointments.cancel', $row->id) }}" class="js-patient-cancel">
                              @csrf
                              <button class="btn btn-danger btn-sm"><i class="fa-solid fa-ban"></i> Cancel</button>
                            </form>
                            @if ($pending)
                              <span class="badge bg-warning text-dark">Reschedule requested (Pending)</span>
                            @else
                              <button type="button"
                                      class="btn btn-primary btn-sm js-open-reschedule-modal"
                                      data-url="{{ route('patient.appointments.reschedule', $row->id) }}"
                                      data-current-date="{{ \Carbon\Carbon::parse($row->booking_date)->format('Y-m-d') }}">
                                <i class="fa-solid fa-calendar"></i> Reschedule
                              </button>
                            @endif
                          </div>
                        @else
                          <span class="text-muted">—</span>
                        @endif
                      @else
                        <span class="text-muted">—</span>
                      @endif
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @endif
      </div>
    </div>
  </main>

  <!-- Pricing Policy Modal (moved to end of body for reliability) -->
  <div class="modal fade" id="pricingPolicyModal" tabindex="-1" aria-labelledby="pricingPolicyLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="pricingPolicyLabel">Pricing Policy</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          @include('policies._pricing_content')
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Reschedule Modal -->
  <div class="modal fade" id="rescheduleModal" tabindex="-1" aria-labelledby="rescheduleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <form id="rescheduleForm" method="POST" action="">
        @csrf
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="rescheduleModalLabel">Reschedule Appointment</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="mb-2 small text-muted">Current schedule: <span id="currentDateLabel">—</span></div>
            <label class="form-label">New Date</label>
            <input type="date" name="new_date" id="rescheduleDate" class="form-control" min="{{ now()->toDateString() }}" required>
            <label class="form-label mt-3">Reason (optional)</label>
            <textarea name="reason" class="form-control" rows="3" placeholder="Please provide a short reason for rescheduling "></textarea>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary">Submit</button>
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
    userMenuBtn.addEventListener('click', () => { userDropdown.classList.toggle('show'); });
    window.addEventListener('click', (e) => { if (!userMenuBtn.contains(e.target) && !userDropdown.contains(e.target)) userDropdown.classList.remove('show'); });

    // Logout confirmation modal
    document.getElementById('confirmLogoutBtn').addEventListener('click', function () {
  window.location.href = "{{ url('/login') }}"; // redirect to login.blade.php
});

    // Ensure Pricing Policy modal opens reliably
    (function() {
      const triggerEls = document.querySelectorAll('[data-bs-target="#pricingPolicyModal"]');
      const modalEl = document.getElementById('pricingPolicyModal');
      if (modalEl && triggerEls.length) {
        triggerEls.forEach(el => {
          el.addEventListener('click', function (e) {
            e.preventDefault();
            if (window.bootstrap && bootstrap.Modal) {
              const instance = bootstrap.Modal.getOrCreateInstance(modalEl);
              instance.show();
            } else {
              modalEl.classList.add('show');
              modalEl.style.display = 'block';
            }
          });
        });
      }
    })();
  </script>
  <script>
    (function(){
      document.querySelectorAll('.js-patient-cancel').forEach(function(form){
        form.addEventListener('submit', function(e){
          e.preventDefault();
          if (typeof Swal === 'undefined') { return form.submit(); }
          Swal.fire({
            icon: 'question',
            iconHtml: '<i class="fa-solid fa-ban"></i>',
            title: 'Cancel appointment?',
            text: 'Cancel this appointment (all services in this booking)?',
            showCancelButton: true,
            confirmButtonText: 'Yes, cancel',
            cancelButtonText: 'No',
            reverseButtons: true,
            backdrop: 'rgba(15, 16, 18, 0.45)',
            buttonsStyling: false,
            customClass: {
              popup: 'swal-cancel-popup',
              title: 'swal-cancel-title',
              confirmButton: 'swal-confirm-btn',
              cancelButton: 'swal-cancel-btn'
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
      const modalEl = document.getElementById('rescheduleModal');
      const formEl = document.getElementById('rescheduleForm');
      const dateEl = document.getElementById('rescheduleDate');
      const currentLabel = document.getElementById('currentDateLabel');
      function openRescheduleModal(url, cur) {
        formEl.action = url || '';
        currentLabel.textContent = cur ? new Date(cur + 'T00:00:00').toLocaleDateString(undefined, { year: 'numeric', month: 'long', day: 'numeric' }) : '—';
        dateEl.value = '';
        if (window.bootstrap && bootstrap.Modal) {
          bootstrap.Modal.getOrCreateInstance(modalEl).show();
        }
      }

      document.querySelectorAll('.js-open-reschedule-modal').forEach(function(btn){
        btn.addEventListener('click', function(){
          const url = btn.getAttribute('data-url') || '';
          const cur = btn.getAttribute('data-current-date') || '';
          if (typeof Swal === 'undefined') { openRescheduleModal(url, cur); return; }
          Swal.fire({
            icon: 'question',
            iconHtml: '<i class="fa-solid fa-calendar"></i>',
            title: 'Are you sure you want to reschedule your appointments?',
            showCancelButton: true,
            confirmButtonText: 'Yes',
            cancelButtonText: 'No',
            reverseButtons: true,
            backdrop: 'rgba(15, 16, 18, 0.45)',
            buttonsStyling: false,
            customClass: {
              popup: 'swal-cancel-popup',
              title: 'swal-cancel-title',
              confirmButton: 'swal-confirm-btn',
              cancelButton: 'swal-cancel-btn'
            },
            showClass: { popup: 'animate__animated animate__fadeInDown' },
            hideClass: { popup: 'animate__animated animate__fadeOutUp' }
          }).then(function(result){
            if (result.isConfirmed) {
              openRescheduleModal(url, cur);
            }
          });
        });
      });
    })();
  </script>

  @if(session('success'))
    <script>
      if (typeof Swal !== 'undefined') {
        Swal.fire({
          icon: 'success',
          title: 'Rescheduled',
          text: {!! json_encode(session('success')) !!},
          timer: 1800,
          showConfirmButton: false
        });
      }
    </script>
  @endif
  @if(session('error'))
    <script>
      if (typeof Swal !== 'undefined') {
        Swal.fire({
          icon: 'error',
          title: 'Error',
          text: {!! json_encode(session('error')) !!},
          timer: 2200,
          showConfirmButton: false
        });
      }
    </script>
  @endif
</body>
</html>
