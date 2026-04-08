@extends('admin.layout.app')

@section('content')

@if ($errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<h3>Add Product</h3>

<form action="{{ route('admin.product.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="form-group mb-3">
        <label>Category</label>
        <select name="category_id" class="form-control" required>
            <option value="">Select Category</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}">
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Product Name</label>
        <input type="text" name="name" class="form-control">
    </div>

    <div class="mb-3">
        <label>Image</label>
        <input type="file" name="image" class="form-control">
    </div>

    <div class="mb-3">
        <label>Sku</label>
        <input type="text" name="sku" class="form-control">
    </div>

    <div class="mb-3">
        <label>Price</label>
        <input type="text" name="price" class="form-control">
    </div>

    <div class="mb-3">
    <label>City (Gujarat Only)</label>
    <select name="city" class="form-control" required>
        <option value="">Select City</option>

        <option value="Ahmedabad">Ahmedabad</option>
        <option value="Surat">Surat</option>
        <option value="Vadodara">Vadodara</option>
        <option value="Rajkot">Rajkot</option>
        <option value="Gandhinagar">Gandhinagar</option>
        <option value="Bhavnagar">Bhavnagar</option>
        <option value="Jamnagar">Jamnagar</option>
        <option value="Junagadh">Junagadh</option>
        <option value="Anand">Anand</option>
        <option value="Navsari">Navsari</option>
    </select>
</div>

   
    <div class="row">
        <div class="col-md-6 mb-3">
            <label>Model Year</label>
            <input type="number" name="model_year" class="form-control">
        </div>

        <div class="col-md-6 mb-3">
            <label>Condition</label>
            <select name="condition" class="form-control">
                <option value="new">New</option>
                <option value="old">Old</option>
            </select>
        </div>

        

        
    </div>

    <button class="btn btn-primary">Save</button>
</form>

@endsection
