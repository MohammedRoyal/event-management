<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\admin\EventController;
use App\Http\Controllers\admin\ClientController;
use App\Http\Controllers\admin\EventHistoryController;
use App\Http\Controllers\FrontEnd\FrontController;

Route::get('/', function () {
    return redirect()->route('home');
});

Route::get('login', [LoginController::class, 'index']);

Route::post('login', [LoginController::class, 'authenticate'])->name('login.authenticate');
Route::post('logout', [LoginController::class, 'logout'])->name('logout');
// Route::get('admin/dashboard', function () {
//     return view('admin.event.index');
// })->name('admin.dashboard');

// Event Management Routes
Route::resource('event', EventController::class);
// Client Management Routes
Route::get('client', [ClientController::class, 'index'])->name('client.index');
Route::get('client/create', [ClientController::class, 'create'])->name('client.create');
Route::post('client/store', [ClientController::class, 'store'])->name('client.store');
Route::get('client/status/{id}', [ClientController::class, 'updateStatus'])->name('update.status');
// Event History Routes
Route::get('history', [EventHistoryController::class, 'index'])->name('event.history');

//Front end Routes
Route::get('home',[FrontController::class,'index'])->name('home');
Route::post('book/ticket',[FrontController::class,'bookTicket'])->name('book.ticket');


