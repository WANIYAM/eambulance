<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feedback;

class FeedbackController extends Controller
{
    public function index()
    {
        // Get all feedback with related user + request
        $feedbacks = Feedback::with(['user', 'request'])->latest()->get();

        return view('admin.feedbacks.index', compact('feedbacks'));
    }
}
