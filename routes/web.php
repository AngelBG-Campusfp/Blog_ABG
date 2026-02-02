<?php

use App\Models\Post;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/posts');
});

Route::get('/posts', function () {
    // eager loading: autor y comentarios
    $posts = Post::with(['user', 'comments'])
        ->latest()
        ->take(20)
        ->get();

    return view('posts_list', compact('posts'));
});
