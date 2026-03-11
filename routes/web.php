<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EnclosureController;
use App\Http\Controllers\AnimalController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('enclosures.tasks');
});

Route::middleware('auth')->group(function () {
    Route::resource('/enclosures', EnclosureController::class);
    Route::get('/tasks', [EnclosureController::class, 'tasks'])->name('enclosures.tasks');

    Route::get('/animals/archive', [AnimalController::class, 'archive'])->name('animals.archive');
    Route::post('/animals/archive/restore/{animal}', [AnimalController::class, 'restore'])->where('animal', '[0-9]+')->name('animals.restore');
    Route::resource('/animals', AnimalController::class);
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
