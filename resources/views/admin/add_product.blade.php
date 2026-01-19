@extends('admin.maindesign')

@section('add_product')

@if(session('success'))
<div class="mb-4 alert alert-success">
    {{ session('success') }}
</div>
@endif

<div class="container mt-4">
    <h2 class="mb-4">Add New Product</h2>
    <form action="{{ route('admin.postaddproduct') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="product_name" class="form-label">Product Name</label>
            <input type="text" name="product_name" id="product_name" class="form-control" placeholder="Enter product name" required>
        </div>

        <div class="mb-3">
            <label for="product_description" class="form-label">Product Description</label>
            <input type="text" name="product_description" id="product_description" class="form-control" placeholder="Enter product description" required>
        </div>

        <div class="mb-3">
            <label for="product_price" class="form-label">Price</label>
            <input type="text" name="product_price" id="product_price" class="form-control" placeholder="Enter product price" required>
        </div>

        <div class="mb-3">
            <label for="product_quantity" class="form-label">Quantity</label>
            <input type="text" name="product_quantity" id="product_quantity" class="form-control" placeholder="Enter product quantity" required>
        </div>

        <div class="mb-3">
            <label for="product_image" class="form-label">Image</label>
            <input type="file" name="product_image" id="product_image" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="product_category" class="form-label">Product Category</label>
            <select name="category_section" class="mb-3">
                @foreach ($categories as $category)
                <option value="{{ $category->id }}">{{ $category->category }}</option>
                @endforeach

            </select>
        </div>


        <button type="submit" class="btn btn-primary">Add Product</button>
    </form>
</div>

@endsection