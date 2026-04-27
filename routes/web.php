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
