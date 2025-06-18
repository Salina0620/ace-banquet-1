<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\AboutusController;
use App\Http\Controllers\AceInfoController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\VenueStatController;
use App\Http\Controllers\ExperienceSectionController;
use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\DashboardController;

/*
|--------------------------------------------------------------------------
| Public Frontend Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [EventController::class, 'showHomepage'])->name('home');
Route::get('/about-us', [AboutusController::class, 'show'])->name('about');
Route::get('/gallery', [GalleryController::class, 'frontendGallery'])->name('gallery');
Route::view('/contact-us', 'contactus')->name('contact');
Route::post('/contact-us', [ContactController::class, 'store'])->name('contact.store');
Route::get('/contact-us', [ContactController::class, 'showContact'])->name('contact');

/*
|--------------------------------------------------------------------------
| Authenticated User Routes (Breeze)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Admin Routes (Protected by auth middleware)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware(['auth'])->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('galleries', GalleryController::class);
    Route::resource('rooms', RoomController::class);
    Route::resource('events', EventController::class);
    Route::resource('abouts', AboutusController::class);
    Route::resource('contacts', ContactController::class);
    Route::resource('venue_stats', VenueStatController::class);
    Route::resource('experience', ExperienceSectionController::class);
    Route::resource('aceinfos', AceInfoController::class);


    Route::get('/profile', [AdminProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [AdminProfileController::class, 'update'])->name('profile.update');
});
require __DIR__ . '/auth.php';
