<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Admin\DashboardController;

Route::get('/', [PageController::class, 'home']);

Route::middleware(['auth'])
  ->prefix('admin')
  ->group(function () {
    Route::get('/', DashboardController::class)
      ->name('admin.dashboard');
  });


  Route::middleware(['auth'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('pages', \App\Http\Controllers\Admin\PageController::class);
    });


    Route::get('/{slug}', [\App\Http\Controllers\PageController::class, 'show'])
    ->name('pages.show');