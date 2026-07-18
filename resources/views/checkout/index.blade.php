@extends('layouts.app')
@section('title', 'Checkout')
@section('content')

<div class="container mt-4 mb-5">
    <h2 style="font-weight:800; color:#1a1a2e;">Checkout</h2>
    <div style="width:60px; height:4px; background:#e94560; border-radius:2px; margin-bottom:30px;"></div>

    <div class="row">
        <!-- Checkout Form -->
        <div class="col-md-7 mb-4">
            <div style="background:white; border-radius:15px; padding:30px; box-shadow:0 5px 20px rgba(0,0,0,0.08);">
                <h5 style="font-weight:700; color:#1a1a2e; margin-bottom:20px;">
                    <i class="bi bi-geo-alt" style="color:#e94560;"></i> Delivery Details
                </h5>
                <form action="{{ route('order.place') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" style="font-weight:600;">Aapka Naam *</label>
                        <input type="text" name="name" class="form-control form-control-lg @error('name') is-invalid @enderror"
                               value="{{ auth()->user()->name }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" style="font-weight:600;">Phone Number *</label>
                        <input type="text" name="phone" class="form-control form-control-lg @error('phone') is-invalid @enderror"
                               placeholder="03XX-XXXXXXX" required>
                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" style="font-weight:600;">Delivery Address *</label>
                        <textarea name="address" class="form-control @error('address') is-invalid @enderror"
                                  rows="3" placeholder="Ghar ka poora address — gali, mohalla, sheher..." required></textarea>
                        @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label" style="font-weight:600;">Payment Method *</label>
                        <div class="row g-2">
                            <div class="col-4">
                                <input type="radio" class="btn-check" name="payment_method" id="cod" value="cod" checked>
                                <label class="btn btn-outline-secondary w-100 py-3" for="cod">
                                    <i class="bi bi-cash-coin d-block fs-4 mb-1"></i>
                                    <small>Cash on Delivery</small>
                                </label>
                            </div>
                            <div class="col-4">
                                <input type="radio" class="btn-check" name="payment_method" id="jazzcash" value="jazzcash">
                                <label class="btn btn-outline-secondary w-100 py-3" for="jazzcash">
                                    <i class="bi bi-phone d-block fs-4 mb-1"></i>
                                    <small>JazzCash</small>
                                </label>
                            </div>
                            <div class="col-4">
                                <input type="radio" class="btn-check" name="payment_method" id="easypaisa" value="easypaisa">
                                <label class="btn btn-outline-secondary w-100 py-3" for="easypaisa">
                                    <i class="bi bi-phone d-block fs-4 mb-1"></i>
                                    <small>EasyPaisa</small>
                                </label>
                            </div>
                        </div>
                    </div>

                    <button type="submit"
                            style="background:#e94560; color:white; border:none; border-radius:10px; padding:15px; width:100%; font-size:16px; font-weight:700;">
                        <i class="bi bi-bag-check"></i> Order Place Karo — Rs. {{ number_format($total) }}
                    </button>
                </form>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="col-md-5 mb-4">
            <div style="background:white; border-radius:15px; padding:25px; box-shadow:0 5px 20px rgba(0,0,0,0.08);">
                <h5 style="font-weight:700; color:#1a1a2e; margin-bottom:20px;">
                    <i class="bi bi-receipt" style="color:#e94560;"></i> Order Summary
                </h5>
                @foreach($cart as $item)
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div class="d-flex align-items-center">
                        <img src="{{ $item['image'] ? asset('storage/'.$item['image']) : 'https://via.placeholder.com/50' }}"
                             width="50" height="50"
                             style="object-fit:cover; border-radius:8px; margin-right:10px;">
                        <div>
                            <p style="margin:0; font-size:14px; font-weight:600;">{{ $item['name'] }}</p>
                            <small style="color:#999;">× {{ $item['quantity'] }}</small>
                        </div>
                    </div>
                    <span style="font-weight:700;">Rs. {{ number_format($item['price'] * $item['quantity']) }}</span>
                </div>
                @endforeach
                <hr>
                <div class="d-flex justify-content-between mb-2">
                    <span style="color:#666;">Subtotal</span>
                    <span>Rs. {{ number_format($total) }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span style="color:#666;">Delivery</span>
                    <span style="color:#2e7d32; font-weight:600;">Free</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between">
                    <strong style="font-size:18px;">Total</strong>
                    <strong style="font-size:22px; color:#e94560;">Rs. {{ number_format($total) }}</strong>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection