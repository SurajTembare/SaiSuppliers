@extends('front_end.master')
@section('content')
<style>
    .slider-img {
        width: 100%;
        height: 100vh;
        object-fit: cover;
    }

    .carousel-item {
        position: relative;
    }

    .carousel-item::before {
        content: "";
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, 0.45);
    }

    .carousel-caption-custom {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);

        width: 80%;
        text-align: center;
        z-index: 2;
    }

    .slider-title {
        color: #fff;
        font-size: 70px;
        font-weight: 700;
        margin-bottom: 20px;
        text-shadow: 2px 2px 15px rgba(0, 0, 0, 0.7);
    }

    .slider-subtitle {
        color: #fff;
        font-size: 24px;
        text-shadow: 1px 1px 10px rgba(0, 0, 0, 0.7);
    }

    .carousel-control-prev,
    .carousel-control-next {
        z-index: 10;
    }
</style>
<div class="container-fluid p-0 mb-5 hero-header">

    @if($sliders->count() > 0)

    <div id="heroSlider"
        class="carousel slide"
        data-bs-ride="carousel"
        data-bs-interval="3000">

        <div class="carousel-inner">

            @foreach($sliders as $key => $slider)

            <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">

                <img src="{{ asset('uploads/sliders/'.$slider->image) }}"
                    class="slider-img"
                    alt="{{ $slider->title }}">

                <div class="carousel-caption-custom">

                    <h1 class="slider-title">
                        {{ $slider->title }}
                    </h1>

                    <p class="slider-subtitle">
                        {{ $slider->subtitle }}
                    </p>

                </div>

            </div>

            @endforeach

        </div>

        @if($sliders->count() > 1)

        <button class="carousel-control-prev"
            type="button"
            data-bs-target="#heroSlider"
            data-bs-slide="prev">

            <span class="carousel-control-prev-icon"></span>

        </button>

        <button class="carousel-control-next"
            type="button"
            data-bs-target="#heroSlider"
            data-bs-slide="next">

            <span class="carousel-control-next-icon"></span>

        </button>

        @endif

    </div>

    @endif

</div>


<!-- Featurs Section Start -->
<div class="container-fluid featurs py-5">
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="featurs-item text-center rounded bg-light p-4">
                    <div class="featurs-icon btn-square rounded-circle bg-secondary mb-5 mx-auto">
                        <i class="fas fa-clock fa-3x text-white"></i>
                    </div>
                    <div class="featurs-content text-center">
                        <h5>15+ Years</h5>
                        <p class="mb-0">Of trusted service</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="featurs-item text-center rounded bg-light p-4">
                    <div class="featurs-icon btn-square rounded-circle bg-secondary mb-5 mx-auto">
                        <i class="fas fa-user-shield fa-3x text-white"></i>
                    </div>
                    <div class="featurs-content text-center">
                        <h5>Quality Assured</h5>
                        <p class="mb-0">100% Premium products only</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="featurs-item text-center rounded bg-light p-4">
                    <div class="featurs-icon btn-square rounded-circle bg-secondary mb-5 mx-auto">
                        <i class="fas fa-truck fa-3x text-white"></i>
                    </div>
                    <div class="featurs-content text-center">
                        <h5>Fast Delivery</h5>
                        <p class="mb-0">Quick & reliable shipping</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="featurs-item text-center rounded bg-light p-4">
                    <div class="featurs-icon btn-square rounded-circle bg-secondary mb-5 mx-auto">
                        <i class="fa fa-phone-alt fa-3x text-white"></i>
                    </div>
                    <div class="featurs-content text-center">
                        <h5>Best Prices</h5>
                        <p class="mb-0">Competitive wholesale rates</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Featurs Section End -->


<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Our Product Categories</h2>
            <p class="text-muted">Explore our wide range of quality stationery and office supplies.</p>
        </div>
        <div class="g-4 row">
            <div class="col-md-3 col-sm-6">
                <div class="h-100 text-center shadow-sm card" style="min-height: 280px;">
                    <div class="d-flex flex-column align-items-center text-center card-body">
                        <div class="mt-auto text-primary" style="font-size: 50px;"><svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-file-text" aria-hidden="true">
                                <path d="M6 22a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h8a2.4 2.4 0 0 1 1.704.706l3.588 3.588A2.4 2.4 0 0 1 20 8v12a2 2 0 0 1-2 2z"></path>
                                <path d="M14 2v5a1 1 0 0 0 1 1h5"></path>
                                <path d="M10 9H8"></path>
                                <path d="M16 13H8"></path>
                                <path d="M16 17H8"></path>
                            </svg></div>
                        <div class="mt-auto card-title h5">Bank Stationery</div>
                        <p class="small text-muted mt-auto card-text">Explore products in this category.</p><a role="button" tabindex="0" href="/products/bank-stationery" class="mt-auto btn btn-outline-primary">View Products</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="h-100 text-center shadow-sm card" style="min-height: 280px;">
                    <div class="d-flex flex-column align-items-center text-center card-body">
                        <div class="mt-auto text-primary" style="font-size: 50px;"><svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-briefcase" aria-hidden="true">
                                <path d="M16 20V4a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
                                <rect width="20" height="14" x="2" y="6" rx="2"></rect>
                            </svg></div>
                        <div class="mt-auto card-title h5">Corporate Stationery</div>
                        <p class="small text-muted mt-auto card-text">Explore products in this category.</p><a role="button" tabindex="0" href="/products/corporate-stationery" class="mt-auto btn btn-outline-primary">View Products</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="h-100 text-center shadow-sm card" style="min-height: 280px;">
                    <div class="d-flex flex-column align-items-center text-center card-body">
                        <div class="mt-auto text-primary" style="font-size: 50px;"></div>
                        <div class="mt-auto card-title h5">Office Essentials</div>
                        <p class="small text-muted mt-auto card-text">Explore products in this category.</p><a role="button" tabindex="0" href="/products/office-essentials" class="mt-auto btn btn-outline-primary">View Products</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="h-100 text-center shadow-sm card" style="min-height: 280px;">
                    <div class="d-flex flex-column align-items-center text-center card-body">
                        <div class="mt-auto text-primary" style="font-size: 50px;"><svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-package" aria-hidden="true">
                                <path d="M11 21.73a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73z"></path>
                                <path d="M12 22V12"></path>
                                <polyline points="3.29 7 12 12 20.71 7"></polyline>
                                <path d="m7.5 4.27 9 5.15"></path>
                            </svg></div>
                        <div class="mt-auto card-title h5">Retail Stationery</div>
                        <p class="small text-muted mt-auto card-text">Explore products in this category.</p><a role="button" tabindex="0" href="/products/retail-stationery" class="mt-auto btn btn-outline-primary">View Products</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="h-100 text-center shadow-sm card" style="min-height: 280px;">
                    <div class="d-flex flex-column align-items-center text-center card-body">
                        <div class="mt-auto text-primary" style="font-size: 50px;"><svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-briefcase" aria-hidden="true">
                                <path d="M16 20V4a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
                                <rect width="20" height="14" x="2" y="6" rx="2"></rect>
                            </svg></div>
                        <div class="mt-auto card-title h5">Business Stationery</div>
                        <p class="small text-muted mt-auto card-text">Explore products in this category.</p><a role="button" tabindex="0" href="/products/business-stationery" class="mt-auto btn btn-outline-primary">View Products</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="h-100 text-center shadow-sm card" style="min-height: 280px;">
                    <div class="d-flex flex-column align-items-center text-center card-body">
                        <div class="mt-auto text-primary" style="font-size: 50px;"><svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-book-open" aria-hidden="true">
                                <path d="M12 7v14"></path>
                                <path d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z"></path>
                            </svg></div>
                        <div class="mt-auto card-title h5">Educational Stationery</div>
                        <p class="small text-muted mt-auto card-text">Explore products in this category.</p><a role="button" tabindex="0" href="/products/educational-stationery" class="mt-auto btn btn-outline-primary">View Products</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="h-100 text-center shadow-sm card" style="min-height: 280px;">
                    <div class="d-flex flex-column align-items-center text-center card-body">
                        <div class="mt-auto text-primary" style="font-size: 50px;"></div>
                        <div class="mt-auto card-title h5">Envelopes</div>
                        <p class="small text-muted mt-auto card-text">Explore products in this category.</p><a role="button" tabindex="0" href="/products/envelopes" class="mt-auto btn btn-outline-primary">View Products</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="h-100 text-center shadow-sm card" style="min-height: 280px;">
                    <div class="d-flex flex-column align-items-center text-center card-body">
                        <div class="mt-auto text-primary" style="font-size: 50px;"><svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-user" aria-hidden="true">
                                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg></div>
                        <div class="mt-auto card-title h5">Accessories</div>
                        <p class="small text-muted mt-auto card-text">Explore products in this category.</p><a role="button" tabindex="0" href="/products/accessories" class="mt-auto btn btn-outline-primary">View Products</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- Featurs Start -->
<div class="container">
    <div class="text-center mb-4">
        <h2 class="fw-bold pt-3">Why Choose Sai Suppliers?</h2>
    </div>
    <div class="row" style="font-size:larger;font-weight:bolder;">
        <div class="mb-4 col-md-4">
            <div class="h-100 shadow-sm card" style="min-height: 220px;">
                <div class="card-body">
                    <div class="mt-4 card-title">Wholesale Distribution</div>
                    <p class="text-muted mt-3 card-text">Bulk orders with competitive pricing for retailers and businesses.</p>
                </div>
            </div>
        </div>
        <div class="mb-4 col-md-4">
            <div class="h-100 shadow-sm card" style="min-height: 220px;">
                <div class="card-body">
                    <div class="mt-4 card-title h5">Retail Solutions</div>
                    <p class="text-muted mt-3 card-text">Quality products for individual customers with excellent service.</p>
                </div>
            </div>
        </div>
        <div class="mb-4 col-md-4">
            <div class="h-100 shadow-sm card" style="min-height: 220px;">
                <div class="card-body">
                    <div class="mt-4 card-title h5">Wide Product Range</div>
                    <p class="text-muted mt-3 card-text">Diverse catalog covering all your supply needs under one roof.</p>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Featurs End -->







<!-- Tastimonial Start -->
<div class="container-fluid py-5 bg-light">
    <div class="container">

        <!-- Heading -->
        <div class="text-center mb-5">
            <h1 class="fw-bold text-dark">Trusted by Our Clients</h1>
            <p class="text-muted">
                We proudly serve retailers, distributors, and businesses across multiple industries.
            </p>
        </div>

        <!-- Logo Slider -->
        <div class="owl-carousel testimonial-carousel">

            @foreach($clients as $client)

            <div class="text-center">

                <img src="{{ asset('uploads/clients/'.$client->client_logo) }}"
                    alt="{{ $client->client_name }}"
                    class="img-fluid mx-auto d-block"
                    style="
                        max-width:500px;
                        width:100%;
                        height:auto;
                        object-fit:contain;
                     ">

            </div>

            @endforeach

        </div>

    </div>
</div>
<!-- Tastimonial End -->

<script>
    document.addEventListener('DOMContentLoaded', function() {
        let slider = document.querySelector('#heroSlider');

        if (slider) {
            let carousel = new bootstrap.Carousel(slider, {
                interval: 3000,
                ride: 'carousel',
                pause: false,
                wrap: true
            });

            carousel.cycle();
        }
    });
</script>
@endsection