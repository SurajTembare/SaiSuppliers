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
            <h2 class="fw-bold">
                Our Product Categories
            </h2>

            <p class="text-muted">
                Explore our wide range of quality products.
            </p>
        </div>

        <div class="row g-4">

            @foreach($categories as $category)

            <div class="col-lg-3 col-md-4 col-sm-6">

                <div class="card border-0 shadow h-100">

                    <img src="{{ asset('uploads/category/'.$category->category_image) }}"
                         class="card-img-top"
                         style="height:200px;object-fit:cover;">

                    <div class="card-body text-center">

                        <h5>
                            {{ $category->category_name }}
                        </h5>

                        <p>
                            {{ Str::limit($category->category_description,50) }}
                        </p>

                        <a href="{{ route('category.products',$category->id) }}"
                           class="btn btn-primary">

                           View Products

                        </a>

                    </div>

                </div>

            </div>

            @endforeach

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