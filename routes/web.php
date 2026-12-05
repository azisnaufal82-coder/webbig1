<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminFeedbackController;
use App\Http\Controllers\Admin\AdminMateriController;
use App\Http\Controllers\Admin\AdminQuizController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\QuizController;
use Illuminate\Support\Facades\Route;

// ===== Auth (tamu) — dibatasi agar password tidak bisa ditebak beruntun =====
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:login')->name('login.store');
    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->middleware('throttle:6,1')->name('register.store');
});
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

// ===== Halaman publik =====
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/materi', [PageController::class, 'materi'])->name('materi.index');
Route::get('/materi/{materi}', [PageController::class, 'materiDetail'])->name('materi.detail');
Route::get('/peta', [PageController::class, 'peta'])->name('peta');

// ===== Kuis =====
Route::get('/quiz', [QuizController::class, 'intro'])->name('quiz.intro');
Route::middleware('auth')->group(function () {
    Route::get('/quiz/start', [QuizController::class, 'index'])->middleware('throttle:20,1')->name('quiz.start');
    Route::post('/quiz/submit', [QuizController::class, 'submit'])->name('quiz.submit');
    Route::get('/quiz/hasil/{attempt}', [QuizController::class, 'result'])->name('quiz.result');
});

// ===== Feedback =====
Route::get('/feedback', [FeedbackController::class, 'index'])->name('feedback.index');
Route::post('/feedback', [FeedbackController::class, 'store'])->middleware('throttle:5,1')->name('feedback.store');

// ===== Admin =====
Route::prefix('admin')->middleware('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::patch('quiz/{quiz}/toggle', [AdminQuizController::class, 'toggle'])->name('quiz.toggle');
    Route::resource('quiz', AdminQuizController::class)->except(['show']);

    Route::resource('materi', AdminMateriController::class)->except(['show'])->parameters(['materi' => 'materi:id']);

    Route::get('feedback', [AdminFeedbackController::class, 'index'])->name('feedback.index');
    Route::delete('feedback/{feedback}', [AdminFeedbackController::class, 'destroy'])->name('feedback.destroy');
});
