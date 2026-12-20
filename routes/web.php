<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RecipeController;

Route::get('/', function () {
    return view('pages/index');
});

Route::get('/find', function(){
    return view('pages/find-recipe');
});


Route::get('/saved', [RecipeController::class, 'fetchRecipes']);

Route::post('/generate-recipe', [RecipeController::class, 'generate']);

Route::post('/save-recipe', [RecipeController::class, 'save']);

Route::delete('/delete-recipe/{id}', [RecipeController::class, 'delete']);

Route::get('/recipe/{id}', [RecipeController::class, 'view']);
