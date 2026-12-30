@extends('layouts.app')

@section('title', 'Edit Product')

@section('content')
    <div class="page-header-row">
        <h1 class="page-title">Edit Product</h1>
        <a href="{{ route('products.index') }}" class="back-link">
            &larr; Back to products
        </a>
    </div>

    <div class="card card-body card-form">
        <form method="POST" action="{{ route('products.update', $product) }}">
            @csrf
            @method('PUT')

            @include('products._form')

            <div class="form-actions">
                <a href="{{ route('products.index') }}" class="btn btn-secondary">
                    Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
@endsection
