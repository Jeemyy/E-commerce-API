<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        return $this->success(Category::with('children')->whereNull('parent_id')->where('is_active', true)->get());
    }

    public function show(Category $category)
    {
        return $this->success($category->load('children','parent'));
    }

    // Admin
    public function store(Request $request)
    {
        $data = $request->validate([
            'parent_id'   => ['nullable','exists:categories,id'],
            'name'        => ['required','string','max:255'],
            'slug'        => ['nullable','string','max:255','unique:categories,slug'],
            'description' => ['nullable','string'],
            'image'       => ['nullable','string'],
            'is_active'   => ['boolean'],
        ]);
        $data['slug'] = $data['slug'] ?? Str::slug($data['name']);
        return $this->success(Category::create($data), 'Category created', 201);
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'parent_id'   => ['nullable','exists:categories,id'],
            'name'        => ['sometimes','string','max:255'],
            'slug'        => ['sometimes','string','max:255','unique:categories,slug,' . $category->id],
            'description' => ['nullable','string'],
            'image'       => ['nullable','string'],
            'is_active'   => ['boolean'],
        ]);
        $category->update($data);
        return $this->success($category, 'Category updated');
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return $this->success(null, 'Category deleted');
    }
}
