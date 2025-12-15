<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PartitionController;


Route::view('/', 'statics.accueil')->name('accueil');
Route::view('/a-propos', 'statics.apropos')->name('apropos');
Route::view('/contact', 'statics.contact')->name('contact');
Route::view('/partitions', 'partitions')->name('partitions');

Route::get('/partitions', [PartitionController::class, 'index'])->name('partitions');

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');

    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});
