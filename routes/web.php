<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Customers\CustomerController;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/yash-battery-house', function () {
    return view('home');
})->name('yash-battery-house');

Route::get('/services/roadside-battery-assistance', function () {
    return view('services');
})->name('roadside-battery-assistance');


Route::get('/about-us', function () {
    return view('about'); // About Us page view
})->name('aboutus');

Route::get('/services', function () {
    return view('services'); // Services page view
})->name('services');

Route::get('/stores', function () {
    return view('contact'); // Contact Us page view
})->name('contact');

Route::get('/blog', function () {
    return view('blog'); // Blog page view
})->name('blog');

Route::get('/amc-plans', function () {
    return view('amc-plans'); // AMC Plans page view
})->name('amc-plans');

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard')->middleware('auth');

// Profile
Route::get('/profile', [AuthController::class, 'profile'])->name('profile')->middleware('auth');

// Admin Login
Route::get('/admin/login', [AuthController::class, 'showLoginForm'])->middleware('guest')->name('user.login');
Route::post('/admin/login', [AuthController::class, 'login'])->middleware('guest')->name('login');

// Register
Route::get('/admin/register', [AuthController::class, 'showRegisterForm'])->middleware('guest')->name('user.register');
Route::post('admin/register', [AuthController::class, 'register'])->middleware('guest')->name('register');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');

// Forgot Password
Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');

// Reset Password
Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');

// Admin - Customers
Route::get('admin/customers', [CustomerController::class, 'showCustomersList'])->name('customers.list');

//Admin - Ajax - Customer status(is_approve)
Route::post('/admin/customer/status/update', [CustomerController::class, 'customerStatusUpdate'])->name('customer.status.update');

use Illuminate\Support\Facades\Artisan;
Route::get('/clear', function () {
    try {
        Illuminate\Support\Facades\Artisan::call('route:clear');
        Artisan::call('optimize:clear');
        Artisan::call('config:clear');
        Artisan::call('cache:clear');
        Artisan::call('view:clear');
        return redirect()->route('home');
    } catch (\Exception $e) {
        return 'An error occurred: ' . $e->getMessage();
    }
})->name('clear.cache');
