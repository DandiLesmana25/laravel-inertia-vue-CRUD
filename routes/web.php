<?php

use App\Models\Post;
use Inertia\Inertia;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Route;






Route::get('/', function () {
    return Inertia::render('Home');
});

