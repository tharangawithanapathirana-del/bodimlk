<?php

use App\Http\Controllers\Admin\ApprovalController;
use App\Http\Controllers\Owner\ListingController as OwnerListingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Public\SearchController;
use App\Http\Controllers\Public\ListingController;

// Public
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/search', [SearchController::class, 'index'])->name('search');
Route::get('/listings/{listing}', [ListingController::class, 'show'])->name('listings.show');

// Auth (Breeze default)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Owner (FR-09, FR-10, FR-15)
Route::middleware(['auth', 'role:owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::resource('listings', OwnerListingController::class);
});

// Admin (FR-15)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [ApprovalController::class, 'index'])->name('dashboard');
    Route::get('/approvals', [ApprovalController::class, 'index'])->name('approvals');
    Route::post('/listings/{listing}/approve', [ApprovalController::class, 'approve'])->name('approve');
    Route::post('/listings/{listing}/reject', [ApprovalController::class, 'reject'])->name('reject');
});

require __DIR__.'/auth.php';