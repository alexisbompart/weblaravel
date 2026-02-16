<?php

namespace App\Http\Controllers\Admin;

use App\Models\Page;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PageController extends Controller
{
    public function index()
    {
        $pages = Page::paginate(10); // Retrieve paginated pages from the database
        return view('admin.page.index', compact('pages'));
    }

    public function create()
    {
        return view('admin.page.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:pages,slug',
            'content' => 'required|string',
        ]);

        Page::create($validatedData);

        return redirect()->route('admin.page.index')->with('success', 'Page created successfully.');
    }

    public function edit($id)
    {
        $page = Page::findOrFail($id); // Retrieve the page by ID or fail with a 404 error
        return view('admin.page.edit', compact('page'));
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:pages,slug',
            'content' => 'required|string',
        ]);

        $page = Page::findOrFail($id); // Retrieve the page by ID or fail with a 404 error
        $page->update($validatedData); // Update the page with the validated data

        return redirect()->route('admin.page.index')->with('success', 'Page updated successfully.');
    }

    public function destroy($id)
    {
        $page = Page::findOrFail($id); // Retrieve the page by ID or fail with a 404 error
        $page->delete(); // Delete the page

        return redirect()->route('admin.page.index')->with('success', 'Page deleted successfully.');
    }
}
