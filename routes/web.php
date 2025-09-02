<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\CreateController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SocialMediaController;
use App\Http\Controllers\OAuthController;

Route::get('/login', [LoginController::class, 'loginView'])->name('login');
Route::post('/login-action', [LoginController::class, 'loginAction'])->name('login.action');

Route::get('/register', [RegisterController::class, 'registerView'])->name('register');
Route::post('/register-action', [RegisterController::class, 'registerAction'])->name('register.action');

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/api/posts/week', [CalendarController::class, 'getPostsForWeek']);
Route::get('/oauth/instagram', [OAuthController::class, 'redirectToInstagram'])->name('instagram.oauth');
Route::get('/instagram/callback', [OAuthController::class, 'handleInstagramCallback']);

Route::get('/oauth/facebook', [OAuthController::class, 'redirectToFacebook'])->name('facebook.oauth');
Route::get('/facebook/callback', [OAuthController::class, 'handleFacebookCallback']);

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'profileView'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile-picture', [ProfileController::class, 'updateProfilePicture'])->name('profile.picture.update');

    Route::get('/', [CreateController::class, 'createView'])->name('create');
    Route::post('/post-content', [SocialMediaController::class, 'postContent'])->name('create.post');

    Route::get('/home', [HomeController::class, 'homeView'])->name('home');

    Route::get('/post', [PostController::class, 'postView'])->name('post');
    Route::get('/search/posts', [PostController::class, 'search'])->name('search.posts');
    Route::get('/filter/posts', [PostController::class, 'filter'])->name('filter.posts');

    Route::get('/calendar', [CalendarController::class, 'calendarView'])->name('calendar');
    Route::post('/calendar', [CalendarController::class, 'searchPosts'])->name('calendar.search');

    Route::get('/analytics', [AnalyticsController::class, 'analyticsView'])->name('analytics');
});


