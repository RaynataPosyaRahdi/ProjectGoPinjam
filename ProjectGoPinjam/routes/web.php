<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\BorrowingController;

// =======================
// HOMEPAGE
// =======================
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// =======================
// AUTHENTICATION
// =======================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.process');

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// =======================
// ADMIN ROUTES
// =======================
Route::prefix('admin')->middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminController::class,'dashboard'])->name('admin.dashboard');

    // =======================
    // BORROWINGS CRUD
    // =======================
    Route::get('/borrowings', [AdminController::class,'daftarPeminjam'])->name('admin.borrowings');
    Route::get('/borrowings/create', [AdminController::class,'createBorrowing'])->name('admin.borrowings.create');
    Route::post('/borrowings/store', [AdminController::class,'storeBorrowing'])->name('admin.borrowings.store');
    Route::get('/borrowings/{id}/edit', [AdminController::class,'editBorrowing'])->name('admin.borrowings.edit');
    Route::put('/borrowings/{id}/update', [AdminController::class,'updateBorrowing'])->name('admin.borrowings.update');
    Route::delete('/borrowings/{id}/delete', [AdminController::class,'deleteBorrowing'])->name('admin.borrowings.delete');

    // =======================
    // ITEMS CRUD (Inventaris Barang)
    // =======================
    Route::get('/items', [ItemController::class,'index'])->name('admin.items');
    Route::get('/items/create', [ItemController::class,'create'])->name('admin.items.create');
    Route::post('/items/store', [ItemController::class,'store'])->name('admin.items.store');
    Route::get('/items/{id}/edit', [ItemController::class,'edit'])->name('admin.items.edit');
    Route::put('/items/{id}/update', [ItemController::class,'update'])->name('admin.items.update');
    Route::delete('/items/{id}/delete', [ItemController::class,'destroy'])->name('admin.items.delete');

    // =======================
    // UPDATE STOCK ITEM (optional route)
    // =======================
    Route::put('/items/{id}/stock', [AdminController::class,'updateStock'])->name('admin.items.updateStock');
});

// =======================
// USER ROUTES
// =======================
Route::prefix('user')->middleware(['auth'])->group(function () {

    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');

    // Pinjam Barang
    Route::get('/borrow', [BorrowingController::class, 'create'])->name('user.borrow.create');
    Route::post('/borrow/store', [BorrowingController::class, 'store'])->name('user.borrow.store');

    // Kembalikan Barang
    Route::get('/return', [BorrowingController::class, 'returnForm'])->name('user.return.create');
    Route::post('/return/store', [BorrowingController::class, 'returnStore'])->name('user.return.store');

    // History Peminjaman
    Route::get('/history', [BorrowingController::class, 'history'])->name('user.history');
});
