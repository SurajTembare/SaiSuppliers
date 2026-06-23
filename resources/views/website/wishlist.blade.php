@extends('website.master')

@section('content')

<div class="container py-5 mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4"
        style="margin-top:100px;">

        <h2 class="fw-bold mb-0">
            My Wishlist
        </h2>

        <span class="badge bg-danger fs-6">
            {{ count($wishlists) }} Items
        </span>

    </div>

    <div class="row g-4">

        @forelse($wishlists as $wishlist)

        <div class="col-lg-3 col-md-4 col-sm-6">

            <div class="card border-0 shadow h-100">

                <div class="position-relative wishlist-card">

                    <img src="{{ asset('uploads/product/'.$wishlist->product->product_image) }}"
                        class="card-img-top p-3"
                        style="height:250px;object-fit:contain;">

                    <!-- Hover Icons -->
                    <div class="position-absolute top-50 start-50 translate-middle
                                d-flex gap-2 opacity-0 wishlist-icons">

                        <!-- View -->
                        <a href="{{ route('website.product.details',$wishlist->product->id) }}"
                            class="btn btn-light rounded-circle shadow">

                            <i class="fas fa-eye"></i>

                        </a>

                        <!-- Remove -->
                        <a href="{{ route('wishlist.remove',$wishlist->id) }}"
                            class="btn btn-danger rounded-circle shadow">

                            <i class="fas fa-trash"></i>

                        </a>

                    </div>

                </div>

                <div class="card-body text-center">

                    <h5 class="fw-bold">
                        {{ $wishlist->product->product_name }}
                    </h5>

                    <h4 class="text-primary">
                        ₹{{ number_format($wishlist->product->price) }}
                    </h4>

                </div>

            </div>

        </div>

        @empty

        <div class="col-12">

            <div class="card border-0 shadow-sm">

                <div class="card-body text-center py-5">

                    <h3 class="text-muted">
                        ❤️ Wishlist is Empty
                    </h3>

                    <p class="text-secondary">
                        Add products to your wishlist and they will appear here.
                    </p>

                    <a href="{{ route('products') }}"
                        class="btn btn-primary">
                        Continue Shopping
                    </a>

                </div>

            </div>

        </div>

        @endforelse

    </div>

</div>

<!-- Font Awesome -->
<link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
    .wishlist-card {
        overflow: hidden;
    }

    .wishlist-card img {
        transition: 0.4s ease;
    }

    .wishlist-icons {
        transition: 0.4s ease;
    }

    .wishlist-card:hover img {
        transform: scale(1.08);
        opacity: 0.7;
    }

    .wishlist-card:hover .wishlist-icons {
        opacity: 1 !important;
    }
</style>

@endsection