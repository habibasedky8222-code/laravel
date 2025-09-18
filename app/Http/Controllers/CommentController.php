<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Http\Requests\CommentRequest;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(CommentRequest $request, $postId)
    {
        $post = \App\Models\Post::findOrFail($postId);
        $post->comments()->create([
            'user_id' => auth()->id(),
            'body' => $request->body,
        ]);
        return redirect()->back()->with('success', 'Comment added successfully');
    }
}