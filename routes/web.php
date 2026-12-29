<?php

use App\Http\Controllers\{AdminController, AppointmentController, ChatController, CounselorController, DashboardController, MoodController, ProfileController};
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/chat', [ChatController::class, 'index'])->name('chat');
    Route::post('/chat/send', [ChatController::class, 'send'])->middleware('throttle:20,1')->name('chat.send');
    Route::get('/chat/poll', [ChatController::class, 'poll'])->name('chat.poll');

    Route::post('/mood', [MoodController::class, 'store'])->name('mood.store');

    Route::get('/jadwal', [AppointmentController::class, 'index'])->name('appointments.index');
    Route::post('/jadwal', [AppointmentController::class, 'store'])->name('appointments.store');
    Route::delete('/jadwal/{appointment}', [AppointmentController::class, 'destroy'])->name('appointments.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::middleware('role:konselor')->prefix('konselor')->name('counselor.')->group(function () {
        Route::get('/', [CounselorController::class, 'index'])->name('index');
        Route::get('/sesi/{counselingSession}', [CounselorController::class, 'show'])->name('show');
        Route::post('/sesi/{counselingSession}/balas', [CounselorController::class, 'reply'])->name('reply');
        Route::post('/sesi/{counselingSession}/tutup', [CounselorController::class, 'close'])->name('close');
        Route::post('/jadwal/{appointment}/konfirmasi', [CounselorController::class, 'confirm'])->name('confirm');
        Route::post('/jadwal/{appointment}/selesai', [CounselorController::class, 'complete'])->name('complete');
    });

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::post('/konselor', [AdminController::class, 'storeCounselor'])->name('counselors.store');
        Route::delete('/konselor/{user}', [AdminController::class, 'destroyCounselor'])->name('counselors.destroy');
    });
});

require __DIR__.'/auth.php';