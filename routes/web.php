<?php

use App\Http\Controllers\ContestEntryController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home');
Route::post('/contest-entries', [ContestEntryController::class, 'store'])->name('contest-entries.store')->middleware('throttle:10,1');
