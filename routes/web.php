<?php

use Illuminate\Support\Facades\Route;

use App\Livewire\Search;

Route::get('/', Search::class)->name('index');
Route::view('/how-to', 'how-to')->name('how-to');
Route::view('/about', 'about')->name('about');
Route::view('/tos', 'tos')->name('tos');
Route::view('/privacy', 'privacy')->name('privacy');




