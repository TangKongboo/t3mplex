<?php

namespace App\Http\Controllers;
use App\Models\Post;

use Illuminate\Http\Request;

class PostController extends Controller
{
    //
    public function index()
    {
    $posts = Post::where('is_published', true)
        ->orderByDesc('published_at')
        ->paginate(9);

    return view('posts.index', compact('posts'));
    }
}
