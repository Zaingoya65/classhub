<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CRController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\PollController;

// ... (existing imports)

Route::middleware(['auth', 'verified', 'cr'])->group(function () {
    // ... (existing CR routes)
    
    // Poll routes
    Route::post('/polls/create', [PollController::class, 'store'])->name('polls.store');
    Route::delete('/polls/{id}', [PollController::class, 'destroy'])->name('polls.delete');
    
    // Page to list classes for polls
    Route::get('/cr/polls', [CRController::class, 'polls'])->name('cr.polls');
});

Route::middleware(['auth', 'verified', 'student'])->group(function () {
    // ... (existing Student routes)
    
    // Poll routes
    Route::post('/polls/vote', [PollController::class, 'vote'])->name('polls.vote');
    
    // Page to list classes for polls
    Route::get('/student/polls', [StudentController::class, 'polls'])->name('student.polls');
});

// Shared routes
Route::middleware(['auth', 'verified'])->group(function () {
    // ... (existing shared routes)
    
    Route::get('/class/{classId}/polls', [PollController::class, 'index'])->name('polls.index');
});

// ... (existing imports)

Route::middleware(['auth', 'verified', 'cr'])->group(function () {
    // ... (existing CR routes)
    
    // Discussion routes (CR specific if any, e.g. mark solved)
    Route::post('/discussions/{id}/solve', [DiscussionController::class, 'markSolved'])->name('discussions.solve');
    
    // Page to list classes for discussions
    Route::get('/cr/discussions', [CRController::class, 'discussions'])->name('cr.discussions');
});

Route::middleware(['auth', 'verified', 'student'])->group(function () {
    // ... (existing Student routes)
    
    // Page to list classes for discussions
    Route::get('/student/discussions', [StudentController::class, 'discussions'])->name('student.discussions');
});

// Shared routes
Route::middleware(['auth', 'verified'])->group(function () {
    // ... (existing shared routes)
    
    Route::get('/class/{classId}/discussions', [DiscussionController::class, 'index'])->name('discussions.index');
    Route::post('/discussions/create', [DiscussionController::class, 'store'])->name('discussions.store');
    Route::get('/discussions/{id}', [DiscussionController::class, 'show'])->name('discussions.show');
    Route::post('/discussions/reply', [DiscussionController::class, 'reply'])->name('discussions.reply');
});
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

// CR Routes
Route::middleware(['auth', 'verified', 'cr'])->group(function () {
    Route::get('/cr-dashboard', [CRController::class, 'index'])->name('cr.dashboard');
    Route::post('/cr/class/create', [CRController::class, 'createClass'])->name('cr.class.create');
    Route::post('/cr/join-requests/{id}/approve', [CRController::class, 'approveRequest'])->name('cr.request.approve');
    Route::post('/cr/join-requests/{id}/reject', [CRController::class, 'rejectRequest'])->name('cr.request.reject');
    
    // CR Pages
    Route::get('/cr/notes', [CRController::class, 'notes'])->name('cr.notes');
    Route::get('/cr/assignments', [CRController::class, 'assignments'])->name('cr.assignments');
    Route::get('/cr/announcements', [CRController::class, 'announcements'])->name('cr.announcements');
    Route::get('/cr/members', [CRController::class, 'members'])->name('cr.members');
    Route::post('/cr/members/remove', [CRController::class, 'removeStudent'])->name('cr.members.remove');

    // Notes routes
    Route::post('/notes/upload', [NoteController::class, 'store'])->name('notes.upload');
    Route::delete('/notes/{id}', [NoteController::class, 'destroy'])->name('notes.delete');
    
    // Announcement routes
    Route::post('/announcements/create', [AnnouncementController::class, 'store'])->name('announcements.store');
    Route::delete('/announcements/{id}', [AnnouncementController::class, 'destroy'])->name('announcements.delete');

    // Assignment routes
    Route::post('/assignments/create', [AssignmentController::class, 'store'])->name('assignments.store');
    Route::get('/assignments/{id}/submissions', [AssignmentController::class, 'viewSubmissions'])->name('assignments.submissions');
});

// Student Routes
Route::middleware(['auth', 'verified', 'student'])->group(function () {
    Route::get('/student-dashboard', [StudentController::class, 'index'])->name('student.dashboard');
    Route::post('/student/join-class', [StudentController::class, 'joinClass'])->name('student.join.class');
    
    // Student Pages
    Route::get('/student/classes', [StudentController::class, 'classes'])->name('student.classes');
    Route::get('/student/notes', [StudentController::class, 'notes'])->name('student.notes');
    Route::get('/student/assignments', [StudentController::class, 'assignments'])->name('student.assignments');
    Route::get('/student/announcements', [StudentController::class, 'announcements'])->name('student.announcements');

    // Assignment routes
    Route::post('/assignments/submit', [AssignmentController::class, 'submit'])->name('assignments.submit');
});

// Shared routes (both CR and Student can access)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/class/{classId}/notes', [NoteController::class, 'index'])->name('notes.index');
    Route::get('/notes/{id}/download', [NoteController::class, 'download'])->name('notes.download');
    
    Route::get('/class/{classId}/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
    
    Route::get('/class/{classId}/assignments', [AssignmentController::class, 'index'])->name('assignments.index');
});
