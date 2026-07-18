@extends('layouts.app')
@section('content')
<div class="container mt-4">

    <!-- Search + Filter -->
    <form method="GET" action="{{ route('shop.index') }}" class="row g-2 mb-4">
        <div class="col-md-5">
            <input type="text" name="search" class="form-control"
                   placeholder="Product search karo..." value="{{ request('search') }}">
        </div>
        <div class="col-md-3">
            <select name="category" class="form-select">
                <option value="">Sab Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="sort" class="form-select">
                <option value="">Sort</option>
                <option value="price_low">Price: Low to High</option>
                <option value="price_high">Price: High to Low</option>
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary w-100">Search</button>
        </div>
    </form>

    <!-- Products -->
    <div class="row">
        @forelse($products as $product)
        <div class="col-md-3 mb-4">
            <div class="card h-100">
                <a href="{{ route('shop.show', $product->slug) }}">
                    <img src="{{ $product->image ? asset('storage/'.$product->image) : 'https://via.placeholder.com/300x200' }}"
                         class="card-img-top" style="height:200px;object-fit:cover;">
                </a>
                <div class="card-body d-flex flex-column">
                    @if($product->sale_price)
                        <span class="badge badge-sale mb-1">Sale!</span>
                    @endif
                    <h6 class="card-title">{{ $product->name }}</h6>
                    <p class="text-muted small">{{ $product->category->name }}</p>
                    <div class="mt-auto">
                        @if($product->sale_price)
                            <span class="text-danger fw-bold">Rs. {{ number_format($product->sale_price) }}</span>
                            <small class="text-muted text-decoration-line-through">Rs. {{ number_format($product->price) }}</small>
                        @else
                            <span class="fw-bold">Rs. {{ number_format($product->price) }}</span>
                        @endif
                        <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mt-2">
                            @csrf
                            <button class="btn btn-primary btn-sm w-100">
                                <i class="bi bi-cart-plus"></i> Cart Mein Dalo
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @empty
            <div class="col-12 text-center py-5">
                <h4>Koi product nahi mila</h4>
            </div>
        @endforelse
    </div>

    {{ $products->links() }}
</div>
@endsection