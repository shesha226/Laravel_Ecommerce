@extends('admin.maindesign')

@section('view_product')

<div class="container mt-4">
    <h2>Edit Product</h2>

    <form action="{{ route('admin.update_product', $product->id) }}"
        method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label>Product Name</label>
            <input type="text" name="name" value="{{ $product->name }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control">{{ $product->description }}</textarea>
        </div>

        <div class="mb-3">
            <label>Price</label>
            <input type="number" name="price" value="{{ $product->price }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Quantity</label>
            <input type="number" name="quantity" value="{{ $product->quantity }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Category</label>
            <input type="text" name="product_category"
                value="{{ $product->product_category }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Image</label>
            <input type="file" name="image" class="form-control">
            <img src="{{ asset('productimage/'.$product->image) }}" width="80" class="mt-2">
        </div>

        <button class="btn btn-primary">Update Product</button>
    </form>
</div>

@endsection