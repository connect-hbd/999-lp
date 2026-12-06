<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Frontend\CheckEligibilityController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\FrontendController;
use App\SEO\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

//Routes
Route::get('register', [AuthController::class, 'showRegister'])->name('register');
Route::post('register', [AuthController::class, 'register'])->name('register');
Route::get('/signup', function () {
    return view('backend.pages.auth.signup');
})->name('signup');

Route::get('/generate-sitemap', [SitemapController::class, 'generate']);

//static pages
Route::get('/', [FrontendController::class, 'homePage'])->name('home');


Route::post('/inquiry-us', [ContactController::class, 'store'])->name('contact.store');

Route::post('/eligibility/submit', [CheckEligibilityController::class, 'submit'])
    ->name('eligibility.submit');


