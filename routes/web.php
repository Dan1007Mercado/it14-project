<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\StudentAuthController;
use App\Http\Controllers\EnrollmentController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Default redirect to student login
Route::get('/', function () {
    return redirect()->route('student.login');
});

// Student Authentication Routes
Route::prefix('student')->name('student.')->group(function () {
    // Guest routes (not logged in)
    Route::middleware('guest:student')->group(function () {
        Route::get('/login', [StudentAuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [StudentAuthController::class, 'login']);
    });

    // Authenticated routes (logged in students)
    Route::middleware('auth:student')->group(function () {
        Route::post('/logout', [StudentAuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [StudentAuthController::class, 'dashboard'])->name('dashboard');
        
        // Online Enrollment Routes
        Route::get('/enrollment', [EnrollmentController::class, 'showEnrollmentForm'])->name('enrollment');
        Route::post('/enrollment', [EnrollmentController::class, 'submitEnrollment'])->name('enrollment.submit');
        Route::get('/application-status', [EnrollmentController::class, 'showApplicationStatus'])->name('application-status');
        
        // Student Profile Management Routes
        Route::put('/update-info', [EnrollmentController::class, 'updateInfo'])->name('update-info');
        Route::delete('/guardians/{guardian}', [EnrollmentController::class, 'deleteGuardian'])->name('guardians.delete');
        Route::put('/guardians/{guardian}', [EnrollmentController::class, 'updateGuardian'])->name('update-guardian');
    });
});

// Fallback route for undefined paths
Route::fallback(function () {
    return redirect()->route('student.login')->with('error', 'Page not found. Redirecting to login.');
});