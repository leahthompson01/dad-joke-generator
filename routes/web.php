<?php

use App\Http\Controllers\VoteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [VoteController::class, 'index'])->name('home');
Route::get('/next', [VoteController::class, 'next'])->name('votes.next');
Route::post('/votes', [VoteController::class, 'store'])->name('votes.store');
