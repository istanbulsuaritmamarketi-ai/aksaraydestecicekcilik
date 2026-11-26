<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request): View
    {
        $query = BlogPost::query()->published();

        if ($request->filled('kategori')) {
            $query->where('category', $request->input('kategori'));
        }

        if ($request->filled('q')) {
            $term = '%' . trim($request->input('q')) . '%';
            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', $term)
                    ->orWhere('summary', 'like', $term)
                    ->orWhere('content', 'like', $term);
            });
        }

        $posts = $query->paginate(9)->withQueryString();
        $categories = BlogPost::query()->where('is_published', true)->distinct()->pluck('category');

        return view('storefront.blog.index', compact('posts', 'categories'));
    }

    public function show(string $slug): View
    {
        $post = BlogPost::query()->published()->where('slug', $slug)->firstOrFail();
        $post->increment('view_count');

        $relatedPosts = BlogPost::query()
            ->published()
            ->where('id', '!=', $post->id)
            ->where('category', $post->category)
            ->take(3)
            ->get();

        if ($relatedPosts->isEmpty()) {
            $relatedPosts = BlogPost::query()
                ->published()
                ->where('id', '!=', $post->id)
                ->take(3)
                ->get();
        }

        $featuredProducts = Product::query()
            ->active()
            ->with(['category', 'images'])
            ->take(4)
            ->get();

        return view('storefront.blog.show', compact('post', 'relatedPosts', 'featuredProducts'));
    }
}
