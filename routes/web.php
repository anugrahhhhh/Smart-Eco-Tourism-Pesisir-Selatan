<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\VirtualTourController as PublicVirtualTourController;
use App\Http\Controllers\EducationalContentController as PublicEducationalContentController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DestinationController as AdminDestinationController;
use App\Http\Controllers\Admin\VirtualTourController as AdminVirtualTourController;
use App\Http\Controllers\Admin\EducationalContentController as AdminEducationalContentController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\GoogleAuthController;

// Public Routes (Redirect stakeholder to dashboard)
Route::middleware('redirect.stakeholder')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');

    Route::get('/destinations', [DestinationController::class, 'index'])->name('destinations.index');
    Route::get('/destinations/{slug}', [DestinationController::class, 'show'])->name('destinations.show');

    Route::get('/virtual-tours', [PublicVirtualTourController::class, 'index'])->name('virtual-tours.index');
    Route::get('/virtual-tours/{slug}', [PublicVirtualTourController::class, 'show'])->name('virtual-tours.show');
    Route::post('/virtual-tours/{id}/complete', [PublicVirtualTourController::class, 'complete'])->name('virtual-tours.complete');

    Route::get('/educational', [PublicEducationalContentController::class, 'index'])->name('educational.index');
    Route::get('/educational/{slug}', [PublicEducationalContentController::class, 'show'])->name('educational.show');
    Route::post('/educational/{id}/engagement', [PublicEducationalContentController::class, 'recordEngagement'])->name('educational.engagement');

    Route::get('/map', [MapController::class, 'index'])->name('map.index');
    Route::get('/api/destinations', [MapController::class, 'api'])->name('api.destinations');
});

// Authentication Routes (Guest Only)
Route::middleware('guest')->group(function () {
    // User Login Routes
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    
    // Register Routes
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
    
    // Password Reset Routes (Simplified - No Email Required)
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showResetForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'reset'])->name('password.reset');
    
    // Google Auth Routes
    Route::get('/auth/google', [GoogleAuthController::class, 'redirectToGoogle'])->name('auth.google');
    Route::get('/auth/google/callback', [GoogleAuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
});

// Admin Login Routes (Guest Only - Separate from admin area)
Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [LoginController::class, 'showAdminLoginForm'])->name('admin.login');
    Route::post('/admin/login', [LoginController::class, 'adminLogin'])->name('admin.login.submit');
});

// Stakeholder Login Routes (Guest Only - Separate from tourist and admin)
Route::middleware('guest')->group(function () {
    Route::get('/stakeholder/login', [LoginController::class, 'showStakeholderLoginForm'])->name('stakeholder.login');
    Route::post('/stakeholder/login', [LoginController::class, 'stakeholderLogin'])->name('stakeholder.login.submit');
});

// Logout Route
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth:web,admin');

// Admin Routes (Protected - Admin Guard)
Route::prefix('admin')->name('admin.')->middleware(['auth:admin', 'admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::resource('destinations', AdminDestinationController::class);
    Route::resource('virtual-tours', AdminVirtualTourController::class);
    Route::resource('virtual-tours.spots', \App\Http\Controllers\Admin\TourSpotController::class);
    Route::resource('educational-contents', AdminEducationalContentController::class);
    Route::resource('users', UserController::class);
});

// Tourist Routes (Protected - Web Guard, Tourist Only)
Route::middleware(['auth:web', 'user'])->group(function () {
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('user.dashboard');
    Route::get('/profile', [HomeController::class, 'profile'])->name('user.profile');
    Route::post('/profile/update', [HomeController::class, 'updateProfile'])->name('user.profile.update');
});

// Tourist Event & Activity Routes (Public for viewing, Protected for registration)
Route::get('/events', [\App\Http\Controllers\Tourist\EventController::class, 'index'])->name('tourist.events.index');
Route::get('/events/{event}', [\App\Http\Controllers\Tourist\EventController::class, 'show'])->name('tourist.events.show');
Route::post('/events/{event}/register', [\App\Http\Controllers\Tourist\EventController::class, 'registerParticipant'])->middleware('auth:web')->name('tourist.events.register');

Route::get('/activities', [\App\Http\Controllers\Tourist\ActivityController::class, 'index'])->name('tourist.activities.index');
Route::get('/activities/{conservation_activity}', [\App\Http\Controllers\Tourist\ActivityController::class, 'show'])->name('tourist.activities.show');
Route::post('/activities/{conservation_activity}/register', [\App\Http\Controllers\Tourist\ActivityController::class, 'registerVolunteer'])->middleware('auth:web')->name('tourist.activities.register');

Route::get('/reports', [\App\Http\Controllers\Tourist\ReportController::class, 'index'])->name('tourist.reports.index');
Route::get('/reports/{environmental_report}', [\App\Http\Controllers\Tourist\ReportController::class, 'show'])->name('tourist.reports.show');

// Stakeholder Routes
Route::middleware(['auth:web', 'stakeholder'])->prefix('stakeholder')->name('stakeholder.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Stakeholder\DashboardController::class, 'index'])->name('dashboard');
    
    Route::middleware('convert.datetime.local')->resource('events', \App\Http\Controllers\Stakeholder\TourismEventController::class);
    Route::middleware('convert.datetime.local')->resource('conservation', \App\Http\Controllers\Stakeholder\ConservationActivityController::class);
    Route::middleware('convert.datetime.local')->resource('environmental', \App\Http\Controllers\Stakeholder\EnvironmentalReportController::class);
    Route::resource('destinations', \App\Http\Controllers\Stakeholder\StakeholderDestinationController::class);
    
    Route::prefix('export')->name('export.')->group(function () {
        Route::get('/events', [\App\Http\Controllers\Stakeholder\DashboardController::class, 'exportEvents'])->name('events');
        Route::get('/activities', [\App\Http\Controllers\Stakeholder\DashboardController::class, 'exportActivities'])->name('activities');
        Route::get('/reports', [\App\Http\Controllers\Stakeholder\DashboardController::class, 'exportReports'])->name('reports');
    });
    
    Route::prefix('validation')->name('validation.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Stakeholder\ContentValidationController::class, 'index'])->name('index');
        Route::get('/history', [\App\Http\Controllers\Stakeholder\ContentValidationController::class, 'history'])->name('history');
        Route::get('/{content}', [\App\Http\Controllers\Stakeholder\ContentValidationController::class, 'show'])->name('show');
        Route::post('/{content}/approve', [\App\Http\Controllers\Stakeholder\ContentValidationController::class, 'approve'])->name('approve');
        Route::post('/{content}/reject', [\App\Http\Controllers\Stakeholder\ContentValidationController::class, 'reject'])->name('reject');
    });
});
