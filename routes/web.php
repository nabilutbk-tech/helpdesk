<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TicketController; // PENTING: Controller harus dipanggil di sini
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Logika Redirect Dashboard
Route::get('/dashboard', function () {
    if (auth()->check() && auth()->user()->role === 'admin') {
        return redirect('/admin/dashboard');
    }
    return redirect('/member/dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Semua rute yang butuh Login
Route::middleware('auth')->group(function () {
    
    // --- RUTE MEMBER ---
    Route::get('/member/dashboard', [TicketController::class, 'memberDashboard']);
    
    Route::get('/member/ticket/create', function () {
        return view('member.create');
    });
    
    // INI DIA ALAMAT TUJUAN FORM ANDA (Method POST)
    Route::post('/member/ticket', [TicketController::class, 'store']);

    // --- RUTE ADMIN ---
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    });
    
    Route::get('/admin/tickets', [TicketController::class, 'adminTickets']);

    // --- RUTE PROFILE Bawaan Breeze ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // --- RUTE ADMIN ---
    Route::get('/admin/dashboard', [TicketController::class, 'adminDashboard']);
    Route::get('/admin/tickets', [TicketController::class, 'adminTickets']);
    Route::get('/admin/report/pdf', [TicketController::class, 'downloadPDF']);
    Route::get('/admin/tickets/{id}', [TicketController::class, 'showTicket']);
    Route::put('/admin/tickets/{id}', [TicketController::class, 'updateStatus']);
    Route::delete('/admin/tickets/{id}', [TicketController::class, 'destroy']);

});

require __DIR__.'/auth.php';