<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookTestController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\AdminController; 
use App\Http\Controllers\LabResultsController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\ServiceController;
// use App\Http\Controllers\PatientDashboardController; // Removed: no such controller
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\CashierController;

Route::get('/test-log', function () {
    Log::info('🔥 Test log entry', ['time' => now()]);
    return 'Log written';
});
// --------------------
// Public Routes
// --------------------
Route::get('/', function () { return view('index'); })->name('home');
Route::get('/index', function () { return view('index'); })->name('index');
Route::get('/about', function () { return view('about'); })->name('about');
Route::get('/contact', function () { return view('contact'); })->name('contact');
Route::get('/service', function () { return view('service'); })->name('service');

// Feedback (open to all)
Route::get('/feedback', function () { return view('feedback'); })->name('feedback.form');
Route::post('/feedback/submit', [FeedbackController::class, 'submit'])->name('feedback.submit');

// --------------------
// Registration
// --------------------
Route::get('/register', [RegisterController::class, 'showForm'])->name('register.form');
Route::post('/register', [RegisterController::class, 'submitForm'])->name('register.submit');
Route::get('/register/verify', [RegisterController::class, 'showVerifyForm'])->name('register.verify.form');
Route::post('/register/verify', [RegisterController::class, 'verifyOtp'])->name('register.verify.submit');
Route::post('/register/resend-otp', [RegisterController::class, 'resendOtp'])->name('register.resend_otp');

// --------------------
// Login (global)
// --------------------
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

// --------------------
// Admin Routes (Guard: web)
// --------------------

// Staff OTP verification (public)
Route::get('/admin/staff/verify/{token}', [AdminController::class, 'showStaffOtpForm'])
    ->name('admin.staff.verify.form');
Route::post('/admin/staff/verify/{token}', [AdminController::class, 'verifyStaffOtp'])
    ->name('admin.staff.verify.submit');

Route::prefix('admin')->middleware(['auth:web'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'showPatients'])->name('admin.dashboard');
    Route::post('/logout', [AdminController::class, 'logout'])->name('admin.logout');

    // Patient management
    Route::get('/new_patient', [AdminController::class, 'newPatientForm'])->name('admin.new_patient');
    Route::post('/new_patient', [AdminController::class, 'storeNewPatient'])->name('admin.store_new_patient');
    Route::get('/old_patient', [AdminController::class, 'oldPatientSearch'])->name('admin.old_patient');
    Route::post('/old_patient/select', [AdminController::class, 'selectOldPatient'])->name('admin.select_old_patient');
    Route::post('/old_patient/store_service', [AdminController::class, 'storeOldPatientService'])->name('admin.store_old_patient_service');

    // Lab Results
    Route::get('lab-results', [LabResultsController::class, 'index'])->name('admin.lab_results.index');
    Route::post('lab-results', [LabResultsController::class, 'store'])->name('admin.lab_results.store');
    Route::get('lab-results/view/{id}', [LabResultsController::class, 'view'])->name('admin.lab_results.view');
    Route::get('lab-results/download/{id}', [LabResultsController::class, 'download'])->name('admin.lab_results.download');
    Route::get('lab-results/view-combined', [LabResultsController::class, 'viewCombined'])->name('admin.lab_results.viewCombined');
    Route::delete('lab-results/{id}', [LabResultsController::class, 'destroy'])->name('admin.lab_results.destroy');
    Route::post('/lab-results/set-release-date', [LabResultsController::class, 'setReleaseDate'])
        ->name('admin.lab_results.setReleaseDate');

    // Staff management
    Route::get('/staff/new', [AdminController::class, 'newStaffForm'])->name('admin.new_staff');
    Route::post('/staff/create', [AdminController::class, 'createStaff'])->name('admin.create_staff');
    Route::get('/staff/list', [AdminController::class, 'staffList'])->name('admin.staff_list');
    Route::get('/staff/edit/{id}', [AdminController::class, 'editStaff'])->name('admin.staff.edit');
    Route::put('/staff/update/{id}', [StaffController::class, 'update'])->name('staff.update');
    Route::delete('/staff/{id}', [AdminController::class, 'deleteStaff'])->name('admin.staff.delete');

    // Patient Records
    Route::get('/patient-records', [AdminController::class, 'patientRecords'])->name('admin.patient_records');
    Route::post('/request-additional-hardcopy', [AdminController::class, 'requestAdditionalHardcopy'])->name('admin.request_additional_hardcopy');

    // Payments Review
    Route::get('/payments', [AdminController::class, 'payments'])->name('admin.payments');
    Route::post('/payments/approve/{id}', [PaymentController::class, 'approvePayment'])->name('admin.payments.approve');
    Route::post('/payments/reject/{id}', [PaymentController::class, 'rejectPayment'])->name('admin.payments.reject');
    Route::post('/payments/approve-group/{baseReference}', [PaymentController::class, 'approvePaymentGroup'])->name('admin.payments.approve_group');
    Route::post('/payments/reject-group/{baseReference}', [PaymentController::class, 'rejectPaymentGroup'])->name('admin.payments.reject_group');

    // Finance Report
    Route::get('/finance-report', [AdminController::class, 'financeReport'])->name('admin.finance.report');

    // Cashier Settlement & Queueing
    Route::get('/cashier/settle', [CashierController::class, 'showSettleForm'])->name('admin.cashier.settle_form');
    Route::post('/cashier/settle', [CashierController::class, 'settleAndQueue'])->name('admin.cashier.settle');

    Route::get('/reschedules', [AppointmentController::class, 'listRescheduleRequests'])->name('admin.reschedules.index');
    Route::post('/reschedules/{id}/approve', [AppointmentController::class, 'approveReschedule'])->name('admin.reschedules.approve');
    Route::post('/reschedules/{id}/reject', [AppointmentController::class, 'rejectReschedule'])->name('admin.reschedules.reject');

    // Additional Hardcopy Requests (Approve/Reject)
    Route::post('/hardcopy/approve/{id}', [AdminController::class, 'approveAdditionalHardcopy'])->name('admin.hardcopy.approve');
    Route::post('/hardcopy/reject/{id}', [AdminController::class, 'rejectAdditionalHardcopy'])->name('admin.hardcopy.reject');

    // Manage Lab Services (CRUD)
    Route::get('/services', [ServiceController::class, 'index'])->name('admin.services.index');
    Route::post('/services', [ServiceController::class, 'store'])->name('admin.services.store');
    Route::put('/services/{id}', [ServiceController::class, 'update'])->name('admin.services.update');
    Route::delete('/services/{id}', [ServiceController::class, 'destroy'])->name('admin.services.destroy');

    // Refunds processing
    Route::post('/refunds/{baseReference}/mark-refunded', [PaymentController::class, 'markRefundedGroup'])->name('admin.refunds.mark_refunded');
    Route::post('/refunds/{baseReference}/reject', [PaymentController::class, 'rejectRefundGroup'])->name('admin.refunds.reject');
});

// --------------------
// Patient Routes (Guard: patient)
Route::prefix('patient')->middleware(['auth:patient'])->group(function () {
    Route::get('/dashboard', [AuthController::class, 'patientDashboard'])->name('dashboard');
    Route::match(['GET', 'POST'], '/logout', [AuthController::class, 'logout'])->name('patient.logout');

     // Lab Results (use LabResultsController)
    Route::get('/lab-results/dashboard', [LabResultsController::class, 'myResults'])->name('patient.lab_results.dashboard');
    // Payments
    Route::get('/payment', [PaymentController::class, 'index'])->name('payment');
    Route::post('/payment/upload/{bookingId}', [PaymentController::class, 'uploadProof'])->name('payment.upload');
    Route::post('/payment/approve/{id}', [PaymentController::class, 'approvePayment'])->name('payment.approve');
      // Appointments
    Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments');

    // Profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::post('/profile/update', [AuthController::class, 'update'])->name('profile.update');

    Route::post('/profile/change-phone/request', [ProfileController::class, 'requestPhoneChange'])->name('profile.phone.request');
    Route::post('/profile/change-phone/verify', [ProfileController::class, 'verifyPhoneChange'])->name('profile.phone.verify');
    Route::post('/profile/change-email/request', [ProfileController::class, 'requestEmailChange'])->name('profile.email.request');
    Route::post('/profile/change-email/verify', [ProfileController::class, 'verifyEmailChange'])->name('profile.email.verify');

    // Book a Test
    Route::get('/book_test', [BookTestController::class, 'showForm'])->name('book_test');
    Route::post('/book_test', [BookTestController::class, 'submitForm'])->name('book_test.submit');
    Route::get('/book_test/capacity', [BookTestController::class, 'checkCapacity'])->name('book_test.capacity');

    // Online Results (alias to LabResultsController)
    Route::get('/online_results', [LabResultsController::class, 'myResults'])->name('online_results');
    // Patient Lab Results
    Route::get('/lab-results', [LabResultsController::class, 'myResults'])->name('patient.lab_results.legacy');
    Route::post('/lab-results/{id}/send-email', [LabResultsController::class, 'sendEmail'])->name('patient.lab_results.send_email');

    // Appointments: cancel and reschedule
    Route::post('/appointments/{id}/cancel', [AppointmentController::class, 'cancel'])->name('patient.appointments.cancel');
    Route::post('/appointments/{id}/reschedule', [AppointmentController::class, 'reschedule'])->name('patient.appointments.reschedule');
});

// --------------------
// Staff Routes (Guard: staff)
// --------------------
Route::prefix('staff')->middleware(['auth:web'])->group(function () {
    Route::get('/dashboard', [AuthController::class, 'staffDashboard'])->name('staff.dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('staff.logout');

    Route::post('/submit-exam', [App\Http\Controllers\StaffController::class, 'submitExam'])->name('staff.submitExam');
    
    Route::post('/update-exam/{id}', [StaffController::class, 'updateExam'])->name('staff.updateExam');

    // Check if exam already exists (AJAX)
    Route::get('/check-existing', [StaffController::class, 'checkExisting'])->name('staff.checkExisting');

    Route::get('/search-patient', [App\Http\Controllers\StaffController::class, 'searchPatient'])->name('staff.searchPatient');
    // Fetch booked services for patient (AJAX)
    Route::get('/booked-services', [App\Http\Controllers\StaffController::class, 'bookedServices'])->name('staff.bookedServices');
});

Route::get('/test-ocr', function () {
    $path = config('services.tesseract.executable');
    if (!$path) {
        return "Tesseract path is not set in config/services.php or your .env file.";
    }
    if (!file_exists($path)) {
        return "Tesseract executable not found at: " . $path;
    }
    return "Tesseract executable found at: " . $path;
});
