<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use App\Http\Resources\PostResource;

class PostController extends Controller
{
    
    public function index()
    {
        return PostResource::collection(Post::with('user')->paginate(5));
    }


    public function show($id)
    {
        $post = Post::with('user')->findOrFail($id);
        return new PostResource($post);
    }

    
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|min:3',
            'description' => 'required|min:5',
            'body' => 'required|min:10',
        ]);

        $post = $request->user()->posts()->create($data);

        return new PostResource($post);
    }
}