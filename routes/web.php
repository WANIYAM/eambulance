<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AmbulanceController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\EmergencyRequestController;
use App\Http\Controllers\Admin\AmbulanceController as AdminAmbulanceController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\EmergencyRequestController as AdminEmergencyRequestController;
// use App\Http\Controllers\Driver\DriverRequestHandlerController;
use App\Http\Controllers\Driver\DriverRequestController;
use App\Http\Controllers\User\MedicalProfileController;
use App\Http\Controllers\FeedbackController;
// use App\Http\Controllers\User\FeedbackController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\Admin\AmbulanceMapController;


/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

// Homepage
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', function () {
    return view('about');
})->name('about');
Route::get('/contact', function () {
    return view('home.contact');
})->name('contact');

// Public Ambulance Information
Route::get('/ambulance-types', [AmbulanceController::class, 'index'])->name('ambulances.public');

// Public Gallery
Route::get('/gallery', function () {
    $images = \App\Models\Gallery::latest()->get();
    return view('home.gallery', compact('images'));
})->name('gallery');

// Public Drivers
Route::get('/our-drivers', [DriverController::class, 'showAll'])->name('home.drivers');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Profile Management
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'edit'])->name('edit');
        Route::patch('/', [ProfileController::class, 'update'])->name('update');
        Route::delete('/', [ProfileController::class, 'destroy'])->name('destroy');
    });

    // Emergency Request Routes
    Route::prefix('emergency')->name('emergency.')->group(function () {
        Route::get('/request', [EmergencyRequestController::class, 'create'])->name('create');
        Route::post('/request', [EmergencyRequestController::class, 'store'])->name('store');
    });

    // Dashboard Redirect
    Route::get('/dashboard', function () {
        return match (auth()->user()->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'driver', 'emt' => redirect()->route('driver.dashboard'),
            'user' => redirect()->route('user.dashboard'),
            default => abort(403)
        };
    })->name('dashboard');

    // Role-specific Dashboards
    Route::get('/admin/dashboard', fn () => view('admin.dashboard'))->name('admin.dashboard');
    Route::get('/user/dashboard', fn () => view('user.dashboard'))->name('user.dashboard');
    Route::get('/driver/dashboard', fn () => view('driver.dashboard'))->name('driver.dashboard');

    // Logout
    Route::post('/logout', function () {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        return redirect('/');
    })->name('logout');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'verified'])->group(function () {
    
    // Ambulance Management
    Route::resource('ambulances', AdminAmbulanceController::class);
    
    // Driver Management
    Route::resource('drivers', DriverController::class);
    
    // Gallery Management
    Route::resource('gallery', AdminGalleryController::class);
    
    // Emergency Request Management
    Route::prefix('emergency')->name('emergency.')->group(function () {
        Route::get('/', [AdminEmergencyRequestController::class, 'index'])->name('index');
        Route::get('/{id}/assign', [AdminEmergencyRequestController::class, 'showAssignForm'])->name('assign.form');
        Route::post('/{id}/assign', [AdminEmergencyRequestController::class, 'assign'])->name('assign');
    });
});
Route::get('/driver/requests', [\App\Http\Controllers\Driver\EmergencyRequestController::class,'index'])
    ->middleware(['auth','verified'])->name('driver.requests');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'verified'])->group(function () {
    Route::prefix('emergency')->name('emergency.')->group(function () {
        Route::get('requests', [AdminEmergencyRequestController::class, 'index'])->name('index');
        Route::get('requests/{id}/assign', [AdminEmergencyRequestController::class, 'showAssignForm'])->name('assign.form');
        Route::post('requests/{id}/assign', [AdminEmergencyRequestController::class, 'assign'])->name('assign');

        // ✅ Add this for update status
        Route::post('requests/{id}/update-status', [AdminEmergencyRequestController::class, 'updateStatus'])
            ->name('updateStatus');
    });
});
Route::post('admin/emergency/requests/{id}/update-status', [App\Http\Controllers\Admin\EmergencyRequestController::class, 'updateStatus'])
    ->name('admin.emergency.updateStatus');
// use App\Http\Controllers\EmergencyRequestController;

Route::middleware(['auth'])->group(function() {
    // Show emergency request form
    Route::get('/emergency-request', [EmergencyRequestController::class, 'create'])
        ->name('emergency.request');

    // Submit emergency request
    Route::post('/emergency-request', [EmergencyRequestController::class, 'store'])
        ->name('emergency.request.store');
});
Route::delete('/admin/emergency/{id}/delete', [App\Http\Controllers\Admin\EmergencyRequestController::class, 'destroy'])
    ->name('admin.emergency.delete');
// Driver routes
Route::prefix('driver')->name('driver.')->group(function() {
    Route::get('requests', [App\Http\Controllers\Driver\DriverController::class, 'requests'])
        ->name('requests');
});
Route::get('driver/requests', [DriverRequestController::class, 'index'])->name('driver.requests');

// routes/web.php

// routes/web.php
Route::get('driver/medical-info', [DriverRequestController::class, 'allMedicalProfiles'])
    ->name('driver.medical-info.list')
    ->middleware('auth'); // or your driver middleware




Route::prefix('driver')->name('driver.')->group(function () {
    Route::get('requests', [DriverRequestController::class, 'index'])->name('requests');
    Route::get('requests/{id}/medical-info', [DriverRequestController::class, 'medicalInfo'])->name('requests.medical-info');
    Route::get('medical-profiles', [DriverRequestController::class, 'allMedicalProfiles'])->name('medical-profiles');
});
Route::middleware(['auth']) // optional driver middleware
    ->prefix('driver')
    ->name('driver.')
    ->group(function() {
        Route::get('requests', [DriverRequestController::class, 'index'])->name('requests');
        Route::get('requests/{id}/medical-info', [DriverRequestController::class, 'medicalInfo'])->name('requests.medical-info');
        Route::get('medical-profiles', [DriverRequestController::class, 'allMedicalProfiles'])->name('medical-profiles');
    });

Route::middleware(['auth'])->group(function () {
    Route::get('/medical-info', [MedicalProfileController::class, 'show'])
        ->name('user.medical-info');
});
Route::middleware('auth')->group(function () {
    Route::get('/medical-info', [MedicalProfileController::class, 'show'])
        ->name('user.medical-info');

    Route::get('/medical-info/edit', [MedicalProfileController::class, 'edit'])
        ->name('user.medical-info.edit');

    Route::post('/medical-info/edit', [MedicalProfileController::class, 'update'])
        ->name('user.medical-info.update');
});

// User side (submit feedback)
Route::middleware('auth')->post('/feedback', [FeedbackController::class, 'store'])->name('feedback.store');

// Admin side (view feedbacks)
Route::middleware(['auth'])->get('/admin/feedbacks', [FeedbackController::class, 'index'])->name('admin.feedback.index');

// Group under auth middleware if only logged-in users can give feedback
use App\Http\Controllers\UserRequestController;

Route::middleware(['auth'])->group(function () {
    Route::get('/my-requests', [UserRequestController::class, 'index'])->name('user.requests');
    Route::get('/feedback/{request}', [UserRequestController::class, 'feedbackForm'])->name('user.feedback_form');
    Route::post('/feedback/{request}', [UserRequestController::class, 'submitFeedback'])->name('user.feedback_submit');
});
use App\Http\Controllers\Admin\FeedbackController as AdminFeedbackController;

Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/feedbacks', [AdminFeedbackController::class, 'index'])->name('admin.feedbacks');
});

Route::get('/feedback/{request}', [FeedbackController::class, 'create'])->name('user.feedback_form');
Route::post('/feedback/{request}', [FeedbackController::class, 'store'])->name('user.feedback_store');


Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

    // Feedback routes
    Route::get('/feedback', [FeedbackController::class, 'index'])->name('feedback.index');
    Route::get('/feedback/{feedback}', [FeedbackController::class, 'show'])->name('feedback.show');
});

use App\Http\Controllers\FirstAidController;

Route::get('/first-aid', [FirstAidController::class, 'index'])->name('firstaid');
// use App\Http\Controllers\Admin\AmbulanceMapController;

Route::get('/admin/ambulances/map', [AmbulanceMapController::class, 'index'])->name('admin.ambulances.map');

Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::resource('ambulances', \App\Http\Controllers\Admin\AmbulanceController::class);
});
// use App\Http\Controllers\MedicalProfileController;

// Show form
Route::get('/medical-info', [MedicalProfileController::class, 'edit'])
    ->name('user.medical-info.edit');

// Save update
Route::put('/medical-info', [MedicalProfileController::class, 'update'])
    ->name('user.medical-info.update');
Route::middleware('auth')->group(function () {
    Route::get('/medical-info', [MedicalProfileController::class, 'show'])
        ->name('user.medical-info');

    Route::get('/medical-info/edit', [MedicalProfileController::class, 'edit'])
        ->name('user.medical-info.edit');

    Route::post('/medical-info/edit', [MedicalProfileController::class, 'update'])
        ->name('user.medical-info.update');
});
// use App\Http\Controllers\User\MedicalProfileController;

Route::middleware(['auth'])->group(function () {
    Route::resource('medical-profiles', MedicalProfileController::class);
});
// use App\Http\Controllers\MedicalProfileController;

Route::middleware(['auth'])->group(function () {
    Route::get('/medical-profile', [MedicalProfileController::class, 'create'])
        ->name('user.medical.profile.create');

    Route::post('/medical-profile', [MedicalProfileController::class, 'store'])
        ->name('user.medical.profile.store');
});
Route::get('/guest/request', [GuestController::class, 'create'])->name('guest.request');
Route::post('/guest/request', [GuestController::class, 'store'])->name('guest.request.store');
Route::get('/guest/request/confirmation/{id}', [GuestController::class, 'confirmation'])
    ->name('guest.request.confirmation');
Route::get('/guest/track', [GuestController::class, 'track'])->name('guest.track');
Route::post('/guest/track', [GuestController::class, 'find'])->name('guest.track.find');
Route::get('/guest/track', [GuestController::class, 'track'])->name('guest.track');
Route::post('/guest/track', [GuestController::class, 'find'])->name('guest.track.find');
Route::resource('ambulances', App\Http\Controllers\Admin\AmbulanceMapController::class);
use App\Http\Controllers\TrackingController;

Route::middleware(['auth'])->group(function () {
    Route::get('/tracking', [TrackingController::class, 'index'])->name('tracking.index');
    // Route::get('/driver/tracking', [TrackingController::class, 'index'])->name('driver.tracking');
});
use App\Http\Controllers\DispatchControlController;

Route::get('/dispatch-control', [DispatchControlController::class, 'index'])->name('dispatch.control');
Route::get('/driver/tracking', function () {
    $drivers = [
        ['id' => 'D001', 'name' => 'Ali Khan', 'lat' => 31.582045, 'lng' => 74.329376, 'status' => 'available'],
        ['id' => 'D002', 'name' => 'Sara Ahmed', 'lat' => 31.520370, 'lng' => 74.358749, 'status' => 'busy'],
        ['id' => 'D003', 'name' => 'Umar Farooq', 'lat' => 31.549700, 'lng' => 74.343600, 'status' => 'pending'],
    ];

    return view('driver.tracking', compact('drivers'));
})->name('driver.tracking');
