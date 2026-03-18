<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Category;

class AdminCategoryController extends Controller
{
    protected $redirectTo = "/categories";

    public function index(Request $request)
    {
        $categories = Category::paginate(12);

        return view('categories.list')
            ->with('categories', $categories);
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {

        $category = new Category;
        $category->title = $request->input('title');
        $category->content = $request->input('content');
        $category->status = "active";
        $category->slug = Str::slug($category->title, '-');
        $category->user_id = auth()->user()->id;
        if ($request->file('caminho_img_login')) {
            $files = $request->input('cover_image');
            $extension = $files->getClientOriginalExtension();
            $filaname = time() . ',' . $extension;
            $files->move('public/image/', $filaname);
            $category->cover_image = $filaname;
        }

        $category->save();

        return redirect($this->redirectTo)->with('success', __('admin.CategoryCreated'));
    }
    public function update(Request $request ,Category $category)
    {

        $category->title = $request->input('title');
        $category->content = $request->input('content');
        $category->status = "active";
        $category->slug = Str::slug($category->title, '-');
        $category->user_id = auth()->user()->id;
        if ($request->file('caminho_img_login')) {
            $files = $request->input('cover_image');
            $extension = $files->getClientOriginalExtension();
            $filaname = time() . ',' . $extension;
            $files->move('public/image/', $filaname);
            $category->cover_image = $filaname;
        }

        $category->save();

        return redirect($this->redirectTo)->with('success', __('admin.CategoryCreated'));
    }

    public function edit(Category $category)
    {   
        return view('categories.edit')
            ->with('category', $category);
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return redirect($this->redirectTo)->with('success', __('admin.CategoryDeleted'));
    }
}
