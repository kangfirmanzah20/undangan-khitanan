<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\MainPhotoController; // ✅ TAMBAH INI
use Illuminate\Support\Facades\Route;

// Public routes - Undangan untuk tamu

Route::get('/', [InvitationController::class, 'index'])->name('home');
Route::get('/invitation/{code}', [InvitationController::class, 'show'])->name('invitation.show');
Route::get('/invitation/{code}/edit', [InvitationController::class, 'edit'])->name('invitation.edit');
Route::post('/rsvp', [InvitationController::class, 'storeRSVP'])->name('rsvp.store');

// Public routes - Wall/Guestbook
Route::get('/wall', [InvitationController::class, 'showWall'])->name('wall');
Route::get('/wall/{code}', [InvitationController::class, 'showWallByCode'])->name('wall.by-code');

// 🔒 ADMIN LOGIN ROUTES (hanya untuk guest/tamu)
Route::middleware(['guest'])->group(function () {
    Route::get('/admin/login', [AuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'login']);
    
});

// 🔒 PROTECTED ADMIN ROUTES (hanya untuk auth user + admin)
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'adminDashboard'])->name('admin.dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');
    
    // Management undangan links
    Route::get('/links', [InvitationController::class, 'listLinks'])->name('admin.links');
    Route::post('/generate-links', [InvitationController::class, 'generateLinks'])->name('admin.generate-links');
    
    // ✅ GALLERIES MANAGEMENT ROUTES (DIPINDAHKAN KE DALAM GROUP ADMIN)
    Route::prefix('galleries')->group(function () {
        Route::get('/', [GalleryController::class, 'index'])->name('admin.galleries.index');
        Route::get('/create', [GalleryController::class, 'create'])->name('admin.galleries.create');
        Route::post('/', [GalleryController::class, 'store'])->name('admin.galleries.store');
        Route::get('/{gallery}/edit', [GalleryController::class, 'edit'])->name('admin.galleries.edit');
        Route::put('/{gallery}', [GalleryController::class, 'update'])->name('admin.galleries.update');
        Route::delete('/{gallery}', [GalleryController::class, 'destroy'])->name('admin.galleries.destroy');
        Route::post('/{gallery}/toggle-status', [GalleryController::class, 'toggleStatus'])->name('admin.galleries.toggle-status');
        Route::post('/reorder', [GalleryController::class, 'reorder'])->name('admin.galleries.reorder');
    });

    // 🔒 MAIN PHOTO MANAGEMENT ROUTES
    Route::prefix('main-photo')->group(function () {
    Route::get('/{code}/create', [MainPhotoController::class, 'create'])->name('admin.main-photo.create');
    Route::post('/{code}', [MainPhotoController::class, 'store'])->name('admin.main-photo.store');
    Route::get('/{code}/edit', [MainPhotoController::class, 'edit'])->name('admin.main-photo.edit');
    Route::put('/{code}', [MainPhotoController::class, 'update'])->name('admin.main-photo.update');
    Route::delete('/{code}', [MainPhotoController::class, 'destroy'])->name('admin.main-photo.destroy');
    Route::get('/{code}', [MainPhotoController::class, 'show'])->name('admin.main-photo.show');
});
});

// Fallback route
Route::fallback(function () {
    return redirect('/');
});