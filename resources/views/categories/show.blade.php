@extends('layouts.app')

@section('title', $category->name)

@section('content')
    <div class="page-header-row">
        <div>
            <a href="{{ route('categories.index') }}" class="back-link">&larr; Back to Categories</a>
            <h1 class="page-title">{{ $category->name }}</h1>
            <p class="page-subtitle">Category details and associated products.</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('categories.edit', $category) }}" class="btn btn-secondary">
                Edit
            </a>
            <form method="POST"
                  action="{{ route('categories.destroy', $category) }}"
                  onsubmit="return confirm('Delete this category?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    Delete
                </button>
            </form>
        </div>
    </div>

    <div class="card card-section">
        <div class="card-body">
            <dl class="detail-grid">
                <div class="detail-item">
                    <dt class="detail-label">Name</dt>
                    <dd class="detail-value">{{ $category->name }}</dd>
                </div>
                <div class="detail-item">
                    <dt class="detail-label">Slug</dt>
                    <dd class="detail-value">{{ $category->slug }}</dd>
                </div>
                <div class="detail-item">
                    <dt class="detail-label">Products</dt>
                    <dd class="detail-value">{{ $category->products_count }}</dd>
                </div>
                <div class="detail-item">
                    <dt class="detail-label">Created</dt>
                    <dd class="detail-value">{{ $category->created_at?->format('M j, Y H:i') ?? '—' }}</dd>
                </div>
                <div class="detail-item">
                    <dt class="detail-label">Updated</dt>
                    <dd class="detail-value">{{ $category->updated_at?->format('M j, Y H:i') ?? '—' }}</dd>
                </div>
            </dl>
        </div>
    </div>

    <div class="section-header">
        <h2 class="section-title">Products in this category</h2>
        <a href="{{ route('products.create', ['category_id' => $category->id]) }}" class="btn btn-primary btn-sm">
            + New Product
        </a>
    </div>

    <div class="card table-card">
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th class="text-right">Price</th>
                        <th class="text-right">Stock</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td class="col-name">
                                <a href="{{ route('products.show', $product) }}" class="detail-link">
                                    {{ $product->name }}
                                </a>
                            </td>
                            <td class="text-right">
                                ${{ number_format((float) $product->price, 2) }}
                            </td>
                            <td class="text-right">
                                {{ $product->stock }}
                            </td>
                            <td class="text-right">
                                <div class="row-actions">
                                    <a href="{{ route('products.show', $product) }}" class="btn-link btn-link-edit">
                                        View
                                    </a>
                                    <a href="{{ route('products.edit', $product) }}" class="btn-link btn-link-edit">
                                        Edit
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-cell">
                                No products in this category yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($products->hasPages())
            <div class="pagination-wrapper">
                {{ $products->links() }}
            </div>
        @endif
    </div>
@endsection
