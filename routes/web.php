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

Route::post('/retrieve/post/{post}/solve', [
    \App\Http\Controllers\ComplainPostController::class, 'solve'
])->name('retrieve.post.solve');

Route::delete('/retrieve/post/{post}', [
    \App\Http\Controllers\ComplainPostController::class, 'destroy'
])->name('retrieve.post.destroy');

Route::post('/retrieve/post', [
    \App\Http\Controllers\ComplainPostController::class, 'search'
])->name('posts.search');

Route::get('/retrieve/post',function(){
    return view('retrieve');
})->name('retrieve.index');

Route::get('/posts',function(){
    return view('create');
})->name('posts.index');




