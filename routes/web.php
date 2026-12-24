<?php

use App\Http\Controllers\SeoController;
use Illuminate\Support\Facades\Route;

Route::livewire('/', 'pages::home')->name('home');
Route::livewire('/home2', 'pages::home2')->name('home2');
Route::livewire('/about', 'pages::about')->name('about');
Route::livewire('/press', 'pages::press')->name('press');
Route::livewire('/gallery', 'pages::gallery')->name('gallery');
Route::livewire('/certificates', 'pages::certificates')->name('certificates');
Route::livewire('/contact', 'pages::contact')->name('contact');

Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/llms.txt', [SeoController::class, 'llms'])->name('llms');
