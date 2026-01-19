@extends('admin.maindesign')

@section('add_category')

@if(session('category_massage'))
<div class="mb-4 alert alert-success">
    {{ session('category_massage') }}
</div>
@endif

<div class="container mt-4">
    <h2 class="mb-4">Add New Category</h2>
    <form action="{{ route('admin.postaddcategory') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="category_name" class="form-label">Category Name</label>
            <input type="text" name="category" id="category_name" class="form-control" placeholder="Enter category name" required>
        </div>
        <button type="submit" class="btn btn-primary">Add Category</button>
    </form>
</div>

@endsection