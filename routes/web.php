<?php

use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\AuthorRegistrationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\SubmissionController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\PaperSubmissionFileController;

Route::middleware(['web', 'auth'])
    ->prefix('admin')
    ->group(function () {
        Route::get(
            '/paper-submissions/{submission}/files/{type}',
            [PaperSubmissionFileController::class, 'download']
        )->name('admin.paper-submissions.files.download');
    });
Route::get('/', [WelcomeController::class, 'index'])->name('welcome');
Route::get('/home', [WelcomeController::class, 'index'])->name('home');
Route::get('/about', [WelcomeController::class, 'about'])->name('about');
Route::get('/important-dates', [WelcomeController::class, 'index'])->name('important-dates');
Route::get('/committee', [WelcomeController::class, 'committee'])->name('committee');
Route::view('/author-instructions', 'pages.author-instructions')->name('author-instructions');
Route::view('/submission', 'pages.submission')->name('submission');
Route::get('/submission/form', [SubmissionController::class, 'create'])->name('submission.create');
Route::post('/submission/form', [SubmissionController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('submission.store');
Route::get('/submission/received', [SubmissionController::class, 'received'])->name('submission.received');
Route::view('/publication', 'pages.publication')->name('publication');
Route::view('/program', 'pages.program')->name('program');
Route::view('/registration', 'pages.registration')->name('registration');
Route::view('/register', 'auth.register')->name('register');
    Route::post('/register-author', [AuthorRegistrationController::class, 'store'])
        ->name('author.register.store');
Route::view('/venue', 'pages.venue')->name('venue');
Route::view('/contact', 'pages.contact')->name('contact');
Route::get('/call-for-papers', [WelcomeController::class, 'callforpapers'])->name('call-for-papers');
Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();

    return redirect()->route('filament.author.pages.dashboard');
})->middleware(['auth', 'signed', 'throttle:6,1'])->name('verification.verify');
Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();

    return back()->with('status', 'verification-link-sent');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');
// logout route default
Route::post('/logout', [WelcomeController::class, 'logout'])->name('logout');

// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::get('/forgot-password', [PasswordResetController::class, 'create'])->name('password.request');
Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLinkEmail'])
    ->middleware('throttle:6,1')
    ->name('password.email');
Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [PasswordResetController::class, 'reset'])
    ->middleware('throttle:6,1')
    ->name('password.update');


Route::get('/email/verify/{id}/{hash}', function (
    EmailVerificationRequest $request
) {
    $request->fulfill();

    return redirect('/author');
})->middleware(['auth', 'signed'])->name('verification.verify');

Route::get('/email/verify', function () {
    return view('auth.verify-email');
})->middleware('auth')->name('verification.notice');