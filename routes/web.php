<?php

use Illuminate\Support\Facades\Route;


Route::view('/', 'statics.accueil')->name('accueil');
Route::view('/a-propos', 'statics.apropos')->name('apropos');
Route::view('/contact', 'statics.contact')->name('contact');
Route::view('/partitions', 'partitions')->name('partitions');

