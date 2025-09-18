<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::latest()->paginate(5); 
        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
    
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'body' => 'required|string',
        
        ]);

        Post::create(['title' => $request->title, 'description' => $request->description, 'body' => $request->body
          
    ]);

    return redirect()->route('posts.index')->with('success', 'Post created successfully.');
    


    }

    public function show($id)
    {
        $post = Post::withTrashed()->findOrFail($id);
        return view('posts.show', compact('post'));
    }

    public function edit($id)
    {
        $post = Post::withTrashed()->findOrFail($id);
        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $post = Post::withTrashed()->findOrFail($id);
        $post->update($request->all());

        return redirect()->route('posts.index')->with('success', 'Post updated successfully.');
    }

    public function destroy(post $post)
    {
    $post = Post::findOrFail($post->id);
        $post->delete(); 
        return redirect()->route('posts.index')->with('success', 'Post deleted successfully.');
    }

    public function restore($id)
    {
        $post = Post::withTrashed()->findOrFail($id);
        $post->restore();
        return redirect()->route('posts.index')->with('success', 'Post restored successfully.');
    }
}