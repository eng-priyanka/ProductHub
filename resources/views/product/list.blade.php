
@extends('layouts.app')
@section('content')

{{-- Product List --}}
<div class="container mt-4"> 
    <div class="row">
        <h4>All Products</h4>
        @foreach($products as $product)
            <div class="col-md-3 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="{{ asset('images/thumb/'.$product->image) }}" class="card-img-top" height="250" alt="Product Image">
                    <div class="card-body text-left">
                        <h6 class="text-truncate">{{ $product->title }}</h6>
                        <p class="mb-1"><strong>₹{{ $product->cost }}</strong></p>

                        <div class="mb-2">
                            @foreach($product->categories as $cat)
                                <span class="badge bg-secondary">{{ $cat->name }}</span>
                            @endforeach
                        </div>

                        {{-- Add to Cart button (works for guests & logged-in) --}}
                        <a href="{{ route('cart.add', $product->id) }}" class="btn btn-outline-primary btn-sm">
                            Add to Cart
                        </a>

                        {{-- Success message only for this product --}}
                        @if(session('cart_message') && session('cart_product_id') == $product->id)
                            <div class="mt-2 text-success small fw-bold">
                                {{ session('cart_message') }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $products->links() }}
    </div>
</div>
@endsection
