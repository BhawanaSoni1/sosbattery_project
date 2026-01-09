<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;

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


Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');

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
