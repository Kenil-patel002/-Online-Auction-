@extends('front.layout.app')

@section('content')
<div class="row">
@foreach($categories as $category)
    <div class="col-md-3">
        <div class="card text-center shadow-sm">
            @if($category->image)
                <img src="{{ asset('uploads/categories/'.$category->image) }}" 
                     class="card-img-top" height="150">
            @endif
            <div class="card-body">
                <h5>{{ $category->name }}</h5>
                <a href="{{ route('category.products', $category->id) }}" 
                   class="btn btn-primary btn-sm">
                   View Auctions
                </a>
            </div>
        </div>
    </div>
@endforeach
</div>
@endsection
