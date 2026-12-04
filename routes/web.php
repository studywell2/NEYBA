<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Log;

use App\Http\Controllers\ExploreController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReportConfirmationController;
use App\Http\Controllers\MyReportsController;
use App\Http\Controllers\SavedLocationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\BrowseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TwoFactorController;
use App\Http\Controllers\AskNeybaController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\FirebaseDeviceController;

use App\Services\FirebasePushNotificationService;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegistrationController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\PasswordSetupController;
use App\Http\Controllers\Auth\TwoFactorLoginController;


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


    // TWO-FACTOR LOGIN CHALLENGE
    Route::get('/login/two-factor', [
        TwoFactorLoginController::class,
        'create'
    ])->name('login.two-factor');

    Route::post('/login/two-factor', [
        TwoFactorLoginController::class,
        'store'
    ])
        ->middleware('throttle:5,1')
        ->name('login.two-factor.store');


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

    // ======================================
    // USER DASHBOARD
    // ======================================

    Route::get('/dashboard', [
        DashboardController::class,
        'index'
    ])->name('dashboard');


    // ======================================
    // NOTIFICATIONS
    // ======================================

    Route::get('/notifications', [
        NotificationController::class,
        'index'
    ])->name('notifications.index');

    Route::get('/notifications/latest', [
        NotificationController::class,
        'latest'
    ])
        ->middleware('throttle:60,1')
        ->name('notifications.latest');

    Route::get('/notifications/unread-count', [
        NotificationController::class,
        'unreadCount'
    ])
        ->middleware('throttle:60,1')
        ->name('notifications.unread-count');

    Route::patch('/notifications/{notification}/read', [
        NotificationController::class,
        'markAsRead'
    ])
        ->middleware('throttle:30,1')
        ->name('notifications.read');

    Route::patch('/notifications/read-all', [
        NotificationController::class,
        'markAllAsRead'
    ])
        ->middleware('throttle:10,1')
        ->name('notifications.read-all');

    Route::delete('/notifications/{notification}', [
        NotificationController::class,
        'destroy'
    ])
        ->middleware('throttle:30,1')
        ->name('notifications.destroy');


    // ======================================
    // FIREBASE PUSH NOTIFICATIONS
    // ======================================

    // Register browser device
    Route::post('/firebase/devices', [
        FirebaseDeviceController::class,
        'store'
    ])
        ->middleware('throttle:10,1')
        ->name('firebase.devices.store');


    // Temporary test notification
    Route::post('/firebase/test-notification', function (
        FirebasePushNotificationService $firebase
    ) {

        $device = auth()->user()
            ->firebaseDevices()
            ->latest()
            ->first();

        if (!$device) {
            return response()->json([
                'success' => false,
                'message' => 'No registered device found.',
            ], 404);
        }

        try {

            $firebase->sendToDevice(
                $device->token,
                'NEYBA Test Notification',
                'Congratulations! Your Firebase push notification is working.',
                [
                    'type' => 'test',
                    'url' => '/dashboard',
                ]
            );

            return response()->json([
                'success' => true,
                'message' => 'Firebase notification sent successfully.',
            ]);

        } catch (\Throwable $exception) {

            Log::error('NEYBA Firebase test notification failed.', [
                'user_id' => auth()->id(),
                'error' => $exception->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Firebase notification could not be sent. Check the application log.',
            ], 502);
        }

    })
        ->middleware('throttle:3,1')
        ->name('firebase.test-notification');


    // ======================================
    // ASK NEYBA - COMMUNITY ASSISTANT
    // ======================================

    Route::post('/ask-neyba', [
        AskNeybaController::class,
        'ask'
    ])
        ->middleware('throttle:5,1')
        ->name('ask-neyba.ask');

    Route::get('/ask-neyba/conversations', [
        AskNeybaController::class,
        'history'
    ])->name('ask-neyba.history');

    Route::post('/ask-neyba/conversations', [
        AskNeybaController::class,
        'storeConversation'
    ])->name('ask-neyba.conversations.store');

    Route::get('/ask-neyba/conversations/{conversation}', [
        AskNeybaController::class,
        'showConversation'
    ])->name('ask-neyba.conversations.show');

    Route::delete('/ask-neyba/conversations/{conversation}', [
        AskNeybaController::class,
        'destroyConversation'
    ])->name('ask-neyba.conversations.destroy');


    // ======================================
    // MY REPORTS
    // ======================================

    Route::get('/my-reports', [
        MyReportsController::class,
        'index'
    ])->name('my-reports.index');


    // ======================================
    // SAVED LOCATIONS
    // ======================================

    Route::get('/saved-locations', [
        SavedLocationController::class,
        'index'
    ])->name('saved-locations.index');

    Route::post('/saved-locations', [
        SavedLocationController::class,
        'store'
    ])
        ->middleware('throttle:10,1')
        ->name('saved-locations.store');

    Route::patch('/saved-locations/{savedLocation}/default', [
        SavedLocationController::class,
        'setDefault'
    ])->name('saved-locations.default');

    Route::delete('/saved-locations/{savedLocation}', [
        SavedLocationController::class,
        'destroy'
    ])->name('saved-locations.destroy');


    // ======================================
    // USER PROFILE
    // ======================================

    Route::get('/profile', [
        ProfileController::class,
        'show'
    ])->name('profile.show');

    Route::patch('/profile', [
        ProfileController::class,
        'update'
    ])->name('profile.update');

    Route::post('/profile/photo', [
        ProfileController::class,
        'updatePhoto'
    ])
        ->middleware('throttle:10,1')
        ->name('profile.photo.update');

    Route::delete('/profile/photo', [
        ProfileController::class,
        'removePhoto'
    ])
        ->middleware('throttle:10,1')
        ->name('profile.photo.remove');


    // ======================================
    // ACCOUNT SECURITY - TWO-FACTOR AUTH
    // ======================================

    Route::get('/profile/security', [
        TwoFactorController::class,
        'index'
    ])->name('profile.security');

    Route::get('/profile/security/setup', [
        TwoFactorController::class,
        'setup'
    ])
        ->middleware('throttle:5,1')
        ->name('profile.security.setup');

    Route::post('/profile/security/confirm', [
        TwoFactorController::class,
        'confirm'
    ])
        ->middleware('throttle:5,1')
        ->name('profile.security.confirm');

    Route::delete('/profile/security', [
        TwoFactorController::class,
        'disable'
    ])
        ->middleware('throttle:5,1')
        ->name('profile.security.disable');


    // ======================================
    // REPORTS
    // ======================================

    Route::get('/reports/create', [
        ReportController::class,
        'create'
    ])->name('reports.create');

    Route::post('/reports', [
        ReportController::class,
        'store'
    ])
        ->middleware('throttle:5,1')
        ->name('reports.store');

    Route::post('/reports/{report}/confirmations', [
        ReportConfirmationController::class,
        'store'
    ])
        ->middleware('throttle:10,1')
        ->name('reports.confirmations.store');


    // ======================================
    // LOGOUT
    // ======================================

    Route::post('/logout', [
        LoginController::class,
        'destroy'
    ])->name('logout');

});


// ==========================================
// PUBLIC LOCATION DATA
// ==========================================

Route::get('/lgas/{lga}/neighbourhoods', [
    ReportController::class,
    'neighbourhoods'
])->name('lgas.neighbourhoods');


// ==========================================
// PUBLIC BROWSING PAGES
// ==========================================

Route::get('/explore', [
    ExploreController::class,
    'index'
])->name('explore.index');

Route::get('/community', [
    ExploreController::class,
    'community'
])->name('community.index');

Route::get('/lgas/{lga:slug}/neighbourhoods/{neighbourhood:slug}', [
    BrowseController::class,
    'neighbourhood'
])->name('neighbourhoods.show');

Route::get('/lgas/{lga:slug}', [
    BrowseController::class,
    'lga'
])->name('lgas.show');

Route::get('/categories/{category:slug}', [
    BrowseController::class,
    'category'
])->name('categories.show');

Route::get('/reports/{report}', [
    BrowseController::class,
    'report'
])
    ->whereNumber('report')
    ->name('reports.show');


// ==========================================
// SAVE SELECTED LOCATION
// ==========================================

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
