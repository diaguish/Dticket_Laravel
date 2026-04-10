<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\TimeEntryController;
use App\Http\Controllers\Api\TicketApiController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy'); 
    Route::resource('projects', ProjectController::class);
    Route::resource('tickets', TicketController::class);
    Route::get('/admin/clients', [AdminController::class, 'clients'])->name('admin.clients');
    Route::get('/admin/collaborateurs', [AdminController::class, 'collaborateurs'])->name('admin.collaborateurs');
     
    Route::post('/tickets/{ticket}/time-entries', [TimeEntryController::class, 'store'])
        ->name('time-entries.store');
    Route::delete('/time-entries/{timeEntry}', [TimeEntryController::class, 'destroy'])
        ->name('time-entries.destroy');

    // Changement de statut
    Route::patch('/tickets/{ticket}/statut', [TicketController::class, 'changerStatut'])
        ->name('tickets.statut');
});

Route::middleware('auth')->prefix('api')->group(function () {
    Route::get('/projects/{project}/tickets', [TicketApiController::class, 'byProject']);
    Route::get('/tickets', [TicketApiController::class, 'index']);
    Route::get('/tickets/{ticket}', [TicketApiController::class, 'show']);
});

require __DIR__ . '/auth.php';
