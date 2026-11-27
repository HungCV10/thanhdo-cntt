<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;

/**
 * PostController – Xử lý trang tin tức & sự kiện
 */
class PostController extends Controller
{
    // Danh sách bài viết: GET /tin-tuc
    public function index()
    {
        $search = request('q');

        $posts = Post::with(['category', 'author'])
            ->published()
            ->when($search, function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('excerpt', 'like', "%{$search}%");
                });
            })
            ->latest('published_at')
            ->paginate(6)
            ->withQueryString();

        $categories = Category::withCount(['posts' => fn($q) => $q->published()])
            ->orderBy('sort_order')
            ->get();

        $featuredPost = Post::with(['category', 'author'])
            ->published()
            ->featured()
            ->latest('published_at')
            ->first();

        return view('pages.posts.index', compact('posts', 'categories', 'featuredPost'));
    }

    // Lọc theo danh mục: GET /tin-tuc/danh-muc/{slug}
    public function byCategory(string $slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();

        $posts = Post::with(['category', 'author'])
            ->published()
            ->where('category_id', $category->id)
            ->latest('published_at')
            ->paginate(6)
            ->withQueryString();

        $categories = Category::withCount(['posts' => fn($q) => $q->published()])
            ->orderBy('sort_order')
            ->get();

        return view('pages.posts.index', compact('posts', 'categories', 'category'));
    }

    // Chi tiết bài viết: GET /tin-tuc/{slug}
    public function show(string $slug)
    {
        $post = Post::with(['category', 'author'])
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        // Tăng lượt xem
        $post->increment('view_count');

        // Bài viết liên quan (cùng danh mục)
        $relatedPosts = Post::with('category')
            ->published()
            ->where('category_id', $post->category_id)
            ->where('id', '!=', $post->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('pages.posts.show', compact('post', 'relatedPosts'));
    }
}
