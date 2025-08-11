{{-- resources/views/feedback.blade.php --}}
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <title>Provide Feedback - HealthCare Diagnostic</title>

  <!-- Bootstrap & Material Design CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-material-design@4.1.3/dist/css/bootstrap-material-design.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />

  <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap-material-design@4.1.3/dist/js/bootstrap-material-design.min.js"></script>

  <script>
    $(document).ready(function () {
      $('body').bootstrapMaterialDesign();
    });
  </script>

  <style>
    /* Light overlay to improve text contrast */
    body::after {
      content: "";
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(255, 255, 255, 0.4);
      z-index: -1;
    }

    /* Blurred + bright background */
    body::before {
      content: "";
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: url("{{ asset('image/bg.jpg') }}") no-repeat center center fixed;
      background-size: cover;
      filter: blur(5px) brightness(1.15);
      z-index: -2;
    }

    /* Header Bar */
    .top-header {
      background-color: #004d40;
      color: white;
      padding: 8px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      font-size: 14px;
      user-select: none;
    }

    .top-header .left-text {
      line-height: 1.2;
    }

    .top-header .left-text strong {
      font-weight: 800;
      font-size: 26px;
      display: block;
    }

    .top-header .right-logo img {
      height: 135px;
      width: auto;
      object-fit: contain;
    }

    /* Navbar */
    nav.navbar {
      margin-top: 0;
    }

    /* Form Container */
    .feedback-container {
      max-width: 600px;
      margin: 60px auto 40px auto;
      background: rgba(7,7,7,0.9);
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.4);
      color: white;
    }

    .feedback-container h2 {
      color: #00e676;
      text-align: center;
      margin-bottom: 20px;
    }

    label {
      font-weight: 600;
      margin-top: 15px;
    }

    .form-control {
      border-radius: 8px;
      padding: 10px;
      font-size: 15px;
    }

    button.submit-btn {
      margin-top: 25px;
      width: 100%;
      background-color: #28a745;
      border: none;
      color: white;
      font-weight: 600;
      font-size: 18px;
      padding: 12px;
      border-radius: 10px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    button.submit-btn:hover {
      background-color: #218838;
    }

    /* Validation error messages */
    .text-danger {
      font-size: 14px;
      margin-top: 4px;
    }

  </style>
</head>

<body>

  <!-- Header Bar -->
  <div class="top-header">
    <div class="left-text">
      <strong>HCDL</strong>
      <br> HEALTH CARE DIAGNOSTIC AND DRUGTESTING LABORATORY<br />
      <em>"Your Health, Our Priority."</em>
    </div>
    <div class="right-logo">
      <img src="{{ asset('image/logo.jpg') }}" alt="HCDL Logo" />
    </div>
  </div>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link active" href="{{ url('index') }}">Home</a></li>
          <li class="nav-item"><a class="nav-link active" href="{{ url('about') }}">About</a></li>
          <li class="nav-item"><a class="nav-link active" href="{{ url('contact') }}">Contact</a></li>
          <li class="nav-item"><a class="nav-link active" href="{{ url('service') }}">Service</a></li>
          <li class="nav-item"><a class="nav-link active" href="{{ url('register') }}">Sign Up</a></li>
          <li class="nav-item"><a class="nav-link active" href="{{ url('login') }}">Sign In</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Feedback Form -->
  <div class="feedback-container">
    <h2>Provide Your Feedback</h2>

    <form method="POST" action="{{ url('feedback/submit') }}">
      @csrf

      <label for="name">Your Name</label>
      <input type="text" id="name" name="name" class="form-control" placeholder="Enter your name" value="{{ old('name') }}" required>
      @error('name')
      <div class="text-danger">{{ $message }}</div>
      @enderror

      <label for="email">Email Address</label>
      <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email" value="{{ old('email') }}" required>
      @error('email')
      <div class="text-danger">{{ $message }}</div>
      @enderror

      <label for="message">Your Comments / Feedback</label>
      <textarea id="message" name="message" rows="5" class="form-control" placeholder="Write your feedback here..." required>{{ old('message') }}</textarea>
      @error('message')
      <div class="text-danger">{{ $message }}</div>
      @enderror

      <button type="submit" class="submit-btn">Submit Feedback</button>
    </form>
  </div>

</body>

</html>
