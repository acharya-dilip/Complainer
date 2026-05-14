<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('create');
})->name('create');

Route::get('/retrieve', function(){
    return view('retrieve');
})->name('retrieve');





Route::post('/posts', [
    \App\Http\Controllers\ComplainPostController::class, 'store'
])->name('posts.store');

Route::post('/retrieve/post', [
    \App\Http\Controllers\ComplainPostController::class, 'search'
])->name('posts.search');

Route::post('/retrieve/post',function(){
    return view('retrieve');
});

Route::get('/posts',function(){
    return view('create');
})->name('posts.index');




