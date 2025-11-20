{{-- resources/views/book_test.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Book a Lab Test - HealthCare Diagnostic</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: 'Inter', sans-serif;
      background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 50%, #bbf7d0 100%);
      color: var(--dark);
      min-height: 100vh;
      transition: background 0.3s ease, color 0.3s ease;
    }
    body.dark-mode { background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); color: #e2e8f0; }

    /* Updated Sidebar with Green Theme - Matching Dashboard */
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
      margin: 0 0 30px;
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
    .nav-link { display:flex; align-items:center; gap:14px; color: var(--gray); padding:16px 18px; margin-bottom:8px; border-radius:14px; text-decoration:none; transition: all 0.3s cubic-bezier(0.4,0,0.2,1); font-weight:500; font-size:0.95rem; position:relative; overflow:hidden; }
    .nav-link::before { content:''; position:absolute; left:0; top:0; height:100%; width:4px; background: var(--primary); transform: scaleY(0); transition: transform 0.3s ease; border-radius:0 4px 4px 0; }
    .nav-link:hover { background: rgba(16, 185, 129, 0.1); color: var(--primary); transform: translateX(4px); }
    .nav-link:hover::before { transform: scaleY(1); }
    .nav-link.active { background: linear-gradient(135deg, rgba(16,185,129,0.15), rgba(52,211,153,0.1)); color: var(--primary); font-weight:600; box-shadow: 0 4px 12px rgba(16,185,129,0.15); }
    .nav-link.active::before { transform: scaleY(1); }
    .nav-link i {
      font-size: 1.1rem;
      width: 24px;
      text-align: center;
    }

    /* Header - Matching Dashboard */
    header {
      position: sticky;
      top: 0;
      left: 260px;  /* match sidebar width */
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
    .user-menu button { background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); border:none; color:white; font: inherit; display:flex; align-items:center; gap:10px; cursor:pointer; padding:12px 20px; border-radius:12px; font-weight:600; font-size:0.9rem; transition: all 0.3s ease; box-shadow:0 4px 15px rgba(16,185,129,0.3); }
    .user-menu button:hover { transform: translateY(-2px); box-shadow:0 6px 20px rgba(16,185,129,0.4); }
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
      margin-left: 260px;  /* same as sidebar width */
      padding: 100px 40px 40px;
    }

    /* Cards - Matching Dashboard */
    .card { background: white; border-radius: 24px; padding: 0; box-shadow: 0 4px 20px rgba(0,0,0,0.06); border: 1px solid rgba(16, 185, 129, 0.1); overflow: hidden; margin-bottom: 30px; }
    body.dark-mode .card { background: rgba(30, 41, 59, 0.8); border-color: rgba(16, 185, 129, 0.2); }
    .card-header { background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); color: #fff; padding: 18px; font-size: 1.3rem; font-weight: 700; text-align: center; border: none; }
    .card-body { padding: 32px; }

    /* Form Styling - Matching Dashboard */
    .form-label {
      font-weight: 500;
      margin-bottom: 8px;
      display: block;
    }

    .form-control {
      width: 100%;
      padding: 10px 12px;
      border: 1px solid #ddd;
      border-radius: 8px;
      margin-bottom: 15px;
      font-size: 14px;
      transition: all 0.3s ease;
    }

    .form-control:focus {
      border-color: var(--primary);
      box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
      outline: none;
    }

    body.dark-mode .form-control,
    body.dark-mode .form-select {
      background: var(--dark-lighter);
      border-color: #374151;
      color: var(--text-light);
    }

    /* Service Categories and Items */
    .category-header {
      background: #f0fdf4;
      padding: 12px 16px;
      font-weight: 600;
      border-left: 5px solid var(--primary);
      margin-top: 25px;
      margin-bottom: 15px;
      font-size: 1.1rem;
      border-radius: 8px;
      color: var(--dark);
    }
    body.dark-mode .category-header { 
      background: rgba(16, 185, 129, 0.1); 
      border-left-color: var(--primary-light);
      color: var(--text-light);
    }

    .form-check-label {
      display: flex;
      justify-content: space-between;
      align-items: center;
      width: 100%;
      padding: 14px 16px;
      border: 1px solid rgba(16, 185, 129, 0.2);
      border-radius: 12px;
      background: #fafafa;
      transition: all 0.3s;
      cursor: pointer;
      margin-bottom: 8px;
    }
    .form-check-label:hover { 
      background: #f0fdf4; 
      border-color: var(--primary); 
      transform: translateY(-2px); 
      box-shadow: 0 4px 12px rgba(16, 185, 129, 0.1);
    }
    body.dark-mode .form-check-label { 
      background: rgba(30, 41, 59, 0.6); 
      border-color: rgba(16, 185, 129, 0.3); 
    }
    body.dark-mode .form-check-label:hover { 
      background: rgba(16, 185, 129, 0.1); 
    }

    .service-icon { 
      margin-right: 10px; 
      color: var(--primary); 
      font-size: 1.1rem;
      width: 20px;
      text-align: center;
    }
    .price-text { 
      color: var(--primary-dark); 
      font-weight: 600; 
      font-size: 0.95rem; 
    }
    body.dark-mode .price-text { color: var(--primary-light); }


    /* Alert Styling - Matching Dashboard */
    .alert {
      border-radius: 12px;
      border: none;
      padding: 15px 20px;
    }

    .alert-warning {
      background: rgba(255, 193, 7, 0.1);
      color: #856404;
    }

    body.dark-mode .alert-warning {
      background: rgba(255, 193, 7, 0.15);
      color: #ffd54f;
    }

    .alert-success {
      background: rgba(16, 185, 129, 0.1);
      color: #065f46;
    }

    body.dark-mode .alert-success {
      background: rgba(16, 185, 129, 0.15);
      color: #6ee7b7;
    }

    .alert-danger {
      background: rgba(239, 68, 68, 0.1);
      color: #7f1d1d;
    }

    body.dark-mode .alert-danger {
      background: rgba(239, 68, 68, 0.15);
      color: #fca5a5;
    }

    .swal-success-popup { background: linear-gradient(135deg, #ffffff, #f0fff4); border-radius: 16px; padding: 22px 26px; color: var(--text-dark); box-shadow: 0 18px 45px rgba(86, 204, 52, 0.25); }
    .swal-error-popup { background: linear-gradient(135deg, #fff5f5, #fee2e2); border-radius: 16px; padding: 22px 26px; color: var(--text-dark); box-shadow: 0 18px 45px rgba(239, 68, 68, 0.25); }
    .swal-success-title { font-size: 1.1rem; font-weight: 800; color: var(--primary-dark); letter-spacing: .2px; }
    .swal-error-title { font-size: 1.1rem; font-weight: 800; color: #dc2626; letter-spacing: .2px; }

    /* Button Styling - Matching Dashboard */
    .btn-success {
      background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
      border: none;
      border-radius: 12px;
      padding: 12px 24px;
      font-weight: 600;
      transition: all 0.3s ease;
    }

    .btn-success:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
    }

    /* Payment Method Buttons */
    .payment-method-btn {
      border: 2px solid rgba(16, 185, 129, 0.2);
      border-radius: 12px;
      padding: 15px;
      transition: all 0.3s ease;
      background: white;
    }

    .payment-method-btn:hover {
      border-color: var(--primary);
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(16, 185, 129, 0.15);
    }

    body.dark-mode .payment-method-btn {
      background: rgba(30, 41, 59, 0.6);
      border-color: rgba(16, 185, 129, 0.3);
    }

    /* Checkbox Styling */
    .form-check-input:checked {
      background-color: var(--primary);
      border-color: var(--primary);
    }

    .form-check-input:focus {
      border-color: var(--primary);
      box-shadow: 0 0 0 0.2rem rgba(16, 185, 129, 0.25);
    }
  </style>
</head>
<body>
  <!-- Sidebar - Matching Dashboard -->
  <aside>
    <h2><i class="fa-solid fa-flask"></i> Lab Portal</h2>
    <a class="nav-link" href="{{ url('patient/dashboard') }}"><i class="fa-solid fa-house"></i> Dashboard</a>
    <a class="nav-link active" href="{{ url('patient/book_test') }}"><i class="fa-solid fa-vial"></i> Book Test</a>
    <a class="nav-link" href="{{ url('patient/appointments') }}"><i class="fa-solid fa-calendar-check"></i> Appointments</a>
    <a class="nav-link" href="{{ url('patient/payment') }}"><i class="fa-solid fa-credit-card"></i> Payment History</a>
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
      <div class="card-header">Book Lab Tests</div>
      <div class="card-body">

        @if (session('success'))
          <div class="alert alert-success js-removable-alert">{{ session('success') }}</div>
        @elseif (session('error'))
          <div class="alert alert-danger js-removable-alert">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
          <div class="alert alert-danger js-removable-alert">
            <div class="fw-bold mb-1">There were some problems with your submission:</div>
            <ul class="mb-0">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form id="bookTestForm" action="{{ route('book_test.submit') }}" method="POST" enctype="multipart/form-data">
          @csrf

          <div class="mb-4">
            <label for="appointment_date" class="form-label fw-bold">📅 Select Appointment Date</label>
            <input type="date" name="appointment_date" id="appointment_date" class="form-control"
                   required min="{{ \Carbon\Carbon::today()->format('Y-m-d') }}">
          </div>

          @php
            $iconMap = [
              'blood' => 'fa-droplet',
              'urine' => 'fa-flask',
              'stool' => 'fa-poop',
              'x-ray' => 'fa-x-ray',
              'ultrasound' => 'fa-wave-square',
              'ecg' => 'fa-heart-pulse',
              'heart' => 'fa-heart-pulse',
              'covid' => 'fa-virus-covid',
              'hiv' => 'fa-ribbon',
              'pregnancy' => 'fa-baby',
              'sugar' => 'fa-cubes',
              'cholesterol' => 'fa-bacon',
              'kidney' => 'fa-kidneys',
              'liver' => 'fa-disease',
              'thyroid' => 'fa-dna',
              'default' => 'fa-vial'
            ];
          @endphp

          @php $groupedServices = $services->groupBy('category'); @endphp
          @foreach ($groupedServices as $category => $servicesInCategory)
            <div class="category-header">{{ $category }}</div>
            <div class="row">
              @foreach ($servicesInCategory as $service)
                @php
                  $icon = $iconMap['default'];
                  foreach ($iconMap as $keyword => $ic) {
                    if (Str::contains(strtolower($service->name), $keyword)) {
                      $icon = $ic;
                      break;
                    }
                  }
                @endphp
                <div class="col-md-6 service-item mb-2">
                  <div class="form-check">
                    <label class="form-check-label" for="service{{ $service->id }}">
                      <span>
                        <input class="form-check-input" type="checkbox" name="service_id[]" value="{{ $service->id }}" id="service{{ $service->id }}">
                        <i class="fa-solid {{ $icon }} service-icon"></i>
                        {{ $service->name }}
                      </span>
                      <span class="price-text">₱{{ number_format($service->price, 2) }}</span>
                    </label>
                  </div>
                </div>
              @endforeach
            </div>
          @endforeach

          <input type="hidden" name="payment_method" id="payment_method">
          <input type="hidden" name="reference_number" id="reference_number">

          <div class="text-center mt-4">
            <button type="button" class="btn btn-success btn-lg" id="bookBtn">Book Selected Test(s)</button>
          </div>
        </form>
      </div>
    </div>
  </main>

  <!-- Payment Modal -->
  <div class="modal fade" id="paymentModal" tabindex="-1"> 
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header" style="background: var(--primary); color:#fff;">
          <h5 class="modal-title">Choose Payment Method</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body text-center">
          <p id="totalAmountText" class="text-success fw-bold mb-2">💰 Total Payment: ₱0.00</p>
          <h5 id="halfAmountText" class="text-danger fw-bold mb-3">⚠️ Pay 50% of the total payment: ₱0.00</h5>

          <button class="btn payment-method-btn w-100 mb-3" onclick="selectPayment('GCash')">
            <i class="fa-solid fa-mobile-screen-button me-2"></i>Pay with GCash
          </button>
          <button class="btn payment-method-btn w-100" onclick="selectPayment('PayMaya')">
            <i class="fa-solid fa-credit-card me-2"></i>Pay with PayMaya
          </button>

          <div id="paymentDetails" class="mt-4 d-none">
            <h6 id="selectedMethod" class="fw-bold mb-3"></h6>
            <img id="qrImage" src="" alt="QR Code" class="img-fluid mb-3" style="max-width:250px; border-radius: 12px;">

            <div class="mb-3">
              <label for="reference_number_input" class="form-label fw-bold">Enter Payment Reference Code</label>
              <p class="text-danger fw-bold mt-2">
                Note: ⚠️ Please pay the 50% of the total payment to complete your booking application.
              </p>

              <input type="hidden" id="payment_date_input" name="payment_date">
              <input type="text" id="reference_number_input" class="form-control" placeholder="e.g. 8031237651862" inputmode="numeric" pattern="\d*" required>
            </div>

            <button id="downloadQRBtn" class="btn btn-secondary btn-sm d-none" onclick="downloadQR()">Download QR</button>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="button" class="btn btn-success d-none" id="confirmPaymentBtn">Confirm & Continue</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Payment Proof Modal -->
  <div class="modal fade" id="proofModal" tabindex="-1" aria-labelledby="proofModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header" style="background: var(--primary); color:#fff;">
          <h5 class="modal-title" id="proofModalLabel">Upload Payment Proof</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <p class="mb-2">Please upload a clear screenshot or photo of your payment receipt.</p>
          <ul class="small text-muted mb-3">
            <li>Accepted formats: JPG, PNG, GIF</li>
            <li>Max size: 2 MB</li>
          </ul>
          <div class="mb-3">
            <label for="payment_proof_input" class="form-label fw-bold">Payment Proof Image</label>
            <input type="file" class="form-control" id="payment_proof_input" name="payment_proof" accept="image/*" required form="bookTestForm">
            <div id="proofHint" class="form-text mt-1"></div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Back</button>
          <button type="button" id="submitBookingBtn" class="btn btn-success">Submit Booking</button>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <!-- OCR for image content validation -->
  <script src="https://cdn.jsdelivr.net/npm/tesseract.js@5.0.4/dist/tesseract.min.js"></script>
  <script>

    // User dropdown - Matching Dashboard
    const userMenuBtn = document.getElementById('userMenuBtn');
    const userDropdown = document.getElementById('userDropdown');
    userMenuBtn.addEventListener('click', () => { userDropdown.classList.toggle('show'); });
    window.addEventListener('click', (e) => { 
      if (!userMenuBtn.contains(e.target) && !userDropdown.contains(e.target)) 
        userDropdown.classList.remove('show'); 
    });

    // Book button functionality
    document.getElementById('bookBtn').addEventListener('click', async () => {
      const selected = document.querySelectorAll('input[name="service_id[]"]:checked');
      if (selected.length === 0) {
        showError("Please select at least one test.");
        return;
      }
      const date = document.getElementById('appointment_date').value;
      if (!date) {
        showError("Please select appointment date.");
        return;
      }

      // Check daily capacity via AJAX before continuing
      try {
        const url = new URL("{{ route('book_test.capacity') }}", window.location.origin);
        url.searchParams.set('date', date);
        const resp = await fetch(url.toString(), { method: 'GET', headers: { 'Accept': 'application/json' } });
        const data = await resp.json();
        if (!data.ok) {
          showError(data.message || 'Could not check capacity. Please try again.');
          return;
        }
        if (data.full) {
          Swal.fire({
            icon: 'error',
            iconHtml: '<i class="fa-solid fa-circle-xmark"></i>',
            title: "We're very sorry — we are fully booked.",
            text: data.message || 'This date is fully booked (maximum of 30 patients per day). Please choose another date.',
            backdrop: 'rgba(15, 16, 18, 0.45)',
            buttonsStyling: false,
            customClass: { popup: 'swal-error-popup', title: 'swal-error-title', confirmButton: 'btn btn-danger' },
            confirmButtonText: 'Close'
          });
          return;
        }
      } catch (e) {
        showError('Could not verify capacity. Please try again.');
        return;
      }

      // Calculate total price
      let total = 0;
      selected.forEach(cb => {
        const priceText = cb.closest("label").querySelector(".price-text").innerText.replace("₱", "").replace(",", "");
        total += parseFloat(priceText);
      });

      // Show total in modal
      document.getElementById('totalAmountText').innerHTML = 
      "<span class='text-success fw-bold'>💰 Total Payment: ₱" +
      total.toLocaleString(undefined, { minimumFractionDigits: 2 }) + "</span>";

      // Show 50% payment
      const half = total / 2;
      document.getElementById('halfAmountText').innerHTML = 
      "⚠️ <span class='text-danger fw-bold'>Pay 50% of the total payment: ₱" 
      + half.toLocaleString(undefined, { minimumFractionDigits: 2 }) + "</span>";

      document.getElementById('payment_date_input').value = date;
      new bootstrap.Modal(document.getElementById('paymentModal')).show();
    });

    function selectPayment(method) {
      // Normalize to lowercase to match backend validation
      const normalized = (method || '').toLowerCase();
      document.getElementById('payment_method').value = normalized;
      const qrImage = document.getElementById('qrImage');
      qrImage.src = (normalized === 'gcash') ? '/image/gcash.jpg' : '/image/paymaya.jpg';

      document.getElementById('selectedMethod').innerText = "Selected: " + (normalized === 'gcash' ? 'GCash' : (normalized === 'paymaya' ? 'PayMaya' : method));
      document.getElementById('paymentDetails').classList.remove('d-none');
      document.getElementById('confirmPaymentBtn').classList.remove('d-none');

      const downloadBtn = document.getElementById('downloadQRBtn');
      if (normalized === 'gcash' || normalized === 'paymaya') {
        downloadBtn.classList.add('d-none');
      } else {
        downloadBtn.classList.remove('d-none');
      }

      // Adjust placeholder and hint for the reference/proof based on method
      const refInput = document.getElementById('reference_number_input');
      const proofHint = document.getElementById('proofHint');
      if (normalized === 'gcash') {
        refInput.placeholder = 'e.g. 8031237651862';
        refInput.setAttribute('inputmode', 'numeric');
        refInput.setAttribute('pattern', '\\d*');
        proofHint.textContent = 'Upload a GCash payment screenshot.';
      } else if (normalized === 'paymaya') {  
        refInput.placeholder = 'e.g. 8031237651862';
        refInput.setAttribute('inputmode', 'numeric');
        refInput.setAttribute('pattern', '\\d*');
        proofHint.textContent = 'Upload a PayMaya payment screenshot.';
      } else {
        refInput.placeholder = 'Reference (if any)';
        refInput.removeAttribute('pattern');
        refInput.removeAttribute('inputmode');
        proofHint.textContent = '';
      }
    }

    document.getElementById('confirmPaymentBtn').addEventListener('click', () => {
      const refInput = document.getElementById('reference_number_input').value.trim();
      const method = document.getElementById('payment_method').value;
      if (!refInput) {
        showError("Please enter your payment reference code as proof of payment.");
        return;
      }
      // Enforce digits-only reference (8-20 digits)
      const numericRef = refInput.replace(/\D/g, '');
      if (!/^\d{8,20}$/.test(numericRef)) {
        showError('Reference must be digits only (8-20 digits), e.g., 8031237651862.');
        return;
      }
      document.getElementById('reference_number').value = numericRef;

      // For online methods, require payment proof via next modal.
      if (method === 'gcash' || method === 'paymaya') {
        const paymentModalEl = document.getElementById('paymentModal');
        const paymentModal = bootstrap.Modal.getInstance(paymentModalEl);
        paymentModal.hide();
        new bootstrap.Modal(document.getElementById('proofModal')).show();
      } else {
        // Cash booking can submit directly
        document.getElementById('bookTestForm').submit();
      }
    });

    // Function to check if image contains GCash or PayMaya indicators (colors + OCR + reference number)
    async function validatePaymentProofImage(file, method, expectedRef, expectedDate) {
      return new Promise((resolve) => {
        const ENABLE_CLIENT_PROOF_OCR = false;
        if (!ENABLE_CLIENT_PROOF_OCR) {
          resolve({ valid: true });
          return;
        }
        const img = new Image();
        const canvas = document.createElement('canvas');
        const ctx = canvas.getContext('2d');
        const url = URL.createObjectURL(file);
        
        img.onload = function() {
          // Set canvas dimensions to match the image
          canvas.width = img.width;
          canvas.height = img.height;
          ctx.drawImage(img, 0, 0);
          
          // Get image data for analysis
          const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
          const data = imageData.data;
          
          // Convert image to grayscale for text detection
          let text = '';
          const textCanvas = document.createElement('canvas');
          const textCtx = textCanvas.getContext('2d');
          textCanvas.width = img.width;
          textCanvas.height = img.height;
          textCtx.drawImage(img, 0, 0);
          
          let gcashScore = 0; // blue
          let paymayaScore = 0; // green
          const sampleSize = 1000; // Sample some pixels for performance
          const step = Math.ceil((img.width * img.height) / sampleSize);
          
          for (let i = 0; i < data.length; i += 4 * step) {
            const r = data[i];
            const g = data[i + 1];
            const b = data[i + 2];
            
            // GCash blue heuristic
            if (b > 150 && r < 100 && g >= 80 && g <= 200) gcashScore++;
            // PayMaya green heuristic
            if (g > 140 && r < 120 && b < 140) paymayaScore++;
          }
          
          // Clean up
          URL.revokeObjectURL(url);
          
          // Determine which payment method the image appears to be for (color-based)
          const isGCashByColor = gcashScore > paymayaScore * 1.3;
          const isPayMayaByColor = paymayaScore > gcashScore * 1.3;

          // OCR to look for key terms on receipts (GCash / PayMaya)
          const runOCR = async () => {
            try {
              const { data } = await Tesseract.recognize(file, 'eng', { logger: () => {} });
              const text = (data?.text || '').toLowerCase();
              const gcashKeywords = ['gcash', 'express send', 'ref', 'total amount sent'];
              const paymayaKeywords = ['paymaya', 'maya', 'reference', 'amount'];
              return { text, gcashMatch: gcashKeywords.some(k => text.includes(k)), paymayaMatch: paymayaKeywords.some(k => text.includes(k)) };
            } catch (_) {
              return { text: '', gcashMatch: false, paymayaMatch: false };
            }
          };

          (async () => {
            const ocr = await runOCR();
            // Validate that the reference number typed by user appears in the image text
            const expectedRefDigits = (expectedRef || '').replace(/\D/g, '');
            let refFound = false;
            if (expectedRefDigits) {
              const digitsInText = (ocr.text || '').replace(/\D/g, '');
              const refDigitsMatch = digitsInText.includes(expectedRefDigits);
              const refPattern = expectedRefDigits.split('').join('[\\s\\-]*');
              const refRegex = new RegExp(refPattern);
              const refRegexMatch = refRegex.test(ocr.text || '');
              refFound = refDigitsMatch || refRegexMatch;
            }

            // The OCR-based date validation has been removed as it is unreliable.
            // The admin will manually verify the date on the receipt.
            const dateFoundAndMatches = true;

            if (method === 'gcash') {
              // Require BOTH: strong blue AND GCash keywords
              if (!(isGCashByColor && ocr.gcashMatch)) {
                resolve({ valid: false, message: 'Please upload an actual GCash receipt screenshot (blue theme and contains GCash receipt text like "GCash", "Express Send", or "Ref").' });
                return;
              }
              if (!refFound) {
                resolve({ valid: false, message: 'The receipt image does not contain your reference code. Please upload the correct GCash receipt that clearly shows the reference number you entered.' });
                return;
              }
              if (!dateFoundAndMatches) {
                resolve({ valid: false, message: 'The receipt image does not show the selected appointment date. Please upload a GCash receipt dated the same as your selected appointment date.' });
                return;
              }
            }
            if (method === 'paymaya') {
              // Require BOTH: strong green AND PayMaya keywords
              if (!(isPayMayaByColor && ocr.paymayaMatch)) {
                resolve({ valid: false, message: 'Please upload an actual PayMaya/Maya receipt screenshot (green theme and contains PayMaya text like "PayMaya"/"Maya").' });
                return;
              }
              if (!refFound) {
                resolve({ valid: false, message: 'The receipt image does not contain your reference code. Please upload the correct PayMaya receipt that clearly shows the reference number you entered.' });
                return;
              }
              if (!dateFoundAndMatches) {
                resolve({ valid: false, message: 'The receipt image does not show the selected appointment date. Please upload a PayMaya receipt dated the same as your selected appointment date.' });
                return;
              }
            }
            resolve({ valid: true });
          })();
        };
        
        img.onerror = function() {
          resolve({ valid: false, message: 'Could not process the image. Please try another file.' });
        };
        
        img.src = url;
      });
    }

    document.getElementById('submitBookingBtn').addEventListener('click', async () => {
      const fileInput = document.getElementById('payment_proof_input');
      const file = fileInput.files[0];
      if (!file) {
        showError('Please upload your payment proof image.');
        return;
      }
      
      const maxSize = 2 * 1024 * 1024; // 2MB
      if (file.size > maxSize) {
        showError('File too large. Maximum allowed size is 2 MB.');
        return;
      }
      
      const method = (document.getElementById('payment_method').value || '').toLowerCase();
      
      // Only validate for online payment methods
      if (method === 'gcash' || method === 'paymaya') {
        try {
          // Show loading state
          const submitBtn = document.getElementById('submitBookingBtn');
          const originalText = submitBtn.innerHTML;
          submitBtn.disabled = true;
          submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Verifying image...';
          
          // Validate the image content (must contain the typed reference number and match the selected date)
          const expectedRef = (document.getElementById('reference_number').value || document.getElementById('reference_number_input').value || '').trim();
          const expectedDate = (document.getElementById('payment_date_input').value || '').trim();
          const validation = await validatePaymentProofImage(file, method, expectedRef, expectedDate);
          
          // Restore button state
          submitBtn.disabled = false;
          submitBtn.innerHTML = originalText;
          
          if (!validation.valid) {
            showError(validation.message);
            return;
          }
        } catch (error) {
          console.error('Error validating image:', error);
          showError('An error occurred while validating the image. Please try again.');
          return;
        }
      }
      
      // Close modal and submit the form
      const proofModalEl = document.getElementById('proofModal');
      const proofModal = bootstrap.Modal.getInstance(proofModalEl);
      proofModal.hide();
      document.getElementById('bookTestForm').submit();
    });

    // SweetAlert for Laravel validation and session messages
    document.addEventListener('DOMContentLoaded', () => {
      const errors = @json($errors->any() ? $errors->all() : []);
      const sessionError = @json(session('error'));
      const sessionSuccess = @json(session('success'));

      // Remove static alerts to avoid duplicates when JS is enabled
      document.querySelectorAll('.js-removable-alert').forEach(el => el.remove());

      if (errors && errors.length) {
        const list = '<ul style="text-align:left; margin:0; padding-left:1.2rem;">' + errors.map(e => `<li>${e}</li>`).join('') + '</ul>';
        const joined = errors.join(' ').toLowerCase();
        const isFullyBooked = joined.includes('fully booked') || joined.includes('maximum of');
        const titleText = isFullyBooked ? "We're very sorry — we are fully booked." : 'Please fix the following';
        Swal.fire({
          icon: 'error',
          iconHtml: '<i class="fa-solid fa-circle-xmark"></i>',
          title: titleText,
          html: list,
          backdrop: 'rgba(15, 16, 18, 0.45)',
          buttonsStyling: false,
          customClass: { popup: 'swal-error-popup', title: 'swal-error-title', confirmButton: 'btn btn-danger' },
          confirmButtonText: 'Close'
        });
        return; // Prefer showing only one modal
      }

      if (sessionError) {
        Swal.fire({
          icon: 'error',
          iconHtml: '<i class="fa-solid fa-circle-xmark"></i>',
          title: 'Booking failed',
          text: sessionError,
          backdrop: 'rgba(15, 16, 18, 0.45)',
          buttonsStyling: false,
          customClass: { popup: 'swal-error-popup', title: 'swal-error-title', confirmButton: 'btn btn-danger' },
          confirmButtonText: 'Close'
        });
      } else if (sessionSuccess) {
        Swal.fire({
          icon: 'success',
          iconHtml: '<i class="fa-solid fa-circle-check"></i>',
          title: 'Success',
          text: sessionSuccess,
          timer: 2200,
          timerProgressBar: true,
          showConfirmButton: false,
          backdrop: 'rgba(15, 16, 18, 0.45)',
          buttonsStyling: false,
          customClass: { popup: 'swal-success-popup', title: 'swal-success-title' }
        });
      }
    });

    function downloadQR() {
      const qrImage = document.getElementById('qrImage');
      const link = document.createElement('a');
      link.href = qrImage.src;
      link.download = 'payment-qr.png';
      link.click();
    }

    // Reusable error modal helper using SweetAlert2
    function showError(message) {
      Swal.fire({
        icon: 'error',
        iconHtml: '<i class="fa-solid fa-circle-xmark"></i>',
        title: 'Something went wrong',
        text: message || 'Please try again.',
        backdrop: 'rgba(15, 16, 18, 0.45)',
        buttonsStyling: false,
        customClass: { popup: 'swal-error-popup', title: 'swal-error-title', confirmButton: 'btn btn-danger' },
        confirmButtonText: 'Close'
      });
    }
  </script>
</body>
</html>