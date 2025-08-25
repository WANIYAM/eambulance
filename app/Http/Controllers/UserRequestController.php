<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EmergencyRequest;
use App\Models\Feedback;
use Illuminate\Support\Facades\Auth;

class UserRequestController extends Controller
{
    // Show all requests of logged-in user
    public function index()
    {
        $requests = EmergencyRequest::where('user_id', Auth::id())->get();
        return view('user.requests', compact('requests'));
    }

    // Show feedback form
    public function feedbackForm(EmergencyRequest $request)
    {
        return view('user.feedback_form', compact('request'));
    }

    // Save feedback
    public function submitFeedback(Request $request, EmergencyRequest $emergencyRequest)
    {
        $request->validate([
            'comments' => 'nullable|string',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        Feedback::create([
            'request_id' => $emergencyRequest->id,
            'user_id' => Auth::id(),
            'comments' => $request->comments,
            'rating' => $request->rating,
        ]);

        return redirect()->route('user.requests')->with('success', 'Feedback submitted successfully!');
    }
}
