<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LabResult;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class OnlineResultsController extends Controller
{
    // Show logged-in patient's lab results
    public function index()
    {
        $patientId = Auth::guard('patient')->id(); // use patient guard
        $results = LabResult::where('patient_id', $patientId)
                            ->latest()
                            ->get();

        return view('online_results.index', compact('results'));
    }

    // Download a lab result file
    public function download($id)
    {
        $patientId = Auth::guard('patient')->id(); // patient guard

        $result = LabResult::where('id', $id)
                           ->where('patient_id', $patientId)
                           ->firstOrFail();

        // Enforce release window for patients: only allow when release_date/time is reached
        if (!empty($result->release_date)) {
            try {
                $releaseDateTime = Carbon::parse($result->release_date);
                if (!empty($result->release_time)) {
                    // Expecting HH:MM 24h format
                    $releaseDateTime->setTimeFromTimeString($result->release_time);
                }
                if (now()->lt($releaseDateTime)) {
                    return back()->with('error', 'Result not yet released. Please check back after the scheduled release time.');
                }
            } catch (\Throwable $e) {
                // If parsing fails, fail safe by denying download for patients
                return back()->with('error', 'Result release time is not properly set. Please contact support.');
            }
        }

        $filePath = storage_path('app/public/' . $result->file_path);

        if (!file_exists($filePath)) {
            return back()->with('error', 'File not found.');
        }

        return response()->download($filePath);
    }
}

