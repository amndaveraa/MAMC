<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Developer\ApplicationController;
use App\Http\Controllers\Developer\LearningDesignController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\ApplicationPdfController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\EvidenceController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware('auth')->group(function () {

    // Shared PDF Export (accessible to authenticated Developer owner / CODL Admin)
    Route::get('/applications/{application}/pdf', [ApplicationPdfController::class, 'download'])
        ->name('applications.pdf');

    // Redirect users to their respective dashboards.
    Route::get('/dashboard', function () {
        $user = auth()->user();

        if ($user->isCodlAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->isDeveloper()) {
            return redirect()->route('developer.dashboard');
        }

        abort(403, 'Unknown user role.');
    })->name('dashboard');

    Route::get('/profile', [PageController::class, 'profile'])->name('profile');
    Route::get('/history', [PageController::class, 'history'])->name('history');
    Route::get('/reports', [PageController::class, 'reports'])->name('reports');

    Route::get('/notifications', [PageController::class, 'notifications'])->name('notifications');
    Route::get('/applications/{application}/timeline', [PageController::class, 'timeline'])->name('timeline');

    Route::get('/applications/{application}/evidence', [EvidenceController::class, 'index'])->name('evidence.index');
    Route::post('/applications/{application}/evidence', [EvidenceController::class, 'store'])->name('evidence.store');
    Route::get('/applications/{application}/evidence/{file}', [EvidenceController::class, 'download'])->name('evidence.download');
    Route::delete('/applications/{application}/evidence/{file}', [EvidenceController::class, 'destroy'])->name('evidence.destroy');

    // Developer routes
    Route::middleware('role:developer')
        ->prefix('developer')
        ->name('developer.')
        ->group(function () {

            Route::redirect('/dashboard', '/developer/applications')
                ->name('dashboard');

            Route::prefix('applications')
                ->name('applications.')
                ->group(function () {
                    Route::get('/', [ApplicationController::class, 'index'])->name('index');
                    Route::get('/new', [ApplicationController::class, 'selectCategory'])->name('select-category');
                    Route::get('/create/{category}', [ApplicationController::class, 'create'])->name('create');
                    Route::post('/create/{category}', [ApplicationController::class, 'store'])->name('store');
                    Route::get('/{application}/edit', [ApplicationController::class, 'edit'])->name('edit');
                    Route::put('/{application}', [ApplicationController::class, 'update'])->name('update');
                    Route::post('/{application}/submit', [ApplicationController::class, 'submit'])->name('submit');
                    Route::delete('/{application}', [ApplicationController::class, 'destroy'])->name('destroy');

                    Route::get('/{application}/learning-design/{step}', [LearningDesignController::class, 'edit'])
                        ->name('learning-design.edit');
                    Route::put('/{application}/learning-design/{step}', [LearningDesignController::class, 'save'])
                        ->name('learning-design.save');
                });
        });

    // CODL Admin routes
    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            Route::redirect('/dashboard', '/admin/reviews')
                ->name('dashboard');
        });

    Route::middleware('codl.admin')
        ->prefix('admin/reviews')
        ->name('admin.reviews.')
        ->group(function () {

            Route::get('/', [ReviewController::class, 'index'])->name('index');
            Route::get('/export', [ReviewController::class, 'exportCsv'])->name('export');
            Route::get('/{application}', [ReviewController::class, 'show'])->name('show');
            Route::post('/{application}', [ReviewController::class, 'store'])->name('store');
        });
});