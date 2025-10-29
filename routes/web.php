<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ElectionController;
use App\Http\Controllers\VoteController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ChatController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verify.email.if.required'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Elections routes
Route::middleware('auth')->group(function () {
    Route::resource('elections', ElectionController::class);
    Route::post('elections/{election}/candidates', [ElectionController::class, 'addCandidate'])->name('elections.addCandidate');
});

// Vote routes
Route::middleware(['auth', 'role.voter'])->group(function () {
    Route::post('/vote', [VoteController::class, 'vote'])->name('vote.cast');
    Route::get('/vote/results', [VoteController::class, 'getResults'])->name('vote.results');
});

// Report routes
Route::middleware('auth')->group(function () {
    Route::post('/report', [ReportController::class, 'store'])->name('report.store');
    Route::get('/admin/reports', [ReportController::class, 'index'])->middleware('role.admin')->name('reports.index');
    Route::get('/admin/reports/{report}', [ReportController::class, 'show'])->middleware('role.admin')->name('reports.show');
    Route::patch('/admin/reports/{report}/status', [ReportController::class, 'updateStatus'])->middleware('role.admin')->name('reports.updateStatus');
});

// Chat routes
Route::post('/chat/message', [ChatController::class, 'sendMessage'])->middleware('auth')->name('chat.send');
Route::get('/chat/responses', [ChatController::class, 'getChatResponses'])->name('chat.responses');
Route::middleware(['auth', 'role.admin'])->group(function () {
    Route::post('/admin/chat-responses', [ChatController::class, 'adminAddResponse'])->name('chat.add');
    Route::patch('/admin/chat-responses/{chatResponse}', [ChatController::class, 'adminUpdateResponse'])->name('chat.update');
    Route::delete('/admin/chat-responses/{chatResponse}', [ChatController::class, 'adminDeleteResponse'])->name('chat.delete');
});

require __DIR__.'/auth.php';
