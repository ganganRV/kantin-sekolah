<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\KaryawanController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\BarangController;

// Route publik
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

// Redirect root ke login
Route::get('/', function () {
    return redirect('/login');
});

// === ADMIN ===
Route::middleware(['role:admin'])->group(function () {
    // Dashboard
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    // Karyawan
    Route::resource('admin/karyawan', KaryawanController::class)->names('admin.karyawan');

    // Supplier
    Route::resource('admin/supplier', SupplierController::class)->names('admin.supplier');

    // Barang
    Route::resource('admin/barang', BarangController::class)->names('admin.barang');
});

// === KASIR 1 (Stand Minuman) ===
Route::middleware(['role:kasir1'])->group(function () {
    Route::get('/kasir1/dashboard', function () {
        return view('kasir1.dashboard');
    })->name('kasir1.dashboard');
});

// === KASIR 2 (Stand Makanan) ===
Route::middleware(['role:kasir2'])->group(function () {
    Route::get('/kasir2/dashboard', function () {
        return view('kasir2.dashboard');
    })->name('kasir2.dashboard');
});