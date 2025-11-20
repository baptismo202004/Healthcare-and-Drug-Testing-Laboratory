<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Feedback;

class FeedbackController extends Controller
{
    public function submit(Request $request)
    {
        // Validate inputs
        $validated = $request->validate([
            'salutation' => 'required|in:Mr.,Ms.',
            'name'       => 'required|string|max:100',
            'email'      => 'required|email|max:150',
            'message'    => 'required|string|max:1000',
        ]);

        // Save to database
        Feedback::create([
            'salutation' => $validated['salutation'],
            'name'       => $validated['name'],
            'email'      => $validated['email'],
            'message'    => $validated['message'],
        ]);

        // Redirect with success message
        return redirect('/feedback')->with(
            'success',
            "Thank you, {$validated['salutation']} {$validated['name']}! Successfully submitted. Please be assured that any personal information you provide will be treated as confidential."
        );
    }
}
