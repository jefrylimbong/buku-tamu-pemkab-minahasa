<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/secure-avatar/{path}', function (string $path) {
    abort_if(str_contains($path, '..'), 403);

    abort_if(!Storage::disk('local')->exists($path), 404);

    return Storage::disk('local')->response($path);
})
    ->middleware(['auth'])
    ->where('path', '.*')
    ->name('secure-avatar');
