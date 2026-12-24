<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Support\BlogPhoto;
use App\Support\DiscoverArushaGuide;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::where('slug', '!=', 'discover-arusha')->latest();

        if ($request->has('category')) {
            $query->where('category', $request->category);
        }

        $posts = $query->paginate(6)->withQueryString();
        $categories = Post::select('category')->distinct()->whereNotNull('category')->get();

        $guide = DiscoverArushaGuide::load();
        return view('blog.index', compact('posts', 'categories', 'guide'));
    }

    public function show($slug)
    {
        // Editorial guide: the interactive local-experience planner is maintained in version control.
        if ($slug === 'discover-arusha') {
            return view('blog.discover-arusha', ['guide' => DiscoverArushaGuide::load()]);
        }

        $post = Post::where('slug', $slug)->with(['comments' => function($query) {
            $query->where('is_approved', true)->latest();
        }])->firstOrFail();
        
        // A visit changes the view count, not the article publication metadata.
        Post::withoutTimestamps(fn () => $post->increment('views'));
        
        $relatedPosts = Post::where('category', $post->category)
            ->where('slug', '!=', 'discover-arusha')
            ->where('id', '!=', $post->id)
            ->limit(3)
            ->get();

        return view('blog.show', compact('post', 'relatedPosts'));
    }

    public function media(string $filename)
    {
        return BlogPhoto::response($filename);
    }

    public function comment(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'comment' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        $post = Post::findOrFail($id);
        $post->comments()->create($request->only(['name', 'email', 'comment', 'rating']));

        return back()->with('success', 'Your comment has been submitted and is awaiting approval.');
    }
}
