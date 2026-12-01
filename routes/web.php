<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages/index');
});

Route::get('/find', function(){
    return view('pages/find-recipe');
});


Route::get('/saved', function(){
    return view('pages/saved-recipes');
});
