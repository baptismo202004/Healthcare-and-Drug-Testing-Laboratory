<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Staff - HealthCare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
    <style>
        :root {
          --primary: #6ECB34;
          --primary-dark: #559C28;
          --secondary: #f9fafb;
          --dark-bg: #1F2937;
          --dark-card: #374151;
          --text-light: #fff;
          --text-dark: #1F2937;
        }

        body {
          margin: 0;
          font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
          background: var(--secondary);
          color: var(--text-dark);
          display: flex;
          min-height: 100vh;
          transition: background 0.3s, color 0.3s;
        }
        body.dark-mode { background: var(--dark-bg); color: var(--text-light); }

        /* Sidebar */
        aside {
          background: var(--dark-bg);
          color: var(--text-light);
          width: 260px;
          padding: 20px;
          display: flex;
          flex-direction: column;
          position: fixed;
          top: 0;
          left: 0;
          height: 100vh;
          overflow-y: auto;
          z-index: 11;
        }
        aside h2 {
          margin: 0 0 20px;
          text-align: center;
          color: var(--primary);
          font-size: 1.4rem;
        }

        /* Custom button */
        .btn-custom {
          background-color: var(--primary);
          color: #fff !important;
          border: none;
          transition: background 0.3s, transform 0.2s;
        }
        .btn-custom:hover { background-color: var(--primary-dark); transform: translateY(-2px); }
        .btn-custom:active { transform: scale(0.96); }
        .btn-custom.active { background-color: var(--primary-dark); box-shadow: 0 0 8px rgba(0,0,0,0.3); }

        /* Header */
        header {
          position: fixed;
          top: 0;
          left: 260px;
          right: 0;
          background: #fff;
          border-bottom: 1px solid #ddd;
          padding: 15px 25px;
          display: flex;
          justify-content: space-between;
          align-items: center;
          z-index: 10;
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
          flex-grow: 1; 
          padding: 100px 40px 40px; 
          margin-left: 260px; 
        }

        /* Card */
        .card { background: #fff; border-radius: 14px; box-shadow: 0 6px 16px rgba(0,0,0,0.08); margin-bottom: 30px; border: none; }
        body.dark-mode .card { background: var(--dark-card); }
        .card-header { background: var(--primary); color: #fff; padding: 18px; font-size: 1.1rem; font-weight: bold; }
        .card-body { padding: 24px; }

        /* Table */
        .table { margin-bottom: 0; }
        .table-striped tbody tr:nth-of-type(odd) { background-color: #f9f9f9; }
        .table tbody tr { transition: background-color 0.3s ease, transform 0.2s ease; }
        .table tbody tr:hover { background-color: #e2f0d9; transform: translateX(3px); }
        body.dark-mode .table-striped tbody tr:nth-of-type(odd) { background-color: #2d3748; }
        body.dark-mode .table tbody tr:hover { background-color: #3b4a3f; }
    </style>
</head>
<body>
  <!-- Sidebar -->
  <aside>
    <h2><i class="fa-solid fa-user-nurse"></i> Staff Panel</h2>
    <button id="toggleAccountInfo" type="button" class="btn btn-custom w-100 mb-3">
      <i class="fa-solid fa-id-badge"></i> Account Information
    </button>
    <button id="toggleExamForm" type="button" class="btn btn-custom w-100 mb-3">
      <i class="fa-solid fa-vials"></i> Patient Exam Form
    </button>
    <a href="{{ route('staff.patient_records') }}" class="btn btn-custom w-100 mb-3">
        <i class="fa-solid fa-book-medical"></i> Patient Records
    </a>
  </aside>

  <!-- Header -->
  <header>
    <h3>Staff</h3>
    <div class="user-menu">
      <button id="userMenuBtn">
        <i class="fa-solid fa-user"></i>
        Hello, {{ Auth::user()->name ?? 'Staff' }}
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
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Confirm Logout</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">Are you sure you want to logout?</div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <form method="POST" action="{{ route('staff.logout') }}">
            @csrf
            <button type="submit" class="btn btn-danger">Logout</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Main -->
  <main>
    @yield('content')
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  @stack('scripts')
</body>
</html>
