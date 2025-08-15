@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Add New Product</h2>

    {{-- Product Create Form --}}
    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Name --}}
        <div class="mb-3">
            <label class="form-label">Product Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
            @error('name')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Category --}}
        <div class="mb-3">
            <label class="form-label">Category</label>
            <select name="category_id" class="form-control" required>
                <option value="">-- Select Category --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Description --}}
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" required>{{ old('description') }}</textarea>
            @error('description')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Price --}}
        <div class="mb-3">
            <label class="form-label">Price</label>
            <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price') }}" required>
            @error('price')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Image --}}
        <div class="mb-3">
            <label class="form-label">Product Image</label>
            <input type="file" name="image" class="form-control" required>
            @error('image')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Submit --}}
        <button type="submit" class="btn btn-primary">Add Product</button>
    </form>

    <hr>

    {{-- Product List --}}
    <h3>All Products</h3>
    @if($products->count())
        <div class="row">
            @foreach($products as $prod)
                <div class="col-md-3 mb-4">
                    <div class="card">
                        @if($prod->image)
                            <img src="{{ asset('storage/' . $prod->image) }}" class="card-img-top" alt="{{ $prod->name }}">
                        @else
                            <img src="https://via.placeholder.com/200" class="card-img-top" alt="No Image">
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $prod->name }}</h5>
                            <p class="card-text">{{ $prod->description }}</p>
                            <p><strong>Price:</strong> ₹{{ $prod->price }}</p>
                            <p><strong>Category:</strong> {{ $prod->category->name ?? 'Uncategorized' }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p>No products added yet.</p>
    @endif
</div>
@endsection
