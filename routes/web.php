<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AlphalistController;
use App\Http\Controllers\PersonnelController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\Auth\CustomForgotPasswordController;
use App\Http\Controllers\Auth\RegisteredUserController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\Alphalist;

// ✅ Landing Page Route
Route::get('/', function () {
    if (Auth::check()) {
        // Kung naka-login na, ipakita ang dashboard (index.blade.php)
        $totalStrength = Alphalist::count();
        $gains = Alphalist::whereDate('created_at', date('Y-m-d'))->count();
        $losses = Alphalist::onlyTrashed()->count();
        $authorizedStrength = Alphalist::where('pstatus', 'active')->count();

        $pstatusData = Alphalist::select('pstatus', DB::raw('count(*) as total'))
            ->whereIn('pstatus', ['Active', 'Retired', 'On training', 'Suspended'])
            ->groupBy('pstatus')
            ->pluck('total', 'pstatus');

        return view('index', compact(
            'totalStrength',
            'gains',
            'losses',
            'authorizedStrength',
            'pstatusData'
        ));
    }

    // Kung hindi pa naka-login, ipakita ang landing page
    return view('landing');
})->name('landing');

/*
|--------------------------------------------------------------------------
| Dashboard (After Login)
|--------------------------------------------------------------------------
*/
Route::get('/index', function () {
    $totalStrength = Alphalist::count();
    $gains = Alphalist::whereDate('created_at', date('Y-m-d'))->count();
    $losses = Alphalist::onlyTrashed()->count();
    $authorizedStrength = Alphalist::where('pstatus', 'active')->count();

    // Personnel Status data for chart
    $pstatusData = Alphalist::select('pstatus', DB::raw('count(*) as total'))
        ->whereIn('pstatus', ['Active', 'Retired', 'On training', 'Suspended'])
        ->groupBy('pstatus')
        ->pluck('total', 'pstatus');

    return view('index', compact(
        'totalStrength',
        'gains',
        'losses',
        'authorizedStrength',
        'pstatusData'
    ));
})->middleware('auth')->name('index');

/*
|--------------------------------------------------------------------------
| Forgot Password (Custom Random Password via Gmail)
|--------------------------------------------------------------------------
*/
Route::get('/forgot-password', [CustomForgotPasswordController::class, 'showForgotForm'])
    ->name('password.request');

Route::post('/forgot-password', [CustomForgotPasswordController::class, 'sendRandomPassword'])
    ->name('password.email');


// Routes that require authentication
Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Profile Management (Laravel Jetstream/Breeze)
    |--------------------------------------------------------------------------
    */
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile/{user}', [ProfileController::class, 'update'])->name('profile.update');


    /*
    |--------------------------------------------------------------------------
    | Custom My Profile (Read-Only View)
    |--------------------------------------------------------------------------
    */
    Route::get('/my-profile', function () {
        return view('profile', ['user' => Auth::user()]);
    })->middleware('auth')->name('my-profile');

    /*
    |--------------------------------------------------------------------------
    | Alphalist Records
    |--------------------------------------------------------------------------
    */
    Route::get('/alphalist-records', [AlphalistController::class, 'index'])->name('alphalist.index');
    Route::get('/alphalist-records/create', [AlphalistController::class, 'create'])->name('alphalist.create');
    Route::post('/alphalist-records', [AlphalistController::class, 'store'])->name('alphalist.store');
    Route::get('/alphalist-records/{id}', [AlphalistController::class, 'show'])->name('alphalist.show');
    Route::get('/alphalist-records/{id}/edit', [AlphalistController::class, 'edit'])->name('alphalist.edit');
    Route::put('/alphalist-records/{id}', [AlphalistController::class, 'update'])->name('alphalist.update');
    Route::delete('/alphalist-records/bulk-delete', [AlphalistController::class, 'bulkDelete'])->name('alphalist.bulkDelete');

    // ✅ Export routes
    Route::get('/alphalist-records/download/excel', [AlphalistController::class, 'downloadExcel'])->name('alphalist.downloadExcel');

    // ✅ Download Routes
    Route::get('/export-alphalist', [AlphalistController::class, 'export'])->name('alphalist.export');

    //register

      Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
       Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store');

    /*
    |--------------------------------------------------------------------------
    | Personnel Records
    |--------------------------------------------------------------------------
    */
        Route::prefix('personnel')->name('personnel.')->group(function () {
        Route::get('/', [PersonnelController::class, 'index'])->name('index');
        Route::get('/create', [PersonnelController::class, 'create'])->name('create');
        Route::post('/', [PersonnelController::class, 'store'])->name('store');
        Route::get('/{id}', [PersonnelController::class, 'show'])->name('show'); // ✅ mao gyud ni
        Route::get('/{id}/edit', [PersonnelController::class, 'edit'])->name('edit');
        Route::put('/{id}', [PersonnelController::class, 'update'])->name('update');
        Route::delete('/bulk-delete', [PersonnelController::class, 'bulkDelete'])->name('bulkDelete');
        Route::delete('/{id}', [PersonnelController::class, 'destroy'])->name('destroy');
    });



    /*
    |--------------------------------------------------------------------------
    | Search (Navbar)
    |--------------------------------------------------------------------------
    */
    Route::get('/search', [SearchController::class, 'search'])->name('search');
    Route::get('/search/details/{type}/{id}', [SearchController::class, 'getDetails'])->name('search.details');

    /*
    |--------------------------------------------------------------------------
    | User Management
    |--------------------------------------------------------------------------
    */
    Route::middleware(['auth'])->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');

        // ✅ ilagay muna bulk-delete bago {id}
        Route::delete('/users/bulk-delete', [UserController::class, 'bulkDelete'])->name('users.bulkDelete');

        Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
        Route::get('/users/{id}', [UserController::class, 'show'])->name('users.show');
    });

    // Sessions
    Route::get('/sessions', [SessionController::class, 'index'])->name('sessions.index')->middleware('auth');

    // History ✅
    Route::get('/history', [HistoryController::class, 'index'])->name('history.index');
    Route::get('/history/{id}', [HistoryController::class, 'show'])->name('history.show');
});


/*
|--------------------------------------------------------------------------
| Logout
|--------------------------------------------------------------------------
*/
Route::get('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect()->route('login');
})->name('logout');

// Laravel Breeze / Jetstream authentication routes
require __DIR__ . '/auth.php';
