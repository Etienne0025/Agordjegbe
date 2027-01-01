<?php

use App\Http\Controllers\CheckInController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\InvitationController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    Route::resource('events', EventController::class)
        ->only(['index', 'create', 'store', 'show', 'edit', 'update', 'destroy']);

    Route::get('events/{event}/video', \App\Http\Controllers\VideoController::class)->name('events.video');
    Route::get('events/{event}/scan', [CheckInController::class, 'index'])->name('events.scan');
    Route::post('events/{event}/scan', [CheckInController::class, 'store'])->name('events.checkin');
    Route::post('events/{event}/guests', [InvitationController::class, 'add'])->name('guests.add');

    Route::scopeBindings()->group(function () {
        Route::patch('events/{event}/guests/{guest}', [GuestController::class, 'approve'])
            ->name('guests.approve');
        Route::delete('events/{event}/guests/{guest}', [GuestController::class, 'destroy'])
            ->name('guests.destroy');
    });
});

Route::get('/e/{event:slug}', [InvitationController::class, 'shared'])->name('invitations.shared');
Route::post('/e/{event:slug}', [GuestController::class, 'store'])
    ->middleware('throttle:10,1')->name('guests.store');
Route::get('/i/{guest:token}', [InvitationController::class, 'personal'])->name('invitations.personal');
Route::post('/i/{guest:token}', [InvitationController::class, 'respond'])
    ->middleware('throttle:10,1')->name('invitations.respond');
Route::get('/badge/{guest:token}', [GuestController::class, 'badge'])->name('badge.show');

require __DIR__.'/settings.php';
