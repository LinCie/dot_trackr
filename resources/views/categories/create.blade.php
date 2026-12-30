@extends('layouts.app')

@section('title', 'Create Category')

@section('content')
    <div class="page-header-row">
        <h1 class="page-title">Create Category</h1>
        <a href="{{ route('categories.index') }}" class="back-link">
            &larr; Back to categories
        </a>
    </div>

    <div class="card card-body card-form">
        <form method="POST" action="{{ route('categories.store') }}">
            @csrf

            @include('categories._form')

            <div class="form-actions">
                <a href="{{ route('categories.index') }}" class="btn btn-secondary">
                    Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    Create Category
                </button>
            </div>
        </form>
    </div>
@endsection
