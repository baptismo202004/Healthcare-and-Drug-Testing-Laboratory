<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use App\Models\LabResult;
use App\Models\Patient;
use App\Models\Booking; // ✅ Added
use App\Services\TextBeeSMSService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon; // ✅ Added
use Illuminate\Support\Facades\DB; // ✅ For download tracking
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use App\Mail\LabResultMail;

class LabResultsController extends Controller
{
    // Show all lab results (for admin)
    public function index()
    {
        // Fetch lab results with associated patients
        $lab_results = LabResult::orderByDesc('created_at')->get();

        // Fetch all patients
        $patients = Patient::all();

        // ✅ Today's bookings based on created_at
        $todayBookings = Booking::whereDate('created_at', Carbon::today())->count();
        $todayBookingsList = Booking::with(['patient', 'service'])
            ->whereDate('created_at', Carbon::today())
            ->orderByDesc('created_at')
            ->get();

        // Return dashboard view with all required variables
        return view('admin.dashboard', compact('lab_results', 'patients', 'todayBookings', 'todayBookingsList'));
    }

    // Store new lab results (merge multiple PDFs into a single PDF file)
    public function store(Request $request)
    {
        $request->validate([
            'patient_id'  => 'nullable|exists:patients,id',
            'files'       => 'required_without:result_file|array|min:1',
            'files.*'     => 'file|mimetypes:application/pdf|max:10240', // up to 10MB per PDF
            'result_file' => 'required_without:files|file|mimetypes:application/pdf|max:10240',
        ]);

        $files = $request->file('files');

        if ($request->hasFile('result_file')) {
            $file = $request->file('result_file');
            $originalName = $file->getClientOriginalName();

            // Sanitize the filename first
            $base = pathinfo($originalName, PATHINFO_FILENAME);
            $ext  = $file->getClientOriginalExtension() ?: 'pdf';
            $safeBase = preg_replace('/[^A-Za-z0-9 _.-]/', '_', $base);
            $filename = $safeBase . '.' . $ext;

            // Check if the sanitized filename already exists
            if (\Illuminate\Support\Facades\Storage::disk('public')->exists('lab_results/' . $filename)) {
                return redirect()->back()->with('error', "You can't upload the same file again");
            }

            // Store the file with the sanitized name
            \Illuminate\Support\Facades\Storage::disk('public')->putFileAs('lab_results', $file, $filename);
            $path = 'lab_results/' . $filename;

            $patientName = null;
            if ($request->filled('patient_id')) {
                $patientModel = \App\Models\Patient::find($request->patient_id);
                $patientName = $patientModel ? $patientModel->name : null;
            } elseif ($request->filled('patient_name')) {
                $patientName = $request->patient_name;
            }

            LabResult::create([
                'patient_name' => $patientName,
                'file_path'    => $path,
            ]);
            return redirect()->back()->with('success', 'Lab result uploaded successfully.');
        }

        // If only one file, store it directly with original filename preserved
        if (is_array($files) && count($files) === 1) {
            $file = $files[0];
            $originalName = $file->getClientOriginalName();

            // Check for duplicate filename before saving
            if (\Illuminate\Support\Facades\Storage::disk('public')->exists('lab_results/' . $originalName)) {
                session()->flash('error', 'A file with this name already exists. Please rename the file and try again.');
                return redirect()->route('admin.lab_results.index');
            }
            $base = pathinfo($originalName, PATHINFO_FILENAME);
            $ext  = $file->getClientOriginalExtension() ?: 'pdf';
            $safeBase = preg_replace('/[^A-Za-z0-9 _.-]/', '_', $base);
            $filename = $safeBase . '.' . $ext;
            \Illuminate\Support\Facades\Storage::disk('public')->putFileAs('lab_results', $file, $filename);
            $path = 'lab_results/' . $filename;
            $patientName = null;
            if ($request->filled('patient_id')) {
                $patientModel = \App\Models\Patient::find($request->patient_id);
                $patientName = $patientModel ? $patientModel->name : null;
            } elseif ($request->filled('patient_name')) {
                $patientName = $request->patient_name;
            }

            LabResult::create([
                'patient_name' => $patientName,
                'file_path'    => $path,
            ]);
            return redirect()->back()->with('success', 'Lab result uploaded successfully.');
        }

        // Multiple files: try to merge into a single PDF
        if (!class_exists('iio\\libmergepdf\\Merger')) {
            // Fallback: store first PDF only with a warning
            $path = $files[0]->store('lab_results', 'public');
            $patientName = null;
            if ($request->filled('patient_id')) {
                $patientModel = \App\Models\Patient::find($request->patient_id);
                $patientName = $patientModel ? $patientModel->name : null;
            } elseif ($request->filled('patient_name')) {
                $patientName = $request->patient_name;
            }
            LabResult::create([
                'patient_name' => $patientName,
                'file_path'    => $path,
            ]);
            return redirect()->back()->with('success', 'Lab result uploaded (first file only).')
                                     ->with('error', 'PDF merge library not installed. Run: composer require iio/libmergepdf');
        }
        
        if (!$request->filled('patient_id')) {
            return redirect()->back()->with('error', 'Please select a patient when uploading multiple files.');
        }
        $patient = Patient::findOrFail($request->patient_id);
        $merger = new \iio\libmergepdf\Merger();
        foreach ($files as $file) {
            // Add from uploaded temp path
            $merger->addFile($file->getPathname());
        }
        $merged = $merger->merge();

        // Save merged PDF to public storage
        $filename = 'lab_results/merged_' . $patient->id . '_' . now()->format('Ymd_His') . '.pdf';
        \Storage::disk('public')->put($filename, $merged);

        LabResult::create([
            'patient_name' => $patient->name,
            'file_path'    => $filename,
        ]);

        return redirect()->back()->with('success', 'Lab result uploaded successfully.');
    }

    // Merge and view all PDFs for a selected patient
    public function viewCombined(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
        ]);

        $patient = Patient::findOrFail($request->patient_id);

        // Fetch all PDFs for this patient (by name for now, consistent with storage)
        $results = LabResult::where('patient_name', $patient->name)->orderBy('created_at')->get();
        if ($results->isEmpty()) {
            return back()->with('error', 'No lab results found for the selected patient.');
        }

        // Ensure merger library exists
        if (!class_exists('iio\\libmergepdf\\Merger')) {
            return back()->with('error', 'PDF merge library not installed. Please run: composer require iio/libmergepdf');
        }

        $paths = [];
        foreach ($results as $res) {
            // resolve absolute path from public disk
            if (\Storage::disk('public')->exists($res->file_path)) {
                $paths[] = \Storage::disk('public')->path($res->file_path);
            }
        }

        if (empty($paths)) {
            return back()->with('error', 'No stored PDF files found for this patient.');
        }

        // Merge PDFs
        $merger = new \iio\libmergepdf\Merger();
        foreach ($paths as $p) {
            $merger->addFile($p);
        }
        $createdPdf = $merger->merge();

        // Stream inline
        return response($createdPdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.preg_replace('/[^A-Za-z0-9_-]/', '_', $patient->name).'_combined.pdf"'
        ]);
    }
    // Download lab result
    public function download($id)
    {
        $result = LabResult::findOrFail($id);
        // If a patient is downloading, enforce ownership, release time, and one-time download
        if (auth('patient')->check()) {
            $patientId = auth('patient')->id();

            // Ownership: prefer patient_id; fallback to name match
            $owns = false;
            if (!empty($result->patient_id)) {
                $owns = ((int)$result->patient_id === (int)$patientId);
            } else {
                $patient = Patient::find($patientId);
                if ($patient && !empty($result->patient_name)) {
                    $owns = ($result->patient_name === $patient->name);
                }
            }
            if (!$owns) {
                return back()->with('error', 'You are not authorized to access this result.');
            }

            // Release-time enforcement
            if (!empty($result->release_date)) {
                try {
                    $releaseDateTime = Carbon::parse($result->release_date);
                    if (!empty($result->release_time)) {
                        $releaseDateTime->setTimeFromTimeString($result->release_time);
                    }
                    if (now()->lt($releaseDateTime)) {
                        return back()->with('error', 'Result not yet released. Please check back after the scheduled release time.');
                    }
                } catch (\Throwable $e) {
                    return back()->with('error', 'Result release time is not properly set. Please contact support.');
                }
            }

            // Ensure the tracking table exists before querying (in case migration not yet run)
            try {
                $already = DB::table('lab_result_downloads')
                    ->where('patient_id', $patientId)
                    ->where('lab_result_id', $result->id)
                    ->exists();
            } catch (\Throwable $e) {
                $already = false; // fail-open if table missing
            }

            if ($already) {
                return back()->with('error', 'You have already downloaded this result.');
            }
        }

        $absolutePath = null;
        // Prefer public disk
        if (Storage::disk('public')->exists($result->file_path)) {
            $absolutePath = Storage::disk('public')->path($result->file_path);
        } elseif (Storage::exists($result->file_path)) { // default disk fallback (older uploads)
            $absolutePath = Storage::path($result->file_path);
        } else {
            abort(404, 'File not found.');
        }

        // Record the download before returning response for patient guard
        if (auth('patient')->check()) {
            $patientId = auth('patient')->id();
            try {
                // Attempt to insert once; if a row already exists (unique constraint), 0 rows are affected
                $affected = DB::table('lab_result_downloads')->insertOrIgnore([
                    'patient_id'    => $patientId,
                    'lab_result_id' => $result->id,
                    'downloaded_at' => now(),
                ]);

                if ((int)$affected === 0) {
                    return back()->with('error', 'You have already downloaded this result.');
                }
            } catch (\Throwable $e) {
                // If logging fails due to schema missing, fail-open but log the issue
                Log::warning('Failed to record lab result download', [
                    'error' => $e->getMessage(),
                    'patient_id' => $patientId ?? null,
                    'lab_result_id' => $result->id,
                ]);
            }
        }

        return response()->download($absolutePath, basename($absolutePath));
    }

    // Send lab result to patient's email
    public function sendEmail($id)
    {
        $result = LabResult::findOrFail($id);
        $patient = Auth::guard('patient')->user();

        if (!$patient) {
            return response()->json(['success' => false, 'message' => 'Authentication required.'], 401);
        }

        // Basic ownership check
        $owns = ($result->patient_id == $patient->id) || ($result->patient_name === $patient->name);
        if (!$owns) {
            return response()->json(['success' => false, 'message' => 'You are not authorized to access this result.'], 403);
        }

        if (!Storage::disk('public')->exists($result->file_path)) {
            return response()->json(['success' => false, 'message' => 'File not found.'], 404);
        }

        try {
            Mail::to($patient->email)->send(new LabResultMail($result));
            return response()->json(['success' => true]);
        } catch (\Throwable $e) {
            Log::error('Failed to send lab result email', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => 'Could not send email. Please try again later.'], 500);
        }
    }

    // View lab result inline (non-download)
    public function view($id)
    {
        $result = LabResult::findOrFail($id);

        $absolutePath = null;
        if (Storage::disk('public')->exists($result->file_path)) {
            $absolutePath = Storage::disk('public')->path($result->file_path);
        } elseif (Storage::exists($result->file_path)) { // default disk fallback
            $absolutePath = Storage::path($result->file_path);
        } else {
            abort(404, 'File not found.');
        }

        // If patient viewing inline, enforce ownership and release time
        if (auth('patient')->check()) {
            $patientId = auth('patient')->id();
            $owns = false;
            if (!empty($result->patient_id)) {
                $owns = ((int)$result->patient_id === (int)$patientId);
            } else {
                $patient = Patient::find($patientId);
                if ($patient && !empty($result->patient_name)) {
                    $owns = ($result->patient_name === $patient->name);
                }
            }
            if (!$owns) {
                return back()->with('error', 'You are not authorized to view this result.');
            }

            if (!empty($result->release_date)) {
                try {
                    $releaseDateTime = Carbon::parse($result->release_date);
                    if (!empty($result->release_time)) {
                        $releaseDateTime->setTimeFromTimeString($result->release_time);
                    }
                    if (now()->lt($releaseDateTime)) {
                        return back()->with('error', 'Result not yet released. Please check back after the scheduled release time.');
                    }
                } catch (\Throwable $e) {
                    return back()->with('error', 'Result release time is not properly set. Please contact support.');
                }
            }
        }

        // Stream the PDF inline; browsers may still allow saving, but we do not force download
        return response()->file($absolutePath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.basename($absolutePath).'"'
        ]);
    }

    public function destroy($id)
{
    $labResult = LabResult::findOrFail($id);

    // Delete the file if it exists
    if ($labResult->file_path && \Storage::disk('public')->exists($labResult->file_path)) {
        \Storage::disk('public')->delete($labResult->file_path);
    }

    // Delete the lab result record
    $labResult->delete();

    return redirect()->back()->with('success', 'Lab result deleted successfully.');
}

    // Patient's own lab results
    public function myResults()
    {
        $patientId = auth('patient')->id(); // use patient guard
        $patient = Patient::find($patientId);
        // Support schemas without lab_results.patient_id by falling back to patient_name
        $resultsQuery = LabResult::query();
        if ($patient) {
            if (Schema::hasColumn('lab_results', 'patient_id')) {
                $resultsQuery->where(function ($q) use ($patientId, $patient) {
                    $q->where('patient_id', $patientId)
                      ->orWhere('patient_name', $patient->name);
                });
            } else {
                $resultsQuery->where('patient_name', $patient->name);
            }
        } else {
            // No authenticated patient; ensure empty result
            $resultsQuery->whereRaw('1=0');
        }
        $results = $resultsQuery->orderByDesc('created_at')->get();

        // Determine which results were already downloaded by this patient
        try {
            $downloadedIds = \Illuminate\Support\Facades\DB::table('lab_result_downloads')
                ->where('patient_id', $patientId)
                ->pluck('lab_result_id')
                ->toArray();
        } catch (\Throwable $e) {
            $downloadedIds = []; // if table missing, fail-open
        }

        // Reuse the main dashboard view which expects $results and may reference $patient
        return view('dashboard', compact('results', 'patient', 'downloadedIds'));
    }

    // Set release date and send SMS
    public function setReleaseDate(Request $request, TextBeeSMSService $smsService)
    {
        // 1. Validate input
        $request->validate([
            'patient_name'  => 'required|string|exists:patients,name',
            'release_time'  => 'required|date_format:H:i',
        ]);
    
        // 2. Find the patient by name
        $patient = Patient::where('name', $request->patient_name)->firstOrFail();
    
        // 3. Find the latest lab result for this patient
        $labResult = LabResult::where('patient_name', $patient->name)->latest()->first();
        if (!$labResult) {
            return back()->withErrors([
                'release_date' => 'No lab result found for the selected patient. Please upload a lab result first.'
            ])->withInput();
        }
    
        // 4. Compute release date as the next business day after the latest booking date
        //    Fallbacks: use booking created_at if booking_date is null; as last resort use today.
        $latestBooking = \App\Models\Booking::where('patient_id', $patient->id)
            ->orderByDesc('booking_date')
            ->orderByDesc('created_at')
            ->first();

        if ($latestBooking) {
            $baseDate = $latestBooking->booking_date
                ? Carbon::parse($latestBooking->booking_date)->startOfDay()
                : Carbon::parse($latestBooking->created_at)->startOfDay();
        } else {
            $baseDate = Carbon::today();
        }

        // Next calendar day
        $releaseDate = $baseDate->copy()->addDay();
        
        // Load holidays from config (config/holidays.php) as an array of 'Y-m-d' strings
        $holidays = config('holidays.dates', []);

        // Skip weekends and configured holidays
        while ($releaseDate->isWeekend() || in_array($releaseDate->toDateString(), $holidays, true)) {
            $releaseDate->addDay();
        }

        // Set date automatically (next business day) and time manually from admin input
        $labResult->release_date = $releaseDate->toDateString();
        $labResult->release_time = $request->release_time; // expects HH:MM (24h)
        $labResult->save();

        // 5. Prepare SMS message with required format:
        // Hello"Name of Patient" , your lab test result will be released on "Date" "Time"
        try {
            $dt = $releaseDate->copy()->setTimeFromTimeString($labResult->release_time);
            $datePart = '"' . $dt->format('F j, Y') . '"';
            $timePart = ' "' . $dt->format('g:i A') . '"';
        } catch (\Exception $e) {
            // Fallback formatting
            $datePart = '"' . $releaseDate->format('F j, Y') . '"';
            $timePart = ' "' . ($labResult->release_time ?? '') . '"';
        }
        $message = 'Hello"' . $patient->name . '" , your lab test result/results will be released on ' . $datePart . $timePart;

        // 6. Validate phone and send SMS via TextBee
        if (empty($patient->phone)) {
            Log::warning('SMS not sent: patient has no phone on file', ['patient_id' => $patient->id, 'patient_name' => $patient->name]);
            return back()->withErrors(['sms_error' => 'Release date saved, but no phone number is on file for this patient.']);
        }

        try {
            $sent = $this->sendReleaseSms($patient->phone, $message);
            if (!$sent) {
                return back()->withErrors(['sms_error' => 'Release date saved, but SMS could not be sent.']);
            }
        } catch (\Throwable $e) {
            return back()->withErrors(['sms_error' => 'Release date saved, but SMS could not be sent.']);
        }

        // 7. Return success message
        return back()->with('success', 'Release date/time set automatically and SMS sent successfully.');
    }

    private function sendReleaseSms(string $to, string $message): bool
    {
        try {
            $sms = app(TextBeeSMSService::class);
            $resp = $sms->sendSMS($to, $message);
            if (is_array($resp) && ($resp['success'] ?? false)) {
                return true;
            }
        } catch (\Throwable $e) {
        }
        $phUrl = config('services.philsms.base_url');
        $phKey = config('services.philsms.api_key');
        $sender = config('services.philsms.sender_id', 'HealthCareApp');
        if (empty($phUrl) || empty($phKey)) {
            return false;
        }
        $verify = (bool) config('services.philsms.verify_ssl', true);
        $ca = config('services.philsms.ca_bundle');
        $verifyOption = $verify;
        if ($verify && !empty($ca)) {
            $verifyOption = $ca;
        }
        try {
            $response = Http::withOptions(['verify' => $verifyOption])
                ->withHeaders([
                    'Accept' => 'application/json',
                    'Authorization' => 'Bearer ' . $phKey,
                ])->post($phUrl, [
                    'sender_id' => $sender,
                    'to' => $to,
                    'message' => $message,
                ]);
            return $response->successful();
        } catch (\Throwable $e) {
            return false;
        }
    }

}