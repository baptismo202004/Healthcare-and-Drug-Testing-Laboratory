{{-- resources/views/payment.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Patients Payment History - Lab Portal</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />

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
    .nav-link { display: flex; align-items: center; gap: 14px; color: var(--gray); padding: 16px 18px; margin-bottom: 8px; border-radius: 14px; text-decoration: none; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); font-weight: 500; font-size: 0.95rem; position: relative; overflow: hidden; }
    .nav-link::before { content: ''; position: absolute; left: 0; top: 0; height: 100%; width: 4px; background: var(--primary); transform: scaleY(0); transition: transform 0.3s ease; border-radius: 0 4px 4px 0; }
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
    .table tbody tr { transition: background-color 0.3s ease, transform 0.2s ease; }
    .table tbody tr:hover { background-color: #e2f0d9; transform: translateX(3px); }
    body.dark-mode .table-striped tbody tr:nth-of-type(odd) { background-color: #2d3748; }
    body.dark-mode .table tbody tr:hover { background-color: #3b4a3f; }

    .badge { font-weight: 500; padding: 6px 12px; font-size: 0.85rem; }

  </style>
</head>

<body>
  <!-- Sidebar -->
  <aside>
    <h2><i class="fa-solid fa-flask"></i> Lab Portal</h2>
    <a class="nav-link" href="{{ url('patient/dashboard') }}"><i class="fa-solid fa-house"></i> Dashboard</a>
    <a class="nav-link" href="{{ url('patient/book_test') }}"><i class="fa-solid fa-vial"></i> Book Test</a>
    <a class="nav-link" href="{{ url('patient/appointments') }}"><i class="fa-solid fa-calendar-check"></i> Appointments</a>
    <a class="nav-link active" href="{{ url('patient/payment') }}"><i class="fa-solid fa-credit-card"></i> Payment History</a>
    <a class="nav-link" href="{{ url('patient/profile') }}"><i class="fa-solid fa-user"></i> Profile</a>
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
      <div class="card-header"><i class="fa-solid fa-credit-card"></i> Patients Payment History</div>
      <div class="card-body">
        @if ($bookings->isEmpty())
          <div class="alert alert-info text-center">No payment history found.</div>
        @else
          <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
              <thead class="table-success">
                <tr>
                  <th>Patient Name</th>
                  <th>Payment Status</th>
                  <th>Payment Method</th>
                  <th>Base Reference</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($bookings as $row)
              <tr>
                <td>{{ $row->patient_name ?? '—' }}</td>
                <td>
                <span class="badge bg-{{ $row->payment_status === 'Paid' ? 'success' : 'secondary' }}">
          {{ $row->payment_status }}
                </span>
              </td>
              <td>{{ $row->payment_method ?? '—' }}</td>
              <td>{{ $row->base_reference ?? '—' }}</td>
              </tr>
          @endforeach
            </tbody>
            </table>
          </div>
        @endif
      </div>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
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
  </script>
</body>
</html>
