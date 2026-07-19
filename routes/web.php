<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/ai-chat', function () {
    return view('ai-chat');  
})->name('ai.chat');
