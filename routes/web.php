<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PartitionController;


Route::get('/', [PartitionController::class, 'index'])->name('accueil');

Route::view('/a-propos', 'statics.apropos')->name('apropos');
Route::view('/contact', 'statics.contact')->name('contact');

Route::get('/partitions', [PartitionController::class, 'index'])->name('partitions');
