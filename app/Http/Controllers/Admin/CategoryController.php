<?php

namespace App\Http\Controllers\Admin;

use session;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('admin.category.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image_category' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
        ]);

        if ($request->hasFile('image_category')) {
            $imagePath = $request->file('image_category')->store('category', 'public');
            $validatedData['image_category'] = $imagePath;
        }

        //dd($validatedData);
        //Category::create(
        //    $request->only('name', 'description','image_category', 'meta_title', 'meta_description'));

        Category::create($validatedData);
        return redirect()->route('admin.category.index')->with('success', 'Categoría creada exitosamente.');
    }

    public function edit(Category $category)
    {
        $category = Category::findOrFail($category->id);
        return view('admin.category.edit', compact('category'));
    }

    public function show(Category $category)
    {
        //session::put('category_id', $category->id);
        session(['category_id' => $category->id]);
        return redirect('admin/service');
    }

    public function create()
    {
        return view('admin.category.create');
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image_category' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
        ]);

        if ($request->hasFile('image_category')) {
            $imagePath = $request->file('image_category')->store('category', 'public');
            $validatedData['image_category'] = $imagePath;
        }

        $category->update(
            $request->only('name', 'description', 'meta_title','image_category', 'meta_description'));

        return redirect()->route('admin.category.index')->with('success', 'Categoría actualizada exitosamente.');
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('admin.category.index')->with('success', 'Categoría eliminada exitosamente.');
    }

}
