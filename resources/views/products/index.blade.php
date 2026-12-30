@extends('layouts.app')

@section('title', 'Products')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Products</h1>
            <p class="page-subtitle">Manage your product inventory.</p>
        </div>
        <a href="{{ route('products.create') }}" class="btn btn-primary">
            + New Product
        </a>
    </div>

    <!-- Search & Filter Bar -->
    <form method="GET" action="{{ route('products.index') }}" class="filter-bar">
        <input type="text"
               name="search"
               value="{{ request('search') }}"
               placeholder="Search products..."
               class="form-control filter-search">

        <select name="category_id" class="form-control filter-select">
            <option value="">All categories</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) request('category_id') === (string) $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <div class="filter-actions">
            <button type="submit" class="btn btn-primary">
                Filter
            </button>
            @if (request()->filled('search') || request()->filled('category_id'))
                <a href="{{ route('products.index') }}" class="btn btn-secondary">
                    Reset
                </a>
            @endif
        </div>
    </form>

    <!-- Products Table -->
    <div class="card table-card">
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Category</th>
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
                            <td>
                                @if ($product->category)
                                    <a href="{{ route('categories.show', $product->category) }}" class="badge">
                                        {{ $product->category->name }}
                                    </a>
                                @else
                                    <span class="badge">Uncategorized</span>
                                @endif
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
                                    <form method="POST"
                                          action="{{ route('products.destroy', $product) }}"
                                          onsubmit="return confirm('Delete this product?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-link btn-link-danger">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-cell">
                                No products found.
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
