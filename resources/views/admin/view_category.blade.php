@extends('admin.maindesign')

@section('view_category')

@if(session('delete_message'))
<div class="mb-4 alert alert-success">
    {{ session('delete_message') }}
</div>
@endif

<div class="container mt-4">
    <div class="mb-4 d-flex justify-content-between align-items-center">
        <h2>Category Items</h2>

        <!-- Search Bar -->
        <form method="GET" action="{{ route('admin.view_category') }}" class="d-flex">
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

    <!-- Flash message -->
    @if(session('category_message'))
    <div class="alert alert-success">
        {{ session('category_message') }}
    </div>
    @endif

    <!-- Category List Table -->
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Category Name</th>
                    <th>Created At</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                <tr>
                    <td>{{ $category->id }}</td>
                    <td>{{ $category->category }}</td>
                    <td>{{ $category->created_at->format('Y-m-d') }}</td>
                    <td>
                        <a href="{{ route('admin.edit_category', $category->id) }}"
                            class="btn btn-sm btn-warning">Edit</a>

                        <a href="{{ route('admin.delete_category', $category->id) }}"
                            class="btn btn-sm btn-danger"
                            onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center">No categories found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection