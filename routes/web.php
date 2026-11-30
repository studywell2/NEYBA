<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReportConfirmationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\SearchController;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegistrationController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\PasswordSetupController;


// ==========================================
// PUBLIC HOMEPAGE
// ==========================================

Route::get('/', [HomeController::class, 'index'])
    ->name('home');


// ==========================================
// GUEST AUTHENTICATION
// ==========================================

Route::middleware('guest')->group(function () {

    // REGISTRATION
    Route::get('/register', [RegistrationController::class, 'create'])
        ->name('register');

    Route::post('/register', [RegistrationController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('register.store');


    // LOGIN
    Route::get('/login', [LoginController::class, 'create'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');


    // EMAIL VERIFICATION
    Route::get('/email/verify/{id}', [
        EmailVerificationController::class,
        'show'
    ])->name('verification.verify');

    Route::post('/email/verify/{id}', [
        EmailVerificationController::class,
        'verify'
    ])
        ->middleware('throttle:5,1')
        ->name('verification.confirm');


    // PASSWORD SETUP
    Route::get('/password/setup/{id}/{token}', [
        EmailVerificationController::class,
        'showPasswordSetup'
    ])->name('password.setup.show');

    Route::post('/password/setup/{id}/{token}', [
        EmailVerificationController::class,
        'setPassword'
    ])
        ->middleware('throttle:5,1')
        ->name('password.setup.store');


    // PASSWORD SETUP RECOVERY
    Route::get('/password/setup/recovery', [
        PasswordSetupController::class,
        'create'
    ])->name('password.setup.recovery');

    Route::post('/password/setup/recovery', [
        PasswordSetupController::class,
        'store'
    ])
        ->middleware('throttle:3,1')
        ->name('password.setup.recovery.store');

});


// ==========================================
// AUTHENTICATED USER ROUTES
// ==========================================

Route::middleware('auth')->group(function () {

    // LOGOUT
    Route::post('/logout', [
        LoginController::class,
        'destroy'
    ])->name('logout');


    // REPORT CREATION PAGE
    Route::get('/reports/create', [
        ReportController::class,
        'create'
    ])->name('reports.create');


    // SUBMIT REPORT
    Route::post('/reports', [
        ReportController::class,
        'store'
    ])
        ->middleware('throttle:5,1')
        ->name('reports.store');


    // COMMUNITY REPORT CONFIRMATION
    Route::post('/reports/{report}/confirmations', [
        ReportConfirmationController::class,
        'store'
    ])
        ->middleware('throttle:10,1')
        ->name('reports.confirmations.store');

});


// ==========================================
// PUBLIC LOCATION DATA
// ==========================================

// LOAD NEIGHBOURHOODS BY LGA
Route::get('/lgas/{lga}/neighbourhoods', [
    ReportController::class,
    'neighbourhoods'
])->name('lgas.neighbourhoods');


// SAVE SELECTED LOCATION (GUESTS AND USERS)
Route::post('/location', [
    LocationController::class,
    'store'
])->name('location.store');


// ==========================================
// PUBLIC SEARCH
// ==========================================

Route::get('/search/suggestions', [
    SearchController::class,
    'suggestions'
])
    ->middleware('throttle:30,1')
    ->name('search.suggestions');
