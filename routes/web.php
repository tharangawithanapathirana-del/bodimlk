<?php

use App\Http\Controllers\Admin\ApprovalController;
use App\Http\Controllers\Owner\ListingController as OwnerListingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Public\SearchController;
use App\Http\Controllers\Public\ListingController;
use App\Http\Controllers\Seeker\VisitRequestController;
use App\Http\Controllers\Owner\IncomingRequestController;
use App\Http\Controllers\Seeker\SavedController;
use App\Http\Controllers\Seeker\ReviewController;
use App\Http\Controllers\Seeker\ReportController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;

// Public
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/search', [SearchController::class, 'index'])->name('search');
Route::get('/listings/{listing}', [ListingController::class, 'show'])->name('listings.show');
Route::post('/contact', function (\Illuminate\Http\Request $request) {
    $request->validate([
        'name' => 'required|string|max:100',
        'email' => 'required|email|max:150',
        'subject' => 'required|string|max:150',
        'message' => 'required|string|max:2000',
    ]);

    
    return back()->with('contact_success', 'Thanks! Your message has been received.');
})->name('contact.send');

// Auth (Breeze default)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
    return redirect()->route('home');
})->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Owner (FR-09, FR-10, FR-15)
Route::middleware(['auth', 'role:owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::resource('listings', OwnerListingController::class);
});

// Admin (FR-15, FR-16, FR-17)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Approvals
    Route::get('/approvals', [ApprovalController::class, 'index'])->name('approvals');
    Route::post('/listings/{listing}/approve', [ApprovalController::class, 'approve'])->name('approve');
    Route::post('/listings/{listing}/reject', [ApprovalController::class, 'reject'])->name('reject');

    // Users (FR-16)
    Route::get('/users', [UserController::class, 'index'])->name('users');
    Route::patch('/users/{user}/toggle', [UserController::class, 'toggle'])->name('users.toggle');

    // Reports (FR-16)
    Route::get('/reports', [AdminReportController::class, 'index'])->name('reports');
    Route::patch('/reports/{report}/{action}', [AdminReportController::class, 'resolve'])->name('reports.resolve');
});

// Seeker pages
Route::middleware(['auth', 'role:seeker'])->prefix('seeker')->name('seeker.')->group(function () {
    Route::get('/visit-requests', [VisitRequestController::class, 'index'])->name('visits');
    Route::get('/saved', [SavedController::class, 'index'])->name('saved');
});

// Logged-in users 
Route::middleware('auth')->group(function () {
    Route::post('/listings/{listing}/visits', [VisitRequestController::class, 'store'])->name('visits.store');
    Route::post('/listings/{listing}/saved', [SavedController::class, 'toggle'])->name('saved.toggle');
    Route::post('/listings/{listing}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::post('/listings/{listing}/reports', [ReportController::class, 'store'])->name('reports.store');
});

// Owner — incoming requests
Route::middleware(['auth', 'role:owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/requests', [IncomingRequestController::class, 'index'])->name('requests');
    Route::patch('/requests/{visitRequest}/{action}', [IncomingRequestController::class, 'update'])->name('requests.update');
});

require __DIR__.'/auth.php';