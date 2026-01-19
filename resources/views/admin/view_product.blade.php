@extends('admin.maindesign')

@section('view_product')

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<div class="container mt-4">



    <div class="container mt-4">
        <div class="mb-4 d-flex justify-content-between align-items-center">
            <h2 class="mb-4">Product List</h2>

            <!-- Search Bar -->
            <form method="GET" action="{{ route('admin.search_products') }}" class="d-flex">
                <input
                    type="text"
                    name="search"
                    class="form-control me-2"
                    placeholder="Search category..."
                    value="{{ request('search') }}">
                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-search"></i>
                </button>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Product Name</th>
                        <th>Description</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Category</th>
                        <th>Created At</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>

                        <td>
                            @if($product->image)
                            <img src="{{ asset('productimage/'.$product->image) }}"
                                width="60" height="60"
                                class="rounded">
                            @else
                            <span class="text-muted">No Image</span>
                            @endif
                        </td>

                        <td>{{ $product->name }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($product->description, 20) }}</td>

                        <td>Rs. {{ number_format($product->price, 2) }}</td>
                        <td>{{ $product->quantity }}</td>
                        <td>{{ $product->product_category }}</td>
                        <td>{{ $product->created_at->format('Y-m-d') }}</td>
                        <td>
                            <a href="{{ route('admin.edit_product', $product->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <a href="{{ route('admin.delete_product', $product->id) }}" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted">
                            No products found
                        </td>
                    </tr>
                    @endforelse


                </tbody>
            </table>
            <div class="mt-3">

            </div>
        </div>
    </div>

    @endsection