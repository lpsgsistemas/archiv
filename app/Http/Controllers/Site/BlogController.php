<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Cow\Blog\Models\Post;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $highlights = Post::whereStatus(true)
            ->where('start_date', '<', now())
            ->orderBy('start_date', 'DESC')
            ->limit(3)
            ->get();

        return view('site.blog.index', compact('highlights'));
    }

    public function show(Request $request, Post $post)
    {
        $related = $post
            ->related()
            ->limit(6)
            ->get();

        return view('site.blog.show', compact('post', 'related'));
    }
}
