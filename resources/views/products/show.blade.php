@extends('layouts.app')

@section('title', $product->name)

@section('content')
    <div class="page-header-row">
        <div>
            <a href="{{ route('products.index') }}" class="back-link">&larr; Back to Products</a>
            <h1 class="page-title">{{ $product->name }}</h1>
            <p class="page-subtitle">Product details and inventory information.</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('products.edit', $product) }}" class="btn btn-secondary">
                Edit
            </a>
            <form method="POST"
                  action="{{ route('products.destroy', $product) }}"
                  onsubmit="return confirm('Delete this product?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    Delete
                </button>
            </form>
        </div>
    </div>

    <div class="card card-form">
        <div class="card-body">
            <dl class="detail-grid">
                <div class="detail-item">
                    <dt class="detail-label">Name</dt>
                    <dd class="detail-value">{{ $product->name }}</dd>
                </div>
                <div class="detail-item">
                    <dt class="detail-label">Category</dt>
                    <dd class="detail-value">
                        @if ($product->category)
                            <a href="{{ route('categories.show', $product->category) }}" class="badge">
                                {{ $product->category->name }}
                            </a>
                        @else
                            <span class="badge">Uncategorized</span>
                        @endif
                    </dd>
                </div>
                <div class="detail-item">
                    <dt class="detail-label">Price</dt>
                    <dd class="detail-value">${{ number_format((float) $product->price, 2) }}</dd>
                </div>
                <div class="detail-item">
                    <dt class="detail-label">Stock</dt>
                    <dd class="detail-value">{{ $product->stock }}</dd>
                </div>
                <div class="detail-item detail-item-full">
                    <dt class="detail-label">Description</dt>
                    <dd class="detail-value detail-description">
                        {{ $product->description ?: 'No description provided.' }}
                    </dd>
                </div>
                <div class="detail-item">
                    <dt class="detail-label">Created</dt>
                    <dd class="detail-value">{{ $product->created_at?->format('M j, Y H:i') ?? '—' }}</dd>
                </div>
                <div class="detail-item">
                    <dt class="detail-label">Updated</dt>
                    <dd class="detail-value">{{ $product->updated_at?->format('M j, Y H:i') ?? '—' }}</dd>
                </div>
            </dl>
        </div>
    </div>
@endsection
