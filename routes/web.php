<?php

    use App\Http\Controllers\AuthController;
    use App\Http\Controllers\KasirController;
    use App\Http\Controllers\AdminController;
    use Illuminate\Support\Facades\Route;

    // Halaman Login
    Route::get('/', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/admin/expense', [KasirController::class, 'storeExpense'])->name('expense.store');
    Route::delete('/admin/rekap-delete/{date}', [AdminController::class, 'destroyByDate']);

    // Grup yang harus Login
    Route::middleware(['auth'])->group(function () {
        
        // Khusus Kasir
        Route::middleware(['role:kasir'])->group(function () {
            Route::get('/kasir', [KasirController::class, 'index']);
            Route::post('/kasir/order', [KasirController::class, 'storeOrder']); // Untuk Simpan Pesanan
            Route::get('/kasir/orders-today', [KasirController::class, 'getOrdersToday']);
            Route::post('/kasir/pay/{id}', [KasirController::class, 'completePayment']);
            Route::post('/kasir/expense', [KasirController::class, 'storeExpense']); // Untuk Simpan Pengeluaran
        });

        // Khusus Admin
        Route::middleware(['role:admin'])->group(function () {
            Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
            Route::get('/admin/rekap', [AdminController::class, 'rekapHarian']);
        });
});

