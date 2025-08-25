<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        // if not logged in → show welcome page
        if (!Auth::check()) {
            return view('home.index');
        }

        // if logged in → redirect by role
        $user = Auth::user();

        if ($user->role === 'admin') {
            return redirect('/admin/dashboard');
        }

        if ($user->role === 'driver') {
            return redirect('/driver/dashboard');
        }

        // default: normal user dashboard
        return redirect('/dashboard');
    }
}
