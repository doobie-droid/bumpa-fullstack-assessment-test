<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return '0K';
});

Route::view('/documentation', 'docs');
