<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Developer\DashboardController
    as DeveloperDashboardController;
use App\Http\Controllers\Admin\DashboardController
    as AdminDashboardController;
use App\Http\Controllers\Developer\ApplicationController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware('auth')->group(function () {

    // Redirect users to their respective dashboards.
    Route::get('/dashboard', function () {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->isDeveloper()) {
            return redirect()->route('developer.dashboard');
        }

        abort(403, 'Unknown user role.');
    })->name('dashboard');

    // Developer routes
    Route::middleware('role:developer')
        ->prefix('developer')
        ->name('developer.')
        ->group(function () {

            Route::get(
                '/dashboard',
                [DeveloperDashboardController::class, 'index']
            )->name('dashboard');

            Route::get(
                '/applications/new',
                [ApplicationController::class, 'selectCategory']
            )->name('applications.select-category');

            Route::get(
                '/applications/create/{category}',
                [ApplicationController::class, 'create']
            )->name('applications.create');

        });

    // CODL Admin routes
    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            Route::get(
                '/dashboard',
                [AdminDashboardController::class, 'index']
            )->name('dashboard');

        });
});
