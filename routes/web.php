<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardAdminController;
use App\Http\Controllers\EquipmentLocationAdminController;
use App\Http\Controllers\EquipmentCategoryAdminController;
use App\Http\Controllers\EquipmentAdminController;
use App\Http\Controllers\UserAdminController;
use App\Http\Controllers\BorrowingTransactionAdminController;
use App\Http\Controllers\ReportAdminController;
use App\Http\Controllers\NotificationController;

Route::get('/', function () {
    return redirect()->route('admin.dashboard');
});

Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::prefix('admin')
    ->middleware(['auth', 'admin'])
    ->name('admin.')
    ->group(function () {
        Route::get('/', [DashboardAdminController::class, 'index'])->name('dashboard');
        Route::resource('equipment_locations', EquipmentLocationAdminController::class);
        Route::resource('equipment_categories', EquipmentCategoryAdminController::class);
        Route::resource('equipments', EquipmentAdminController::class);
        Route::resource('users', UserAdminController::class);
        Route::resource('borrowing_transactions', BorrowingTransactionAdminController::class);
        Route::post('borrowing_transactions/{id}/confirm-borrow', [BorrowingTransactionAdminController::class, 'confirmBorrow'])->name('borrowing_transactions.confirm_borrow');
        Route::post('borrowing_transactions/{id}/confirm-return', [BorrowingTransactionAdminController::class, 'confirmReturn'])->name('borrowing_transactions.confirm_return');
        Route::post('borrowing_transactions/{id}/reject', [BorrowingTransactionAdminController::class, 'rejectBooking'])->name('borrowing_transactions.reject');
        Route::post('borrowing_transactions/{id}/complete', [BorrowingTransactionAdminController::class, 'complete'])->name('borrowing_transactions.complete');
        Route::get('borrowing_transactions/{id}/print', [BorrowingTransactionAdminController::class, 'print'])->name('borrowing_transactions.print');
        Route::get('borrowing_transactions/{id}/modal', [BorrowingTransactionAdminController::class, 'showModal'])
                ->name('borrowing_transactions.show.modal');

        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/', [ReportAdminController::class, 'index'])->name('index');
            Route::get('/print', [ReportAdminController::class, 'print'])->name('print');
        });

});

Route::get('/notifications/{id}/read', [NotificationController::class, 'read'])->name('notifications.read');



Route::middleware(['auth', 'mahasiswa'])->group(function () {
    Route::get('/user/dashboard', fn () => view('user.dashboard'));
});

require __DIR__.'/auth.php';
