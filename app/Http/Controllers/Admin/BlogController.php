<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    public function index(): View
    {
        $posts = BlogPost::query()->orderByDesc('created_at')->paginate(15);

        return view('admin.blog.index', compact('posts'));
    }

    public function create(): View
    {
        return view('admin.blog.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'summary' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'read_time' => ['nullable', 'string', 'max:20'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:5120'],
            'image_url' => ['nullable', 'string', 'max:255'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('blog', 'public');
            $validated['image_url'] = 'storage/' . $path;
        }
        unset($validated['image']);

        $validated['slug'] = Str::slug($validated['title']);
        $validated['is_published'] = $request->boolean('is_published', true);
        $validated['published_at'] = now();

        BlogPost::create($validated);

        return redirect()->route('admin.blog.index')->with('status', 'Blog yazısı başarıyla yayınlandı.');
    }

    public function edit(BlogPost $blog): View
    {
        return view('admin.blog.edit', ['post' => $blog]);
    }

    public function update(Request $request, BlogPost $blog): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'summary' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'read_time' => ['nullable', 'string', 'max:20'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:5120'],
            'image_url' => ['nullable', 'string', 'max:255'],
            'remove_image' => ['nullable', 'boolean'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        if ($request->hasFile('image')) {
            if ($blog->image_url && str_starts_with($blog->image_url, 'storage/blog/')) {
                $oldPath = str_replace('storage/', '', $blog->image_url);
                Storage::disk('public')->delete($oldPath);
            }
            $path = $request->file('image')->store('blog', 'public');
            $validated['image_url'] = 'storage/' . $path;
        } elseif ($request->boolean('remove_image')) {
            if ($blog->image_url && str_starts_with($blog->image_url, 'storage/blog/')) {
                $oldPath = str_replace('storage/', '', $blog->image_url);
                Storage::disk('public')->delete($oldPath);
            }
            $validated['image_url'] = null;
        } elseif ($request->filled('image_url')) {
            $validated['image_url'] = $request->input('image_url');
        }

        unset($validated['image'], $validated['remove_image']);

        $validated['is_published'] = $request->boolean('is_published', true);

        $blog->update($validated);

        return redirect()->route('admin.blog.index')->with('status', 'Blog yazısı güncellendi.');
    }

    public function toggle(BlogPost $blog): RedirectResponse
    {
        $blog->update(['is_published' => ! $blog->is_published]);

        return back()->with('status', 'Yazı yayın durumu değiştirildi.');
    }

    public function destroy(BlogPost $blog): RedirectResponse
    {
        $blog->delete();

        return redirect()->route('admin.blog.index')->with('status', 'Blog yazısı silindi.');
    }
}
