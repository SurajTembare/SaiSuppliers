@extends('front_end.master')

@section('content')

<!-- About Header -->
 
 
<section class="bg-light py-5 mt-5" style="margin-top: 200px !important;">
    <div class="container text-center">
        <h1 class="fw-bold mb-4">About Sai Suppliers</h1>

        <p class="lead text-muted mx-auto" style="max-width:900px;">
            For over 15 years, Sai Suppliers has been a trusted name in wholesale
            and retail distribution in Phaltan and nearby regions, delivering
            quality products and outstanding customer service.
        </p>
    </div>
</section>

<!-- Our Story -->
<section class="py-5">
    <div class="container">

        <div class="row align-items-center">

            <div class="col-lg-6 mb-4">
                <h2 class="fw-bold mb-4">Our Story</h2>

                <p class="text-muted fs-5">
                    Sai Suppliers was founded with a simple vision to provide
                    quality products at fair prices while building lasting
                    customer relationships.
                </p>

                <p class="text-muted fs-5">
                    What began as a small local supplier has grown into a trusted
                    wholesale and retail business serving thousands of customers
                    across the region.
                </p>

                <p class="text-muted fs-5">
                    Our commitment to quality, reliability and customer
                    satisfaction remains at the core of everything we do.
                </p>
            </div>

            <div class="col-lg-6">
                <div class="card shadow border-0 rounded-3 overflow-hidden">
                    <img src="{{ asset('front_end/img/warehouse.jpg') }}"
                         class="img-fluid"
                         alt="Sai Suppliers">
                </div>
            </div>

        </div>

    </div>
</section>

<!-- Mission & Vision -->
<section class="bg-light py-5">
    <div class="container">

        <div class="row">

            <div class="col-lg-6 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">

                        <h3 class="fw-bold mb-4">
                            <i class="fas fa-bullseye me-2 text-primary"></i>
                            Our Mission
                        </h3>

                        <p class="text-muted fs-5 mb-0">
                            To be the most reliable supply partner by offering
                            quality products, competitive pricing, and
                            exceptional customer service.
                        </p>

                    </div>
                </div>
            </div>

            <div class="col-lg-6 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">

                        <h3 class="fw-bold mb-4">
                            <i class="fas fa-eye me-2 text-primary"></i>
                            Our Vision
                        </h3>

                        <p class="text-muted fs-5 mb-0">
                            To become Maharashtra's leading wholesale and retail
                            supplier, recognized for integrity, quality and
                            customer satisfaction.
                        </p>

                    </div>
                </div>
            </div>

        </div>

    </div>
</section>

<!-- Why Choose Us -->
<section class="py-5">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="fw-bold">Why Choose Us</h2>

            <p class="text-muted fs-5">
                What makes Sai Suppliers the right choice for your business.
            </p>
        </div>

        <div class="row">

            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <i class="fas fa-check-circle text-success fs-3 me-2"></i>
                        Premium quality products from trusted manufacturers
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <i class="fas fa-check-circle text-success fs-3 me-2"></i>
                        Competitive wholesale and retail pricing
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <i class="fas fa-check-circle text-success fs-3 me-2"></i>
                        Fast and reliable delivery across the region
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <i class="fas fa-check-circle text-success fs-3 me-2"></i>
                        Personalized customer service
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <i class="fas fa-check-circle text-success fs-3 me-2"></i>
                        Wide range of products under one roof
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <i class="fas fa-check-circle text-success fs-3 me-2"></i>
                        Flexible payment options for businesses
                    </div>
                </div>
            </div>

        </div>

    </div>
</section>

<!-- Statistics -->
<section class="bg-primary text-white py-5 mb-5">
    <div class="container">

        <div class="row text-center">

            <div class="col-md-3 mb-4">
                <h1 class="display-4 fw-bold">15+</h1>
                <p class="mb-0 fs-5">Years Experience</p>
            </div>

            <div class="col-md-3 mb-4">
                <h1 class="display-4 fw-bold">5000+</h1>
                <p class="mb-0 fs-5">Happy Customers</p>
            </div>

            <div class="col-md-3 mb-4">
                <h1 class="display-4 fw-bold">1000+</h1>
                <p class="mb-0 fs-5">Products</p>
            </div>

            <div class="col-md-3 mb-4">
                <h1 class="display-4 fw-bold">100%</h1>
                <p class="mb-0 fs-5">Commitment</p>
            </div>

        </div>

    </div>
</section style="margin-top: 80px !important;">

@endsection