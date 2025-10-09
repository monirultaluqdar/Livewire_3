<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return 'Main Page';
});

Route::fallback(function () {
    return '404 Not Found. <a href="/">Go to Main Page</a>';
});

Route::get('/xxx', function () {
    return 'Contact Page';
})->name('hello'); 

Route::get('/hallo', function () {
    return redirect()->route('hello');
});

Route::get('/about/{name}', function () {
    return 'About Page';
});
