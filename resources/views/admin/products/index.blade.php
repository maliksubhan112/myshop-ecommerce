@extends('layouts.admin')
@section('title', 'All Products')
@section('content')

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>All Products</h3>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary px-4">
            <i class="bi bi-plus-circle"></i> Product Add Karo
        </a>
    </div>

    <div class="content-card card">
        <div class="card-body p-0">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Image</th>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td>
                            <img src="{{ $product->image ? asset('storage/'.$product->image) : 'https://via.placeholder.com/50x50' }}"
                                 width="50" height="50" style="object-fit:cover; border-radius:8px;">
                        </td>
                        <td>
                            <strong>{{ $product->name }}</strong>
                            @if($product->is_featured)
                                <span class="badge bg-warning text-dark ms-1">Featured</span>
                            @endif
                        </td>
                        <td>{{ $product->category->name }}</td>
                        <td>
                            @if($product->sale_price)
                                <span style="color:#e94560;">Rs. {{ number_format($product->sale_price) }}</span>
                                <small class="text-muted text-decoration-line-through d-block">Rs. {{ number_format($product->price) }}</small>
                            @else
                                Rs. {{ number_format($product->price) }}
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $product->stock > 0 ? 'bg-success' : 'bg-danger' }}">
                                {{ $product->stock }} pieces
                            </span>
                        </td>
                        <td>
                            <span class="badge {{ $product->is_active ? 'bg-success' : 'bg-secondary' }}">
                                {{ $product->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.products.edit', $product->id) }}"
                               class="btn btn-sm btn-outline-primary me-1">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.products.destroy', $product->id) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Delete karna chahte ho?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">Koi product nahi</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white">
            {{ $products->links() }}
        </div>
    </div>
</div>

@endsection