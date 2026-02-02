<?php

namespace App\Http\Controllers;

use App\Models\CommentIG;
use App\Models\PostIG;
use App\Models\UserIG;
use Illuminate\View\View;

class BlogControllerIG extends Controller
{
    public function index(): View
    {
        $posts = PostIG::with(['user', 'comments'])
            ->latest('published_at')
            ->get();

        $postCount = PostIG::count();
        $commentCount = CommentIG::count();
        $topUsers = UserIG::withCount('posts')
            ->orderByDesc('posts_count')
            ->take(5)
            ->get();

        return view('blogIG', [
            'posts' => $posts,
            'postCount' => $postCount,
            'commentCount' => $commentCount,
            'topUsers' => $topUsers,
        ]);
    }
}