@extends('admin.layout.app')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h3>Products</h3>

    {{-- CREATE BUTTON --}}
    <a href="{{ route('admin.product.create') }}" class="btn btn-primary">
        + Create Product
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card mb-3 shadow-sm">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.product.index') }}">
            <div class="row g-3">

                <div class="col-md-4">
                    <input type="text" 
                           name="name" 
                           value="{{ request('name') }}"
                           class="form-control"
                           placeholder="Search Product Name">
                </div>

                <div class="col-md-3">
                    <input type="text" 
                           name="city"
                           value="{{ request('city') }}"
                           class="form-control"
                           placeholder="City">
                </div>

                <div class="col-md-3">
                    <input type="number" 
                           name="model_year"
                           value="{{ request('model_year') }}"
                           class="form-control"
                           placeholder="Model Year">
                </div>

                <div class="col-md-2 d-flex">
                    <button class="btn btn-primary w-100 me-2">
                        Filter
                    </button>

                    <a href="{{ route('admin.product.index') }}" 
                       class="btn btn-secondary w-100">
                        Reset
                    </a>
                </div>

            </div>
        </form>
    </div>
</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Image</th>
            <th>SKU</th>
            <th>Price</th>
            <th>City</th>
            <th>Model Year</th>
            <th>Condition</th>
           
            
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($products as $product)
        <tr>
            <td>{{ ($products->currentPage() - 1) * $products->perPage() + $loop->iteration }}</td>    
            <td>{{ $product->name }}</td>
            <td>
                @if($product->image)
                    <img src="{{ url('uploads/products/'.$product->image) }}" width="50">
                @else
                    No Image
                @endif
            </td>

            <td>{{ $product->sku }}</td>
            <td>{{ $product->price }}</td>
            <td>{{ $product->city }}</td>
            <td>{{ $product->model_year }}</td>
            <td>{{ $product->condition }}</td>
            
          <td>
    {{-- Edit Icon --}}
    <a href="{{ route('admin.product.edit', $product->id) }}"
       class="btn btn-sm btn-outline-primary rounded-circle me-2"
       title="Edit">
        <i class="fa-solid fa-pen"></i>
    </a>

    {{-- Delete Icon --}}
    <form action="{{ route('admin.product.destroy', $product->id) }}"
          method="POST"
          style="display:inline;">
        @csrf
        @method('DELETE')

        <button type="submit"
                class="btn btn-sm btn-outline-danger rounded-circle"
                onclick="return confirm('Are you sure you want to delete this product?')"
                title="Delete">
            <i class="fa-solid fa-trash"></i>
        </button>
    </form>
</td>

        </tr>
        @endforeach
    </tbody>
</table>
@if($products->hasPages())
    <div class="d-flex justify-content-end mt-3">
        {{ $products->links() }}
    </div>
@endif

@endsection
