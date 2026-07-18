@extends('layouts.app')
@section('title', 'MyShop - Pakistan Ka Best Online Store')
@section('content')

<!-- Hero Section -->
<div style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); padding: 80px 0;">
    <div class="container text-center text-white">
        <h1 style="font-size:48px; font-weight:800;">
            Pakistan Ka Best
            <span style="color:#e94560;">Online Store</span>
        </h1>
        <p style="font-size:18px; opacity:0.8; margin-top:15px;">
            Quality products, fast delivery, best prices — Sirf aapke liye!
        </p>
        <div class="mt-4 d-flex gap-3 justify-content-center flex-wrap">
            <a href="{{ route('shop.index') }}"
               style="background:#e94560; color:white; padding:14px 40px; border-radius:30px; font-size:16px; font-weight:600; text-decoration:none;">
                <i class="bi bi-bag-heart"></i> Ab Shopping Karo
            </a>
            <a href="#categories"
               style="background:transparent; color:white; padding:14px 40px; border-radius:30px; font-size:16px; font-weight:600; text-decoration:none; border:2px solid white;">
                <i class="bi bi-grid"></i> Categories Dekho
            </a>
        </div>

        <!-- Stats -->
        <div class="row mt-5">
            <div class="col-md-3 col-6 mb-3">
                <h3 style="color:#e94560; font-weight:800;">500+</h3>
                <p style="opacity:0.7; font-size:14px;">Products</p>
            </div>
            <div class="col-md-3 col-6 mb-3">
                <h3 style="color:#e94560; font-weight:800;">1000+</h3>
                <p style="opacity:0.7; font-size:14px;">Happy Customers</p>
            </div>
            <div class="col-md-3 col-6 mb-3">
                <h3 style="color:#e94560; font-weight:800;">50+</h3>
                <p style="opacity:0.7; font-size:14px;">Brands</p>
            </div>
            <div class="col-md-3 col-6 mb-3">
                <h3 style="color:#e94560; font-weight:800;">24/7</h3>
                <p style="opacity:0.7; font-size:14px;">Support</p>
            </div>
        </div>
    </div>
</div>

<!-- Features Bar -->
<div style="background:#e94560; padding:15px 0;">
    <div class="container">
        <div class="row text-white text-center">
            <div class="col-md-3 col-6 mb-2 mb-md-0">
                <i class="bi bi-truck me-2"></i><strong>Free Delivery</strong>
                <small class="d-block" style="opacity:0.8;">1000+ orders par</small>
            </div>
            <div class="col-md-3 col-6 mb-2 mb-md-0">
                <i class="bi bi-shield-check me-2"></i><strong>Secure Payment</strong>
                <small class="d-block" style="opacity:0.8;">JazzCash, EasyPaisa, COD</small>
            </div>
            <div class="col-md-3 col-6">
                <i class="bi bi-arrow-counterclockwise me-2"></i><strong>Easy Return</strong>
                <small class="d-block" style="opacity:0.8;">7 din mein wapas karo</small>
            </div>
            <div class="col-md-3 col-6">
                <i class="bi bi-headset me-2"></i><strong>24/7 Support</strong>
                <small class="d-block" style="opacity:0.8;">Hamesha haazir hain</small>
            </div>
        </div>
    </div>
</div>

<!-- Categories Section -->
<div class="container mt-5" id="categories">
    <div class="text-center mb-4">
        <h2 style="font-size:32px; font-weight:700; color:#1a1a2e;">
            Shop By Category
        </h2>
        <div style="width:60px; height:4px; background:#e94560; border-radius:2px; margin:10px auto;"></div>
    </div>

    <div class="row justify-content-center">
        @foreach($categories as $cat)
        <div class="col-md-2 col-4 mb-3 text-center">
            <a href="{{ route('shop.index', ['category' => $cat->id]) }}"
               style="text-decoration:none;">
                <div style="background:white; border-radius:15px; padding:20px 10px; box-shadow:0 5px 20px rgba(0,0,0,0.08); transition:0.3s;"
                     onmouseover="this.style.transform='translateY(-5px)';this.style.boxShadow='0 15px 30px rgba(0,0,0,0.15)'"
                     onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 5px 20px rgba(0,0,0,0.08)'">
                    <div style="font-size:32px; margin-bottom:8px;">
                        @if($cat->name == 'Mobile Phones') 📱
                        @elseif($cat->name == 'Laptops') 💻
                        @elseif($cat->name == 'Clothes') 👕
                        @elseif($cat->name == 'Shoes') 👟
                        @elseif($cat->name == 'Electronics') ⚡
                        @elseif($cat->name == 'Books') 📚
                        @else 🛍️
                        @endif
                    </div>
                    <p style="color:#1a1a2e; font-weight:600; font-size:13px; margin:0;">
                        {{ $cat->name }}
                    </p>
                    <small style="color:#999;">{{ $cat->products_count }} items</small>
                </div>
            </a>
        </div>
        @endforeach
    </div>
</div>

<!-- Featured Products -->
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 style="font-size:32px; font-weight:700; color:#1a1a2e; margin:0;">
                Featured Products
            </h2>
            <div style="width:60px; height:4px; background:#e94560; border-radius:2px; margin-top:8px;"></div>
        </div>
        <a href="{{ route('shop.index') }}"
           style="background:#1a1a2e; color:white; padding:10px 25px; border-radius:25px; text-decoration:none; font-size:14px;">
            Sab Dekho <i class="bi bi-arrow-right"></i>
        </a>
    </div>

    <div class="row">
        @forelse($featuredProducts as $product)
        <div class="col-md-3 mb-4">
            <div class="card product-card h-100">
                <a href="{{ route('shop.show', $product->slug) }}">
                    <img src="{{ $product->image ? asset('storage/'.$product->image) : 'https://via.placeholder.com/300x220/1a1a2e/ffffff?text='.urlencode($product->name) }}"
                         alt="{{ $product->name }}"
                         style="height:220px; object-fit:cover; width:100%;">
                </a>
                <div class="card-body d-flex flex-column" style="padding:20px;">
                    @if($product->sale_price)
                        <span style="background:#e94560; color:white; padding:3px 10px; border-radius:20px; font-size:12px; font-weight:600; width:fit-content;" class="mb-2">SALE!</span>
                    @endif
                    <h6 style="font-weight:700; color:#1a1a2e;">{{ $product->name }}</h6>
                    <p style="color:#999; font-size:13px;">
                        <i class="bi bi-tag"></i> {{ $product->category->name }}
                    </p>
                    <div class="mt-auto">
                        @if($product->sale_price)
                            <span style="color:#e94560; font-size:20px; font-weight:700;">
                                Rs. {{ number_format($product->sale_price) }}
                            </span>
                            <small style="text-decoration:line-through; color:#999; margin-left:5px;">
                                Rs. {{ number_format($product->price) }}
                            </small>
                        @else
                            <span style="color:#e94560; font-size:20px; font-weight:700;">
                                Rs. {{ number_format($product->price) }}
                            </span>
                        @endif

                        <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mt-2">
                            @csrf
                            <button style="background:#1a1a2e; color:white; border:none; border-radius:8px; padding:10px; width:100%; transition:0.3s;"
                                    onmouseover="this.style.background='#e94560'"
                                    onmouseout="this.style.background='#1a1a2e'">
                                <i class="bi bi-cart-plus"></i> Cart Mein Dalo
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @empty
            <div class="col-12 text-center py-5">
                <p class="text-muted">Abhi koi featured product nahi</p>
            </div>
        @endforelse
    </div>
</div>

<!-- Why Choose Us -->
<div style="background:#1a1a2e; margin-top:60px; padding:60px 0;">
    <div class="container text-center text-white">
        <h2 style="font-size:32px; font-weight:700; margin-bottom:10px;">
            Hamen Kyun Chunen?
        </h2>
        <div style="width:60px; height:4px; background:#e94560; border-radius:2px; margin:0 auto 40px;"></div>

        <div class="row">
            <div class="col-md-4 mb-4">
                <div style="background:#16213e; border-radius:15px; padding:30px;">
                    <i class="bi bi-patch-check" style="font-size:40px; color:#e94560;"></i>
                    <h5 style="margin-top:15px; font-weight:700;">100% Original Products</h5>
                    <p style="opacity:0.7; font-size:14px;">Sirf authentic aur original products — koi fake nahi</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div style="background:#16213e; border-radius:15px; padding:30px;">
                    <i class="bi bi-lightning-charge" style="font-size:40px; color:#e94560;"></i>
                    <h5 style="margin-top:15px; font-weight:700;">Fast Delivery</h5>
                    <p style="opacity:0.7; font-size:14px;">Pakistan mein 2-3 working days mein delivery</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div style="background:#16213e; border-radius:15px; padding:30px;">
                    <i class="bi bi-currency-dollar" style="font-size:40px; color:#e94560;"></i>
                    <h5 style="margin-top:15px; font-weight:700;">Best Prices</h5>
                    <p style="opacity:0.7; font-size:14px;">Market se sasti price — guaranteed!</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Newsletter -->
<div style="background:#e94560; padding:50px 0;">
    <div class="container text-center text-white">
        <h3 style="font-weight:700;">Subscribe Karo — Latest Deals Pao!</h3>
        <p style="opacity:0.9;">Nayi deals aur offers seedhi aapki email par!</p>
        <div class="row justify-content-center mt-3">
            <div class="col-md-5">
                <div class="input-group">
                    <input type="email" class="form-control form-control-lg"
                           placeholder="Apni email likho...">
                    <button class="btn btn-dark btn-lg px-4">Subscribe</button>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection