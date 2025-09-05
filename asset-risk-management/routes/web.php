<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return redirect('/dashboard');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/assets', function () {
    return view('assets.index');
})->name('assets.index');

Route::get('/risks', function () {
    return view('risks.index');
})->name('risks.index');

Route::get('/maintenance', function () {
    return view('maintenance.index');
})->name('maintenance.index');

Route::get('/reports', function () {
    return view('reports.index');
})->name('reports.index');

Route::get('/settings', function () {
    return view('settings.index');
})->name('settings.index');
