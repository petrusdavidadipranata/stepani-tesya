<?php

use App\Models\Product; // Pastikan ini ada di paling atas
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AdminProductController;

Route::get('/', function () {
    // Ambil semua produk, urutkan dari yang terbaru
    $products = Product::latest()->get(); 
    
    // Kirim data $products ke view 'welcome'
    return view('welcome', compact('products'));
});
// --- RUTE ADMIN ---

// Login Routes
Route::get('/admin/login', [AdminProductController::class, 'showLogin'])->name('login');
Route::post('/admin/login', [AdminProductController::class, 'login']);
Route::post('/admin/logout', [AdminProductController::class, 'logout'])->name('logout');

// Protected Routes (Hanya bisa diakses kalau sudah login)
Route::middleware(['auth'])->prefix('admin')->group(function () {
    
    Route::get('/dashboard', [AdminProductController::class, 'index']);
    Route::get('/create', [AdminProductController::class, 'create']);
    Route::post('/store', [AdminProductController::class, 'store']);
    Route::delete('/delete/{id}', [AdminProductController::class, 'destroy']);
    
});Route::middleware(['auth'])->prefix('admin')->group(function () {
    
    Route::get('/dashboard', [AdminProductController::class, 'index']);
    
    // Create
    Route::get('/create', [AdminProductController::class, 'create']);
    Route::post('/store', [AdminProductController::class, 'store']);
    
    // Delete
    Route::delete('/delete/{id}', [AdminProductController::class, 'destroy']);

    // --- TAMBAHAN BARU (EDIT) ---
    Route::get('/edit/{id}', [AdminProductController::class, 'edit']); // Menampilkan form
    Route::put('/update/{id}', [AdminProductController::class, 'update']); // Proses simpan
    
});
Route::get('/about', function () {
    return view('about');
});

Route::get('/contact', function () {
    return view('contact');
});

Route::get('/contact', function () {
    return view('contact');
});

// Route untuk memproses form (POST)
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::middleware(['auth'])->prefix('admin')->group(function () {
    
    // ... route dashboard, create, edit yang sudah ada ...

    // --- RUTE INBOX ---
    Route::get('/inbox', [AdminProductController::class, 'inbox']);
    Route::delete('/inbox/{id}', [AdminProductController::class, 'deleteMessage']);

});