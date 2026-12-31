<?php

use App\Http\Controllers\ContestController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\ProblemController;
use App\Http\Controllers\SubmissionController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('contests.index'));

Route::post('contests/{contest}/participants', [ContestController::class, 'addParticipant'])->name('contests.participants.add');
Route::delete('contests/{contest}/participants/{participant}', [ContestController::class, 'removeParticipant'])->name('contests.participants.remove');
Route::resource('contests', ContestController::class);
Route::resource('problems', ProblemController::class);
Route::resource('participants', ParticipantController::class);
Route::resource('submissions', SubmissionController::class);
