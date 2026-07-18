@extends('layouts.app')
@section('content')
<div class="container mt-4">
    <h3>Mera Cart</h3>
    @if(empty($cart))
        <div class="alert alert-info">Cart khali hai! <a href="{{ route('shop.index') }}">Shopping karo</a></div>
    @else
    <div class="row">
        <div class="col-md-8">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cart as $id => $item)
                    <tr>
                        <td>
                            <img src="{{ $item['image'] ? asset('storage/'.$item['image']) : 'https://via.placeholder.com/50' }}"
                                 width="50" class="me-2">
                            {{ $item['name'] }}
                        </td>
                        <td>Rs. {{ number_format($item['price']) }}</td>
                        <td>
                            <form action="{{ route('cart.update', $id) }}" method="POST" class="d-flex gap-1">
                                @csrf @method('PATCH')
                                <input type="number" name="quantity" value="{{ $item['quantity'] }}"
                                       min="1" class="form-control form-control-sm" style="width:70px">
                                <button class="btn btn-sm btn-outline-secondary">Update</button>
                            </form>
                        </td>
                        <td>Rs. {{ number_format($item['price'] * $item['quantity']) }}</td>
                        <td>
                            <form action="{{ route('cart.remove', $id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5>Order Summary</h5>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <span>Total:</span>
                        <strong>Rs. {{ number_format($total) }}</strong>
                    </div>
                    <hr>
                    @auth
                        <a href="{{ route('checkout') }}" class="btn btn-primary w-100">Checkout Karo</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary w-100">Login Karo Checkout Ke Liye</a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection