<?php

namespace App\Http\Controllers\Admin;

use view;
use Storage;
use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::all(); // Retrieve all posts from the database
        return view('admin.post.index', compact('posts'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $posts = Post::all(); // Retrieve posts for the dropdown
        return view('admin.post.create', compact('posts', 'categories'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'image_url' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:255',
            'published_at' => 'nullable|date',
        ]);

        if ($request->hasFile('image_url')) {
            $imagePath = $request->file('image_url')->store('post', 'public');
            $validatedData['image_url'] = $imagePath;
        }

        $validatedData['user_id'] = auth()->id(); // Set the user_id to the authenticated user's ID
        //dd($validatedData);
        Post::create($validatedData);

        return redirect()->route('admin.post.index')->with('success', 'Post created successfully.');
    }

    public function edit(Post $post)
    {
        $categories = Category::all(); // Retrieve categories for the dropdown

        return view('admin.post.edit', compact('post', 'categories'));
    }

    public function update(Request $request, Post $post)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'image_url' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:255',
            'published_at' => 'nullable|date',
        ]);

        if ($request->hasFile('image_url')) {
            $imagePath = $request->file('image_url')->store('post', 'public');
            $validatedData['image_url'] = $imagePath;
        }

        $validatedData['user_id'] = auth()->id();

        $post->update($validatedData); // Update the post with the validated data

        return redirect()->route('admin.post.index')->with('success', 'Post updated successfully.');
    }

    public function destroy(Post $post)
    {
        if($post->image_url){
            // Delete the image file from storage
            Storage::disk('public')->delete($post->image_url);
        }

        $post = Post::findOrFail($post->id );
        $post->delete();

        return redirect()->route('admin.post.index')->with('success', 'Post deleted successfully.');
    }


}
