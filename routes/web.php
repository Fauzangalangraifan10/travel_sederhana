<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ChatController; // Chat untuk user (widget chat)
use App\Http\Controllers\Admin\ChatController as AdminChatController; // Chat admin

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Di file ini kita mendaftarkan semua route aplikasi.
| Route sudah dipisahkan berdasarkan akses (public dan yang membutuhkan login).
|
*/

/**
 * =======================
 * ROUTE PUBLIK (TANPA LOGIN)
 * =======================
 */

// Landing Page
Route::get('/', function () {
    return view('landing');
})->name('landing');

// Halaman Pemesanan Tiket (Form & Proses)
Route::get('/pesan', [OrderController::class, 'create'])->name('pemesanan.create');
Route::post('/pesanan', [OrderController::class, 'store'])->name('pemesanan.store');

// Upload Bukti Pembayaran
Route::post('/pemesanan/{id}/upload-proof', [OrderController::class, 'uploadProof'])->name('pemesanan.upload-proof');

// Halaman Detail Tiket setelah Pemesanan
Route::get('/pesanan/{id}', [OrderController::class, 'show'])->name('pemesanan.show');

// Route untuk konfirmasi pembayaran
Route::post('/pesanan/{id}/confirm-payment', [OrderController::class, 'confirmPayment'])->name('pemesanan.confirm-payment');

// Register & Login
Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
Route::post('/register', [RegisteredUserController::class, 'store']);
Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'store']);

/**
 * =======================
 * ROUTE LOGIN WAJIB
 * =======================
 */
Route::middleware(['auth'])->group(function () {

    // Dashboard (Admin & Super Admin)
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('role:admin,super_admin')
        ->name('dashboard');

    // Logout
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // Profil User
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    // Ambil chat antara user & driver di detail pemesanan
    Route::get('/pemesanan/{orderId}/chats', [ChatController::class, 'fetchChats'])->name('pemesanan.chats.fetch');
    Route::post('/pemesanan/{orderId}/chats', [ChatController::class, 'sendMessage'])->name('pemesanan.chats.send');

    /**
     * =======================
     * ROUTE ADMIN & SUPER ADMIN
     * =======================
     */
    Route::middleware(['role:admin,super_admin'])->prefix('admin')->group(function () {

        // Users Management
        Route::resource('users', UserController::class)->only(['index', 'create', 'store', 'destroy', 'edit', 'update']);
        Route::get('/api/users', [UserController::class, 'getUsers'])->name('api.users.index');
        Route::delete('/api/users/{id}', [UserController::class, 'destroy'])->name('api.users.destroy');

        // Tickets Management
        Route::resource('tickets', TicketController::class)->only(['index', 'create', 'store', 'destroy', 'edit', 'update']);
        Route::get('/api/tickets', [TicketController::class, 'getTickets'])->name('api.tickets.index');
        Route::delete('/api/tickets/{id}', [TicketController::class, 'destroy'])->name('api.tickets.destroy');
        Route::post('/api/tickets', [TicketController::class, 'store'])->name('api.tickets.store');
        // Dashboard Summary API
        Route::get('/api/dashboard/summary', [DashboardController::class, 'getSummary'])->name('api.dashboard.summary');
    });
});
