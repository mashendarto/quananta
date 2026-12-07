<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Status;
use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BlogPostController extends Controller
{
    public function index()
    {
        $blogPosts = BlogPost::with('author')->ordered()->paginate(15);

        return view('admin.blog-posts.index', compact('blogPosts'));
    }

    public function create()
    {
        return view('admin.blog-posts.create-edit', [
            'blogPost' => null,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:blog_posts,slug',
            'excerpt' => 'nullable|string',
            'content' => 'nullable|array',
            'tags' => 'nullable|array',
            'tags.*' => 'string|max:100',
            'category' => 'nullable|string|max:255',
            'status' => ['nullable', Rule::enum(Status::class)],
            'published_at' => 'nullable|date|before_or_now',
        ]);

        $validated['author_id'] = auth()->id();

        $blogPost = BlogPost::create($validated);

        return redirect()->route('admin.blog-posts.index')
            ->with('success', 'Postingan blog berhasil dibuat.');
    }

    public function show(BlogPost $blogPost)
    {
        $blogPost->load('author');

        return view('admin.blog-posts.show', compact('blogPost'));
    }

    public function edit(BlogPost $blogPost)
    {
        return view('admin.blog-posts.create-edit', compact('blogPost'));
    }

    public function update(Request $request, BlogPost $blogPost)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:blog_posts,slug,'.$blogPost->id,
            'excerpt' => 'nullable|string',
            'content' => 'nullable|array',
            'tags' => 'nullable|array',
            'tags.*' => 'string|max:100',
            'category' => 'nullable|string|max:255',
            'status' => ['nullable', Rule::enum(Status::class)],
            'published_at' => 'nullable|date|before_or_now',
        ]);

        $blogPost->update($validated);

        return redirect()->route('admin.blog-posts.index')
            ->with('success', 'Postingan blog berhasil diperbarui.');
    }

    public function destroy(BlogPost $blogPost)
    {
        // Delete featured image media if exists
        if ($blogPost->hasMedia('featured_image')) {
            $blogPost->clearMediaCollections('featured_image');
        }

        $blogPost->delete();

        return redirect()->route('admin.blog-posts.index')
            ->with('success', 'Postingan blog berhasil dihapus.');
    }
}
