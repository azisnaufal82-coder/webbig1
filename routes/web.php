<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PageController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\FeedbackController;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

// ADMIN controllers
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminQuizController;
use App\Http\Controllers\Admin\AdminFeedbackController;

/*
|--------------------------------------------------------------------------
| AUTH (tanpa Breeze)
|--------------------------------------------------------------------------
*/
Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->name('login.store');

Route::get('/register', [RegisterController::class, 'show'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| PUBLIC PAGES
|--------------------------------------------------------------------------
*/
Route::get('/', [PageController::class, 'home'])->name('home');

Route::get('/materi', [PageController::class, 'materi'])->name('materi.index');
Route::get('/materi/{slug}', [PageController::class, 'materiDetail'])->name('materi.detail');

Route::get('/peta', [PageController::class, 'peta'])->name('peta');

/*
|--------------------------------------------------------------------------
| QUIZ
|--------------------------------------------------------------------------
*/
// 1. Halaman Intro (Bisa dibuka siapa saja)
Route::get('/quiz', [QuizController::class, 'intro'])->name('quiz.intro');

// 2. Proses Mulai & Submit Quiz (HANYA untuk yang sudah login)
Route::middleware('auth')->group(function () {
    Route::get('/quiz/start', [QuizController::class, 'index'])->name('quiz.start');
    Route::post('/quiz/submit', [QuizController::class, 'submit'])->name('quiz.submit');
});

/*
|--------------------------------------------------------------------------
| FEEDBACK
|--------------------------------------------------------------------------
*/
Route::get('/feedback', [FeedbackController::class, 'index'])->name('feedback.index');
Route::post('/feedback', [FeedbackController::class, 'store'])->name('feedback.store');

/*
|--------------------------------------------------------------------------
| ADMIN (Dashboard + Manage Quiz & Feedback)
|--------------------------------------------------------------------------
| NOTE:
| - butuh middleware alias 'admin' sudah didaftarkan di bootstrap/app.php
| - controller admin harus ada di app/Http/Controllers/Admin
*/
Route::prefix('admin')->middleware('admin')->group(function () {
    // dashboard
    Route::get('/', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    
     Route::patch('quiz/{quiz}/toggle', [AdminQuizController::class, 'toggle'])
    ->name('admin.quiz.toggle');

    // manajemen quiz (CRUD)
    Route::resource('quiz', AdminQuizController::class)
        ->except(['show'])
        ->names('admin.quiz');

    // manajemen feedback (list + delete)
    Route::get('feedback', [AdminFeedbackController::class, 'index'])->name('admin.feedback.index');
    Route::delete('feedback/{feedback}', [AdminFeedbackController::class, 'destroy'])->name('admin.feedback.destroy');
});
