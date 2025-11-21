{{-- resources/views/admindashboard.blade.php --}}
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - HealthCare</title>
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

    * { 
      box-sizing: border-box; 
      margin: 0;
      padding: 0;
    }

    .swal2-popup.swal-no-result {
      background: linear-gradient(135deg, #f0fff4, #c6f6d5);
      border-radius: 24px;
      padding: 2.2rem 2.6rem;
      color: #22543d;
      box-shadow: 0 20px 60px rgba(16, 185, 129, 0.35);
    }
    .swal2-popup.swal-no-result .swal2-title {
      font-size: 1.6rem;
      font-weight: 800;
      color: #276749;
    }
    .swal2-popup.swal-no-result .swal2-html-container {
      font-size: 1.05rem;
      margin-top: 1rem;
      color: #2f855a;
    }
    .swal2-confirm.swal-no-result-btn {
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      color: #fff;
      border-radius: 12px;
      padding: 0.7rem 1.8rem;
      font-weight: 700;
      box-shadow: 0 8px 22px rgba(16, 185, 129, 0.45);
    }
    .swal2-confirm.swal-no-result-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 12px 30px rgba(16, 185, 129, 0.5);
    }

    .swal2-popup.swal-hardcopy-success {
      background: linear-gradient(135deg, #e6fffa, #b2f5ea);
      border-radius: 24px;
      padding: 2.4rem 2.8rem;
      color: #134e4a;
      box-shadow: 0 20px 60px rgba(13, 148, 136, 0.35);
    }
    .swal2-popup.swal-hardcopy-success .swal2-title {
      font-size: 1.7rem;
      font-weight: 800;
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
      border-radius: 12px;
      padding: 0.7rem 1.9rem;
      font-weight: 700;
      box-shadow: 0 10px 24px rgba(20, 184, 166, 0.45);
    }
    .swal2-confirm.swal-hardcopy-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 12px 30px rgba(20, 184, 166, 0.5);
    }
    
    .swal-upload-success {
      background: linear-gradient(135deg, #f0fff4, #dcfce7);
      border-radius: 24px;
      padding: 2rem 2.4rem;
      color: #14532d;
      box-shadow: 0 20px 60px rgba(16, 185, 129, 0.25);
    }
    .swal-upload-success .swal2-title {
      font-size: 1.6rem;
      font-weight: 800;
      color: #166534;
    }
    .swal2-confirm.swal-upload-btn {
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      color: #fff;
      border-radius: 12px;
      padding: 0.7rem 1.6rem;
      font-weight: 700;
      box-shadow: 0 10px 24px rgba(16, 185, 129, 0.45);
    }
    .swal2-confirm.swal-upload-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 12px 30px rgba(16, 185, 129, 0.5);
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

    aside {
      background: rgba(255, 255, 255, 0.7);
      backdrop-filter: blur(20px);
      color: var(--dark);
      width: 320px;
      padding: 30px 18px;
      display: flex;
      flex-direction: column;
      position: fixed;
      top: 0;
      left: 0;
      height: 100vh;
      overflow-y: auto;
      overflow-x: hidden;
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
      margin: 0 0 35px;
      text-align: center;
      color: var(--primary);
      font-size: 1.5rem;
      font-weight: 900;
      letter-spacing: -0.5px;
      padding-bottom: 25px;
      border-bottom: 2px solid rgba(16, 185, 129, 0.2);
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 12px;
      line-height: 1.3;
    }

    aside h2 i {
      font-size: 1.6rem;
      flex-shrink: 0;
    }

    aside p.fw-bold {
      color: var(--gray);
      font-size: 0.7rem;
      text-transform: uppercase;
      letter-spacing: 1px;
      margin: 20px 0 10px;
      font-weight: 700;
      padding: 0 4px;
    }

    body.dark-mode aside p.fw-bold {
      color: #94a3b8;
    }

    .btn-custom {
      background: transparent;
      color: var(--gray) !important;
      border: none;
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 14px 16px;
      margin-bottom: 6px;
      border-radius: 12px;
      font-weight: 500;
      font-size: 0.9rem;
      position: relative;
      overflow: hidden;
      text-align: left;
      text-decoration: none;
      white-space: normal;
      line-height: 1.4;
      min-height: 48px;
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
      font-size: 1.15rem;
      width: 22px;
      text-align: center;
      flex-shrink: 0;
    }

    .btn-custom > span {
      flex: 1;
      display: flex;
      align-items: center;
      gap: 12px;
      word-break: break-word;
    }

    .btn-custom > span > span {
      flex: 1;
    }

    .btn-custom[data-bs-toggle="collapse"] {
      justify-content: space-between;
    }

    .btn-custom[data-bs-toggle="collapse"] .fa-chevron-down {
      transition: transform 0.3s ease;
      font-size: 0.8rem;
      flex-shrink: 0;
      margin-left: auto;
    }

    .btn-custom[data-bs-toggle="collapse"]:not(.collapsed) .fa-chevron-down {
      transform: rotate(180deg);
    }

    .collapse .btn-custom {
      padding-left: 50px;
      font-size: 0.875rem;
      min-height: 44px;
    }

    body.dark-mode .btn-custom {
      color: #94a3b8 !important;
    }

    body.dark-mode .btn-custom:hover,
    body.dark-mode .btn-custom.active {
      color: var(--primary-light) !important;
    }

    header {
      position: fixed;
      top: 0;
      left: 320px;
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

    main { 
      flex-grow: 1; 
      padding: 100px 40px 40px; 
      margin-left: 320px;
      position: relative;
      z-index: 1;
    }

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

    .alert-info {
      background: rgba(59, 130, 246, 0.15);
      color: #1e40af;
      border-left: 4px solid #3b82f6;
    }

    body.dark-mode .alert-danger {
      background: rgba(239, 68, 68, 0.2);
      color: #fca5a5;
    }

    body.dark-mode .alert-success {
      background: rgba(16, 185, 129, 0.2);
      color: #6ee7b7;
    }

    body.dark-mode .alert-info {
      background: rgba(59, 130, 246, 0.2);
      color: #93c5fd;
    }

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
      cursor: default;
    }

    .card-header[style*="cursor:pointer"] {
      cursor: pointer !important;
      transition: all 0.3s ease;
    }

    .card-header[style*="cursor:pointer"]:hover {
      background: linear-gradient(135deg, var(--primary-dark) 0%, #047857 100%);
    }

    .card-header i {
      margin-right: 10px;
    }

    .card-header .toggle-icon {
      transition: transform 0.3s ease;
    }

    .card-body { 
      padding: 30px;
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

    .form-control.is-invalid {
      border-color: #ef4444;
    }

    .invalid-feedback {
      color: #dc2626;
      font-size: 0.875rem;
      margin-top: -15px;
      margin-bottom: 15px;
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

    .table .badge {
      padding: 6px 12px;
      border-radius: 8px;
      font-weight: 600;
      font-size: 0.85rem;
    }

    /* Ensure modal table content is always readable */
    .modal .table th,
    .modal .table td {
        color: var(--dark);
    }

    body.dark-mode .modal-body,
    body.dark-mode .modal .col-form-label {
        color: var(--text-light);
    }

    body.dark-mode .modal .table th {
        background-color: rgba(16, 185, 129, 0.25);
        color: #fff;
    }

    body.dark-mode .modal .table td {
        color: var(--text-light);
    }

    /* Button Styles */
    .btn {
      transition: all 0.3s ease;
      font-weight: 600;
      border-radius: 12px;
      padding: 10px 20px;
    }

    .btn-primary {
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      border: none;
      box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
    }

    .btn-danger {
      box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
    }

    .btn-danger:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(239, 68, 68, 0.4);
    }

    .btn-secondary {
      background: #e5e7eb;
      color: #374151;
      border: none;
    }

    .btn-secondary:hover {
      background: #d1d5db;
      transform: translateY(-2px);
    }

    body.dark-mode .btn-secondary {
      background: #374151;
      color: #e5e7eb;
    }

    .btn-sm {
      padding: 8px 16px;
      font-size: 0.875rem;
    }

    /* Modal Styling */
    .modal-content {
      border: none;
      border-radius: 24px;
      overflow: hidden;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
      background: var(--white);
    }

    body.dark-mode .modal-content {
      background: var(--dark-card);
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
    }

    .modal-footer {
      padding: 20px 30px;
      border: none;
    }

    .btn-close {
      filter: brightness(0) invert(1);
    }

    /* Summary cards alignment */
    .summary-card-body {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      min-height: 180px;
      width: 100%;
    }
    .summary-card {
      width: 100%;
      max-width: 100%;
      min-width: 330px;
      margin-left: 45px;
      margin-right: 750px;
    }

    /* Larger horizontal gap between the two summary cards */
    .summary-row {
      --bs-gutter-x: 4rem;
    }

    /* Lab Results card width */
    #labResultsSection {
      width: calc(100vw - 360px); /* viewport minus 320px sidebar and ~40px padding */
      max-width: none; /* fill available space */
    }

    /* Ensure Lab Results table fills the card width */
    #labResultsSection .table {
      width: 100% !important;
    }

    /* Custom modal positioning to account for sidebar */
    @media (min-width: 769px) {
      #todaysBookingsModal .modal-dialog,
      #todaysQueuesModal .modal-dialog {
        margin-left: calc(35% - 150px); /* 50% of viewport - half of sidebar */
      }
    }

    @media (max-width: 768px) {
      #todaysBookingsModal .modal-dialog,
      #todaysQueuesModal .modal-dialog {
        margin-left: calc(50% - 120px); /* 50% of viewport - half of sidebar */
      }
    }
    /* Responsive */
    @media (max-width: 768px) {
      aside {
        width: 240px;
        padding: 25px 14px;
      }
      
      aside h2 {
        font-size: 1.3rem;
        margin-bottom: 25px;
      }
      
      .btn-custom {
        font-size: 0.85rem;
        padding: 12px 14px;
        gap: 10px;
      }
      
      .btn-custom i {
        font-size: 1.05rem;
        width: 20px;
      }
      
      header {
        left: 240px;
        padding: 15px 20px;
      }
      
      main {
        margin-left: 240px;
        padding: 90px 20px 20px;
      }
      
      .card-body {
        padding: 20px;
      }

      .dark-toggle-btn {
        width: 50px;
        height: 50px;
        font-size: 18px;
        bottom: 20px;
        right: 20px;
      }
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
    
    <button class="btn btn-custom w-100 mb-2 d-flex justify-content-between align-items-center"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#usersMenu"
            aria-expanded="false"
            aria-controls="usersMenu">
      <span><i class="fa-solid fa-users"></i> <span>Manage Users</span></span>
      <i class="fa-solid fa-chevron-down"></i>
    </button>
    <div id="usersMenu" class="collapse">
      <a href="{{ route('admin.new_patient') }}" class="btn btn-custom w-100 mb-2 {{ Request::routeIs('admin.new_patient') ? 'active' : '' }}">
        <i class="fa-solid fa-user-plus"></i> Register New Patient
      </a>
      <a href="{{ route('admin.old_patient') }}" class="btn btn-custom w-100 mb-2 {{ Request::routeIs('admin.old_patient') ? 'active' : '' }}">
        <i class="fa-solid fa-users"></i> Manage Old Patient
      </a>
      <a href="{{ route('admin.new_staff') }}" class="btn btn-custom w-100 mb-2 {{ Request::routeIs('admin.new_staff') ? 'active' : '' }}">
        <i class="fa-solid fa-id-badge"></i> Register New Staff
      </a>
      <a href="{{ route('admin.staff_list') }}" class="btn btn-custom w-100 mb-3 {{ Request::routeIs('admin.staff_list') ? 'active' : '' }}">
        <i class="fa-solid fa-users"></i> Manage Staff
      </a>
    </div>

    <p class="fw-bold mb-2">SMS Notification & Hardcopy</p>
    <button class="btn btn-custom w-100 mb-2" data-bs-toggle="modal" data-bs-target="#releaseDateModal">
      <i class="fa-solid fa-calendar-days"></i> Set Release Date
    </button>
    <button class="btn btn-custom w-100 mb-2" data-bs-toggle="modal" data-bs-target="#additionalCopyModal">
      <i class="fa-solid fa-file-invoice"></i> Additional Hardcopy
    </button>

    <p class="fw-bold mb-2">Lab Results Management</p>
    <button id="toggleLabResults" type="button" class="btn btn-custom w-100 mb-3">
      <i class="fa-solid fa-vials"></i> Manage Lab Results
    </button>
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
    <h3>Admin Dashboard</h3>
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
    @if ($errors->any())
      @php
        $filteredErrors = collect($errors->all())->reject(fn ($error) => $error === 'No lab result found for the selected patient. Please upload a lab result first.');
      @endphp
      @if ($filteredErrors->isNotEmpty())
        <div class="alert alert-danger">
          <strong>There were some problems with your input:</strong>
          <ul class="mb-0 mt-2">
            @foreach ($filteredErrors as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif
    @endif

    @if (session('success'))
      @php
        $successMessage = session('success');
      @endphp
      {{-- Success handled via SweetAlert below --}}
    @endif

    <div id="summaryRow" class="row gx-5 gy-4 summary-row" style="{{ request()->routeIs('admin.lab_results.*') ? 'display:none;' : '' }}">
        <div class="col-12 col-md-4 col-lg-4">
            <div class="card summary-card" data-bs-toggle="modal" data-bs-target="#todaysBookingsModal" style="cursor: pointer;">
                <div class="card-body text-center summary-card-body">
                    <i class="fa-solid fa-calendar-check fa-4x text-primary mb-3"></i>
                    <h5 class="card-title">Today's Bookings</h5>
                    <p class="card-text">Click to view today's bookings.</p>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4 col-lg-4">
            <div class="card summary-card" data-bs-toggle="modal" data-bs-target="#todaysQueuesModal" style="cursor: pointer;">
                <div class="card-body text-center summary-card-body">
                    <i class="fa-solid fa-users fa-4x text-primary mb-3"></i>
                    <h5 class="card-title">Today's Assigned Queues</h5>
                    <p class="card-text">Click to view today's assigned queues.</p>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4 col-lg-4">
            <div id="financeReportCard" class="card summary-card" data-bs-toggle="modal" data-bs-target="#financeReportModal" style="cursor: pointer;">
                <div class="card-body text-center summary-card-body">
                    <i class="fa-solid fa-file-invoice-dollar fa-4x text-primary mb-3"></i>
                    <h5 class="card-title">Finance Report</h5>
                    <p class="card-text">Click to view and download summary.</p>
                </div>
            </div>
        </div>
    </div>

    <div id="summaryChartContainer" style="{{ request()->routeIs('admin.lab_results.*') ? 'display:none;' : '' }}">
      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center"><span><i class="fa-solid fa-chart-column"></i> Dashboard Summary</span><div class="d-flex align-items-center gap-2"><label for="summaryTime" class="mb-0" style="font-weight:500;">Time</label><select id="summaryTime" class="form-select form-select-sm" style="width:auto; min-width:140px;"><option value="today" selected>Today</option><option value="weekly">Weekly</option><option value="monthly">Monthly</option><option value="yearly">Yearly</option></select></div></div>
        <div class="card-body">
          <div style="height: 320px;">
            <canvas id="summaryChart"></canvas>
          </div>
        </div>
      </div>
    </div>

    <div class="card" id="labResultsSection" style="{{ request()->routeIs('admin.lab_results.*') ? '' : 'display:none;' }}">
      <div class="card-header"><i class="fa-solid fa-vials"></i> Lab Results</div>
      <div class="card-body">
        {{-- Upload form (supports multiple PDF files) --}}
        <form action="{{ route('admin.lab_results.store') }}" method="POST" enctype="multipart/form-data" class="row g-2 align-items-end mb-3">
          @csrf
          <div class="col-md-4">
            <label class="form-label">Patient</label>
            <select name="patient_id" class="form-select" required>
              <option value="">-- Select Patient --</option>
              @foreach($patients as $patient)
                <option value="{{ $patient->id }}">{{ $patient->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-5">
            <label class="form-label">Result Files (PDF, multiple)</label>
            <input type="file" name="files[]" class="form-control" accept="application/pdf,.pdf" multiple required>
          </div>
          <div class="col-md-3">
            <button type="submit" class="btn btn-primary w-100"><i class="fa-solid fa-upload"></i> Upload</button>
          </div>
        </form>

        {{-- Results table --}}
        <table class="table table-striped table-hover">
          <thead class="table-success">
            <tr>
              <th>ID</th>
              <th>Patient</th>
              <th>File</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            @forelse($lab_results as $result)
              <tr>
                <td>{{ $result->id }}</td>
                <td>{{ $result->patient_name ?? 'N/A' }}</td>
                <td>
                  <a href="{{ route('admin.lab_results.view', $result->id) }}" class="btn btn-primary btn-sm" target="_blank">View PDF</a>
                </td>
                <td>
                  <form action="{{ route('admin.lab_results.destroy', $result->id) }}" method="POST" onsubmit="return confirm('Delete this result?');">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i> Delete</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr><td colspan="4" class="text-center">No lab results uploaded yet.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </main>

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
          <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="btn btn-danger" style="padding: 12px 30px; border-radius: 12px; font-weight: 600; min-width: 120px; background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); border: none;">
              <i class="fa-solid fa-right-from-bracket"></i> Logout
            </button>
          </form>
        </div>
      </div>
  </div>
  </div>

  <div class="modal fade" id="financeReportModal" tabindex="-1" aria-labelledby="financeReportModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-xl">
          <div class="modal-content">
              <div class="modal-header">
                  <h5 class="modal-title" id="financeReportModalLabel">Finance Report</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                  <div class="row g-3 align-items-end mb-3">
                      <div class="col-md-4">
                          <label class="form-label">Filter by</label>
                          <select id="frFilterType" class="form-select">
                              <option value="status">Status</option>
                              <option value="time">Time</option>
                              <option value="date">Date</option>
                          </select>
                      </div>
                      <div class="col-md-4">
                          <label class="form-label" id="frValueLabel">Value</label>
                          <select id="frFilterValue" class="form-select"></select>
                          <div id="frDateWrapper" class="d-none mt-2">
                              <label class="form-label">Date</label>
                              <input type="date" id="frDate" class="form-control" value="{{ now()->format('Y-m-d') }}">
                          </div>
                      </div>
                      <div class="col-md-4 d-flex gap-2">
                          <button id="frLoadBtn" type="button" class="btn btn-primary">Show Report</button>
                          <button id="frDownloadBtn" type="button" class="btn btn-secondary">Print</button>
                      </div>
                  </div>
                  <div id="frSummary" class="mb-3">
                      <div class="d-flex flex-wrap gap-2">
                          <span class="badge bg-success">Online ₱<span data-online>0.00</span></span>
                          <span class="badge bg-info text-dark">Cash ₱<span data-cash>0.00</span></span>
                          <span class="badge bg-primary">Total ₱<span data-grand>0.00</span></span>
                      </div>
                  </div>
                  <table class="table table-striped align-middle">
                      <thead>
                          <tr>
                              <th>Type</th>
                              <th>Base Ref</th>
                              <th>Patient</th>
                              <th>Payment Method</th>
                              <th>Status</th>
                              <th>Date</th>
                              <th class="text-end">Amount</th>
                          </tr>
                      </thead>
                      <tbody id="frTableBody"></tbody>
                  </table>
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

              @foreach($patients as $patient)
                <option value="{{ $patient->id }}">{{ $patient->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-5">
            <label class="form-label">Result Files (PDF, multiple)</label>
            <input type="file" name="files[]" class="form-control" accept="application/pdf,.pdf" multiple required>
          </div>
          <div class="col-md-3">
            <button type="submit" class="btn btn-primary w-100"><i class="fa-solid fa-upload"></i> Upload</button>
          </div>
        </form>

        {{-- Results table --}}
        <table class="table table-striped table-hover">
          <thead class="table-success">
            <tr>
              <th>ID</th>
              <th>Patient</th>
              <th>File</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            @forelse($lab_results as $result)
              <tr>
                <td>{{ $result->id }}</td>
                <td>{{ $result->patient_name ?? 'N/A' }}</td>
                <td>
                  <a href="{{ route('admin.lab_results.view', $result->id) }}" class="btn btn-primary btn-sm" target="_blank">View PDF</a>
                </td>
                <td>
                  <form action="{{ route('admin.lab_results.destroy', $result->id) }}" method="POST" onsubmit="return confirm('Delete this result?');">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i> Delete</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr><td colspan="4" class="text-center">No lab results uploaded yet.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </main>

  <!-- Today's Bookings Modal -->
  <div class="modal fade" id="todaysBookingsModal" tabindex="-1" aria-labelledby="todaysBookingsModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-xl">
          <div class="modal-content">
              <div class="modal-header">
                  <h5 class="modal-title" id="todaysBookingsModalLabel">Today's Bookings</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                  <table class="table table-striped">
                      <thead>
                          <tr>
                              <th>#</th>
                              <th>Patient</th>
                              <th>Service</th>
                              <th>Status</th>
                              <th>Created At</th>
                          </tr>
                      </thead>
                      <tbody>
                          @forelse(($todayBookingsList ?? []) as $booking)
                              <tr>
                                  <td>{{ $booking->id }}</td>
                                  <td>{{ $booking->patient->name ?? 'N/A' }}</td>
                                  <td>{{ $booking->service->name ?? 'N/A' }}</td>
                                  <td>{{ ucfirst($booking->status) }}</td>
                                  <td>{{ optional($booking->created_at)->format('Y-m-d H:i') }}</td>
                              </tr>
                          @empty
                              <tr>
                                  <td colspan="5" class="text-center">No bookings today.</td>
                              </tr>
                          @endforelse
                      </tbody>
                  </table>
              </div>
          </div>
      </div>
  </div>

  <!-- Today's Assigned Queues Modal -->
  <div class="modal fade" id="todaysQueuesModal" tabindex="-1" aria-labelledby="todaysQueuesModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-xl">
          <div class="modal-content">
              <div class="modal-header">
                  <h5 class="modal-title" id="todaysQueuesModalLabel">Today's Assigned Queues</h5>
                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                  <form method="GET" action="{{ route('admin.dashboard') }}" class="row g-3 align-items-center mb-4">
                      <input type="hidden" name="queues_filter" value="1">
                      <div class="col-auto">
                          <label for="filter_date_modal" class="col-form-label">Filter by Date:</label>
                      </div>
                      <div class="col-auto">
                          <input type="date" class="form-control" id="filter_date_modal" name="filter_date" value="{{ (isset($filterDate) ? $filterDate : now())->format('Y-m-d') }}">
                      </div>
                      <div class="col-auto">
                          <button type="submit" class="btn btn-primary">Show</button>
                      </div>
                  </form>
                  <table class="table table-striped align-middle">
                      <thead>
                          <tr>
                              <th>Patient</th>
                              <th>Queue #</th>
                              <th>Services</th>
                              <th>Appointment Date</th>
                              <th>Settled At</th>
                          </tr>
                      </thead>
                      <tbody>
                          @forelse(($todaysQueues ?? []) as $q)
                              <tr>
                                  <td>{{ optional($q->patient)->name ?? 'N/A' }}</td>
                                  <td><span class="badge bg-primary">#{{ $q->queue_number }}</span></td>
                                  <td>{{ implode(' / ', $q->services ?? []) }}</td>
                                  <td>{{ optional($q->appointment_date)->format('Y-m-d') }}</td>
                                  <td>{{ optional($q->settled_at)->setTimezone('Asia/Manila')->format('h:i A') }}</td>
                              </tr>
                          @empty
                              <tr>
                                  <td colspan="5" class="text-center">No queues assigned for this date.</td>
                              </tr>
                          @endforelse
                      </tbody>
                  </table>
              </div>
          </div>
      </div>
  </div>

  <!-- Other Modals -->
  @include('partials.admin_modals')

  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1"></script>
  <script>
    // User dropdown
    const userMenuBtn = document.getElementById('userMenuBtn');
    const userDropdown = document.getElementById('userDropdown');
    userMenuBtn.addEventListener('click', () => { userDropdown.classList.toggle('show'); });
    window.addEventListener('click', (e) => { if (!userMenuBtn.contains(e.target) && !userDropdown.contains(e.target)) userDropdown.classList.remove('show'); });

    // Toggle Lab Results section and hide/show Today's Bookings and Queues
    document.getElementById('toggleLabResults').addEventListener('click', () => {
      const labSection = document.getElementById('labResultsSection');
      const summaryRow = document.getElementById('summaryRow');
      const summaryChart = document.getElementById('summaryChartContainer');
      const willShow = (labSection.style.display === 'none' || labSection.style.display === '');
      labSection.style.display = willShow ? 'block' : 'none';
      // When lab results are shown, hide the summary tiles; when hidden, show them
      if (summaryRow) summaryRow.style.display = willShow ? 'none' : '';
      if (summaryChart) summaryChart.style.display = willShow ? 'none' : '';
    });

    (function(){
      const canvas = document.getElementById('summaryChart');
      if (!canvas || typeof Chart === 'undefined') return;

      const endpoint = "{{ route('admin.finance.report') }}";
      const timeSel = document.getElementById('summaryTime');
      const ctx = canvas.getContext('2d');
      let chart;

      const renderChart = (summary) => {
        const online = Number((summary && summary.online_total) || 0);
        const cash = Number((summary && summary.cash_total) || 0);
        const total = Number((summary && summary.grand_total) || 0);
        const data = [online, cash, total];
        if (chart) {
          chart.data.datasets[0].data = data;
          chart.update();
          return;
        }
        chart = new Chart(ctx, {
          type: 'bar',
          data: {
            labels: ['Online', 'Cash', 'Total'],
            datasets: [
              {
                label: 'Amount (₱)',
                data: data,
                backgroundColor: ['#22c55e', '#0ea5e9', '#a855f7'],
                borderColor: ['#16a34a', '#0284c7', '#7e22ce'],
                borderWidth: 1
              }
            ]
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
              y: {
                beginAtZero: true,
                title: { display: true, text: 'PHP' },
                ticks: { callback: (v) => '₱' + Number(v).toLocaleString() }
              }
            },
            plugins: {
              legend: { display: false },
              tooltip: {
                callbacks: {
                  label: (ctx) => `₱${Number(ctx.parsed.y).toLocaleString(undefined,{minimumFractionDigits:2, maximumFractionDigits:2})}`
                }
              }
            }
          }
        });
      };

      async function load(time) {
        const qs = new URLSearchParams();
        qs.set('time', time || 'today');
        qs.set('status', 'all');
        try {
          const res = await fetch(endpoint + '?' + qs.toString(), { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' });
          const j = res && res.ok ? await res.json() : null;
          renderChart(j?.summary);
        } catch (e) {
          renderChart(null);
        }
      }

      if (timeSel) timeSel.addEventListener('change', () => load(timeSel.value));
      load(timeSel ? timeSel.value : 'today');
    })();

      (function(){
        const modalEl = document.getElementById('financeReportModal');
        if (!modalEl) return;
        const typeSel = document.getElementById('frFilterType');
        const valueSel = document.getElementById('frFilterValue');
        const dateWrap = document.getElementById('frDateWrapper');
        const dateInput = document.getElementById('frDate');
        const loadBtn = document.getElementById('frLoadBtn');
        const downloadBtn = document.getElementById('frDownloadBtn');
        const tbody = document.getElementById('frTableBody');
        const sum = document.getElementById('frSummary');
        const onlineEl = sum.querySelector('[data-online]');
        const cashEl = sum.querySelector('[data-cash]');
        const grandEl = sum.querySelector('[data-grand]');
        const valueLabel = document.getElementById('frValueLabel');
        const endpoint = "{{ route('admin.finance.report') }}";

        function setOptions() {
          const t = typeSel.value;
          if (t === 'date') {
            if (dateWrap) dateWrap.classList.remove('d-none');
            if (valueSel) valueSel.classList.add('d-none');
            if (valueLabel) valueLabel.classList.add('d-none');
            return;
          }
          const opts = t === 'status'
            ? [
                {v:'all', t:'All'},
                {v:'online', t:'Online transaction'},
                {v:'cash', t:'Cash'}
              ]
            : [
                {v:'today', t:'Today'},
                {v:'weekly', t:'Weekly'},
                {v:'monthly', t:'Monthly'},
                {v:'yearly', t:'Yearly'}
              ];
          if (dateWrap) dateWrap.classList.add('d-none');
          if (valueSel) valueSel.classList.remove('d-none');
          if (valueLabel) valueLabel.classList.remove('d-none');
          valueSel.innerHTML = '';
          opts.forEach(o => { const opt = document.createElement('option'); opt.value=o.v; opt.textContent=o.t; valueSel.appendChild(opt); });
          if (t === 'status') { valueSel.value = 'online'; }
        }

        async function load(download){
          const t = typeSel.value;
          const v = valueSel.value;
          const qs = new URLSearchParams();
          if (t === 'status') {
            qs.set('status', v || 'all');
          } else if (t === 'time') {
            qs.set('time', v || 'today');
            qs.set('status', 'all');
          } else if (t === 'date') {
            const d = (dateInput && dateInput.value) ? dateInput.value : new Date().toISOString().slice(0,10);
            qs.set('date', d);
            qs.set('status', 'all');
          }
          if (download) { qs.set('download','1'); window.open(endpoint + '?' + qs.toString(), '_blank'); return; }
          const res = await fetch(endpoint + '?' + qs.toString(), { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' });
          if (!res.ok) {
            tbody.innerHTML = `<tr><td colspan="7" class="text-center text-danger">Failed to load report (${res.status})</td></tr>`;
            return;
          }
          let data;
          try {
            data = await res.json();
          } catch (e) {
            const txt = await res.text();
            tbody.innerHTML = `<tr><td colspan="7" class="text-center text-danger">Unexpected response. Please refresh. Debug: ${String(txt).slice(0,200)}...</td></tr>`;
            return;
          }
          onlineEl.textContent = Number(data.summary.online_total || 0).toFixed(2);
          cashEl.textContent = Number(data.summary.cash_total || 0).toFixed(2);
          grandEl.textContent = Number(data.summary.grand_total || 0).toFixed(2);
          tbody.innerHTML = '';
          if (!data.items || !data.items.length) {
            tbody.innerHTML = `<tr><td colspan="7" class="text-center text-muted">No records found for the selected filter.</td></tr>`;
            return;
          }
          (data.items || []).forEach(r => {
            const tr = document.createElement('tr');
            tr.innerHTML = `<td>${r.type||''}</td><td>${r.base_reference||''}</td><td>${r.patient_name||''}</td><td>${r.payment_method||''}</td><td>${(r.payment_status||'').toString()}</td><td>${r.booking_date||''}</td><td class="text-end">₱${Number(r.amount||0).toFixed(2)}</td>`;
            tbody.appendChild(tr);
          });
        }

        function printReport() {
          const w = window.open('', 'print');
          if (!w) return;
          const summaryHtml = sum ? sum.innerHTML : '';
          const rowsHtml = tbody ? tbody.innerHTML : '';
          const filterType = typeSel ? typeSel.value : '';
          let filterValue = '';
          if (filterType === 'date') { filterValue = dateInput && dateInput.value ? dateInput.value : ''; }
          else { filterValue = valueSel && valueSel.options && valueSel.selectedIndex >= 0 ? valueSel.options[valueSel.selectedIndex].text : ''; }
          const title = 'Finance Report';
          const styles = `
            <style>
              body { font-family: Arial, sans-serif; padding: 16px; color: #111; }
              h1 { font-size: 20px; margin: 0 0 8px 0; }
              .meta { margin-bottom: 12px; font-size: 12px; }
              table { width: 100%; border-collapse: collapse; }
              th, td { border: 1px solid #ddd; padding: 8px; font-size: 12px; }
              th { background: #f3f4f6; text-align: left; }
              .text-end { text-align: right; }
              .badges span { display: inline-block; margin-right: 8px; padding: 4px 8px; border-radius: 8px; background: #e5f9f0; }
            </style>
          `;
          const content = `
            <html>
              <head>
                <meta charset="utf-8">${styles}
                <title>${title}</title>
              </head>
              <body>
                <h1>${title}</h1>
                <div class="meta">Filter: ${filterType || ''} ${filterValue ? '(' + filterValue + ')' : ''} • Generated: ${new Date().toLocaleString()}</div>
                <div class="badges">${summaryHtml}</div>
                <table>
                  <thead>
                    <tr>
                      <th>Type</th>
                      <th>Base Ref</th>
                      <th>Patient</th>
                      <th>Payment Method</th>
                      <th>Status</th>
                      <th>Date</th>
                      <th class="text-end">Amount</th>
                    </tr>
                  </thead>
                  <tbody>${rowsHtml}</tbody>
                </table>
                <script>window.addEventListener('load', function(){ setTimeout(function(){ window.print(); }, 150); });<\/script>
              </body>
            </html>
          `;
          w.document.open();
          w.document.write(content);
          w.document.close();
        }

        typeSel.addEventListener('change', setOptions);
        loadBtn.addEventListener('click', () => load(false));
        downloadBtn.addEventListener('click', async () => { await load(false); printReport(); });
        modalEl.addEventListener('shown.bs.modal', () => { typeSel.value='date'; setOptions(); load(false); });
      })();
  </script>
  
  @if (session('success') && session('success') !== 'Additional hardcopy request submitted and payment recorded!')
    <script>
      document.addEventListener('DOMContentLoaded', () => {
        const msg = @json(session('success'));
        const title = (msg === 'Lab result uploaded successfully.')
          ? 'Lab Result Uploaded'
          : 'Success';
        Swal.fire({
          icon: 'success',
          iconHtml: '<i class="fa-solid fa-file-circle-check"></i>',
          title: title,
          text: msg,
          confirmButtonText: 'OK',
          customClass: {
            popup: 'swal-upload-success',
            confirmButton: 'swal-upload-btn'
          },
          showClass: { popup: 'animate__animated animate__fadeInUp' },
          hideClass: { popup: 'animate__animated animate__fadeOutDown' }
        });
      });
    </script>
  @endif
  
  @if ($errors->has('release_date') && $errors->first('release_date') === 'No lab result found for the selected patient. Please upload a lab result first.')
    <script>
      document.addEventListener('DOMContentLoaded', () => {
        Swal.fire({
          icon: 'warning',
          title: 'No Lab Result Found',
          text: 'No lab result found for the selected patient. Please upload a lab result first.',
          confirmButtonText: 'Got it',
          customClass: {
            popup: 'swal-no-result',
            confirmButton: 'swal-no-result-btn'
          },
          iconHtml: '<i class="fa-solid fa-vial-circle-xmark"></i>',
          showClass: {
            popup: 'animate__animated animate__fadeInDown'
          },
          hideClass: {
            popup: 'animate__animated animate__fadeOutUp'
          }
        });
      });
    </script>
  @endif
  
  @if(!empty($queuesFilterApplied))
    <script>
      document.addEventListener('DOMContentLoaded', () => {
        const el = document.getElementById('todaysQueuesCard');
        if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
      });
    </script>
  @endif
  
  @if (session('success') === 'Additional hardcopy request submitted and payment recorded!')
    <script>
      document.addEventListener('DOMContentLoaded', () => {
        Swal.fire({
          icon: 'success',
          title: 'Request Complete',
          text: 'Additional hardcopy request submitted and payment recorded!',
          confirmButtonText: 'Awesome',
          customClass: {
            popup: 'swal-hardcopy-success',
            confirmButton: 'swal-hardcopy-btn'
          },
          iconHtml: '<i class="fa-solid fa-file-circle-check"></i>',
          showClass: {
            popup: 'animate__animated animate__fadeInUp'
          },
          hideClass: {
            popup: 'animate__animated animate__fadeOutDown'
          }
        });
      });
    </script>
  @endif
</body>
</html>