@extends('layouts.app')

@section('title', 'Create Product')

@section('content')
    <div class="page-header-row">
        <h1 class="page-title">Create Product</h1>
        <a href="{{ route('products.index') }}" class="back-link">
            &larr; Back to products
        </a>
    </div>

    <div class="card card-body card-form">
        <form method="POST" action="{{ route('products.store') }}">
            @csrf

            @include('products._form')

            <div class="form-actions">
                <a href="{{ route('products.index') }}" class="btn btn-secondary">
                    Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    Create Product
                </button>
            </div>
        </form>
    </div>
@endsection
