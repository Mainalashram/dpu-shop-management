<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminProductsController extends Controller
{
    protected $redirectTo = "/products";

    public function index(Request $request)
    {
        $products = Product::paginate($request->filled('list') ? 1000 : 12);

        return view('products.list')->with('products', $products);
    }

    public function create()
    {
        $categories = Category::get();
        
        return view('products.create')
        ->with('categories', $categories);
    }

    public function store(Request $request)
    {
        $product = new Product;
        $product->title = $request->input('title');
        $product->summary = $request->input('summary');
        $product->content = $request->input('content');
        $product->user_id = auth()->user()->id;
        $product->category = $request->input('category');
        $product->cover_image = $request->input('cover_image_id');
        
        $product->save();

        return redirect($this->redirectTo)->with('success', __('admin.ProductCreated'));
    }
    public function update(Request $request,Product $product)
    {
        $product->title = $request->input('title');
        $product->summary = $request->input('summary');
        $product->content = $request->input('content');
        $product->user_id = auth()->user()->id;
        $product->category = $request->input('category');
        $product->cover_image = $request->input('cover_image_id');
        
        $product->save();

        return redirect()->back()->with('success', __('admin.ProductUpdated'));
    }
        
    public function edit(Product $product)
    {
        $categories = Category::get();
    
        return view('products.edit')
            ->with('product', $product)
            ->with('categories', $categories);
    }



    public function destroy(Product $product)
    {
        $product->delete();
        return redirect($this->redirectTo)->with('success', __('admin.ProductDeleted'));
    }
}
