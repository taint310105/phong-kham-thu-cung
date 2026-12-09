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
Route::prefix('dat-lich')->name('booking.')->group(function () {
    Route::get('/', [App\Http\Controllers\Customer\AppointmentController::class, 'create'])->name('create');
    Route::post('/', [App\Http\Controllers\Customer\AppointmentController::class, 'store'])
        ->middleware('throttle:10,1')->name('store');
    Route::post('/get-time-slots', [App\Http\Controllers\Customer\AppointmentController::class, 'getTimeSlots'])
        ->middleware('throttle:60,1')->name('getTimeSlots');
    Route::get('/thanh-cong', [App\Http\Controllers\Customer\AppointmentController::class, 'success'])->name('success');
});

Route::middleware(['auth', 'verified', 'role:customer'])->prefix('dat-lich')->name('booking.')->group(function () {
    Route::get('/{appointment}/edit', [App\Http\Controllers\Customer\AppointmentController::class, 'edit'])->name('edit');
    Route::put('/{appointment}', [App\Http\Controllers\Customer\AppointmentController::class, 'update'])->name('update');
    Route::delete('/{appointment}', [App\Http\Controllers\Customer\AppointmentController::class, 'destroy'])->name('destroy');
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

    // Customer Dashboard (Phase 3)
    Route::middleware('role:customer')->prefix('tai-khoan')->name('customer.')->group(function () {
        Route::get('/', function () {
            return view('customer.dashboard');
        })->name('dashboard');

        Route::resource('pets', \App\Http\Controllers\Customer\PetController::class)->names('pets');
        Route::resource('appointments', \App\Http\Controllers\Customer\AppointmentController::class)->only(['index', 'show'])->names('appointments');
    });

    // Doctor Dashboard & Appointments
    Route::middleware('role:doctor')->prefix('bac-si')->name('doctor.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Doctor\AppointmentController::class, 'index'])->name('dashboard');

        Route::prefix('lich-hen')->name('appointments.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Doctor\AppointmentController::class, 'list'])->name('list');
            Route::get('/{appointment}', [\App\Http\Controllers\Doctor\AppointmentController::class, 'show'])->name('show');
            Route::put('/{appointment}/status', [\App\Http\Controllers\Doctor\AppointmentController::class, 'updateStatus'])->name('updateStatus');
            Route::get('/{appointment}/medical-record/create', [\App\Http\Controllers\Doctor\AppointmentController::class, 'createMedicalRecord'])->name('createMedicalRecord');
        });

        Route::resource('medical-records', \App\Http\Controllers\Doctor\MedicalRecordController::class)
            ->names('medical-records')
            ->parameters(['medical-records' => 'medicalRecord']);
    });

    // Admin Dashboard
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Posts CMS
        Route::resource('bai-viet', AdminPostController::class)->names('posts')->parameters(['bai-viet' => 'post']);
        Route::post('bai-viet/upload-image', [AdminPostController::class, 'uploadImage'])->name('posts.uploadImage');
        Route::post('bai-viet/{post}/toggle-status', [AdminPostController::class, 'toggleStatus'])->name('posts.toggleStatus');

        // Gallery CMS
        Route::resource('hinh-anh', AdminGalleryController::class)->names('gallery')->parameters(['hinh-anh' => 'gallery']);
        Route::post('hinh-anh/{gallery}/toggle-status', [AdminGalleryController::class, 'toggleStatus'])->name('gallery.toggleStatus');

        // Services Management
        Route::resource('dich-vu', AdminServiceController::class)->names('services')->parameters(['dich-vu' => 'service']);
        Route::post('dich-vu/{service}/toggle-status', [AdminServiceController::class, 'toggleStatus'])->name('services.toggleStatus');

        // Users Management
        Route::resource('nguoi-dung', AdminUserController::class)->names('users')->parameters(['nguoi-dung' => 'user']);

        // Appointments & Payments
        Route::get('lich-hen/time-slots', [AdminAppointmentController::class, 'timeSlots'])->name('appointments.timeSlots');
        Route::resource('lich-hen', AdminAppointmentController::class)->names('appointments')->parameters(['lich-hen' => 'appointment']);
        Route::post('lich-hen/{appointment}/thanh-toan', [AdminAppointmentController::class, 'payment'])->name('appointments.payment');
    });
});

/*
|--------------------------------------------------------------------------
| Auth Routes (Breeze)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';