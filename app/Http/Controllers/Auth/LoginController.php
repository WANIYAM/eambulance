<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // ✅ Correct import

class LoginController extends Controller
{
    // after login redirect user based on role
 protected function authenticated(Request $request, $user)
{
    // Redirect based on role
    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    } elseif ($user->role === 'driver') {
        return redirect()->route('driver.dashboard');
    } else {
        return redirect()->route('home'); // Normal user
    }
}
}
