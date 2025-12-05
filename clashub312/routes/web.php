<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CRController;
use App\Http\Controllers\StudentController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('welcome');
});

// Guest routes - only accessible when not authenticated
Route::middleware('guest')->group(function () {
    Route::get('/register', [UserController::class, 'viewRegister'])->name('register');
    Route::post('/register', [UserController::class, 'store'])->name('register');
    Route::get('/login', [UserController::class, 'viewLogin'])->name('login');
    Route::post('/login', [UserController::class, 'login'])->name('login');
    Route::get('/verify-account', [UserController::class,'viewVerifyAccount'])->name('verifyAccount');
});

Route::post('/logout', [UserController::class, 'logout'])->name('logout');
Route::get('/logout', [UserController::class, 'logout'])->name('logout');



Route::get('/email/verify', function () {
    return view('auth.verify-email');
})->middleware('auth')->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();
    // Redirect after verification based on role
    if (auth()->user()->role === 'cr') {
        return redirect()->route('cr.dashboard');
    } else {
        return redirect()->route('student.dashboard');
    }
})->middleware(['auth', 'signed'])->name('verification.verify');

// Resend verification link
Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();
    return back()->with('message', 'Verification link sent!');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');

Route::middleware(['auth', 'verified', 'cr'])->group(function () {
    Route::get('/cr-dashboard', [CRController::class, 'index'])->name('cr.dashboard');
    Route::post('/cr/class/create', [CRController::class, 'createClass'])->name('cr.class.create');
    Route::post('/cr/join-requests/{id}/approve', [CRController::class, 'approveRequest'])->name('cr.request.approve');
    Route::post('/cr/join-requests/{id}/reject', [CRController::class, 'rejectRequest'])->name('cr.request.reject');
});

Route::middleware(['auth', 'verified', 'student'])->group(function () {
    Route::get('/student-dashboard', [StudentController::class, 'index'])->name('student.dashboard');
    Route::post('/student/join-class', [StudentController::class, 'joinClass'])->name('student.join.class');
});
