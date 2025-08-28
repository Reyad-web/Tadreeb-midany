<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// الصفحة الرئيسية
Route::get('/', [CompanyController::class, 'index'])->name('home');

// لوحة التحكم
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

// تسجيل الدخول
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

// التسجيل
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

// تسجيل الخروج
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// عرض الشركات
Route::get('/company/{id}', [CompanyController::class, 'show'])->name('company.show');

// عرض الوظائف
Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
Route::get('/jobs/{id}', [JobController::class, 'show'])->name('jobs.show');

// الصفحات العامة
Route::get('/bookmark-page', [PageController::class, 'bookmark'])->name('bookmark.page');
Route::get('/settings', [PageController::class, 'settings'])->name('settings.page');
Route::get('/settings/job', [PageController::class, 'jobPreference'])->name('settings.job');
Route::get('/settings/faqs', [PageController::class, 'faqs'])->name('settings.faqs');
Route::get('/settings/help', [PageController::class, 'help'])->name('settings.help');
Route::get('/settings/privacy', [PageController::class, 'privacy'])->name('settings.privacy');
Route::get('/settings/language', [PageController::class, 'language'])->name('settings.language');
Route::get('/settings/notifications', [PageController::class, 'notifications'])->name('settings.notifications');

// صفحة البروفايل
Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
