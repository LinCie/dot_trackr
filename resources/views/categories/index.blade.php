@extends('layouts.app')

@section('title', 'Categories')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Categories</h1>
            <p class="page-subtitle">Manage your product categories.</p>
        </div>
        <a href="{{ route('categories.create') }}" class="btn btn-primary">
            + New Category
        </a>
    </div>

    <!-- Search Bar -->
    <form method="GET" action="{{ route('categories.index') }}" class="filter-bar">
        <input type="text"
               name="search"
               value="{{ request('search') }}"
               placeholder="Search categories..."
               class="form-control filter-search">

        <div class="filter-actions">
            <button type="submit" class="btn btn-primary">
                Filter
            </button>
            @if (request()->filled('search'))
                <a href="{{ route('categories.index') }}" class="btn btn-secondary">
                    Reset
                </a>
            @endif
        </div>
    </form>

    <!-- Categories Table -->
    <div class="card table-card">
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Slug</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td class="col-name">
                                <a href="{{ route('categories.show', $category) }}" class="detail-link">
                                    {{ $category->name }}
                                </a>
                            </td>
                            <td>
                                {{ $category->slug }}
                            </td>
                            <td class="text-right">
                                <div class="row-actions">
                                    <a href="{{ route('categories.show', $category) }}" class="btn-link btn-link-edit">
                                        View
                                    </a>
                                    <a href="{{ route('categories.edit', $category) }}" class="btn-link btn-link-edit">
                                        Edit
                                    </a>
                                    <form method="POST"
                                          action="{{ route('categories.destroy', $category) }}"
                                          onsubmit="return confirm('Delete this category?');">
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
                            <td colspan="3" class="empty-cell">
                                No categories found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($categories->hasPages())
            <div class="pagination-wrapper">
                {{ $categories->links() }}
            </div>
        @endif
    </div>
@endsection
