<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\SavesCoverImage;
use App\Http\Requests\Shop\SaveProductRequest;
use App\Models\Category;
use App\Models\Product;

class AdminProductsController extends Controller
{
    use SavesCoverImage;

    public function index()
    {
        $this->authorize('show-product', Product::class);

        $products = Product::with('category', 'user')->latest('id')->paginate(12);

        return view('products.list', compact('products'));
    }

    public function create()
    {
        $this->authorize('create-product', Product::class);

        $categories = Category::orderBy('title')->get();

        return view('products.create', compact('categories'));
    }

    public function store(SaveProductRequest $request)
    {
        $this->authorize('create-product', Product::class);

        $product = new Product($request->validated());
        $product->user_id = $request->user()->id;
        $this->saveCoverImage($product, $request->file('cover_image'));
        $product->save();

        $this->flashMessage('check', 'Product successfully added!', 'success');

        return redirect()->route('products.index');
    }

    public function edit(Product $product)
    {
        $this->authorize('edit-product', Product::class);

        $categories = Category::orderBy('title')->get();

        return view('products.edit', compact('product', 'categories'));
    }

    public function update(SaveProductRequest $request, Product $product)
    {
        $this->authorize('edit-product', Product::class);

        $product->fill($request->validated());
        $this->saveCoverImage($product, $request->file('cover_image'));
        $product->save();

        $this->flashMessage('check', 'Product updated successfully!', 'success');

        return redirect()->route('products.index');
    }

    public function destroy(Product $product)
    {
        $this->authorize('destroy-product', Product::class);

        $product->delete();

        $this->flashMessage('check', 'Product successfully deleted!', 'success');

        return redirect()->route('products.index');
    }
}
