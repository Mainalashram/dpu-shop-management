<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Post;
use App\Models\Category;

class AdminPostsController extends Controller
{
    protected $redirectTo = "/posts";

    public function index(Request $request)
    {
        $posts = Post::paginate($request->filled('list') ? 1000 : 12);

        return view('posts.list')->with('posts', $posts);
    }

    public function create()
    {
        $categories = Category::get();
        
        return view('posts.create')
        ->with('categories', $categories);
    }

    public function store(Request $request)
    {
        $post = new Post;
        $post->title = $request->input('title');
        $post->summary = $request->input('summary');
        $post->content = $request->input('content');
        $post->user_id = auth()->user()->id;
        $post->category = $request->input('category');
        $post->cover_image = $request->input('cover_image_id');
        
        $post->save();

        return redirect($this->redirectTo)->with('success', __('admin.ProductCreated'));
    }
    public function update(Request $request , Post $post)
    {
        $post->title = $request->input('title');
        $post->summary = $request->input('summary');
        $post->content = $request->input('content');
        $post->user_id = auth()->user()->id;
        $post->category = $request->input('category');
        $post->cover_image = $request->input('cover_image_id');
        
        $post->save();

        return redirect()->back()->with('success', __('admin.ProductUpdated'));
    }
        
    public function edit(Post $post)
    {
        $categories = Category::get();
    
        return view('posts.edit')
            ->with('product', $post)
            ->with('categories', $categories);
    }

    public function destroy(Post $post)
    {
        $post->delete();
        return redirect($this->redirectTo)->with('success', __('admin.ProductDeleted'));
    }
}
