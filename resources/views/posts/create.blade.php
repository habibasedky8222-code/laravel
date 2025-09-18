<form action="{{ route('posts.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" class="form-control" required>
    </div>
<br>
    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control" required></textarea>
    </div>
<br>
    <div class="mb-3">
        <label>Body</label>
        <textarea name="body" class="form-control" required></textarea>
    </div>
<br>

    <button type="submit" class="btn btn-success">Save</button>
</form>