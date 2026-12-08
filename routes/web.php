<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\AppointmentController as AdminAppointmentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes (SEO Portal)
|--------------------------------------------------------------------------
*/

// Homepage
Route::get('/', [HomeController::class, 'index'])->name('home');

// Contact
Route::get('/lien-he', [HomeController::class, 'contact'])->name('contact');

// Sitemap & Robots
Route::get('/sitemap.xml', [HomeController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [HomeController::class, 'robots'])->name('robots');

// Services
Route::prefix('dich-vu')->name('services.')->group(function () {
    Route::get('/', [ServiceController::class, 'index'])->name('index');
    Route::get('/{service:slug}', [ServiceController::class, 'show'])->name('show');
});

// Doctors (Public)
Route::prefix('doi-ngu-bac-si')->name('doctors.')->group(function () {
    Route::get('/', [DoctorController::class, 'index'])->name('index');
    Route::get('/{doctor}', [DoctorController::class, 'show'])->name('show');
});

// Posts / Blog
Route::prefix('tin-tuc')->name('posts.')->group(function () {
    Route::get('/', [PostController::class, 'index'])->name('index');
    Route::get('/{post:slug}', [PostController::class, 'show'])->name('show');
});

// Gallery
Route::prefix('thu-vien-anh')->name('gallery.')->group(function () {
    Route::get('/', [GalleryController::class, 'index'])->name('index');
});

/*
|--------------------------------------------------------------------------
| Booking Routes (Customer)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->prefix('dat-lich')->name('booking.')->group(function () {
    Route::get('/', function () {
        return view('booking.create');
    })->name('create');
    Route::post('/', function () {
        return redirect()->route('customer.dashboard')->with('success', 'Đặt lịch thành công!');
    })->name('store');
    Route::get('/{appointment}/edit', function () {
        return view('booking.edit');
    })->name('edit');
    Route::put('/{appointment}', function () {
        return redirect()->route('customer.dashboard')->with('success', 'Cập nhật lịch thành công!');
    })->name('update');
    Route::delete('/{appointment}', function () {
        return redirect()->route('customer.dashboard')->with('success', 'Hủy lịch thành công!');
    })->name('destroy');
});

/*
|--------------------------------------------------------------------------
| Authenticated User Dashboards (Role-based)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard - redirects based on role
    Route::get('/dashboard', function () {
        if (auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } elseif (auth()->user()->isDoctor()) {
            return redirect()->route('doctor.dashboard');
        } else {
            return redirect()->route('customer.dashboard');
        }
    })->name('dashboard');

    // Profile (from Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Customer Dashboard (placeholder - Phase 3)
    Route::middleware('role:customer')->prefix('tai-khoan')->name('customer.')->group(function () {
        Route::get('/', function () {
            return view('customer.dashboard');
        })->name('dashboard');
    });

    // Doctor Dashboard (placeholder - Phase 4)
    Route::middleware('role:doctor')->prefix('bac-si')->name('doctor.')->group(function () {
        Route::get('/', function () {
            return view('doctor.dashboard');
        })->name('dashboard');
    });

    // Admin Dashboard
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Posts CMS
        Route::resource('bai-viet', AdminPostController::class)->names('posts');
        Route::post('bai-viet/upload-image', [AdminPostController::class, 'uploadImage'])->name('posts.uploadImage');

        // Gallery CMS
        Route::resource('hinh-anh', AdminGalleryController::class)->names('gallery');

        // Services Management
        Route::resource('dich-vu', AdminServiceController::class)->names('services');

        // Users Management
        Route::resource('nguoi-dung', AdminUserController::class)->names('users');

        // Appointments & Payments
        Route::resource('lich-hen', AdminAppointmentController::class)->names('appointments');
        Route::post('lich-hen/{appointment}/thanh-toan', [AdminAppointmentController::class, 'payment'])->name('appointments.payment');
    });
});

/*
|--------------------------------------------------------------------------
| Auth Routes (Breeze)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';