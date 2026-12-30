@extends('layouts.app')

@section('title', 'Edit Category')

@section('content')
    <div class="page-header-row">
        <h1 class="page-title">Edit Category</h1>
        <a href="{{ route('categories.index') }}" class="back-link">
            &larr; Back to categories
        </a>
    </div>

    <div class="card card-body card-form">
        <form method="POST" action="{{ route('categories.update', $category) }}">
            @csrf
            @method('PUT')

            @include('categories._form')

            <div class="form-actions">
                <a href="{{ route('categories.index') }}" class="btn btn-secondary">
                    Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
@endsection
