@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')

<div class="page-header">

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="stat-card" style="background: linear-gradient(135deg, #e94560, #c73652);">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2>{{ $totalOrders }}</h2>
                        <p>Total Orders</p>
                    </div>
                    <i class="bi bi-receipt"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="stat-card" style="background: linear-gradient(135deg, #1a1a2e, #16213e);">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2>{{ $totalProducts }}</h2>
                        <p>Total Products</p>
                    </div>
                    <i class="bi bi-box-seam"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="stat-card" style="background: linear-gradient(135deg, #0f3460, #533483);">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2>{{ $totalUsers }}</h2>
                        <p>Total Users</p>
                    </div>
                    <i class="bi bi-people"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="stat-card" style="background: linear-gradient(135deg, #057a55, #046c4e);">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2>{{ number_format($totalRevenue) }}</h2>
                        <p>Revenue (Rs.)</p>
                    </div>
                    <i class="bi bi-currency-dollar"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-md-3 mb-2">
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary w-100 py-2">
                <i class="bi bi-plus-circle"></i> Product Add Karo
            </a>
        </div>
        <div class="col-md-3 mb-2">
            <a href="{{ route('admin.categories.create') }}" class="btn btn-outline-primary w-100 py-2">
                <i class="bi bi-plus-circle"></i> Category Add Karo
            </a>
        </div>
        <div class="col-md-3 mb-2">
            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary w-100 py-2">
                <i class="bi bi-receipt"></i> Orders Dekho
            </a>
        </div>
        <div class="col-md-3 mb-2">
            <a href="{{ route('shop.index') }}" target="_blank" class="btn btn-outline-dark w-100 py-2">
                <i class="bi bi-shop"></i> Shop Dekho
            </a>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="content-card card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-receipt text-danger"></i> Recent Orders
            </h6>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-danger">
                Sab Dekho
            </a>
        </div>
        <div class="card-body p-0">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders as $order)
                    <tr>
                        <td><strong>{{ $order->order_number }}</strong></td>
                        <td>{{ $order->user ? $order->user->name : 'N/A' }}</td>
                        <td style="color:#e94560;">
                            <strong>Rs. {{ number_format($order->total_amount) }}</strong>
                        </td>
                        <td>
                            <span class="badge
                                @if($order->status == 'delivered') bg-success
                                @elseif($order->status == 'cancelled') bg-danger
                                @elseif($order->status == 'shipped') bg-info
                                @else bg-warning text-dark
                                @endif">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td>{{ $order->created_at->format('d M Y') }}</td>
                        <td>
                            <a href="{{ route('admin.orders.show', $order->id) }}"
                               class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            Abhi koi order nahi
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection