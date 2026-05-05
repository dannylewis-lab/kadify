<?php

use App\Http\Controllers\FrontendController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});


Route::get('/home', [FrontendController::class, 'home'])->name('Home');

Route::get('/about', [FrontendController::class, 'about'])->name('About');

Route::get('/contact', [FrontendController::class, 'contact'])->name('Contact');

Route::get('/service', [FrontendController::class, 'service'])->name('Service');

Route::get('/project', [FrontendController::class, 'project'])->name('Project');
