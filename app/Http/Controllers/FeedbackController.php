<?php
namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    // User submits feedback
    public function store(Request $request, $emergencyRequestId)
{
    $request->validate([
        'rating' => 'required|integer|min:1|max:5',
        'comments' => 'nullable|string',
    ]);

    \App\Models\Feedback::create([
        'request_id' => $emergencyRequestId,   // ✅ ensures not null
        'user_id' => auth()->id(),
        'rating' => $request->rating,
        'comments' => $request->comments,
    ]);

    return redirect()->route('home')->with('success', 'Thank you for your feedback!');
}


    // Admin views all feedback
    public function index()
    {
$feedbacks = Feedback::with('user')
    ->latest()
    ->paginate(10);   // ✅ pagination instead of get()
        return view('admin.feedback.index', compact('feedbacks'));
    }
    public function create($requestId)
{
    $emergencyRequest = \App\Models\EmergencyRequest::findOrFail($requestId);

    return view('feedback.create', compact('emergencyRequest'));
}


}
