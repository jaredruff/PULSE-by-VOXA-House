<?php

use App\Http\Controllers\Integration\SparkTicketController;
use Illuminate\Support\Facades\Route;

Route::get('health', [SparkTicketController::class, 'health'])->name('health');
Route::get('tickets', [SparkTicketController::class, 'index'])->name('tickets.index');
Route::post('tickets', [SparkTicketController::class, 'store'])->name('tickets.store');
Route::get('tickets/{ticket}', [SparkTicketController::class, 'show'])->name('tickets.show');
Route::post('tickets/{ticket}/replies', [SparkTicketController::class, 'storeReply'])->name('tickets.replies.store');
Route::patch('tickets/{ticket}/status', [SparkTicketController::class, 'updateStatus'])->name('tickets.status.update');