@extends('layouts.admin')
@section('title', 'Order Detail')
@section('content')

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Order # {{ $order->order_number }}</h3>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Wapas Jao
        </a>
    </div>

    <div class="row">
        <!-- Order Items -->
        <div class="col-md-8">
            <div class="content-card card mb-4">
                <div class="card-header">
                    <h6 class="fw-bold mb-0">Order Items</h6>
                </div>
                <div class="card-body p-0">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Qty</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="{{ $item->product->image ? asset('storage/'.$item->product->image) : 'https://via.placeholder.com/45' }}"
                                             width="45" height="45" style="object-fit:cover; border-radius:6px;" class="me-2">
                                        {{ $item->product->name }}
                                    </div>
                                </td>
                                <td>Rs. {{ number_format($item->price) }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td><strong>Rs. {{ number_format($item->price * $item->quantity) }}</strong></td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                <td><strong style="color:#e94560;">Rs. {{ number_format($order->total_amount) }}</strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <!-- Order Info + Update -->
        <div class="col-md-4">
            <!-- Customer Info -->
            <div class="content-card card mb-4">
                <div class="card-header">
                    <h6 class="fw-bold mb-0">Customer Info</h6>
                </div>
                <div class="card-body">
                    <p class="mb-2"><i class="bi bi-person text-danger"></i> <strong>{{ $order->user->name }}</strong></p>
                    <p class="mb-2"><i class="bi bi-envelope text-danger"></i> {{ $order->user->email }}</p>
                    <p class="mb-2"><i class="bi bi-telephone text-danger"></i> {{ $order->phone }}</p>
                    <p class="mb-0"><i class="bi bi-geo-alt text-danger"></i> {{ $order->shipping_address }}</p>
                </div>
            </div>

            <!-- Update Order -->
            <div class="content-card card">
                <div class="card-header">
                    <h6 class="fw-bold mb-0">Order Update Karo</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.orders.update', $order->id) }}" method="POST">
                        @csrf @method('PUT')
                        <div class="mb-3">
                            <label class="form-label">Order Status</label>
                            <select name="status" class="form-select">
                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                                <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Payment Status</label>
                            <select name="payment_status" class="form-select">
                                <option value="unpaid" {{ $order->payment_status == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                                <option value="paid" {{ $order->payment_status == 'paid' ? 'selected' : '' }}>Paid</option>
                                <option value="refunded" {{ $order->payment_status == 'refunded' ? 'selected' : '' }}>Refunded</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-check-circle"></i> Update Karo
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection