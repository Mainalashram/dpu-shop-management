<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\SavesCoverImage;
use App\Http\Requests\Shop\SaveCategoryRequest;
use App\Models\Category;
use Illuminate\Support\Str;

class AdminCategoryController extends Controller
{
    use SavesCoverImage;

    public function index()
    {
        $this->authorize('show-category', Category::class);

        $categories = Category::with('user')->latest('id')->paginate(12);

        return view('categories.list', compact('categories'));
    }

    public function create()
    {
        $this->authorize('create-category', Category::class);

        return view('categories.create');
    }

    public function store(SaveCategoryRequest $request)
    {
        $this->authorize('create-category', Category::class);

        $category = new Category($request->validated());
        $category->slug = Str::slug($category->title);
        $category->status = 'active';
        $category->user_id = $request->user()->id;
        $this->saveCoverImage($category, $request->file('cover_image'));
        $category->save();

        $this->flashMessage('check', 'Category successfully added!', 'success');

        return redirect()->route('categories.index');
    }

    public function edit(Category $category)
    {
        $this->authorize('edit-category', Category::class);

        return view('categories.edit', compact('category'));
    }

    public function update(SaveCategoryRequest $request, Category $category)
    {
        $this->authorize('edit-category', Category::class);

        $category->fill($request->validated());
        $category->slug = Str::slug($category->title);
        $this->saveCoverImage($category, $request->file('cover_image'));
        $category->save();

        $this->flashMessage('check', 'Category updated successfully!', 'success');

        return redirect()->route('categories.index');
    }

    public function destroy(Category $category)
    {
        $this->authorize('destroy-category', Category::class);

        $category->delete();

        $this->flashMessage('check', 'Category successfully deleted!', 'success');

        return redirect()->route('categories.index');
    }
}
