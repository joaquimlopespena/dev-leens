<?php

declare(strict_types=1);

use App\Http\Controllers\DeveloperController;
use Illuminate\Support\Facades\Route;

use Livewire\Volt\Volt;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('developers.index');
    }

    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    Volt::route('waiting-authorization', 'pages.auth.waiting-authorization')
        ->name('waiting-authorization');

    Route::middleware('authorized')->group(function () {
        Route::get('/dashboard', fn () => redirect()->route('developers.index'))->name('dashboard');
        Route::resource('developers', DeveloperController::class)->only(['index']);
        Route::view('profile', 'profile')->name('profile');
    });
});

require __DIR__.'/auth.php';
