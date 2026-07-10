<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SpotController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ManualResetController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\MypageController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\DeletionRequestController;
use App\Http\Controllers\ReviewLikeController;

Route::get('/', [SpotController::class, 'index'])->name('home');

Route::get('/spots', [SpotController::class, 'list'])->name('spot.list');
Route::get('/ranking/favorites', [SpotController::class, 'favoriteRanking'])->name('spot.favorite_ranking');
Route::get('/spots/search', [SpotController::class, 'search'])->name('spot.search');

Route::get('/spot/category/{slug}', [SpotController::class, 'category'])->name('spot.category');
Route::get('/category/time/{time}', [SpotController::class, 'listByTime'])->name('spot.list_by_time');
Route::get('/spots/genre/{genre}', [SpotController::class, 'listByGenre'])->name('spot.genre');
Route::get('/spots/genre/{genre}/menu/{menu}', [SpotController::class, 'listByMenu'])->name('spot.menu');
Route::get('/spots/age/{ageGroup}', [SpotController::class, 'listByAge'])->name('spot.age');
Route::get('/category/service/{category}', [SpotController::class, 'listByService'])->name('spot.service');
Route::get('/category/area/{area}', [SpotController::class, 'listByArea'])->name('spot.area');

Route::get('/spots/{id}', [SpotController::class, 'show'])->name('spot.show');
Route::get('/spot/complete/{id}', [SpotController::class, 'complete'])->name('spot.complete');
Route::get('/reviews/{spot_id}', [ReviewController::class, 'index'])->name('review.index');

Route::post('/reviews/{review}/like/ajax', [ReviewLikeController::class, 'toggleLikeAjax'])
    ->name('review.like.ajax')
    ->middleware('auth');

Route::middleware(['auth.any'])->group(function () {
    Route::get('/spot/create', [SpotController::class, 'create'])->name('spot.create');
    Route::get('/spot/confirm', function () {
        session()->reflash();

        return redirect()->route('spot.create');
    });
    Route::get('/spot/register', function () {
        session()->reflash();

        return redirect()->route('spot.create');
    });
    Route::post('/spot/confirm', [SpotController::class, 'confirm'])->name('spot.confirm');
    Route::post('/spot/back', [SpotController::class, 'back'])->name('spot.back');
    Route::post('/upload-temp', [SpotController::class, 'uploadTemp'])->name('spot.upload_temp');
    Route::post('/spot/upload-category-image', [SpotController::class, 'uploadCategoryImage'])->name('spot.upload_category_image');
    Route::post('/spot/register', [SpotController::class, 'store'])->name('spot.store');
    Route::get('/spots/{id}/edit', [SpotController::class, 'edit'])->name('spot.edit');
    Route::put('/spots/{id}', [SpotController::class, 'update'])->name('spot.update');

    Route::post('/tags', [TagController::class, 'store'])->name('tags.store');

    Route::get('/reviews/create/{spot_id}', [ReviewController::class, 'create'])->name('review.create');
    Route::post('/reviews', [ReviewController::class, 'store'])->name('review.store');

    Route::get('/mypage', [MypageController::class, 'index'])->name('mypage');

    Route::get('/deletion-request', [DeletionRequestController::class, 'create'])->name('deletion.request');
    Route::post('/deletion-request', [DeletionRequestController::class, 'store'])->name('deletion.store');
    Route::get('/deletion-request/complete', [DeletionRequestController::class, 'complete'])->name('deletion.complete');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::put('/password', [PasswordController::class, 'update'])->name('password.update');

    Route::post('/favorites/toggle/ajax/{spotId}', [FavoriteController::class, 'toggleAjax'])->name('favorites.toggle.ajax');
});

Route::match(['get', 'post'], '/register', [RegisteredUserController::class, 'create'])->name('register');
Route::post('/register/confirm', [RegisteredUserController::class, 'confirm'])->name('register.confirm');
Route::post('/register/complete', [RegisteredUserController::class, 'complete'])->name('register.complete');
Route::get('/register/complete', [RegisteredUserController::class, 'completeView'])->name('register.complete.view');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/password/manual-reset', [ManualResetController::class, 'show'])->name('password.manual_reset');
Route::post('/password/manual-reset', [ManualResetController::class, 'reset']);
Route::get('/password/manual-reset/sent', [ManualResetController::class, 'sent'])->name('password.manual_reset.sent');
Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
Route::post('/reset-password', [NewPasswordController::class, 'store'])->name('password.store');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login']);
    });

    Route::middleware(['auth:admin'])->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

        Route::patch('/users/{user}/hide', [AdminDashboardController::class, 'hide'])->name('users.hide');
        Route::delete('/users/{user}', [AdminDashboardController::class, 'destroy'])->name('users.destroy');

        Route::patch('/spots/{spot}/hide', [AdminDashboardController::class, 'hideSpot'])->name('spots.hide');
        Route::delete('/spots/{spot}', [AdminDashboardController::class, 'destroySpot'])->name('spots.destroy');
        Route::delete('/admin/reviews/{review}', [AdminDashboardController::class, 'destroyReview'])->name('reviews.destroy');
    });
});
