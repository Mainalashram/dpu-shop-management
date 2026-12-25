<?php

namespace App\Http\Requests\Shop;

use App\Http\Requests\Request;

/**
 * Rules for products and for posts, both have the same fields.
 * قواعد المنتجات والمقالات معًا، لأن حقولهما متطابقة
 */
class SaveProductRequest extends Request
{
    public function authorize()
    {
        return true;
    }

    public function attributes()
    {
        return ['category_id' => 'category'];
    }

    public function rules()
    {
        return [
            'title' => 'required|string|max:255',
            'summary' => 'required|string|max:255',
            'content' => 'required|string',
            'category_id' => 'required|exists:categories,id,deleted_at,NULL',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ];
    }
}
