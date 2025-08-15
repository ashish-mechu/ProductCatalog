@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="container">
    <a href="{{ route('products.index') }}" class="btn btn-secondary mb-3">← Back to Products</a>

    <div class="card shadow">
        <div class="row g-0">
            <div class="col-md-5 text-center p-3">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" 
                         alt="{{ $product->name }}" 
                         class="img-fluid rounded"
                         style="max-height: 350px; object-fit: contain;">
                @else
                    <p class="text-muted mt-5">No image available</p>
                @endif
            </div>
            <div class="col-md-7 p-4">
                <h2>{{ $product->name }}</h2>
                <p class="text-muted">Category: {{ $product->category->name ?? 'Uncategorized' }}</p>
                <h4 class="text-success mb-3">₹ {{ number_format($product->price, 2) }}</h4>
                <p>{{ $product->description }}</p>

                <div class="mt-4">
                    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning">Edit</a>
                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger" onclick="return confirm('Delete this product?')">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
