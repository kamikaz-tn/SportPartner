<?php

use App\Http\Controllers\BrowseController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NearbyController;
use App\Http\Controllers\PartnerRequestController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');

    Route::get('/browse', [BrowseController::class, 'index'])->name('browse.index');

    Route::get('/partners', [PartnerRequestController::class, 'index'])->name('partners.index');
    Route::post('/partner-requests', [PartnerRequestController::class, 'store'])->name('partner-requests.store');
    Route::patch('/partner-requests/{partnerRequest}/accept', [PartnerRequestController::class, 'accept'])->name('partner-requests.accept');
    Route::patch('/partner-requests/{partnerRequest}/decline', [PartnerRequestController::class, 'decline'])->name('partner-requests.decline');
    Route::delete('/partner-requests/{partnerRequest}', [PartnerRequestController::class, 'destroy'])->name('partner-requests.destroy');
    Route::post('/users/{user}/block', [PartnerRequestController::class, 'block'])->name('partner-requests.block');
    Route::delete('/partner-requests/{partnerRequest}/unblock', [PartnerRequestController::class, 'unblock'])->name('partner-requests.unblock');

    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::get('/chat/open/{user}', [ChatController::class, 'open'])->name('chat.open');
    Route::get('/chat/{conversation}', [ChatController::class, 'show'])->name('chat.show');
    Route::post('/chat/{conversation}/messages', [ChatController::class, 'store'])->name('chat.messages.store');
    Route::delete('/chat/{conversation}/messages/{message}', [ChatController::class, 'destroyMessage'])->name('chat.messages.destroy');
    Route::delete('/chat/{conversation}/messages', [ChatController::class, 'clear'])->name('chat.clear');

    Route::get('/nearby', [NearbyController::class, 'index'])->name('nearby.index');
});

require __DIR__.'/auth.php';
