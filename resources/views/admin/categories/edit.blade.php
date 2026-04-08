@extends('admin.layout.app')

@section('content')
<div class="container">
    <h3 class="mb-3">Edit Category</h3>

    <form action="{{ route('admin.categories.update', $category->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Category Name</label>
            <input type="text"
                   name="name"
                   value="{{ old('name', $category->name) }}"
                   class="form-control"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Category Image</label>
            <input type="file" name="image" class="form-control">

            @if($category->image)
                <img src="{{ asset('storage/categories/'.$category->image) }}"
                     width="120"
                     class="mt-2">
            @endif
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
            Back
        </a>
    </form>
</div>
@endsection
