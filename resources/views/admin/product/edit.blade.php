@extends('admin.layout.app')

@section('content')

<div class="container">
    <div class="row">

        <div class="d-flex justify-content-end mb-2">
            <a href="{{ route('admin.product.index') }}" class="btn btn-danger">
                Back
            </a>
        </div>

        <div class="card p-0 mt-2">
            <div class="card-header bg-dark text-white">
                <h4>Edit Product</h4>
            </div>

            <div class="card-body shadow-lg">

                <form action="{{ route('admin.product.update', $product->id) }}"
                      method="POST"
                      enctype="multipart/form-data">
                    @csrf
                    @method('PUT')


                    <div class="form-group">
                        <select name="category_id" class="form-control" required>
                                <option value="">Select Category</option>
                                @foreach($categories as $category)

                                <option value="{{ $category->id }}" {{ old('category_id', $product->category_id ?? '') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                        </select>
                    </div>


                    {{-- Name --}}
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text"
                               name="name"
                               value="{{ old('name', $product->name) }}"
                               class="form-control @error('name') is-invalid @enderror">

                        @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Image --}}
                    <div class="mb-3">
                        <label class="form-label">Image</label>
                        <input type="file"
                               name="image"
                               class="form-control @error('image') is-invalid @enderror">

                        @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        @if($product->image)
                            <img src="{{ url('uploads/products/'.$product->image) }}"
                                class="mt-2 rounded"
                                width="80">

                        @endif
                    </div>


                    

                    {{-- SKU --}}
                    <div class="mb-3">
                        <label class="form-label">SKU</label>
                        <input type="text"
                               name="sku"
                               value="{{ old('sku', $product->sku) }}"
                               class="form-control @error('sku') is-invalid @enderror">

                        @error('sku')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Price --}}
                    <div class="mb-3">
                        <label class="form-label">Price</label>
                        <input type="text"
                               name="price"
                               value="{{ old('price', $product->price) }}"
                               class="form-control @error('price') is-invalid @enderror">

                        @error('price')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
    <label class="form-label">City (Gujarat Only)</label>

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

                    <div class="mb-3">
    <label class="form-label">Model year</label>
    <input type="text"
           name="model_year"
           value="{{ old('model_year', $product->model_year) }}"
           class="form-control @error('model_year') is-invalid @enderror">

    @error('model_year')
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>


                    <div class="mb-3">
    <label class="form-label">Condition</label>

    <select name="condition" class="form-control @error('condition') is-invalid @enderror" required>
        <option value="">Select Condition</option>

        <option value="new"
            {{ old('condition', $product->condition) == 'new' ? 'selected' : '' }}>
            New
        </option>

        <option value="old"
            {{ old('condition', $product->condition) == 'old' ? 'selected' : '' }}>
            Old
        </option>
    </select>

    @error('condition')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>


                    <button class="btn btn-primary">
                        Update
                    </button>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection
