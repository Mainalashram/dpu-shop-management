<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\SavesCoverImage;
use App\Http\Requests\Shop\SaveProductRequest;
use App\Models\Category;
use App\Models\Post;

class AdminPostsController extends Controller
{
    use SavesCoverImage;

    public function index()
    {
        $this->authorize('show-post', Post::class);

        $posts = Post::with('category', 'user')->latest('id')->paginate(12);

        return view('posts.list', compact('posts'));
    }

    public function create()
    {
        $this->authorize('create-post', Post::class);

        $categories = Category::orderBy('title')->get();

        return view('posts.create', compact('categories'));
    }

    public function store(SaveProductRequest $request)
    {
        $this->authorize('create-post', Post::class);

        $post = new Post($request->validated());
        $post->user_id = $request->user()->id;
        $this->saveCoverImage($post, $request->file('cover_image'));
        $post->save();

        $this->flashMessage('check', 'Post successfully added!', 'success');

        return redirect()->route('posts.index');
    }

    public function edit(Post $post)
    {
        $this->authorize('edit-post', Post::class);

        $categories = Category::orderBy('title')->get();

        return view('posts.edit', compact('post', 'categories'));
    }

    public function update(SaveProductRequest $request, Post $post)
    {
        $this->authorize('edit-post', Post::class);

        $post->fill($request->validated());
        $this->saveCoverImage($post, $request->file('cover_image'));
        $post->save();

        $this->flashMessage('check', 'Post updated successfully!', 'success');

        return redirect()->route('posts.index');
    }

    public function destroy(Post $post)
    {
        $this->authorize('destroy-post', Post::class);

        $post->delete();

        $this->flashMessage('check', 'Post successfully deleted!', 'success');

        return redirect()->route('posts.index');
    }
}
