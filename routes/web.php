<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\AssignmentController as AdminAssignment;
use App\Http\Controllers\Admin\SubmissionController as AdminSubmission;
use App\Http\Controllers\Student\DashboardController as StudentDashboard;
use App\Http\Controllers\Student\AssignmentController as StudentAssignment;
use App\Http\Controllers\Student\SubmissionController as StudentSubmission;
use App\Http\Controllers\ProfileController;

// Landing page
Route::get('/', function () {
    if (auth()->check()) {
        if (auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('student.dashboard');
    }
    return view('welcome');
})->name('home');

// Auth routes
Auth::routes();

// Profile routes (authenticated users)
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/change-password', [ProfileController::class, 'changePasswordForm'])->name('profile.change-password');
    Route::post('/profile/change-password', [ProfileController::class, 'changePassword'])->name('profile.change-password.update');
});

// Admin routes (dosen)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
    
    // Subjects
    Route::resource('subjects', SubjectController::class);
    
    // Assignments
    Route::resource('assignments', AdminAssignment::class);
    
    // Submissions
    Route::get('/submissions', [AdminSubmission::class, 'index'])->name('submissions.index');
    Route::get('/submissions/{submission}', [AdminSubmission::class, 'show'])->name('submissions.show');
    Route::post('/submissions/{submission}/grade', [AdminSubmission::class, 'grade'])->name('submissions.grade');
    Route::get('/submissions/{submission}/download', [AdminSubmission::class, 'download'])->name('submissions.download');
    Route::post('/submissions/{submission}/copy', [AdminSubmission::class, 'copyFile'])->name('submissions.copy');
    Route::post('/submissions/{submission}/move', [AdminSubmission::class, 'moveFile'])->name('submissions.move');
    
});

// Student routes (mahasiswa)
Route::middleware(['auth', 'student'])->prefix('student')->name('student.')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [StudentDashboard::class, 'index'])->name('dashboard');
    
    // Assignments
    Route::get('/assignments', [StudentAssignment::class, 'index'])->name('assignments.index');
    Route::get('/assignments/{assignment}', [StudentAssignment::class, 'show'])->name('assignments.show');
    
    // Submissions
    Route::get('/submissions', [StudentSubmission::class, 'index'])->name('submissions.index');
    Route::get('/assignments/{assignment}/submit', [StudentSubmission::class, 'create'])->name('submissions.create');
    Route::post('/assignments/{assignment}/submit', [StudentSubmission::class, 'store'])->name('submissions.store');
    Route::get('/submissions/{submission}', [StudentSubmission::class, 'show'])->name('submissions.show');
    Route::get('/submissions/{submission}/download', [StudentSubmission::class, 'download'])->name('submissions.download');
    
});
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
