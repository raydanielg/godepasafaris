<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\SiteSetting;
use App\Support\BlogPhoto;
use App\Support\DiscoverArushaGuide;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BlogPostController extends Controller
{
    public function posts()
    {
        $posts = Post::where('slug', '!=', 'discover-arusha')->latest()->paginate(10);
        $guide = DiscoverArushaGuide::load();

        return view('admin.posts.index', compact('posts', 'guide'));
    }

    public function createPost()
    {
        return view('admin.posts.create');
    }

    public function storePost(Request $request)
    {
        $data = $this->postData($request);
        $slug = Str::slug($data['title']);
        if ($slug === '' || strlen($slug) > 255 || $slug === 'discover-arusha' || Post::where('slug', $slug)->exists()) {
            throw ValidationException::withMessages(['title' => 'Choose a title that gives this article a unique URL. The Discover Arusha URL is reserved for the interactive guide.']);
        }
        $data['slug'] = $slug;
        Post::create($data + $this->postImage($request));

        return redirect()->route('admin.posts')->with('success', 'Blog post created successfully.');
    }

    public function editPost(Post $post)
    {
        return view('admin.posts.edit', compact('post'));
    }

    public function updatePost(Request $request, Post $post)
    {
        // Editing a title must not break an indexed article URL or old links.
        $post->update($this->postData($request) + $this->postImage($request));

        return redirect()->route('admin.posts')->with('success', 'Blog post updated successfully.');
    }

    public function deletePost(Post $post)
    {
        $post->delete();

        return back()->with('success', 'Blog post deleted successfully.');
    }

    public function uploadEditorImage(Request $request)
    {
        $request->validate(['file' => 'required|'.BlogPhoto::RULE]);
        $path = BlogPhoto::store($request->file('file'));

        return response()->json(['location' => '/'.$path]);
    }

    private function postData(Request $request): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'summary' => 'required|string|max:6000',
            'content' => 'required|string|max:125000',
            'category' => 'required|string|max:255',
            'image' => 'nullable|'.BlogPhoto::RULE,
        ]);
        unset($data['image']);

        return $data;
    }

    private function postImage(Request $request): array
    {
        return $request->hasFile('image')
            ? ['image' => BlogPhoto::store($request->file('image'))]
            : [];
    }

    public function editGuide()
    {
        return view('admin.posts.discover-arusha', [
            'guide' => DiscoverArushaGuide::load(),
            'textFields' => collect(config('discover_arusha.text_fields'))->groupBy('group', true),
            'photoFields' => config('discover_arusha.photo_fields'),
        ]);
    }

    public function updateGuide(Request $request)
    {
        $textFields = config('discover_arusha.text_fields');
        $photoFields = config('discover_arusha.photo_fields');
        $textKeys = implode(',', array_keys($textFields));
        $photoKeys = implode(',', array_keys($photoFields));
        $rules = [
            'text' => 'sometimes|array:'.$textKeys,
            'photos' => 'sometimes|array:'.$photoKeys,
            'alt' => 'sometimes|array:'.$photoKeys,
            'reset' => 'sometimes|array:'.$photoKeys,
        ];
        foreach ($textFields as $key => $field) {
            $rules['text.'.$key] = 'sometimes|required|string|max:'.$field['max'];
        }
        foreach ($photoFields as $key => $field) {
            $rules['photos.'.$key] = 'nullable|'.BlogPhoto::RULE;
            $rules['alt.'.$key] = 'sometimes|required|string|max:300';
            $rules['reset.'.$key] = 'sometimes|boolean';
        }
        $data = $request->validate($rules);
        $overrides = DiscoverArushaGuide::load()->overrides();
        foreach ($data['text'] ?? [] as $key => $value) {
            if ($value === $textFields[$key]['default']) {
                unset($overrides['text'][$key]);
            } else {
                $overrides['text'][$key] = $value;
            }
        }
        foreach ($photoFields as $key => $field) {
            if ($request->hasFile('photos.'.$key)) {
                $overrides['photos'][$key] = BlogPhoto::store($request->file('photos.'.$key));
            } elseif (!empty($data['reset'][$key])) {
                unset($overrides['photos'][$key], $overrides['alt'][$key]);
                continue;
            }
            if (isset($data['alt'][$key])) {
                $overrides['alt'][$key] = $data['alt'][$key];
            }
        }
        // One small JSON value keeps the page's content and photo selections together.
        // Original media and previous uploaded files remain intact; no destructive delete.
        $payload = json_encode($overrides, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        if (strlen($payload) > 60000) {
            throw ValidationException::withMessages(['text' => 'The guide text is too long. Please shorten the updated sections.']);
        }
        SiteSetting::set(DiscoverArushaGuide::SETTING_KEY, $payload, 'blog');

        return redirect()->route('admin.posts.guide.edit')->with('success', 'Discover Arusha updated successfully.');
    }
}
