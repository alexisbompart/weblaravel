<?php

namespace App\Http\Controllers\Admin;

//use Storage;
use Storage;
use App\Models\Service;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ServiceController extends Controller
{
    public function index()
    {
        $categoryId = session('category_id'); // Fetch all services from the database with their categories
        $services = Service::with('category')->where('category_id', $categoryId)->get(); // Get the category ID from the session
        return view('admin.service.index', compact('services', 'categoryId')); // Pass the category ID to the view
    }

    public function create()
    {
        $categoryId = session('category_id');
        $categories = Category::all();
        return view('admin.service.create', compact('categoryId', 'categories'));
    }

    public function store(Request $request)
    {
        // Validate and store the new service
        $validatedData = $request->validate([
            'title' => 'required|string|max:50',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'image_url' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'meta_title' => 'nullable|string|max:70',
            'meta_description' => 'nullable|string|max:160',

        ]);



         //dd($validatedData, $request->file('image_url'), $request->hasFile('image_url'));
        //category_id from session
        $categoriaId = session('category_id');
        $validatedData['category_id'] = $categoriaId;

        if ($request->hasFile('image_url')) {
            $imagePath = $request->file('image_url')->store('services', 'public');
            $validatedData['image_url'] = $imagePath;
        }

        //dd($validatedData);

        Service::create($validatedData);

        return redirect()->route('admin.service.index')->with('success', 'Service created successfully.');
    }
    public function edit($id)
    {
        $categories= Category::all();
        $categoryId = session('category_id');
        $service = Service::findOrFail($id);

        return view('admin.service.edit', compact('service', 'categoryId', 'categories'));
    }

    public function update(Request $request, $id)
    {
        // Validate and update the service
        $validatedData = $request->validate([
            'title' => 'required|string|max:50',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'image_url' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'meta_title' => 'nullable|string|max:70',
            'meta_description' => 'nullable|string|max:160',
        ]);

        if ($request->hasFile('image_url')) {
            $imagePath = $request->file('image_url')->store('services', 'public');
            $validatedData['image_url'] = $imagePath;
        }

        $service = Service::findOrFail($id);
        $service->update($validatedData);

        return redirect()->route('admin.service.index')->with('success', 'Service updated successfully.');
    }
    public function destroy($id)
    {
        // Delete the service by ID
        $service = Service::findOrFail($id);

        if ($service->image_url) {
            Storage::disk('public')->delete($service->image_url);
        }


        $service->delete();


        return redirect()->route('admin.service.index')->with('success', 'Service deleted successfully.');
    }

}
