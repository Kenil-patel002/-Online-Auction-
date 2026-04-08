
@extends('front.layout.app')

@section('content')
<div class="container py-5">

   <form method="GET" action="" class="mb-5">
    <div class="card shadow-sm border-0 rounded-4 p-4">

        <div class="row g-3 align-items-end">

            {{-- Search --}}
            <div class="col-lg-3 col-md-6">
                <label class="form-label fw-semibold">Search</label>
                <input type="text" 
                       name="search" 
                       value="{{ request('search') }}"
                       class="form-control rounded-3"
                       placeholder="Search product...">
            </div>

            {{-- Condition --}}
            <div class="col-lg-2 col-md-6">
                <label class="form-label fw-semibold">Condition</label>
                <select name="condition" class="form-select rounded-3">
                    <option value="">All</option>
                    <option value="new" {{ request('condition')=='new'?'selected':'' }}>New</option>
                    <option value="old" {{ request('condition')=='old'?'selected':'' }}>Old</option>
                </select>
            </div>

            {{-- City --}}
            <div class="col-lg-2 col-md-6">
                <label class="form-label fw-semibold">City</label>
                <select name="city" class="form-select rounded-3">
                    <option value="">All</option>
                    <option value="Rajkot" {{ request('city')=='Rajkot'?'selected':'' }}>Rajkot</option>
                    <option value="Surat" {{ request('city')=='Surat'?'selected':'' }}>Surat</option>
                    <option value="Ahmedabad" {{ request('city')=='Ahmedabad'?'selected':'' }}>Ahmedabad</option>
                    <option value="Navsari" {{ request('city')=='Navsari'?'selected':'' }}>Navsari</option>
                    <option value="Junagadh" {{ request('city')=='Junagadh'?'selected':'' }}>Junagadh</option>
                </select>
            </div>

            {{-- Sort --}}
            <div class="col-lg-3 col-md-6">
                <label class="form-label fw-semibold">Sort By</label>
                <select name="sort" class="form-select rounded-3">
                    <option value="">Default</option>
                    <option value="low_high" {{ request('sort')=='low_high'?'selected':'' }}>
                        Price: Low → High
                    </option>
                    <option value="high_low" {{ request('sort')=='high_low'?'selected':'' }}>
                        Price: High → Low
                    </option>
                    <option value="newest" {{ request('sort')=='newest'?'selected':'' }}>
                        Newest First
                    </option>
                </select>
            </div>

            {{-- Button --}}
            <div class="col-lg-2 col-md-6 d-grid">
                <button class="btn btn-dark rounded-3 fw-semibold">
                    🔍 Apply Filter
                </button>
            </div>

        </div>

    </div>
</form>
    <h2 class="fw-bold mb-4">
        Category: {{ $category->name }}
    </h2>

    <div class="row g-4">

        @foreach($products as $product)
        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">

            <div class="card product-card h-100 border-0">

                <div class="product-img-wrapper">
                    <img src="{{ asset('uploads/products/'.$product->image) }}"
                         class="card-img-top"
                         alt="Product">
                </div>

                <div class="card-body">
                    <h4 class="fw-bold mb-2">{{ $product->name }}</h4>
                        <ul class="list-unstyled text-muted small mb-3">
                            <li><strong>Price:</strong> ₹{{ $product->price }}</li>
                            <li><strong>SKU:</strong> {{ $product->sku }}</li>
                            <li><strong>Condition:</strong> {{ $product->condition ?? 'N/A' }}</li>
                            <li><strong>Views:</strong> {{ $product->views ?? 0 }}</li>
                            <li><strong>Model Year:</strong> {{ $product->model_year ?? 'N/A' }}</li>
                            <li><strong>City:</strong> {{ $product->city ?? 'N/A' }}</li>
                        </ul>

                    



                    <a href="{{ route('user.product.show',$product->id) }}"
                       class="btn gradient-btn w-100">
                        View Details
                    </a>

                </div>
            </div>

        </div>
        @endforeach

    </div>
</div>

@endsection
