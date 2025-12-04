<?php

use App\Http\Controllers\AuthSystem;
use App\Http\Controllers\ArtController;
use App\Http\Controllers\LiteraryController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\MazadController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MessagingController;
use Illuminate\Support\Facades\Route;


// Home controller
Route::get("/", [IndexController::class, "index"])->name('home');

// Auth controller
Route::get('/login', [AuthSystem::class, "login"])->name('login');
Route::post('/login', [AuthSystem::class, "processLogin"])->name('login.process');
Route::get('/register', [AuthSystem::class, "register"])->name('register');
Route::post('/register', [AuthSystem::class, "processRegister"])->name('register.process');
Route::get('/forgot-password', [AuthSystem::class, "forgotPassword"]);

Route::post('/logout', function () {
    auth()->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout');

// User dashboard and profile routes
Route::middleware(['auth'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [UserController::class, 'profile'])->name('profile');
    Route::put('/profile', [UserController::class, 'updateProfile'])->name('profile.update');
    Route::put('/password', [UserController::class, 'updatePassword'])->name('password.update');
    Route::post('/profile-image', [UserController::class, 'updateProfileImage'])->name('profile.image.update');

    // Messages and conversations
    Route::get('/messages', [MessagingController::class, 'index'])->name('messages');
    Route::get('/conversation/{conversation}', [MessagingController::class, 'show'])->name('conversation');
    Route::post('/conversation/start', [MessagingController::class, 'startConversation'])->name('conversation.start');
    Route::post('/conversation/{conversation}/message', [MessagingController::class, 'sendMessage'])->name('message.send');
    Route::post('/conversation/{conversation}/artwork-request', [MessagingController::class, 'sendArtworkRequest'])->name('artwork-request.send');
    Route::post('/artwork-request/{artworkRequest}/respond', [MessagingController::class, 'respondToArtworkRequest'])->name('artwork-request.respond');
    Route::post('/conversation/{conversation}/mark-read', [MessagingController::class, 'markAsRead'])->name('conversation.mark-read');
    Route::get('/search-users', [MessagingController::class, 'searchUsers'])->name('search-users');
});

// Art controller
Route::get("/art", [ArtController::class, "index"]);

// Literary controller
Route::get("/literary", [LiteraryController::class, "index"]);
Route::get("/literary/all", [LiteraryController::class, "allLitetaty"]);
Route::get("/literary/book/{id}", [LiteraryController::class, "book"])->whereNumber('id');

// Mazad controller
Route::get("/mazad", [MazadController::class, "index"]);
Route::get('/mazad/{id}', [MazadController::class, 'show'])->whereNumber('id');

// Auction insurance deposit page
Route::get('/mazad/insurance', function () {
    return view('mazadViwes.Insurance');
})->name('mazad.insurance');

// Image upload routes
Route::prefix('images')->name('images.')->group(function () {
    Route::post('/upload-profile', [ImageController::class, 'uploadProfileImage'])->name('upload.profile');
    Route::post('/upload-products', [ImageController::class, 'uploadProductImages'])->name('upload.products');
    Route::post('/preview-info', [ImageController::class, 'previewImageInfo'])->name('preview.info');
});

// Temporary gallery route (placeholder)
Route::get('/gallery', function () {
    return view('gallery');
});

// Image upload demo page
Route::get('/image-demo', function () {
    return view('image-upload-demo');
});

// Simple image test page
Route::get('/image-test', function () {
    return view('simple-image-test');
});

