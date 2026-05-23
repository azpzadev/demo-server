<?php

use App\Http\Controllers\LogViewerController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

if (app()->environment('local')) {
    Route::get('/dev/logs', [LogViewerController::class, 'index'])->name('dev.logs');
}
