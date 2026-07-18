@extends('layouts.app')
@section('title', 'Order Detail')
@section('content')

<div class="container mt-4 mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 style="font-weight:800; color:#1a1a2e; margin:0;">Order Detail</h2>
            <p style="color:#999; margin:5px 0 0;">Order # {{ $order->order_number }}</p>
        </div>
        <a href="{{ route('orders.index') }}"
           style="background:#1a1a2e; color:white; padding:10px 20px; border-radius:8px; text-decoration:none;">
            <i class="bi bi-arrow-left"></i> Wapas Jao
        </a>
    </div>

    <div class="row">
        <!-- Order Items -->
        <div class="col-md-8 mb-4">
            <div style="background:white; border-radius:15px; padding:25px; box-shadow:0 5px 20px rgba(0,0,0,0.08);">
                <h5 style="font-weight:700; margin-bottom:20px;">
                    <i class="bi bi-box-seam" style="color:#e94560;"></i> Order Items
                </h5>
                @foreach($order->items as $item)
                <div class="d-flex align-items-center justify-content-between mb-3 pb-3"
                     style="border-bottom:1px solid #f0f0f0;">
                    <div class="d-flex align-items-center">
                        <img src="{{ $item->product->image ? asset('storage/'.$item->product->image) : 'https://via.placeholder.com/60' }}"
                             width="60" height="60"
                             style="object-fit:cover; border-radius:8px; margin-right:15px;">
                        <div>
                            <p style="font-weight:700; margin:0; color:#1a1a2e;">{{ $item->product->name }}</p>
                            <small style="color:#999;">× {{ $item->quantity }} pieces</small>
                        </div>
                    </div>
                    <div class="text-end">
                        <p style="font-weight:700; color:#e94560; margin:0;">
                            Rs. {{ number_format($item->price * $item->quantity) }}
                        </p>
                        <small style="color:#999;">Rs. {{ number_format($item->price) }} each</small>
                    </div>
                </div>
                @endforeach
                <div class="d-flex justify-content-between mt-3">
                    <strong style="font-size:18px;">Total:</strong>
                    <strong style="font-size:22px; color:#e94560;">
                        Rs. {{ number_format($order->total_amount) }}
                    </strong>
                </div>
            </div>
        </div>

        <!-- Order Info -->
        <div class="col-md-4 mb-4">
            <div style="background:white; border-radius:15px; padding:25px; box-shadow:0 5px 20px rgba(0,0,0,0.08); margin-bottom:15px;">
                <h5 style="font-weight:700; margin-bottom:15px;">
                    <i class="bi bi-info-circle" style="color:#e94560;"></i> Order Status
                </h5>
                <span style="padding:6px 16px; border-radius:20px; font-size:14px; font-weight:600;
                    @if($order->status == 'delivered') background:#e8f5e9; color:#2e7d32;
                    @elseif($order->status == 'cancelled') background:#ffebee; color:#c62828;
                    @elseif($order->status == 'shipped') background:#e3f2fd; color:#1565c0;
                    @else background:#fff8e1; color:#f57f17;
                    @endif">
                    {{ ucfirst($order->status) }}
                </span>
            </div>

            <div style="background:white; border-radius:15px; padding:25px; box-shadow:0 5px 20px rgba(0,0,0,0.08);">
                <h5 style="font-weight:700; margin-bottom:15px;">
                    <i class="bi bi-geo-alt" style="color:#e94560;"></i> Delivery Info
                </h5>
                <p class="mb-2" style="font-size:14px;">
                    <i class="bi bi-telephone" style="color:#e94560;"></i>
                    <strong> Phone:</strong> {{ $order->phone }}
                </p>
                <p class="mb-2" style="font-size:14px;">
                    <i class="bi bi-geo-alt" style="color:#e94560;"></i>
                    <strong> Address:</strong> {{ $order->shipping_address }}
                </p>
                <p class="mb-2" style="font-size:14px;">
                    <i class="bi bi-credit-card" style="color:#e94560;"></i>
                    <strong> Payment:</strong> {{ ucfirst($order->payment_method) }}
                </p>
                <p class="mb-0" style="font-size:14px;">
                    <i class="bi bi-calendar" style="color:#e94560;"></i>
                    <strong> Date:</strong> {{ $order->created_at->format('d M Y, h:i A') }}
                </p>
            </div>
        </div>
    </div>
</div>

@endsection