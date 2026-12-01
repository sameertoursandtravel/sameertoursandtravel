<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\VacancyController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::view('/about-us', 'pages.about')->name('about');
Route::view('/services', 'pages.services')->name('services');

Route::get('/current-vacancies', [VacancyController::class, 'index'])->name('vacancies');
Route::get('/current-vacancies/{vacancy:slug}', [VacancyController::class, 'show'])->name('vacancies.show');

Route::view('/success-stories', 'pages.success-stories')->name('success-stories');
Route::view('/contact-us', 'pages.contact')->name('contact');

Route::view('/privacy-policy', 'pages.legal.privacy')->name('privacy');
Route::view('/terms-and-conditions', 'pages.legal.terms')->name('terms');
Route::view('/disclaimer', 'pages.legal.disclaimer')->name('disclaimer');
Route::view('/service-and-fee-policy', 'pages.legal.fees')->name('fees');

Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
