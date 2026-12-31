<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContestController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\ProblemController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\SubmissionController;
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

/* ---------- Public website ---------- */
Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/contests', [SiteController::class, 'contests'])->name('contests.index');
Route::get('/contests/{contest}', [SiteController::class, 'contest'])->name('contests.show');
Route::get('/problems/{problem}', [SiteController::class, 'problem'])->name('problems.show');
Route::get('/leaderboard', [SiteController::class, 'leaderboard'])->name('leaderboard');

/* ---------- Admin authentication ---------- */
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/* ---------- Participant area (any logged-in participant) ---------- */
Route::middleware('auth')->group(function () {
    Route::get('/account', [AccountController::class, 'dashboard'])->name('account.dashboard');
    Route::get('/account/submissions', [AccountController::class, 'submissions'])->name('account.submissions');
    Route::get('/account/submissions/{submission}', [AccountController::class, 'showSubmission'])->name('account.submissions.show');
    Route::post('/contests/{contest}/join', [AccountController::class, 'join'])->name('contests.join');
    Route::delete('/contests/{contest}/join', [AccountController::class, 'leave'])->name('contests.leave');
    Route::get('/problems/{problem}/submit', [AccountController::class, 'submitForm'])->name('problems.submit');
    Route::post('/problems/{problem}/submit', [AccountController::class, 'submitStore'])->name('problems.submit.store');
});

/* ---------- Admin panel (admins only) ---------- */
Route::middleware(AdminOnly::class)->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn () => redirect()->route('admin.dashboard'));
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::post('contests/{contest}/participants', [ContestController::class, 'addParticipant'])->name('contests.participants.add');
    Route::delete('contests/{contest}/participants/{participant}', [ContestController::class, 'removeParticipant'])->name('contests.participants.remove');

    Route::resource('contests', ContestController::class);
    Route::resource('problems', ProblemController::class);
    Route::resource('participants', ParticipantController::class);
    Route::resource('submissions', SubmissionController::class);
});
