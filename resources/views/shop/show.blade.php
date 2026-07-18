@extends('layouts.app')
@section('title', $product->name)
@section('content')

<div class="container mt-4">

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" style="color:#e94560;">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('shop.index') }}" style="color:#e94560;">Shop</a></li>
            <li class="breadcrumb-item active">{{ $product->name }}</li>
        </ol>
    </nav>

    <!-- Product Detail -->
    <div class="row mt-3">

        <!-- Product Image -->
        <div class="col-md-5 mb-4">
            <div style="background:white; border-radius:15px; padding:20px; box-shadow:0 5px 20px rgba(0,0,0,0.08);">
                <img src="{{ $product->image ? asset('storage/'.$product->image) : 'https://via.placeholder.com/500x400/1a1a2e/ffffff?text='.urlencode($product->name) }}"
                     class="img-fluid rounded"
                     style="width:100%; max-height:400px; object-fit:cover;"
                     alt="{{ $product->name }}">
            </div>
        </div>

        <!-- Product Info -->
        <div class="col-md-7 mb-4">
            <div style="background:white; border-radius:15px; padding:30px; box-shadow:0 5px 20px rgba(0,0,0,0.08);">

                <!-- Category + Sale Badge -->
                <div class="d-flex gap-2 mb-3">
                    <span style="background:#f0f2f5; color:#666; padding:4px 12px; border-radius:20px; font-size:13px;">
                        <i class="bi bi-tag"></i> {{ $product->category->name }}
                    </span>
                    @if($product->sale_price)
                        <span style="background:#e94560; color:white; padding:4px 12px; border-radius:20px; font-size:13px; font-weight:600;">
                            SALE!
                        </span>
                    @endif
                </div>

                <!-- Product Name -->
                <h2 style="font-weight:800; color:#1a1a2e; font-size:28px;">
                    {{ $product->name }}
                </h2>

                <!-- Price -->
                <div class="my-4">
                    @if($product->sale_price)
                        <span style="font-size:36px; font-weight:800; color:#e94560;">
                            Rs. {{ number_format($product->sale_price) }}
                        </span>
                        <span style="font-size:20px; text-decoration:line-through; color:#999; margin-left:10px;">
                            Rs. {{ number_format($product->price) }}
                        </span>
                        <span style="background:#fff0f3; color:#e94560; padding:4px 12px; border-radius:20px; font-size:13px; font-weight:600; margin-left:10px;">
                            {{ round((($product->price - $product->sale_price) / $product->price) * 100) }}% OFF
                        </span>
                    @else
                        <span style="font-size:36px; font-weight:800; color:#e94560;">
                            Rs. {{ number_format($product->price) }}
                        </span>
                    @endif
                </div>

                <!-- Stock Status -->
                <div class="mb-3">
                    @if($product->stock > 0)
                        <span style="background:#e8f5e9; color:#2e7d32; padding:6px 16px; border-radius:20px; font-size:14px; font-weight:600;">
                            <i class="bi bi-check-circle-fill"></i>
                            Stock Available — {{ $product->stock }} pieces baqi hain
                        </span>
                    @else
                        <span style="background:#ffebee; color:#c62828; padding:6px 16px; border-radius:20px; font-size:14px; font-weight:600;">
                            <i class="bi bi-x-circle-fill"></i> Out of Stock
                        </span>
                    @endif
                </div>

                <!-- Description -->
                <div style="background:#f8f9fa; border-radius:10px; padding:15px; margin-bottom:20px;">
                    <h6 style="font-weight:700; color:#1a1a2e;">Product Details:</h6>
                    <p style="color:#666; margin:0; font-size:15px; line-height:1.7;">
                        {{ $product->description }}
                    </p>
                </div>

                <!-- Add to Cart -->
                @if($product->stock > 0)
                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                        @csrf
                        <div class="d-flex gap-2">
                            <button type="submit"
                                    style="background:#e94560; color:white; border:none; border-radius:10px; padding:15px 30px; font-size:16px; font-weight:600; flex:1; transition:0.3s;"
                                    onmouseover="this.style.background='#c73652'"
                                    onmouseout="this.style.background='#e94560'">
                                <i class="bi bi-cart-plus"></i> Cart Mein Dalo
                            </button>
                            <a href="{{ route('cart.index') }}"
                               style="background:#1a1a2e; color:white; border-radius:10px; padding:15px 20px; font-size:16px; text-decoration:none; transition:0.3s;"
                               onmouseover="this.style.background='#333'"
                               onmouseout="this.style.background='#1a1a2e'">
                                <i class="bi bi-cart3"></i> Cart Dekho
                            </a>
                        </div>
                    </form>
                @else
                    <button disabled
                            style="background:#ccc; color:white; border:none; border-radius:10px; padding:15px; width:100%; font-size:16px;">
                        Out of Stock
                    </button>
                @endif

                <!-- Features -->
                <div class="row mt-4">
                    <div class="col-4 text-center">
                        <div style="background:#f8f9fa; border-radius:10px; padding:12px;">
                            <i class="bi bi-truck" style="font-size:24px; color:#e94560;"></i>
                            <p style="font-size:12px; margin:5px 0 0; color:#666;">Fast Delivery</p>
                        </div>
                    </div>
                    <div class="col-4 text-center">
                        <div style="background:#f8f9fa; border-radius:10px; padding:12px;">
                            <i class="bi bi-shield-check" style="font-size:24px; color:#e94560;"></i>
                            <p style="font-size:12px; margin:5px 0 0; color:#666;">Secure Payment</p>
                        </div>
                    </div>
                    <div class="col-4 text-center">
                        <div style="background:#f8f9fa; border-radius:10px; padding:12px;">
                            <i class="bi bi-arrow-counterclockwise" style="font-size:24px; color:#e94560;"></i>
                            <p style="font-size:12px; margin:5px 0 0; color:#666;">Easy Return</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    @if($related->count() > 0)
    <div class="mt-4 mb-5">
        <div class="mb-4">
            <h4 style="font-weight:700; color:#1a1a2e;">Related Products</h4>
            <div style="width:60px; height:4px; background:#e94560; border-radius:2px; margin-top:8px;"></div>
        </div>
        <div class="row">
            @foreach($related as $item)
            <div class="col-md-3 mb-4">
                <div style="background:white; border-radius:15px; overflow:hidden; box-shadow:0 5px 20px rgba(0,0,0,0.08); transition:0.3s;"
                     onmouseover="this.style.transform='translateY(-5px)'"
                     onmouseout="this.style.transform='translateY(0)'">
                    <a href="{{ route('shop.show', $item->slug) }}">
                        <img src="{{ $item->image ? asset('storage/'.$item->image) : 'https://via.placeholder.com/300x200/1a1a2e/ffffff?text='.urlencode($item->name) }}"
                             style="width:100%; height:180px; object-fit:cover;"
                             alt="{{ $item->name }}">
                    </a>
                    <div style="padding:15px;">
                        <h6 style="font-weight:700; color:#1a1a2e; font-size:14px;">{{ $item->name }}</h6>
                        <span style="color:#e94560; font-weight:700;">
                            Rs. {{ number_format($item->final_price) }}
                        </span>
                        <form action="{{ route('cart.add', $item->id) }}" method="POST" class="mt-2">
                            @csrf
                            <button style="background:#1a1a2e; color:white; border:none; border-radius:8px; padding:8px; width:100%; font-size:13px; transition:0.3s;"
                                    onmouseover="this.style.background='#e94560'"
                                    onmouseout="this.style.background='#1a1a2e'">
                                <i class="bi bi-cart-plus"></i> Cart Mein Dalo
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

</div>

@endsection