@extends('website.master')

@section('content')

<style>
    .product-card {
        overflow: hidden;
    }

    .product-icons {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        display: flex;
        gap: 10px;
        opacity: 0;
        transition: 0.4s;
    }

    .product-card:hover .product-icons {
        opacity: 1;
    }

    .product-card img {
        transition: 0.4s;
    }

    .product-card:hover img {
        transform: scale(1.08);
    }

    .icon-btn {
        width: 45px;
        height: 45px;
        background: #fff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        color: #000;
        box-shadow: 0 3px 10px rgba(0, 0, 0, .15);
        transition: .3s;
    }

    .icon-btn:hover {
        transform: translateY(-5px);
        color: #0d6efd;
    }
</style>


<section class="py-5 mt-5">
    <div class="container">

        <!-- Page Header -->
        <div class="mb-5">
            <h1 class="fw-bold display-4">Shop Grid</h1>

            <nav>
                <a href="{{ url('/website/index') }}" class="text-decoration-none">
                    Home
                </a>

                <span class="mx-2">•</span>

                <span>Shop Grid</span>
            </nav>
        </div>

        <div class="row">

            <!-- Sidebar -->
            <div class="col-lg-3">

                <h3 class="fw-bold mb-4">
                    Categories
                </h3>

                <hr>

                @foreach($categories as $category)

                <div class="d-flex justify-content-between align-items-center py-3">

                    <a href="{{ route('website.product',['category'=>$category->id]) }}"
                        class="text-dark text-decoration-none">
                        {{ $category->category_name }}

                    </a>

                    <span class="badge bg-light text-dark rounded-pill">
                        {{ $category->products_count }}
                    </span>

                </div>

                @endforeach

                <div class="mt-5">

                    <h4 class="fw-bold">
                        Reset Filter
                    </h4>

                    <hr>

                    <a href="{{ route('website.product') }}"
                        class="btn btn-dark px-4 py-3">
                        Reset Filter
                    </a>

                </div>

            </div>

            <!-- Product Section -->
            <div class="col-lg-9">

                <!-- Top Bar -->
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">

                    <div>
                        Showing {{ $products->firstItem() ?? 0 }}
                        -
                        {{ $products->lastItem() ?? 0 }}
                        of
                        {{ $products->total() }}
                        results
                    </div>

                    <form method="GET">

                        <select name="sort"
                            class="form-select"
                            onchange="this.form.submit()">

                            <option value="">
                                Default Sorting
                            </option>

                            <option value="low-high">
                                Price Low To High
                            </option>

                            <option value="high-low">
                                Price High To Low
                            </option>

                            <option value="latest">
                                Latest Products
                            </option>

                        </select>

                    </form>

                </div>

                <!-- Product Grid -->
                <div class="row g-4">

                    @foreach($products as $product)

                    <div class="col-lg-4 col-md-6">

                        <div class="card h-100 border-0 shadow-sm">
                            <div class="position-relative product-card">

                                <img src="{{ asset('uploads/product/'.$product->product_image) }}"
                                    class="card-img-top p-3"
                                    style="height:280px;object-fit:contain;">

                                <!-- Hover Icons -->
                                <div class="product-icons">

                                    <!-- View -->
                                    <a href="{{ route('website.product.details',$product->id) }}"
                                        class="icon-btn">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <!-- cart -->
                                    <form action="{{ route('cart.add',$product->id) }}"
                                        method="POST"
                                        style="display:inline;">

                                        @csrf

                                        <button type="submit"
                                            class="icon-btn border-0 bg-transparent"
                                            data-bs-toggle="tooltip"
                                            title="Add To Cart">

                                            <i class="fas fa-shopping-cart"></i>

                                        </button>

                                    </form>

                                    <!-- Wishlist -->
                                    <a href="{{ route('wishlist.add',$product->id) }}"
                                        class="icon-btn">
                                        <i class="fas fa-heart"></i>
                                    </a>

                                </div>

                            </div>

                            <div class="card-body">

                                <h6 class="fw-bold">

                                    {{ $product->product_name }}

                                </h6>

                                <h5 class="text-primary">

                                    ₹{{ number_format($product->price) }}

                                </h5>

                            </div>

                            <!-- <div class="card-footer bg-white border-0">

                                <a href="{{ route('website.product.details',$product->id) }}"
                                    class="btn btn-outline-primary w-100">

                                    View Details

                                </a>

                            </div> -->

                        </div>

                    </div>

                    @endforeach

                </div>

                <!-- Pagination -->
                <div class="mt-5 d-flex justify-content-center">

                    {{ $products->links() }}

                </div>

            </div>

        </div>

    </div>
</section>

@endsection