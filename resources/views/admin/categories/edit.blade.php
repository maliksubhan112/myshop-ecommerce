@extends('layouts.admin')
@section('title', 'Edit Category')
@section('content')

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Category Edit Karo</h3>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Wapas Jao
        </a>
    </div>

    <div class="content-card card" style="max-width:600px;">
        <div class="card-body">
            <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
                @csrf @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Category Name *</label>
                    <input type="text" name="name" class="form-control"
                           value="{{ $category->name }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="is_active" class="form-select">
                        <option value="1" {{ $category->is_active ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ !$category->is_active ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2">
                    <i class="bi bi-check-circle"></i> Update Karo
                </button>
            </form>
        </div>
    </div>
</div>

@endsection