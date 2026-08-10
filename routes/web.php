<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;

// Landing page
Route::get('/', function () {
    return view('welcome');
});

// Auth routes
Route::get('/login',     [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',    [AuthController::class, 'login']);
Route::get('/register',  [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout',   [AuthController::class, 'logout'])->name('logout');

// Protected routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::get('/clients',                    [ClientController::class, 'index'])->name('clients.index');
    Route::get('/clients/create',             [ClientController::class, 'create'])->name('clients.create');
    Route::post('/clients',                   [ClientController::class, 'store'])->name('clients.store');
    Route::get('/clients/{client}/edit',      [ClientController::class, 'edit'])->name('clients.edit');
    Route::put('/clients/{client}',           [ClientController::class, 'update'])->name('clients.update');
    Route::delete('/clients/{client}',        [ClientController::class, 'destroy'])->name('clients.destroy');
    Route::get('/profile',          [AuthController::class, 'profile'])->name('profile');
    Route::put('/profile',          [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [AuthController::class, 'updatePassword'])->name('profile.password');
});