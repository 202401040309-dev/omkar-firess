<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiteController;
Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/company', [SiteController::class, 'about'])->name('about');
Route::get('/services', [SiteController::class, 'services'])->name('services');
Route::get('/systems', [SiteController::class, 'systems'])->name('systems');
Route::get('/experience', [SiteController::class, 'experience'])->name('experience');
Route::get('/contact', [SiteController::class, 'contact'])->name('contact');
Route::post('/enquiry', [SiteController::class, 'enquiry'])->name('enquiry');
