<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Staff - HealthCare</title>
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

        * { 
          box-sizing: border-box; 
          margin: 0;
          padding: 0;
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
          color: var(--text-light); 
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
          background: rgba(255, 255, 255, 0.7);
          backdrop-filter: blur(20px);
          color: var(--dark);
          width: 260px;
          padding: 30px 20px;
          display: flex;
          flex-direction: column;
          position: fixed;
          top: 0;
          left: 0;
          height: 100vh;
          overflow-y: auto;
          z-index: 1000;
          border-right: 1px solid rgba(16, 185, 129, 0.1);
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

        /* Custom button - Modern Style */
        .btn-custom {
          background: transparent;
          color: var(--gray) !important;
          border: none;
          transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
          display: flex;
          align-items: center;
          gap: 14px;
          padding: 16px 18px;
          margin-bottom: 8px;
          border-radius: 14px;
          font-weight: 500;
          font-size: 0.95rem;
          position: relative;
          overflow: hidden;
          text-align: left;
        }

        .btn-custom::before {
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

        .btn-custom:hover { 
          background: rgba(16, 185, 129, 0.1);
          color: var(--primary) !important;
          transform: translateX(4px);
        }

        .btn-custom:hover::before {
          transform: scaleY(1);
        }

        .btn-custom:active { 
          transform: scale(0.98) translateX(4px);
        }

        .btn-custom.active { 
          background: linear-gradient(135deg, rgba(16, 185, 129, 0.15), rgba(52, 211, 153, 0.1));
          color: var(--primary) !important;
          font-weight: 600;
          box-shadow: 0 4px 12px rgba(16, 185, 129, 0.15);
        }

        .btn-custom.active::before {
          transform: scaleY(1);
        }

        .btn-custom i {
          font-size: 1.2rem;
          width: 24px;
          text-align: center;
        }

        body.dark-mode .btn-custom {
          color: #94a3b8 !important;
        }

        body.dark-mode .btn-custom:hover,
        body.dark-mode .btn-custom.active {
          color: var(--primary-light) !important;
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

        /* Main */
        main { 
          flex-grow: 1; 
          padding: 100px 40px 40px; 
          margin-left: 260px;
          position: relative;
          z-index: 1;
        }

        /* Card - Modern Glass Style */
        .card { 
          background: rgba(255, 255, 255, 0.8);
          backdrop-filter: blur(20px);
          border-radius: 24px;
          box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
          margin-bottom: 30px;
          border: 1px solid rgba(16, 185, 129, 0.1);
          overflow: hidden;
        }

        body.dark-mode .card { 
          background: rgba(30, 41, 59, 0.8);
          border-color: rgba(16, 185, 129, 0.2);
        }

        .card-header { 
          background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
          color: #fff;
          padding: 24px 30px;
          font-size: 1.2rem;
          font-weight: 700;
          border: none;
        }

        .card-header i {
          margin-right: 10px;
        }

        .card-body { 
          padding: 30px;
        }

        /* Alert Styling */
        .alert {
          border-radius: 16px;
          border: none;
          padding: 20px 24px;
          margin-bottom: 30px;
          backdrop-filter: blur(10px);
        }

        .alert-danger {
          background: rgba(239, 68, 68, 0.15);
          color: #991b1b;
          border-left: 4px solid #ef4444;
        }

        .alert-success {
          background: rgba(16, 185, 129, 0.15);
          color: #065f46;
          border-left: 4px solid #10b981;
        }

        body.dark-mode .alert-danger {
          background: rgba(239, 68, 68, 0.2);
          color: #fca5a5;
        }

        body.dark-mode .alert-success {
          background: rgba(16, 185, 129, 0.2);
          color: #6ee7b7;
        }

        /* Form Labels */
        .form-label {
          font-weight: 600;
          margin-bottom: 10px;
          display: block;
          color: var(--dark);
          font-size: 0.95rem;
        }

        body.dark-mode .form-label {
          color: var(--text-light);
        }

        /* Form Controls - Modern Style */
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

        /* Table - Modern Design */
        .table { 
          margin-bottom: 0;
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
          color: var(--dark);
        }

        body.dark-mode .table th {
          color: var(--text-light);
          background: rgba(16, 185, 129, 0.15);
        }

        .table td {
          padding: 16px;
          border-bottom: 1px solid rgba(16, 185, 129, 0.1);
        }

        body.dark-mode .table td {
          border-color: rgba(16, 185, 129, 0.2);
          color: var(--text-light);
        }

        .table tbody tr { 
          transition: all 0.2s ease;
        }

        .table tbody tr:hover { 
          background: rgba(16, 185, 129, 0.05);
          transform: translateX(3px);
        }

        body.dark-mode .table tbody tr:hover { 
          background: rgba(16, 185, 129, 0.1);
        }

        .table-striped tbody tr:nth-of-type(odd) { 
          background-color: rgba(16, 185, 129, 0.02);
        }

        body.dark-mode .table-striped tbody tr:nth-of-type(odd) { 
          background-color: rgba(16, 185, 129, 0.05);
        }

        /* Autocomplete dropdown */
        .autocomplete-suggestions { 
          position: absolute;
          z-index: 1000;
          width: 100%;
          background: white;
          border: 2px solid rgba(16, 185, 129, 0.2);
          border-top: none;
          border-radius: 0 0 12px 12px;
          max-height: 200px;
          overflow-y: auto;
          box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        body.dark-mode .autocomplete-suggestions {
          background: rgba(15, 23, 42, 0.95);
          border-color: rgba(16, 185, 129, 0.3);
        }

        .autocomplete-suggestion { 
          padding: 12px 16px;
          cursor: pointer;
          transition: all 0.2s ease;
        }

        .autocomplete-suggestion:hover { 
          background: rgba(16, 185, 129, 0.1);
          color: var(--primary);
        }

        /* Welcome carousel */
        .welcome-carousel { 
          max-width: 560px;
          margin: 20px auto 0;
          position: relative;
        }

        .welcome-carousel video {
          width: 100%;
          height: auto;
          max-height: 360px;
          border-radius: 16px;
          box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        @media (min-width: 992px) {
          .welcome-carousel { 
            max-width: 640px;
          }
          .welcome-carousel video { 
            max-height: 400px;
          }
        }

        /* Submit Button */
        .btn-submit {
          background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
          border: none;
          color: white;
          padding: 14px 32px;
          border-radius: 12px;
          font-weight: 700;
          font-size: 1rem;
          transition: all 0.3s ease;
          box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
        }

        .btn-submit:hover {
          transform: translateY(-2px);
          box-shadow: 0 12px 30px rgba(16, 185, 129, 0.4);
          color: white;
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
          font-size: 1.3rem;
          font-weight: 700;
        }

        .modal-body {
          padding: 30px;
          font-size: 1.05rem;
        }

        .modal-footer {
          padding: 20px 30px;
          border: none;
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
          padding: 10px 24px;
          border-radius: 10px;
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

        .btn-danger {
          transition: all 0.3s ease;
          padding: 10px 24px;
          border-radius: 10px;
          font-weight: 600;
        }

        .btn-danger:hover {
          transform: translateY(-2px);
          box-shadow: 0 8px 20px rgba(239, 68, 68, 0.4);
        }

        .btn-close {
          filter: brightness(0) invert(1);
        }

        /* SweetAlert2 theming */
        .hc-swal {
          border-radius: 24px !important;
          padding: 1.5rem !important;
          box-shadow: 0 20px 60px rgba(0,0,0,0.3) !important;
          background: rgba(255, 255, 255, 0.95) !important;
          backdrop-filter: blur(20px) !important;
          color: var(--text-dark) !important;
        }

        body.dark-mode .hc-swal {
          background: rgba(30, 41, 59, 0.95) !important;
          color: var(--text-light) !important;
          border: 1px solid rgba(16, 185, 129, 0.2) !important;
        }

        .hc-swal-title {
          font-weight: 800 !important;
          font-size: 1.5rem !important;
          letter-spacing: -0.3px;
        }

        .hc-swal-confirm {
          background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%) !important;
          color: white !important;
          border: none !important;
          border-radius: 12px !important;
          padding: 12px 32px !important;
          box-shadow: 0 8px 20px rgba(16, 185, 129, 0.35) !important;
          font-weight: 700 !important;
        }

        .hc-swal-confirm:hover { 
          transform: translateY(-2px);
          box-shadow: 0 12px 30px rgba(16, 185, 129, 0.45) !important;
        }

        .hc-swal .swal2-icon { 
          box-shadow: none !important;
        }

        /* Responsive */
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
          
          .card-body {
            padding: 20px;
          }
        }
    </style>
</head>
<body>
  <!-- Sidebar -->
  <aside>
    <h2><i class="fa-solid fa-user-nurse"></i> Staff Panel</h2>
    <button id="toggleAccountInfo" type="button" class="btn btn-custom w-100">
      <i class="fa-solid fa-id-badge"></i> Account Information
    </button>
    <button id="toggleExamForm" type="button" class="btn btn-custom w-100">
      <i class="fa-solid fa-vials"></i> Patient Exam Form
    </button>
    <button id="togglePatientRecords" type="button" class="btn btn-custom w-100">
        <i class="fa-solid fa-book-medical"></i> Patient Records
    </button>
  </aside>

  <!-- Header -->
  <header>
    <h3>Staff</h3>
    <div class="user-menu">
      <button id="userMenuBtn">
        <i class="fa-solid fa-user-circle"></i>
        Hello, {{ Auth::user()->name ?? 'Staff' }}
        <i class="fa-solid fa-chevron-down"></i>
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
          <form method="POST" action="{{ route('staff.logout') }}">
            @csrf
            <button type="submit" class="btn btn-danger" style="padding: 12px 30px; border-radius: 12px; font-weight: 600; min-width: 120px; background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); border: none;">
              <i class="fa-solid fa-right-from-bracket"></i> Logout
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Main -->
  <main>
    @if ($errors->any())
      <div class="alert alert-danger">
        <strong>There were some problems with your input:</strong>
        <ul class="mb-0 mt-2">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    @if (session('success'))
      <div class="alert alert-success d-none">{{ session('success') }}</div>
    @endif

    <!-- Welcome Section (shown by default) -->
    <div class="card mb-4" id="welcomeSection" style="display:block;">
      <div class="card-header"><i class="fa-solid fa-hand-sparkles"></i> Welcome</div>
      <div class="card-body">
        <p>Welcome to the staff panel. Use the sidebar to view your account information or to submit a patient exam form.</p>
        <div id="welcomeCarousel" class="carousel slide welcome-carousel" data-bs-ride="false">
          <div class="carousel-inner">
            <div class="carousel-item active">
              <video autoplay muted playsinline poster="{{ asset('images/healthcare_poster.jpg') }}">
                <source src="{{ asset('videos/animation.mp4') }}" type="video/mp4">
                Your browser does not support the video tag.
              </video>
            </div>
            <div class="carousel-item">
              <video autoplay muted playsinline poster="{{ asset('images/healthcare_poster.jpg') }}">
                <source src="{{ asset('videos/1.mp4') }}" type="video/mp4">
                Your browser does not support the video tag.
              </video>
            </div>
          </div>
          <button class="carousel-control-prev d-none" type="button" data-bs-target="#welcomeCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
          </button>
          <button class="carousel-control-next d-none" type="button" data-bs-target="#welcomeCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
          </button>
        </div>
      </div>
    </div>

    <!-- Account Information -->
    <div class="card mb-4" id="accountInfoSection" style="display:none;">
      <div class="card-header"><i class="fas fa-user"></i> Account Information</div>
      <div class="card-body">
        @foreach($profileDetails as $key => $value)
          <p><strong>{{ $key }}:</strong> {{ $value }}</p>
        @endforeach
      </div>
    </div>

    <!-- Patient Exam Form -->
    <div class="card" id="examFormSection" style="display:none;">
      <div class="card-header"><i class="fas fa-vials"></i> Patient Exam Form</div>
      <div class="card-body">
        <form action="{{ route('staff.submitExam') }}" method="POST" enctype="multipart/form-data">
          @csrf

          <!-- Patient Search -->
          <div class="mb-3 position-relative">
            <label for="patient_search" class="form-label">Search Patient</label>
            <input type="text" class="form-control" id="patient_search" name="patient_search" placeholder="Enter Patient ID or Name" required autocomplete="off">
            <input type="hidden" id="patient_id" name="patient_id">
            <div id="patientList" class="autocomplete-suggestions"></div>
          </div>

          <!-- Lab Test Selection -->
          <div class="mb-3">
            <label for="lab_test_id" class="form-label">Select Lab Test</label>
            <select class="form-select" id="lab_test_id" name="lab_test_id" required>
              <option value="">-- Select Test --</option>
              @forelse($services as $category => $items)
                <optgroup label="{{ $category ?? 'Uncategorized' }}">
                  @foreach($items as $service)
                    <option value="{{ $service->name }}">{{ $service->name }}</option>
                  @endforeach
                </optgroup>
              @empty
                <option value="" disabled>No services available</option>
              @endforelse
            </select>
          </div>

          <!-- File Upload -->
          <div class="mb-3">
            <label for="file" class="form-label">Upload File / Photo</label>
            <input type="file" class="form-control" name="file" id="file">
          </div>

          <!-- Buttons -->
          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-submit">Submit</button>
          </div>
        </form>
      </div>
    </div>


    <div class="card" id="patientRecordsSection" style="display:none;">
        <div class="card-header"><i class="fa-solid fa-book-medical"></i> Patient Records</div>
        <div class="card-body">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Birthdate</th>
                        <th>Gender</th>
                        <th>Services</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($patients as $patient)
                    <tr>
                        <td>{{ $patient->id }}</td>
                        <td>{{ $patient->name }}</td>
                        <td>{{ $patient->email }}</td>
                        <td>{{ $patient->phone }}</td>
                        <td>{{ $patient->birthdate }}</td>
                        <td>{{ $patient->gender }}</td>
                        <td>
                            @php
                                $bookingNames = isset($patient->bookings)
                                    ? collect($patient->bookings->map(function($b){ return optional($b->service)->name; })->filter()->all())
                                    : collect();
                                $directNames = isset($patient->services)
                                    ? collect($patient->services->pluck('name')->filter()->all())
                                    : collect();
                                $names = collect()->merge($bookingNames)->merge($directNames)->unique()->values();
                            @endphp
                            @if($names->count())
                                <ul class="mb-0 ps-3">
                                    @foreach($names as $name)
                                        <li>{{ $name }}</li>
                                    @endforeach
                                </ul>
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            @php
                                $bookingNames = isset($patient->bookings)
                                    ? collect($patient->bookings->map(function($b){ return optional($b->service)->name; })->filter()->all())
                                    : collect();
                                $directNames = isset($patient->services)
                                    ? collect($patient->services->pluck('name')->filter()->all())
                                    : collect();
                                $names = collect()->merge($bookingNames)->merge($directNames)->unique()->values();
                                $hasServices = $names->count() > 0;

                                $hasResult = \App\Models\PatientResult::where('patient_id', $patient->id)->exists();
                                if (!$hasResult) {
                                    $hasResult = \App\Models\LabResult::where('patient_name', $patient->name)->exists();
                                }
                            @endphp
                            @if($hasServices && !$hasResult)
                                <span class="badge bg-warning text-dark">Pending</span>
                            @else
                                @if(isset($patient->bookings) && $patient->bookings->count())
                                    <ul class="mb-0 ps-3">
                                        @foreach($patient->bookings as $booking)
                                            <li>{{ $booking->status ?? '-' }}</li>
                                        @endforeach
                                    </ul>
                                @else
                                    -
                                @endif
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    // Flash SweetAlert for success
    document.addEventListener('DOMContentLoaded', () => {
      const successMsg = @json(session('success'));
      if (successMsg) {
        Swal.fire({
          icon: 'success',
          iconColor: '#10b981',
          title: 'Exam Submitted',
          text: successMsg,
          backdrop: 'rgba(15, 16, 18, 0.45)',
          customClass: {
            popup: 'hc-swal',
            title: 'hc-swal-title',
            confirmButton: 'hc-swal-confirm'
          },
          buttonsStyling: false,
          confirmButtonText: 'Great!'
        });
      }
    });
    // User dropdown
    const userMenuBtn = document.getElementById('userMenuBtn');
    const userDropdown = document.getElementById('userDropdown');
    userMenuBtn.addEventListener('click', () => { userDropdown.classList.toggle('show'); });
    window.addEventListener('click', (e) => { if (!userMenuBtn.contains(e.target) && !userDropdown.contains(e.target)) userDropdown.classList.remove('show'); });

    // Toggle sections
    document.getElementById('toggleAccountInfo').addEventListener('click', function() {
      const accountInfo = document.getElementById('accountInfoSection');
      const examForm = document.getElementById('examFormSection');
      const welcome = document.getElementById('welcomeSection');
      const patientRecords = document.getElementById('patientRecordsSection');
      
      // Show Account Info and hide others
      accountInfo.style.display = 'block';
      examForm.style.display = 'none';
      patientRecords.style.display = 'none';
      if (welcome) welcome.style.display = 'none';
      
      // Update active state
      document.querySelectorAll('.btn-custom').forEach(btn => btn.classList.remove('active'));
      this.classList.add('active');
    });

    // Auto-play video carousel without arrow clicks
    (function(){
      const carouselEl = document.getElementById('welcomeCarousel');
      if (!carouselEl || !window.bootstrap) return;

      const carousel = new bootstrap.Carousel(carouselEl, {
        interval: false,
        ride: false,
        pause: false,
        wrap: true
      });

      // On slide change, pause all videos and play the active one from start
      function playActiveVideo() {
        carouselEl.querySelectorAll('video').forEach(v => { try { v.pause(); } catch(_){} });
        const activeVideo = carouselEl.querySelector('.carousel-item.active video');
        if (activeVideo) {
          try { activeVideo.currentTime = 0; activeVideo.play(); } catch(_) {}
        }
      }

      // When any video ends, advance to next slide
      carouselEl.querySelectorAll('.carousel-item video').forEach(v => {
        v.addEventListener('ended', () => carousel.next());
      });

      carouselEl.addEventListener('slid.bs.carousel', playActiveVideo);
      carouselEl.addEventListener('shown.bs.carousel', playActiveVideo);

      // Kick off playback on load
      playActiveVideo();
    })();

    document.getElementById('toggleExamForm').addEventListener('click', function() {
      const examForm = document.getElementById('examFormSection');
      const accountInfo = document.getElementById('accountInfoSection');
      const welcome = document.getElementById('welcomeSection');
      const patientRecords = document.getElementById('patientRecordsSection');
      
      // Show Exam Form and hide others
      examForm.style.display = 'block';
      accountInfo.style.display = 'none';
      patientRecords.style.display = 'none';
      if (welcome) welcome.style.display = 'none';
      
      // Update active state
      document.querySelectorAll('.btn-custom').forEach(btn => btn.classList.remove('active'));
      this.classList.add('active');
    });

    document.getElementById('togglePatientRecords').addEventListener('click', function() {
      const patientRecords = document.getElementById('patientRecordsSection');
      const accountInfo = document.getElementById('accountInfoSection');
      const examForm = document.getElementById('examFormSection');
      const welcome = document.getElementById('welcomeSection');
      
      // Show Patient Records and hide others
      patientRecords.style.display = 'block';
      accountInfo.style.display = 'none';
      examForm.style.display = 'none';
      if (welcome) welcome.style.display = 'none';
      
      // Update active state
      document.querySelectorAll('.btn-custom').forEach(btn => btn.classList.remove('active'));
      this.classList.add('active');
    });

    // jQuery behaviors preserved
    $(document).ready(function () {
      // Helper: populate lab tests select from booked services
      function populateLabTests(services) {
        const select = $('#lab_test_id');
        select.empty();
        if (!services || services.length === 0) {
          select.append('<option value="" disabled selected>No booked lab tests found</option>');
          select.prop('disabled', true);
          return;
        }
        // Group by category
        const grouped = {};
        services.forEach(s => {
          const cat = s.category || 'Uncategorized';
          grouped[cat] = grouped[cat] || [];
          grouped[cat].push(s);
        });
        select.append('<option value="">-- Select Test --</option>');
        Object.keys(grouped).sort().forEach(cat => {
          const items = grouped[cat];
          const $optgroup = $('<optgroup>').attr('label', cat);
          items.forEach(it => {
            $optgroup.append('<option value="' + it.name + '">' + it.name + '</option>');
          });
          select.append($optgroup);
        });
        select.prop('disabled', false);
      }

      // Initialize select disabled until patient is chosen
      populateLabTests([]);

      // Autocomplete for patient search
      $('#patient_search').keyup(function () {
        let query = $(this).val();
        if (query.length >= 2) {
          $.ajax({
            url: "{{ route('staff.searchPatient') }}",
            type: "GET",
            data: { query: query },
            success: function (data) {
              let dropdown = $('#patientList');
              dropdown.empty();
              if (data.length > 0) {
                data.forEach(function (patient) {
                  dropdown.append(
                    '<div class="autocomplete-suggestion" data-id="' + patient.id + '" data-name="' + (patient.name || '') + '">' +
                    (patient.name || '') + ' (' + patient.id + ')' +
                    '</div>'
                  );
                });
                dropdown.show();
              } else {
                dropdown.hide();
              }
            }
          });
        } else {
          $('#patientList').hide();
          $('#patient_id').val('');
          // Reset lab tests when input cleared
          populateLabTests([]);
        }
      });

      // Click select patient from dropdown
      $(document).on('click', '.autocomplete-suggestion', function () {
        let id = $(this).data('id');
        let name = $(this).data('name') || $(this).text();
        $('#patient_id').val(id);
        $('#patient_search').val(name);
        $('#patientList').hide();

        // Fetch booked services for this patient and populate lab tests
        $.ajax({
          url: "{{ route('staff.bookedServices') }}",
          type: "GET",
          data: { patient_id: id },
          success: function (data) {
            populateLabTests(data);
          },
          error: function () {
            populateLabTests([]);
          }
        });
      });

      // Keep submit button unchanged when selecting a test
      $('#lab_test_id').change(function () {
        $('.btn-submit').show();
        $('.btn-edit').hide();
        $('form').attr('action', "{{ route('staff.submitExam') }}");
      });
    });
  </script>

</body>
</html>