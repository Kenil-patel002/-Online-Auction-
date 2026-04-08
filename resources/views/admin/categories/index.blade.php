@extends('admin.layout.app')

@section('content')

<a href="{{ route('admin.categories.create') }}" class="btn btn-success mb-3">
    + Add Category
</a>
<div class="card shadow-sm mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.categories.index') }}">
            <div class="row g-3">

                <div class="col-md-6">
                    <input type="text"
                           name="name"
                           value="{{ request('name') }}"
                           class="form-control"
                           placeholder="Search Category Name">
                </div>

                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100">
                        Filter
                    </button>
                </div>

                <div class="col-md-3">
                    <a href="{{ route('admin.categories.index') }}"
                       class="btn btn-secondary w-100">
                        Reset
                    </a>
                </div>

            </div>
        </form>
    </div>
</div>
<table class="table table-bordered">
    <tr>
        <th>#</th>
        <th>Image</th>
        <th>Name</th>
        <th>Action</th>
    </tr>

    @foreach ($categories as $category)
        <tr>
            <td>{{ $category->id }}</td>
            <td>
                <img src="{{ asset('storage/categories/'.$category->image) }}"
                width="60" height="60" style="object-fit:cover;">
            </td>

            <td>{{ $category->name }}</td>

           <td>
    {{-- Edit Icon --}}
    <a href="{{ route('admin.categories.edit', $category->id) }}" 
       class="btn btn-sm btn-outline-primary rounded-circle"
       title="Edit">
        <i class="fa-solid fa-pen"></i>
    </a>

    {{-- Delete Icon --}}
    <form action="{{ route('admin.categories.destroy', $category->id) }}" 
          method="POST" 
          style="display:inline;">
        @csrf
        @method('DELETE')
        <button class="btn btn-sm btn-outline-danger rounded-circle"
                onclick="return confirm('Are you sure?')"
                title="Delete">
            <i class="fa-solid fa-trash"></i>
        </button>
    </form>
</td>

        </tr>
    @endforeach
</table>
@if($categories->hasPages())
    <div class="d-flex justify-content-end mt-3">
        {{ $categories->links() }}
    </div>
@endif
@endsection