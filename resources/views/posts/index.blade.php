@extends('layouts.app')

@section('content')
<div class="container">
    <h1>welcome to my project</h1>
    <a href="{{ route('posts.create') }}" class="btn btn-success mb-3">Add New Post</a>

    @if ($posts->isEmpty())
        <p>No posts available.</p>
    @else
        @foreach ($posts as $post)
            <div class="card mb-2">
                <div class="card-body">
                    <h5 class="card-title">{{ $post->title }}</h5>
                    <p class="card-text">{{ $post->description }}</p>
                    <p>Created at: {{ $post->created_at->format('Y-m-d H:i:s') }}</p>

                    <a href="{{ route('posts.show', $post->id) }}" class="btn btn-primary">Show</a>
                    <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-secondary">Edit</a>

                
                    <form action="{{ route('posts.destroy', $post->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-danger" onclick="confirmDelete(this)">Delete</button>
                    </form>

                    
                    @if ($post->trashed())
                        <form action="{{ route('posts.restore', $post->id) }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn btn-success">Restore</button>
                        </form>     
                    @endif
                </div>
            </div>
        @endforeach
        
        {{ $posts->links() }}
    @endif
</div>

<script>
    function confirmDelete(button) {
        if (confirm('Are you sure you want to delete this post?')) {
            button.closest('form').submit();
        }
    }
</script>
@endsection