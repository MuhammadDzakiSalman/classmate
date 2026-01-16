<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\QuizAttemptController;
use App\Http\Controllers\QuizController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Landing page untuk guest
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('home');
    }

    return view('welcome');
})->name('welcome');

// Home
Route::get('/home', function () {
    if (! auth()->check()) {
        return redirect()->route('login');
    }

    if (auth()->user()->isTeacher()) {
        return app(DashboardController::class)->index();
    }

    return app(HomeController::class)->index();
})->name('home')->middleware('auth');

// =========================================================================
// AUTH ROUTES
// =========================================================================

// Guest routes
Route::middleware('guest')->group(function () {
    // Login
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:10,1');

    // Register
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->middleware('throttle:10,1');

    // Email Verification
    Route::get('/auth/confirmation', [RegisterController::class, 'showConfirmation'])->name('auth.confirmation');
    Route::get('/auth/verify/{token}', [RegisterController::class, 'verify'])->name('auth.verify');
    Route::post('/auth/resend-verification', [RegisterController::class, 'resendVerification'])
        ->name('auth.resend')
        ->middleware('throttle:1,5');

    // Google OAuth
    Route::get('/auth/google', [GoogleController::class, 'redirectToGoogle'])->name('auth.google');
    Route::get('/auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);
    Route::get('/auth/select-role', [GoogleController::class, 'showSelectRole'])->name('auth.select-role');
    Route::post('/auth/select-role', [GoogleController::class, 'storeRole'])->name('auth.store-role');

    // Forgot Password
    Route::get('/forgot-password', [PasswordResetController::class, 'showForgotForm'])->name('password.forgot');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])
        ->name('password.email')
        ->middleware('throttle:1,5');

    // Reset Password
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])
        ->name('password.update')
        ->middleware('throttle:1,5');
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Account
    Route::get('/account', [AccountController::class, 'index'])->name('account.index');
    Route::put('/account/profile', [AccountController::class, 'updateProfile'])->name('account.update-profile')->middleware('throttle:10,1');
    Route::put('/account/password', [AccountController::class, 'updatePassword'])->name('account.update-password')->middleware('throttle:10,1');

    // Post
    Route::get('/post', [PostController::class, 'index'])->name('post.index');

    // Archive
    Route::get('/archive', [ClassroomController::class, 'archived'])->name('archive.index');

    // Classroom
    Route::post('/classroom', [ClassroomController::class, 'store'])->name('classroom.store')->middleware('throttle:5,1');
    Route::post('/classroom/join', [ClassroomController::class, 'join'])->name('classroom.join');
    Route::get('/classroom/{classroom}', [ClassroomController::class, 'show'])->name('classroom.show');
    Route::post('/classroom/{classroom}/archive', [ClassroomController::class, 'archive'])->name('classroom.archive');
    Route::post('/classroom/{classroom}/unarchive', [ClassroomController::class, 'unarchive'])->name('classroom.unarchive');

    // Post Detail
    Route::get('/classroom/{classroom}/post/{post}', [PostController::class, 'show'])->name('post.show');

    // Create Quizzes
    Route::get('/classroom/{classroom}/create-quizzes', [QuizController::class, 'create'])->name('classroom.create-quizzes');
    Route::post('/classroom/{classroom}/quiz', [QuizController::class, 'store'])->name('quiz.store')->middleware('throttle:5,1');

    // Create Material
    Route::get('/classroom/{classroom}/create-material', [MaterialController::class, 'create'])->name('classroom.create-material');
    Route::post('/classroom/{classroom}/material', [MaterialController::class, 'store'])->name('material.store')->middleware('throttle:5,1');

    // Quiz Attempt
    Route::get('/classroom/{classroom}/post/{post}/quiz/start', [QuizAttemptController::class, 'start'])->name('quiz.start');
    Route::get('/classroom/{classroom}/post/{post}/quiz/{attempt}', [QuizAttemptController::class, 'take'])->name('quiz.take');
    Route::post('/classroom/{classroom}/post/{post}/quiz/{attempt}/submit', [QuizAttemptController::class, 'submit'])->name('quiz.submit');
    Route::get('/classroom/{classroom}/post/{post}/quiz/{attempt}/result', [QuizAttemptController::class, 'result'])->name('quiz.result');
    Route::post('/quiz/attempt/{attempt}/save', [QuizAttemptController::class, 'saveAnswer'])->name('quiz.save-answer');
    Route::post('/quiz/attempt/{attempt}/auto-submit', [QuizAttemptController::class, 'autoSubmit'])->name('quiz.auto-submit');
});

// Legacy route aliases for compatibility
Route::get('/auth/login', fn () => redirect()->route('login'))->name('auth.login');
Route::get('/auth/register', fn () => redirect()->route('register'))->name('auth.register');
