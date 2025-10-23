<?php

use Illuminate\Support\Facades\Route;
use Modules\Expenses\Http\Controllers\HomeController;

// use Illuminate\Support\Facades\View;

// View::addNamespace('blog', base_path('Modules/Blog/Resources/views'));


Route::get('/blog', [HomeController::class, 'index']);
Route::get('/test', function(){
    return 'hello ';
});