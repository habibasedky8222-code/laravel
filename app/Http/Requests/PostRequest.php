<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PostRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $postId = $this->route('post') ? $this->route('post')->id : null;
        return [
            'title' => 'required|min:3|unique:posts,title,' . $postId,
            'description' => 'required|min:10',
            'body' => 'required|min:10',
            
        ];
    }
}