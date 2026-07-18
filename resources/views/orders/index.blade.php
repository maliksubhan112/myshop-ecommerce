@extends('layouts.app')
@section('title', 'My Orders')
@section('content')

<div class="container mt-4 mb-5">
    <h2 style="font-weight:800; color:#1a1a2e;">Mere Orders</h2>
    <div style="width:60px; height:4px; background:#e94560; border-radius:2px; margin-bottom:30px;"></div>

    @if($orders->isEmpty())
        <div style="background:white; border-radius:15px; padding:60px; text-align:center; box-shadow:0 5px 20px rgba(0,0,0,0.08);">
            <i class="bi bi-receipt" style="font-size:80px; color:#ddd;"></i>
            <h4 style="color:#999; margin-top:20px;">Abhi tak koi order nahi kiya</h4>
            <a href="{{ route('shop.index') }}"
               style="background:#e94560; color:white; padding:12px 30px; border-radius:25px; text-decoration:none; font-weight:600; display:inline-block; margin-top:15px;">
                <i class="bi bi-bag"></i> Shopping Karo
            </a>
        </div>
    @else
        @foreach($orders as $order)
        <div style="background:white; border-radius:15px; padding:25px; box-shadow:0 5px 20px rgba(0,0,0,0.08); margin-bottom:15px;">
            <div class="row align-items-center">
                <div class="col-md-2 mb-2">
                    <small style="color:#999;">Order Number</small>
                    <p style="font-weight:700; color:#1a1a2e; margin:0;">{{ $order->order_number }}</p>
                </div>
                <div class="col-md-2 mb-2">
                    <small style="color:#999;">Date</small>
                    <p style="margin:0;">{{ $order->created_at->format('d M Y') }}</p>
                </div>
                <div class="col-md-2 mb-2">
                    <small style="color:#999;">Total</small>
                    <p style="font-weight:700; color:#e94560; margin:0;">Rs. {{ number_format($order->total_amount) }}</p>
                </div>
                <div class="col-md-2 mb-2">
                    <small style="color:#999;">Payment</small><br>
                    <span style="background:{{ $order->payment_status == 'paid' ? '#e8f5e9' : '#f5f5f5' }};
                                 color:{{ $order->payment_status == 'paid' ? '#2e7d32' : '#666' }};
                                 padding:4px 12px; border-radius:20px; font-size:13px; font-weight:600;">
                        {{ ucfirst($order->payment_status) }}
                    </span>
                </div>
                <div class="col-md-2 mb-2">
                    <small style="color:#999;">Status</small><br>
                    <span style="padding:4px 12px; border-radius:20px; font-size:13px; font-weight:600;
                        @if($order->status == 'delivered') background:#e8f5e9; color:#2e7d32;
                        @elseif($order->status == 'cancelled') background:#ffebee; color:#c62828;
                        @elseif($order->status == 'shipped') background:#e3f2fd; color:#1565c0;
                        @else background:#fff8e1; color:#f57f17;
                        @endif">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>
                <div class="col-md-2 mb-2 text-end">
                    <a href="{{ route('orders.show', $order->id) }}"
                       style="background:#1a1a2e; color:white; padding:8px 20px; border-radius:8px; text-decoration:none; font-size:14px;">
                        <i class="bi bi-eye"></i> Detail
                    </a>
                </div>
            </div>
        </div>
        @endforeach
        <div class="mt-3">{{ $orders->links() }}</div>
    @endif
</div>

@endsection