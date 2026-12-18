<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MediaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MediaController::class, 'home'])->name('media.home');
Route::get('/berita', [MediaController::class, 'news'])->name('media.news');
Route::get('/berita/{slug}', [MediaController::class, 'show'])->name('media.show');
Route::get('/galeri', [MediaController::class, 'gallery'])->name('media.gallery');
Route::get('/tentang', [MediaController::class, 'about'])->name('media.about');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->prefix('admin/media')->name('media.admin.')->group(function () {
    Route::get('/', [MediaController::class, 'admin'])->name('index');
    Route::post('/posts', [MediaController::class, 'storePost'])->name('posts.store');
    Route::put('/posts/{id}', [MediaController::class, 'updatePost'])->name('posts.update');
    Route::delete('/posts/{id}', [MediaController::class, 'destroyPost'])->name('posts.destroy');
    Route::post('/gallery', [MediaController::class, 'storeGallery'])->name('gallery.store');
    Route::delete('/gallery/{id}', [MediaController::class, 'destroyGallery'])->name('gallery.destroy');
    Route::post('/users', [MediaController::class, 'storeUser'])->name('users.store');
    Route::delete('/users/{id}', [MediaController::class, 'destroyUser'])->name('users.destroy');
    Route::post('/portals', [MediaController::class, 'storePortal'])->name('portals.store');
    Route::put('/portals/{id}', [MediaController::class, 'updatePortal'])->name('portals.update');
    Route::delete('/portals/{id}', [MediaController::class, 'destroyPortal'])->name('portals.destroy');
    Route::post('/about', [MediaController::class, 'updateAbout'])->name('about.update');
    Route::post('/programs', [MediaController::class, 'storePrograms'])->name('programs.store');
    Route::delete('/programs/{id}', [MediaController::class, 'destroyProgram'])->name('programs.destroy');
    Route::post('/banner', [MediaController::class, 'storeBanner'])->name('banner.store');
    Route::delete('/banner', [MediaController::class, 'destroyBanner'])->name('banner.destroy');
});
