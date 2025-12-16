<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PartitionController;
use App\Http\Controllers\ProfileController;

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');

    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/partitions/create', [PartitionController::class, 'create'])->name('partitions.create');
    Route::post('/partitions', [PartitionController::class, 'store'])->name('partitions.store');

    Route::get('/partitions/{partition}/edit', [PartitionController::class, 'edit'])->name('partitions.edit');
    Route::put('/partitions/{partition}', [PartitionController::class, 'update'])->name('partitions.update');

    Route::delete('/partitions/{partition}', [PartitionController::class, 'destroy'])->name('partitions.destroy');
});

Route::get('/', [PartitionController::class, 'index'])->name('accueil');

Route::view('/a-propos', 'statics.apropos')->name('apropos');
Route::view('/contact', 'statics.contact')->name('contact');

Route::get('/partitions', [PartitionController::class, 'index'])->name('partitions.index');

Route::get('/partitions/{partition}', [PartitionController::class, 'show'])->name('partitions.show');

Route::get('/partitions/{partition}/download', [PartitionController::class, 'download'])->name('partitions.download');
