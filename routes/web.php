<?php

use Illuminate\Support\Facades\Route;

use App\Livewire\Search;
use App\Http\Controllers\TestController;
use App\Http\Controllers\BrokerController;

Route::get('/', Search::class)->name('index');
Route::view('/how-to', 'how-to')->name('how-to');
Route::view('/about', 'about')->name('about');
Route::view('/tos', 'tos')->name('tos');
Route::view('/privacy', 'privacy')->name('privacy');

// test mail views
if (app()->environment('local')) {
    Route::get('/test', [TestController::class, 'test'])->name('test');

}

Route::get('/broker/{broker:slug}', [BrokerController::class, 'show'])->name('broker.show');



