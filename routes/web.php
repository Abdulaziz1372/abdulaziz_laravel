<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ApiController;

Route::get('/', function () {
    return view('welcome');
})->name('login');

Route::post('/web-login', [ApiController::class, 'webLogin'])->name('web.login');
Route::get('/dashboard', [ApiController::class, 'dashboard'])->name('dashboard');
Route::post('/logout', [ApiController::class, 'logout'])->name('logout');

Route::post('/api/login', [ApiController::class, 'login']);
Route::post('/api/get-schedule', [ApiController::class, 'getSchedule']);
