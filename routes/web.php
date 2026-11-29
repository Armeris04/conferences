


<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ConferencesController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocaleController;
use Illuminate\Support\Facades\Route;

Route::post('/locale', [LocaleController::class, 'update'])->name('locale.update');

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('conferences.index');
    }

    return redirect()->route('login.form');
});
// Route::get('/conferences/index', [ConferencesController::class, 'index'])->name('conferences.index');
// Route::get('/home', [HomeController::class, 'index'])->name('home');
// Route::get('/contact', [HomeController::class, 'contact'])->name('conferences.contacts');

// Route::resource('conferences', ConferencesController::class)->only(['index', 'show']);

Route::get('conferences', [ConferencesController::class, 'index'])->name('conferences.index');


// Route::get('/conferences/show', [ConferencesController::class, 'show'])->name('conferences.show');

Route::middleware('auth')->group(function () {
    Route::get('/conferences/create', [ConferencesController::class, 'create'])
        ->name('conferences.create');
    Route::post('/conferences', [ConferencesController::class, 'store'])
        ->name('conferences.store');
    Route::get('/conferences/{conference}/edit', [ConferencesController::class, 'edit'])
        ->name('conferences.edit');
    Route::put('/conferences/{conference}', [ConferencesController::class, 'update'])
        ->name('conferences.update');
    Route::patch('/conferences/{conference}', [ConferencesController::class, 'update']);
    Route::delete('/conferences/{conference}', [ConferencesController::class, 'destroy'])
        ->name('conferences.destroy');
});

Route::get('conferences/{conference}', [ConferencesController::class, 'show'])->name('conferences.show');

/* daisyUI, BoostLaravel */

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login.form');
Route::post('/login', [LoginController::class, 'login'])->name('login');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
