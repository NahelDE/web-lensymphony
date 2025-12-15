<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PartitionController;


Route::view('/', 'statics.accueil')->name('accueil');
Route::view('/a-propos', 'statics.apropos')->name('apropos');
Route::view('/contact', 'statics.contact')->name('contact');
Route::view('/partitions', 'partitions')->name('partitions');

Route::get('/partitions', [PartitionController::class, 'index'])->name('partitions');
Route::get('/test-auth-layout', function () {return view('auth.login');});
