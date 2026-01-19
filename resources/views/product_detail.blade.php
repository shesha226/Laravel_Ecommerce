@extends('main_design')
@section('produt_deatail')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="border-0 shadow-sm card position-relative">
                {{-- NEW Badge --}}
                @if($product->created_at->gt(now()->subDays(7)))
                <span class="top-0 px-3 py-1 m-3 text-white rounded position-absolute start-0 bg-danger">

                </span>
                @endif

                {{-- Product Image --}}
                <img src="{{ $product->image
                    ? asset('productimage/' . $product->image)
                    : asset('images/no-image.png') }}"
                    class="card-img-top img-fluid rounded-top"
                    alt="{{ $product->name }}">

                <div class="card-body">
                    <h3 class="card-title">{{ $product->name }}</h3>

                    <p class="fw-bold text-primary h5">
                        Price: ${{ number_format($product->price, 2) }}
                    </p>

                    <p>
                        <span class="badge bg-success">
                            {{ $product->category?->name ?? 'Uncategorized' }}
                        </span>
                    </p>

                    <p class="mt-3 card-text text-muted">
                        Discription:
                        {{ $product->description }}
                    </p>

                    <div class="mt-4 d-flex justify-content-between">
                        <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">
                            <i class="fa fa-arrow-left me-1"></i> Back
                        </a>

                        {{-- Add to Cart Button --}}
                        <form action="{{ route('cart.store', $product->id) }}" method="GET">
                            @csrf
                            <button type="submit" class="btn btn-success">
                                <i class="fa fa-shopping-cart me-1"></i> Add to Cart
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

@endsection