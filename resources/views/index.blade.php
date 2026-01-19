 @extends('main_design')
 @section('index')
 <div class="container">
     <h2 class="mb-4">Latest Products</h2>
     <div class="row">
         @forelse($products as $product)
         <div class="mb-4 col-sm-6 col-md-4 col-lg-3">
             <a href="{{ route('produt_deatail', $product->id ?? '') }}"
                 class="text-decoration-none text-dark d-block h-100">

                 <div class="product-card h-100">
                     <h5>{{ $product->name }}</h5>

                     <p class="fw-bold">
                         Price ${{ number_format($product->price, 2) }}
                     </p>

                     <span class="badge bg-success">
                         {{ $product->category?->name ?? 'Uncategorized' }}
                     </span>

                     <img
                         src="{{ $product->image
                            ? asset('productimage/' . $product->image)
                            : asset('images/no-image.png') }}"
                         alt="{{ $product->name }}"
                         class="my-2 img-fluid">

                     <p class="mt-2 text-muted">
                         {{ Str::limit($product->description, 50) }}
                     </p>
                 </div>

             </a>
         </div>
         @empty
         <div class="text-center col-12">
             <p class="text-muted">No products found.</p>
         </div>
         @endforelse
     </div>

     <!-- Pagination -->
     <div class="mt-4 text-center">

     </div>

     <div class="mt-4 text-center">
         <a href="#" class="btn btn-outline-primary">View All Products</a>
     </div>
 </div>
 @endsection