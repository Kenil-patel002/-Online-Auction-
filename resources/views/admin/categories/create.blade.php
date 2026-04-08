@extends('admin.layout.app')

@section('content')

<form method="POST" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label>Category Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>

    

    <div class="mb-3">
        <label>Image</label>
        <input type="file" name="image" class="form-control" placeholder="Add Image">
    </div>

    

    <button class="btn btn-primary">Add Category</button>
</form>

@endsection