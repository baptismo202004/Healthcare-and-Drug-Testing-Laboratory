<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>HealthCare Diagnostic & Drug Testing</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Bootstrap & Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', sans-serif;
      background: linear-gradient(135deg, #f8fafc 0%, #e0f2fe 100%);
      color: var(--dark);
      overflow-x: hidden;
      position: relative;
      transition: background 0.3s ease, color 0.3s ease;
    }

    body.dark-mode {
      background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
      color: #e2e8f0;
    }

    body.dark-mode header {
      background: rgba(15, 23, 42, 0.95);
      border-bottom-color: rgba(16, 185, 129, 0.2);
    }

    body.dark-mode .header-text h2 {
      color: #e2e8f0;
    }

    body.dark-mode .header-text p {
      color: #94a3b8;
    }

    body.dark-mode .navbar-nav .nav-link {
      color: #e2e8f0 !important;
    }

    body.dark-mode .hero h1 {
      color: #e2e8f0;
    }

    body.dark-mode .hero p {
      color: #94a3b8;
    }

    body.dark-mode .card-modern {
      background: rgba(30, 41, 59, 0.8);
      border-color: rgba(16, 185, 129, 0.2);
    }

    body.dark-mode .card-modern h3 {
      color: #e2e8f0;
    }

    body.dark-mode .card-modern p {
      color: #94a3b8;
    }

    body.dark-mode .service-card {
      background: rgba(30, 41, 59, 0.8);
      border-color: rgba(16, 185, 129, 0.2);
    }

    body.dark-mode .service-card li {
      color: #e2e8f0;
      border-bottom-color: rgba(255, 255, 255, 0.1);
    }

    body.dark-mode .contact-card {
      background: rgba(30, 41, 59, 0.8);
      border-color: rgba(16, 185, 129, 0.2);
    }

    body.dark-mode .contact-card h4 {
      color: #e2e8f0;
    }

    body.dark-mode .contact-card p {
      color: #94a3b8;
    }

    body.dark-mode .section-header h2 {
      color: #e2e8f0;
    }

    body.dark-mode .section-header p {
      color: #94a3b8;
    }

    body.dark-mode .floating-card {
      background: rgba(30, 41, 59, 0.9);
    }

    body.dark-mode .floating-card-text h4 {
      color: #e2e8f0;
    }

    body.dark-mode .floating-card-text p {
      color: #94a3b8;
    }

    body.dark-mode .btn-custom-secondary {
      background: rgba(30, 41, 59, 0.9);
      color: #e2e8f0;
      border-color: rgba(16, 185, 129, 0.3);
    }

    /* Animated background elements */
    body::before {
      content: "";
      position: fixed;
      top: -50%;
      right: -20%;
      width: 100%;
      height: 100%;
      background: radial-gradient(circle, rgba(16, 185, 129, 0.08) 0%, transparent 70%);
      border-radius: 50%;
      z-index: -1;
      animation: float 20s infinite ease-in-out;
    }

    body::after {
      content: "";
      position: fixed;
      bottom: -50%;
      left: -20%;
      width: 100%;
      height: 100%;
      background: radial-gradient(circle, rgba(6, 182, 212, 0.06) 0%, transparent 70%);
      border-radius: 50%;
      z-index: -1;
      animation: float 25s infinite ease-in-out reverse;
    }

    @keyframes float {
      0%, 100% { transform: translate(0, 0) scale(1); }
      50% { transform: translate(50px, 50px) scale(1.1); }
    }

    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes slideInLeft {
      from {
        opacity: 0;
        transform: translateX(-50px);
      }
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    /* Header */
    header {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(20px);
      padding: 20px 0;
      position: sticky;
      top: 0;
      z-index: 1000;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
      border-bottom: 1px solid rgba(16, 185, 129, 0.1);
    }

    .header-container {
      max-width: 1400px;
      margin: 0 auto;
      padding: 0 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .header-left {
      display: flex;
      align-items: center;
      gap: 20px;
    }

    .logo {
      width: 70px;
      height: 70px;
      background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
      border-radius: 18px;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 8px 24px rgba(16, 185, 129, 0.3);
      transition: transform 0.3s ease;
    }

    .logo:hover {
      transform: translateY(-3px) rotate(5deg);
    }

    .logo i {
      font-size: 32px;
      color: white;
    }

    .header-text h2 {
      font-size: 1.4rem;
      font-weight: 700;
      color: var(--dark);
      margin: 0;
      letter-spacing: -0.5px;
    }

    .header-text p {
      font-size: 0.9rem;
      color: var(--gray);
      margin: 4px 0 0 0;
      font-weight: 400;
    }

    /* Navigation */
    nav.navbar {
      background: transparent;
      padding: 0;
    }

    .navbar-nav {
      gap: 8px;
    }

    .navbar-nav .nav-link {
      color: var(--dark) !important;
      padding: 10px 20px;
      border-radius: 12px;
      font-weight: 500;
      font-size: 0.95rem;
      transition: all 0.3s ease;
      position: relative;
    }

    .navbar-nav .nav-link:hover {
      background: rgba(16, 185, 129, 0.1);
      color: var(--primary) !important;
      transform: translateY(-2px);
    }

    .navbar-nav .nav-link.active {
      background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
      color: white !important;
      box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
    }

    .nav-link.btn-primary-custom {
      background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
      color: white !important;
      font-weight: 600;
      box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
    }

    .nav-link.btn-primary-custom:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(16, 185, 129, 0.4);
    }

    /* Main Content */
    main {
      max-width: 1400px;
      margin: 0 auto;
      padding: 0 40px;
    }

    /* Hero Section */
    .hero {
      min-height: 90vh;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 80px 0;
      gap: 60px;
      animation: fadeInUp 0.8s ease-out;
    }

    .hero-content {
      flex: 1;
      max-width: 600px;
    }

    .hero-badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: linear-gradient(135deg, rgba(16, 185, 129, 0.1) 0%, rgba(6, 182, 212, 0.1) 100%);
      padding: 10px 20px;
      border-radius: 50px;
      font-size: 0.9rem;
      font-weight: 600;
      color: var(--primary-dark);
      margin-bottom: 24px;
      border: 1px solid rgba(16, 185, 129, 0.2);
    }

    .hero h1 {
      font-size: 3.5rem;
      font-weight: 800;
      line-height: 1.1;
      color: var(--dark);
      margin-bottom: 24px;
      letter-spacing: -2px;
    }

    .hero h1 .gradient-text {
      background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .hero p {
      font-size: 1.2rem;
      line-height: 1.8;
      color: var(--gray);
      margin-bottom: 40px;
      font-weight: 400;
    }

    .hero-buttons {
      display: flex;
      gap: 16px;
      flex-wrap: wrap;
    }

    .btn-custom {
      padding: 16px 32px;
      border-radius: 14px;
      font-weight: 600;
      font-size: 1rem;
      border: none;
      cursor: pointer;
      transition: all 0.3s ease;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 10px;
    }

    .btn-custom-primary {
      background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
      color: white;
      box-shadow: 0 8px 24px rgba(16, 185, 129, 0.3);
    }

    .btn-custom-primary:hover {
      transform: translateY(-3px);
      box-shadow: 0 12px 32px rgba(16, 185, 129, 0.4);
      color: white;
    }

    .btn-custom-secondary {
      background: white;
      color: var(--dark);
      box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
      border: 2px solid var(--light);
    }

    .btn-custom-secondary:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
      border-color: var(--primary);
      color: var(--primary);
    }

    .hero-visual {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
    }

    .hero-image-container {
      position: relative;
      width: 500px;
      height: 500px;
    }

    .hero-image-bg {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      width: 120%;
      height: 120%;
      background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
      border-radius: 50%;
      opacity: 0.1;
      animation: pulse 3s infinite ease-in-out;
    }

    @keyframes pulse {
      0%, 100% { transform: translate(-50%, -50%) scale(1); }
      50% { transform: translate(-50%, -50%) scale(1.1); }
    }

    .hero-image {
      position: relative;
      width: 100%;
      height: 100%;
      background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
      border-radius: 30px;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: var(--shadow-lg);
      overflow: hidden;
    }

    .hero-image i {
      font-size: 180px;
      color: rgba(255, 255, 255, 0.9);
    }

    .floating-card {
      position: absolute;
      background: white;
      padding: 20px;
      border-radius: 16px;
      box-shadow: 0 12px 32px rgba(0, 0, 0, 0.1);
      display: flex;
      align-items: center;
      gap: 16px;
      animation: floatCard 4s infinite ease-in-out;
    }

    @keyframes floatCard {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-20px); }
    }

    .floating-card-1 {
      top: 10%;
      left: -10%;
      animation-delay: 0s;
    }

    .floating-card-2 {
      bottom: 15%;
      right: -10%;
      animation-delay: 1s;
    }

    .floating-card-icon {
      width: 50px;
      height: 50px;
      background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 24px;
    }

    .floating-card-text h4 {
      font-size: 0.9rem;
      font-weight: 600;
      color: var(--dark);
      margin: 0 0 4px 0;
    }

    .floating-card-text p {
      font-size: 0.8rem;
      color: var(--gray);
      margin: 0;
    }

    /* Section Styles */
    .section {
      padding: 100px 0;
      position: relative;
    }

    .section-header {
      text-align: center;
      margin-bottom: 60px;
      animation: fadeInUp 0.8s ease-out;
    }

    .section-badge {
      display: inline-block;
      background: linear-gradient(135deg, rgba(16, 185, 129, 0.1) 0%, rgba(6, 182, 212, 0.1) 100%);
      padding: 8px 20px;
      border-radius: 50px;
      font-size: 0.85rem;
      font-weight: 600;
      color: var(--primary-dark);
      margin-bottom: 16px;
      border: 1px solid rgba(16, 185, 129, 0.2);
    }

    .section-header h2 {
      font-size: 2.8rem;
      font-weight: 800;
      color: var(--dark);
      margin-bottom: 16px;
      letter-spacing: -1px;
    }

    .section-header p {
      font-size: 1.1rem;
      color: var(--gray);
      max-width: 700px;
      margin: 0 auto;
    }

    /* Card Styles */
    .card-modern {
      background: white;
      border-radius: 24px;
      padding: 40px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
      transition: all 0.4s ease;
      border: 1px solid rgba(16, 185, 129, 0.1);
      height: 100%;
    }

    .card-modern:hover {
      transform: translateY(-8px);
      box-shadow: 0 20px 50px rgba(16, 185, 129, 0.15);
      border-color: var(--primary);
    }

    .card-icon {
      width: 70px;
      height: 70px;
      background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
      border-radius: 18px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 32px;
      margin-bottom: 24px;
      box-shadow: 0 8px 24px rgba(16, 185, 129, 0.3);
    }

    .card-modern h3 {
      font-size: 1.4rem;
      font-weight: 700;
      color: var(--dark);
      margin-bottom: 16px;
    }

    .card-modern p {
      font-size: 1rem;
      color: var(--gray);
      line-height: 1.7;
      margin-bottom: 0;
    }

    /* Services Grid */
    .services-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 30px;
      margin-top: 50px;
    }

    .service-card {
      background: white;
      border-radius: 20px;
      padding: 32px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
      transition: all 0.4s ease;
      border: 1px solid rgba(16, 185, 129, 0.1);
    }

    .service-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 40px rgba(16, 185, 129, 0.15);
      border-color: var(--primary);
    }

    .service-card h4 {
      font-size: 1.2rem;
      font-weight: 700;
      color: var(--primary-dark);
      margin-bottom: 20px;
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .service-card h4 i {
      font-size: 1.4rem;
    }

    .service-card ul {
      list-style: none;
      padding: 0;
      margin: 0;
    }

    .service-card li {
      padding: 12px 0;
      border-bottom: 1px solid rgba(0, 0, 0, 0.05);
      color: var(--dark);
      font-size: 0.95rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      transition: all 0.3s ease;
    }

    .service-card li:hover {
      padding-left: 10px;
      color: var(--primary);
    }

    .service-card li:last-child {
      border-bottom: none;
    }

    .price {
      font-weight: 600;
      color: var(--primary);
    }

    /* Contact Section */
    .contact-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 30px;
      margin-top: 50px;
    }

    .contact-card {
      background: white;
      border-radius: 20px;
      padding: 40px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
      transition: all 0.4s ease;
      text-align: center;
      border: 1px solid rgba(16, 185, 129, 0.1);
    }

    .contact-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 40px rgba(16, 185, 129, 0.15);
      border-color: var(--primary);
    }

    .contact-card-icon {
      width: 80px;
      height: 80px;
      background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
      border-radius: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 36px;
      margin: 0 auto 24px;
      box-shadow: 0 8px 24px rgba(16, 185, 129, 0.3);
    }

    .contact-card h4 {
      font-size: 1.3rem;
      font-weight: 700;
      color: var(--dark);
      margin-bottom: 12px;
    }

    .contact-card p {
      font-size: 1rem;
      color: var(--gray);
      margin: 0;
    }

    .contact-card a {
      color: var(--primary);
      text-decoration: none;
      font-weight: 600;
      transition: color 0.3s ease;
    }

    .contact-card a:hover {
      color: var(--primary-dark);
    }

    /* Feedback Section */
    .feedback-section {
      background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
      border-radius: 30px;
      padding: 80px 60px;
      text-align: center;
      box-shadow: var(--shadow-lg);
      position: relative;
      overflow: hidden;
    }

    .feedback-section::before {
      content: "";
      position: absolute;
      top: -50%;
      right: -20%;
      width: 400px;
      height: 400px;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 50%;
    }

    .feedback-section::after {
      content: "";
      position: absolute;
      bottom: -50%;
      left: -20%;
      width: 400px;
      height: 400px;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 50%;
    }

    .feedback-section h2 {
      font-size: 2.5rem;
      font-weight: 800;
      color: white;
      margin-bottom: 20px;
      position: relative;
      z-index: 1;
    }

    .feedback-section p {
      font-size: 1.2rem;
      color: rgba(255, 255, 255, 0.9);
      margin-bottom: 40px;
      position: relative;
      z-index: 1;
    }

    .btn-feedback {
      background: white;
      color: var(--primary);
      padding: 18px 40px;
      border-radius: 14px;
      font-weight: 700;
      font-size: 1.1rem;
      border: none;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
      position: relative;
      z-index: 1;
    }

    .btn-feedback:hover {
      transform: translateY(-3px) scale(1.05);
      box-shadow: 0 12px 32px rgba(0, 0, 0, 0.2);
    }

    /* Dark Mode Toggle */
    .dark-toggle-btn {
      position: fixed;
      bottom: 30px;
      right: 30px;
      width: 60px;
      height: 60px;
      background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
      border: none;
      border-radius: 50%;
      color: white;
      font-size: 24px;
      cursor: pointer;
      box-shadow: 0 8px 24px rgba(16, 185, 129, 0.4);
      transition: all 0.3s ease;
      z-index: 999;
    }

    .dark-toggle-btn:hover {
      transform: translateY(-3px) rotate(15deg);
      box-shadow: 0 12px 32px rgba(16, 185, 129, 0.5);
    }

    /* Modal Enhancements */
    .modal-content {
      border-radius: 24px;
      border: none;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
      overflow: hidden;
    }

    .modal-header {
      background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
      color: white;
      border-bottom: none;
      padding: 24px 32px;
    }

    .modal-header .btn-close {
      filter: brightness(0) invert(1);
    }

    .modal-body {
      padding: 40px;
    }

    .modal-title {
      font-size: 1.5rem;
      font-weight: 700;
    }

    .form-control, .form-select {
      border-radius: 12px;
      border: 2px solid rgba(16, 185, 129, 0.2);
      padding: 12px 16px;
      font-size: 0.95rem;
      transition: all 0.3s ease;
    }

    .form-control:focus, .form-select:focus {
      border-color: var(--primary);
      box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
    }

    .form-label {
      font-weight: 600;
      color: var(--dark);
      margin-bottom: 8px;
      font-size: 0.9rem;
    }

    .login-form .field {
      position: relative;
      margin-bottom: 20px;
    }

    .login-form .field i.fas {
      position: absolute;
      top: 50%;
      left: 16px;
      transform: translateY(-50%);
      color: var(--primary);
      font-size: 16px;
      z-index: 1;
    }

    .login-form .field input,
    .login-form .field select {
      width: 100%;
      padding: 14px 16px 14px 45px;
      background-color: rgba(16, 185, 129, 0.05);
      border: 2px solid rgba(16, 185, 129, 0.2);
      border-radius: 12px;
      font-size: 0.95rem;
      transition: all 0.3s ease;
    }

    .login-form .field input:focus,
    .login-form .field select:focus {
      outline: none;
      border-color: var(--primary);
      background-color: white;
      box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
    }

    .btn-success {
      background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
      border: none;
      padding: 14px 28px;
      border-radius: 12px;
      font-weight: 600;
      font-size: 1rem;
      transition: all 0.3s ease;
      box-shadow: 0 4px 16px rgba(16, 185, 129, 0.3);
    }

    .btn-success:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 24px rgba(16, 185, 129, 0.4);
    }

    /* Responsive */
    @media (max-width: 768px) {
      .header-container {
        padding: 0 20px;
      }

      main {
        padding: 0 20px;
      }

      .hero {
        flex-direction: column;
        text-align: center;
        min-height: auto;
        padding: 60px 0;
      }

      .hero-content {
        max-width: 100%;
      }

      .hero h1 {
        font-size: 2.5rem;
      }

      .hero p {
        font-size: 1rem;
      }

      .hero-buttons {
        justify-content: center;
      }

      .hero-image-container {
        width: 350px;
        height: 350px;
      }

      .floating-card {
        display: none;
      }

      .section {
        padding: 60px 0;
      }

      .section-header h2 {
        font-size: 2rem;
      }

      .services-grid,
      .contact-grid {
        grid-template-columns: 1fr;
      }

      .feedback-section {
        padding: 60px 30px;
      }

      .feedback-section h2 {
        font-size: 2rem;
      }
    }
  </style>
</head>

<body>
  <!-- Header -->
  <header>
    <div class="header-container">
      <div class="header-left">
        <div class="logo">
          <i class="fa-solid fa-flask"></i>
        </div>
        <div class="header-text">
          <h2>Health Care Diagnostic and Drug Testing Laboratory</h2>
          <p>Your Health, Our Priority</p>
        </div>
      </div>
      <nav class="navbar navbar-expand-lg">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav">
            <li class="nav-item"><a class="nav-link active" href="#home">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
            <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
            <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
            <li class="nav-item"><a class="nav-link" href="#feedback">Feedback</a></li>
            <li class="nav-item"><a class="nav-link btn-primary-custom" href="#" data-bs-toggle="modal" data-bs-target="#loginModal">Sign In</a></li>
          </ul>
        </div>
      </nav>
    </div>
  </header>

  <!-- Main Content -->
  <main>
    <!-- Hero Section -->
    <section id="home" class="hero">
      <div class="hero-content">
        <div class="hero-badge">
          <i class="fas fa-check-circle"></i>
          Trusted Healthcare Solutions
        </div>
        <h1>
          Healthcare<span class="gradient-text">Diagnostic</span><br>
          Drug Testing Laboratory 
        </h1>
        <p>
          Experience efficient, secure, and comprehensive healthcare diagnostics with our advanced web-based system. Schedule appointments, manage test records, and receive SMS reminders all in one seamless platform.
        </p>
        <div class="hero-buttons">
          <a href="#" class="btn-custom btn-custom-primary" data-bs-toggle="modal" data-bs-target="#registerModal">
            <i class="fas fa-calendar-check"></i>
            Book Appointment
          </a>
          <a href="#services" class="btn-custom btn-custom-secondary">
            <i class="fas fa-microscope"></i>
            View Services
          </a>
          <a href="#" class="btn-custom btn-custom-secondary" data-bs-toggle="modal" data-bs-target="#loginModal">
            <i class="fas fa-file-medical"></i>
            Request Online Results
          </a>
        </div>
      </div>
      <div class="hero-visual">
        <div class="hero-image-container">
          <div class="hero-image-bg"></div>
          <div class="hero-image">
            <i class="fas fa-heartbeat"></i>
          </div>
          <div class="floating-card floating-card-1">
            <div class="floating-card-icon">
              <i class="fas fa-user-md"></i>
            </div>
            <div class="floating-card-text">
              <h4>Expert Staff</h4>
              <p>Professional care</p>
            </div>
          </div>
          <div class="floating-card floating-card-2">
            <div class="floating-card-icon">
              <i class="fas fa-shield-alt"></i>
            </div>
            <div class="floating-card-text">
              <h4>Secure Data</h4>
              <p>Privacy protected</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- About Section -->
    <section id="about" class="section">
      <div class="section-header">
        <span class="section-badge">About Us</span>
        <h2>Leading Diagnostic Laboratory</h2>
        <p>Providing comprehensive healthcare solutions with cutting-edge technology and expert care</p>
      </div>

      <div class="row g-4">
        <div class="col-md-4">
          <div class="card-modern">
            <div class="card-icon">
              <i class="fas fa-flask"></i>
            </div>
            <h3>Advanced Testing</h3>
            <p>State-of-the-art laboratory equipment ensuring accurate and reliable diagnostic results for all your healthcare needs.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card-modern">
            <div class="card-icon">
              <i class="fas fa-clock"></i>
            </div>
            <h3>Fast Results</h3>
            <p>Quick turnaround times with SMS notifications to keep you informed about your test results promptly.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card-modern">
            <div class="card-icon">
              <i class="fas fa-shield-alt"></i>
            </div>
            <h3>Secure & Private</h3>
            <p>Your health information is protected with industry-leading security measures and strict confidentiality protocols.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="section">
      <div class="section-header">
        <span class="section-badge">Our Services</span>
        <h2>Comprehensive Diagnostic Services</h2>
        <p>Professional laboratory testing with transparent pricing and quality assurance</p>
      </div>

      <div class="services-grid">
        <!-- Hematology -->
        <div class="service-card">
          <h4><i class="fas fa-droplet"></i> Hematology</h4>
          <ul>
            <li><span>CBC</span> <span class="price">₱180</span></li>
            <li><span>Bleeding Time</span> <span class="price">₱80</span></li>
            <li><span>Clotting Time</span> <span class="price">₱80</span></li>
            <li><span>Platelet Count</span> <span class="price">₱75</span></li>
            <li><span>Hematocrit / Hemoglobin</span> <span class="price">₱75</span></li>
          </ul>
        </div>

        <!-- Chemistry -->
        <div class="service-card">
          <h4><i class="fas fa-vial"></i> Chemistry</h4>
          <ul>
            <li><span>Lipid Panel</span> <span class="price">₱400</span></li>
            <li><span>Cholesterol</span> <span class="price">₱110</span></li>
            <li><span>Triglycerides</span> <span class="price">₱140</span></li>
            <li><span>FBS/RBS</span> <span class="price">₱100</span></li>
            <li><span>Creatinine</span> <span class="price">₱110</span></li>
          </ul>
        </div>

        <!-- Serology -->
        <div class="service-card">
          <h4><i class="fas fa-syringe"></i> Serology</h4>
          <ul>
            <li><span>Blood Typing</span> <span class="price">₱130</span></li>
            <li><span>HBs Ag</span> <span class="price">₱160</span></li>
            <li><span>HIV Test</span> <span class="price">₱400</span></li>
            <li><span>Dengue Test</span> <span class="price">₱1,200</span></li>
            <li><span>Pregnancy Test (Serum)</span> <span class="price">₱170</span></li>
          </ul>
        </div>

        <!-- Immunology -->
        <div class="service-card">
          <h4><i class="fas fa-microscope"></i> Immunology</h4>
          <ul>
            <li><span>TSH</span> <span class="price">₱600</span></li>
            <li><span>T3</span> <span class="price">₱545</span></li>
            <li><span>T4</span> <span class="price">₱545</span></li>
            <li><span>FT3</span> <span class="price">₱545</span></li>
            <li><span>FT4</span> <span class="price">₱545</span></li>
          </ul>
        </div>

        <!-- Microscopy -->
        <div class="service-card">
          <h4><i class="fas fa-eye"></i> Microscopy</h4>
          <ul>
            <li><span>Urinalysis</span> <span class="price">₱100</span></li>
            <li><span>Stool Exam</span> <span class="price">₱70</span></li>
            <li><span>Pregnancy Test (Urine)</span> <span class="price">₱150</span></li>
          </ul>
        </div>

        <!-- More Chemistry Tests -->
        <div class="service-card">
          <h4><i class="fas fa-flask-vial"></i> Additional Tests</h4>
          <ul>
            <li><span>OGTT</span> <span class="price">₱450</span></li>
            <li><span>HBA1C</span> <span class="price">₱670</span></li>
            <li><span>SGOT/AST</span> <span class="price">₱170</span></li>
            <li><span>Uric Acid</span> <span class="price">₱110</span></li>
            <li><span>BUN</span> <span class="price">₱120</span></li>
          </ul>
        </div>
      </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="section">
      <div class="section-header">
        <span class="section-badge">Get in Touch</span>
        <h2>Contact Information</h2>
        <p>Reach out to us for inquiries, appointments, or support</p>
      </div>

      <div class="contact-grid">
        <div class="contact-card">
          <div class="contact-card-icon">
            <i class="fas fa-envelope"></i>
          </div>
          <h4>Email Us</h4>
          <p><a href="mailto:hcdcnaga2014@gmail.com">hcdcnaga2014@gmail.com</a></p>
        </div>

        <div class="contact-card">
          <div class="contact-card-icon">
            <i class="fas fa-phone"></i>
          </div>
          <h4>Call Us</h4>
          <p><a href="tel:0322654749">(032) 265 4749</a></p>
        </div>

        <div class="contact-card">
          <div class="contact-card-icon">
            <i class="fas fa-map-marker-alt"></i>
          </div>
          <h4>Visit Us</h4>
          <p><a href="https://www.google.com/maps/@?api=1&map_action=pano&pano=BSNx78hLOwQxty_8hKvPQg&viewpoint=10.207520,123.758039&heading=99.49&pitch=12.81&fov=75" target="_blank" rel="noopener noreferrer">Health Care Diagnostic and Drugtesting Laboratory,City of Naga, Cebu, Philippines</a></p>
        </div>
      </div>
    </section>

    <!-- Feedback Section -->
    <section id="feedback" class="section">
      <div class="feedback-section">
        <h2><i class="fas fa-comment-dots"></i> Share Your Experience</h2>
        <p>We value your feedback and continuously strive to improve our services</p>
        <button class="btn-feedback" data-bs-toggle="modal" data-bs-target="#feedbackModal">
          Provide Feedback <i class="fas fa-arrow-right"></i>
        </button>
      </div>
    </section>
  </main>

  <!-- Login Modal -->
  <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="loginModalLabel"><i class="fas fa-sign-in-alt"></i> Sign In</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="login-form">
            <div style="text-align: center; margin-bottom: 30px;">
              <div style="width: 80px; height: 80px; background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); border-radius: 20px; display: flex; align-items: center; justify-content: center; margin: 0 auto; box-shadow: 0 8px 24px rgba(16, 185, 129, 0.3);">
                <i class="fas fa-flask" style="font-size: 36px; color: white;"></i>
              </div>
            </div>

            {{-- Global alerts for status and errors (fallback, SweetAlert will also show) --}}
          @if (session('status'))
            <div class="alert alert-success d-none">{{ session('status') }}</div>
          @endif
          @if ($errors->any())
            <div class="alert alert-danger d-none">
              {{ $errors->first() }}
            </div>
          @endif
            <form id="loginForm" class="login-form" action="{{ route('login.post') }}" method="POST" autocomplete="off">
              @csrf
              <div class="field">
                <i class="fas fa-envelope"></i>
                <input type="email" id="loginEmail" name="email" autocomplete="off" autocapitalize="none" spellcheck="false" inputmode="email" placeholder="Email Address" required readonly>
              </div>
                    @error('email')
             <div class="text-danger" style="margin-top:-10px; margin-bottom:10px; font-weight:600;">{{ $message }}</div>
               @enderror

              <div class="field">
                <i class="fas fa-lock"></i>
                <input type="password" id="loginPassword" name="password" autocomplete="new-password" placeholder="Password" required readonly>
                <button type="button" class="btn btn-link p-0" style="position: absolute; right: 16px; top: 50%; transform: translateY(-50%); color: var(--primary);" onclick="togglePassword('loginPassword', this)">
                  <i class="fas fa-eye-slash"></i>
                </button>
              </div>

               @error('password')
              <div class="text-danger" style="margin-top:-10px; margin-bottom:10px; font-weight:600;">{{ $message }}</div>
            @enderror

              <div style="margin-bottom: 20px; text-align: right;">
                <a href="{{ url('forgot-password') }}" style="color: var(--primary); font-weight: 600; text-decoration: none;">Forgot Password?</a>
              </div>

              <button type="submit" class="btn btn-success w-100">Sign In</button>

              <div style="text-align: center; margin-top: 20px; color: var(--gray);">
                Don't have an account? <a href="#" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#registerModal" style="color: var(--primary); font-weight: 600; text-decoration: none;">Sign Up</a>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Register Modal -->
  <div class="modal fade" id="registerModal" tabindex="-1" aria-labelledby="registerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="registerModalLabel"><i class="fas fa-user-plus"></i> Create Account</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="login-form">
            <div style="text-align: center; margin-bottom: 30px;">
              <div style="width: 80px; height: 80px; background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); border-radius: 20px; display: flex; align-items: center; justify-content: center; margin: 0 auto; box-shadow: 0 8px 24px rgba(16, 185, 129, 0.3);">
                <i class="fas fa-flask" style="font-size: 36px; color: white;"></i>
              </div>
            </div>
            <form id="registerForm" autocomplete="off">
              <div class="row g-3">
                <div class="col-md-6">
                  <div class="field">
                    <i class="fas fa-user"></i>
                    <input type="text" name="name" placeholder="Full Name" required>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="field">
                    <i class="fas fa-envelope"></i>
                    <input type="email" id="regEmail" name="email" placeholder="Email Address" autocomplete="off" autocapitalize="none" spellcheck="false" required>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="field">
                    <i class="fas fa-phone"></i>
                    <input type="tel" name="phone" placeholder="Phone Number" required>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="field">
                    <i class="fas fa-calendar"></i>
                    <input type="date" name="birthdate" id="birthdate" required>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="field">
                    <i class="fas fa-hourglass-half"></i>
                    <input type="number" id="age" name="age" placeholder="Age" readonly>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="field">
                    <i class="fas fa-venus-mars"></i>
                    <select name="gender" required>
                      <option value="">Select Gender</option>
                      <option value="Male">Male</option>
                      <option value="Female">Female</option>
                    </select>
                  </div>
                </div>
                <div class="col-md-12">
                  <div class="field">
                    <i class="fas fa-map-marker-alt"></i>
                    <input type="text" name="street" placeholder="Street Address" required>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="field">
                    <i class="fas fa-city"></i>
                    <input type="text" name="city" placeholder="City" required>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="field">
                    <i class="fas fa-map"></i>
                    <input type="text" name="region" placeholder="Region" required>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="field">
                    <i class="fas fa-mail-bulk"></i>
                    <input type="text" name="zip_code" placeholder="Postal Code" required>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="field">
                    <i class="fas fa-lock"></i>
                    <input type="password" id="regPassword" name="password" placeholder="Password" required minlength="8" autocomplete="new-password">
                  </div>
                  <small id="passwordHelp" class="text-danger" style="display: none; font-size: 0.85rem;">Password must be at least 8 characters</small>
                </div>
                <div class="col-md-6">
                  <div class="field">
                    <i class="fas fa-lock"></i>
                    <input type="password" id="regPasswordConfirm" name="password_confirmation" placeholder="Confirm Password" required minlength="8" autocomplete="new-password">
                  </div>
                </div>
                <div class="col-md-12">
                  <div style="margin-bottom: 15px;">
                    <input type="checkbox" id="showPass" onclick="toggleRegisterPassword()" style="margin-right: 8px;">
                    <label for="showPass" style="color: var(--gray); font-size: 0.9rem;">Show Password</label>
                  </div>
                </div>
              </div>

              <button type="submit" class="btn btn-success w-100 mt-3">Create Account</button>
              <div style="text-align: center; margin-top: 20px; color: var(--gray);">
                Already have an account? <a href="#" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#loginModal" style="color: var(--primary); font-weight: 600; text-decoration: none;">Sign In</a>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Feedback Modal -->
  <div class="modal fade" id="feedbackModal" tabindex="-1" aria-labelledby="feedbackModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="feedbackModalLabel"><i class="fas fa-comment-dots"></i> Share Your Feedback</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="feedbackForm">
            <div class="mb-3">
              <label for="salutation" class="form-label">Salutation</label>
              <select id="salutation" name="salutation" class="form-select" required>
                <option value="">-- Select --</option>
                <option value="Mr.">Mr.</option>
                <option value="Ms.">Ms.</option>
                <option value="Mrs.">Mrs.</option>
                <option value="Dr.">Dr.</option>
              </select>
            </div>

            <div class="mb-3">
              <label for="feedbackName" class="form-label">Full Name</label>
              <input type="text" id="feedbackName" name="name" class="form-control" placeholder="Enter your full name" required>
            </div>

            <div class="mb-3">
              <label for="feedbackEmail" class="form-label">Email Address</label>
              <input type="email" id="feedbackEmail" name="email" class="form-control" placeholder="Enter your email" required>
            </div>

            <div class="mb-3">
              <label for="feedbackMessage" class="form-label">Your Feedback</label>
              <textarea id="feedbackMessage" name="message" rows="5" class="form-control" placeholder="Share your experience with us..." required></textarea>
            </div>

            <button type="submit" class="btn btn-success w-100">Submit Feedback</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <script>
    function clearLoginInputs() {
      var le = document.getElementById('loginEmail');
      var lp = document.getElementById('loginPassword');
      if (le) le.value = '';
      if (lp) lp.value = '';
    }

    const paramOpen = new URLSearchParams(window.location.search).get('openLogin');
    const shouldOpenLogin = @json(session('openLogin', false)) || (paramOpen === '1' || paramOpen === 'true');
    if (shouldOpenLogin) {
      clearLoginInputs();
      const loginModalInstance = new bootstrap.Modal(document.getElementById('loginModal'));
      loginModalInstance.show();
    }
    const paramOpenReg = new URLSearchParams(window.location.search).get('openRegister');
    const shouldOpenRegister = @json(session('openRegister', false)) || (paramOpenReg === '1' || paramOpenReg === 'true');
    if (shouldOpenRegister) {
      const registerModalInstance = new bootstrap.Modal(document.getElementById('registerModal'));
      registerModalInstance.show();
    }
    // Smooth scrolling for navigation
    document.querySelectorAll('.nav-link').forEach(link => {
      link.addEventListener('click', function(e) {
        if (this.getAttribute('href').startsWith('#')) {
          e.preventDefault();
          const targetId = this.getAttribute('href');
          const targetElement = document.querySelector(targetId);
          
          if (targetElement) {
            document.querySelectorAll('.nav-link').forEach(navLink => {
              navLink.classList.remove('active');
            });
            this.classList.add('active');
            
            window.scrollTo({
              top: targetElement.offsetTop - 100,
              behavior: 'smooth'
            });
          }
        }
      });
    });

    // Update active nav link on scroll
    window.addEventListener('scroll', function() {
      const sections = document.querySelectorAll('.section, .hero');
      const navLinks = document.querySelectorAll('.nav-link');
      
      let currentSection = 'home';
      
      sections.forEach(section => {
        const sectionTop = section.offsetTop - 150;
        const sectionHeight = section.clientHeight;
        
        if (pageYOffset >= sectionTop && pageYOffset < sectionTop + sectionHeight) {
          currentSection = section.getAttribute('id');
        }
      });
      
      navLinks.forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('href') === `#${currentSection}`) {
          link.classList.add('active');
        }
      });
    });

    
    // Check for saved dark mode preference
    const darkMode = localStorage.getItem('darkMode');
    if (darkMode === 'enabled') {
      document.body.classList.add('dark-mode');
      darkModeIcon.classList.remove('fa-moon');
      darkModeIcon.classList.add('fa-sun');
    }
    

    // Password toggle function
    function togglePassword(passwordFieldId, button) {
      const password = document.getElementById(passwordFieldId);
      const icon = button.querySelector('i');
      if (password.type === "password") {
        password.type = "text";
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
      } else {
        password.type = "password";
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
      }
    }

    // Register form password toggle
    function toggleRegisterPassword() {
      const pass = document.getElementById("regPassword");
      const passConf = document.getElementById("regPasswordConfirm");
      const type = pass.type === "password" ? "text" : "password";
      pass.type = type;
      passConf.type = type;
    }

    (function() {
      var loginModalEl = document.getElementById('loginModal');
      if (loginModalEl) {
        // Before visible: blank and temporarily lock fields to deter autofill
        loginModalEl.addEventListener('show.bs.modal', function () {
          var le = document.getElementById('loginEmail');
          var lp = document.getElementById('loginPassword');
          if (le) { le.value = ''; le.readOnly = true; le.setAttribute('autocomplete','off'); }
          if (lp) { lp.value = ''; lp.readOnly = true; lp.setAttribute('autocomplete','new-password'); }
        });

        // After visible: blank again and unlock so user can type
        loginModalEl.addEventListener('shown.bs.modal', function () {
          setTimeout(function(){
            var le = document.getElementById('loginEmail');
            var lp = document.getElementById('loginPassword');
            if (le) { le.value = ''; le.readOnly = false; }
            if (lp) { lp.value = ''; lp.readOnly = false; }
          }, 150);
        });
      }

      var registerModalEl = document.getElementById('registerModal');
      if (registerModalEl) {
        registerModalEl.addEventListener('show.bs.modal', function () {
          var re = document.getElementById('regEmail');
          var rp1 = document.getElementById('regPassword');
          var rp2 = document.getElementById('regPasswordConfirm');
          if (re) re.value = '';
          if (rp1) rp1.value = '';
          if (rp2) rp2.value = '';
        });
      }

      // If user manually focuses inputs, ensure fields are unlocked
      ['loginEmail','loginPassword'].forEach(function(id){
        var el = document.getElementById(id);
        if (el) {
          el.addEventListener('focus', function(){ this.readOnly = false; });
        }
      });
    })();

    // Age calculation from birthdate
    document.getElementById("birthdate").addEventListener("change", function () {
      const birthdate = new Date(this.value);
      const today = new Date();
      let age = today.getFullYear() - birthdate.getFullYear();
      const m = today.getMonth() - birthdate.getMonth();
      if (m < 0 || (m === 0 && today.getDate() < birthdate.getDate())) {
        age--;
      }
      document.getElementById("age").value = age;
    });

    // Form validation
    document.getElementById("registerForm").addEventListener("submit", function(e) {
      e.preventDefault();
      const password = document.getElementById("regPassword").value;
      const confirmPassword = document.getElementById("regPasswordConfirm").value;
      
      if (password !== confirmPassword) {
        Swal.fire({
          icon: 'error',
          title: 'Password Mismatch',
          text: 'Passwords do not match. Please try again.',
          confirmButtonColor: '#10b981'
        });
        return;
      }
      
      if (password.length < 8) {
        document.getElementById("passwordHelp").style.display = "block";
        return;
      }
      
      const formData = new FormData(this);

      fetch('{{ route("register.submit") }}', {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': '{{ csrf_token() }}',
          'Accept': 'application/json',
        },
        body: formData
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          // Redirect to OTP verification page on success
          window.location.href = data.redirect_url;
        } else {
          // Handle validation errors
          let errorText = '';
          if (data.errors) {
            for (const key in data.errors) {
              errorText += data.errors[key][0] + '\n';
            }
          }
          Swal.fire({
            icon: 'error',
            title: 'Registration Failed',
            text: errorText || 'An unknown error occurred.',
            confirmButtonColor: '#10b981'
          });
        }
      })
      .catch(error => {
        console.error('Error:', error);
        Swal.fire({
          icon: 'error',
          title: 'Oops...',
          text: 'Something went wrong! Please try again later.',
          confirmButtonColor: '#10b981'
        });
      });
    });


    document.getElementById("feedbackForm").addEventListener("submit", function(e) {
      e.preventDefault();
      Swal.fire({
        icon: 'success',
        title: 'Thank You!',
        text: 'Your feedback has been submitted successfully.',
        confirmButtonColor: '#10b981'
      }).then(() => {
        document.getElementById("feedbackForm").reset();
        const modal = bootstrap.Modal.getInstance(document.getElementById('feedbackModal'));
        modal.hide();
      });
    });

    document.getElementById('loginForm').addEventListener('submit', function(event) {
      event.preventDefault();

      const form = event.target;
      const formData = new FormData(form);
      const action = form.action;

      // Disable button to prevent multiple submissions
      const submitButton = form.querySelector('button[type="submit"]');
      submitButton.disabled = true;
      submitButton.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Signing In...';

      fetch(action, {
          method: 'POST',
          body: formData,
          headers: {
              'X-Requested-With': 'XMLHttpRequest',
              'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
          }
      })
      .then(response => {
          if (response.headers.get('Content-Type').includes('application/json')) {
              return response.json().then(data => ({ ok: response.ok, status: response.status, data }));
          } else {
              // Handle non-JSON responses if any, though we expect JSON
              return { ok: response.ok, status: response.status, data: { message: 'Unexpected server response.' } };
          }
      })
      .then(result => {
          if (result.ok && result.data.redirect_url) {
            Swal.fire({
              icon: 'success',
              title: 'Login Successful!',
              text: 'Redirecting to your dashboard in a moment.',
              showConfirmButton: false,
              timer: 2000,
              allowOutsideClick: false,
              didOpen: () => {
                const title = Swal.getTitle();
                const text = Swal.getHtmlContainer();
                title.style.color = '#059669'; // var(--primary-dark)
                text.style.color = '#64748b'; // var(--gray)
              },
              willClose: () => {
                window.location.href = result.data.redirect_url;
              },
              customClass: {
                popup: 'animated fadeInDown'
              }
            });
          } else {
              // Handle failed login
              const errorMessage = result.data.message || 'The provided credentials do not match our records.';
              Swal.fire({
                  icon: 'error',
                  title: 'Login Failed',
                  text: errorMessage,
                  confirmButtonColor: '#10b981',
                  timer: 3000,
                  timerProgressBar: true
              });
          }
      })
      .catch(error => {
          console.error('Login error:', error);
          Swal.fire({
              icon: 'error',
              title: 'An Error Occurred',
              text: 'Could not connect to the server. Please try again later.',
              confirmButtonColor: '#10b981'
          });
      })
      .finally(() => {
          // Re-enable the button
          submitButton.disabled = false;
          submitButton.innerHTML = 'Sign In';
      });
  });
  </script>

</body>
</html>