<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Gallery;
use Illuminate\Support\Str;

class PostController extends Controller
{
    /**
     * Display a listing of posts.
     */
    public function index()
    {
        $query = Post::published()->with('author');

        // Filter by category
        if (request('category')) {
            $query->where('category', request('category'));
        }

        // Search
        if (request('search')) {
            $query->search(request('search'));
        }

        $posts = $query->latest('published_at')->paginate(9)->withQueryString();

        // Get categories for filter
        $categories = Post::published()->distinct()->pluck('category')->filter()->sort()->values();

        $seo = [
            'title' => 'Tin tức & Kiến thức - ' . config('app.name'),
            'meta_description' => 'Cập nhật tin tức, kiến thức chăm sóc thú cưng, dinh dưỡng, lịch tiêm phòng từ chuyên gia thú y tại ' . config('app.name') . '.',
            'meta_keywords' => 'tin tức thú cưng, kiến thức chăm sóc chó mèo, dinh dưỡng thú cưng, lịch tiêm phòng, blog thú y',
            'og_image' => asset('images/og-blog.jpg'),
        ];

        return view('posts.index', compact('posts', 'categories', 'seo'));
    }

    /**
     * Display the specified post.
     */
    public function show(Post $post)
    {
        if ($post->status !== 'published' || ($post->published_at && $post->published_at->isFuture())) {
            abort(404);
        }

        // Increment views
        $post->incrementViews();

        // Related posts (same category, exclude current)
        $relatedPosts = Post::published()
            ->where('category', $post->category)
            ->where('id', '!=', $post->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        $seo = [
            'title' => $post->meta_title ?? $post->title . ' - ' . config('app.name'),
            'meta_description' => $post->meta_description ?? $post->excerpt ?? Str::limit(strip_tags($post->content), 160),
            'meta_keywords' => $post->meta_keywords ?? $post->category . ', ' . $post->title,
            'og_image' => $post->thumbnail ? asset('storage/' . $post->thumbnail) : asset('images/og-default.jpg'),
            'og_type' => 'article',
            'canonical_url' => route('posts.show', $post->slug),
        ];

        return view('posts.show', compact('post', 'relatedPosts', 'seo'));
    }
}