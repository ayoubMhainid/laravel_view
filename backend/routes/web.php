<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');   // <= UTILISE ta vue home.blade.php
});

require __DIR__.'/auth.php';
