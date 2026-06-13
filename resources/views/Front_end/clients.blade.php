@extends('front_end.master')

@section('content')

<!-- Page Header -->
<section class="py-5 bg-light" style="margin-top: 200px !important;">
     <div class="container text-center">
         <h1 class="fw-bold mb-4">Our Esteemed Clients</h1>
         <p class="lead text-muted mx-auto" style="max-width:900px;">
             Sai Suppliers proudly serves retailers, distributors, and businesses across multiple industries.
             We supply quality wholesale and retail products ranging from stationery and envelopes to backpacks,
             covers, and more.
         </p>
     </div>
  

<!-- Client Logos -->
<section class="py-5">
    <div class="container">
        <div class="row text-center mb-4">
            <div class="col">
                <h2 class="fw-bold mb-2">Trusted by Our Clients</h2>
                <p class="text-muted">
                    We proudly serve retailers, distributors, and businesses across multiple industries.
                </p>
            </div>
        </div>

        <div class="row g-4 justify-content-center align-items-center">

            <div class="col-md-3 col-sm-4 col-6 d-flex justify-content-center">
                <div class="card border-0 shadow-sm p-3 w-100 text-center">
                    <img src="{{ asset('front_end/img/sai7.png') }}" alt="Client 1 Logo" class="img-fluid mx-auto"
                        style="max-height:80px; object-fit:contain;">
                </div>
            </div>

            <div class="col-md-3 col-sm-4 col-6 d-flex justify-content-center">
                <div class="card border-0 shadow-sm p-3 w-100 text-center">
                    <img src="{{ asset('front_end/img/sai8.png') }}" alt="Client 2 Logo" class="img-fluid mx-auto"
                        style="max-height:80px; object-fit:contain;">
                </div>
            </div>

            <div class="col-md-3 col-sm-4 col-6 d-flex justify-content-center">
                <div class="card border-0 shadow-sm p-3 w-100 text-center">
                    <img src="{{ asset('front_end/img/sai9.png') }}" alt="Client 3 Logo" class="img-fluid mx-auto"
                        style="max-height:80px; object-fit:contain;">
                </div>
            </div>

            <div class="col-md-3 col-sm-4 col-6 d-flex justify-content-center">
                <div class="card border-0 shadow-sm p-3 w-100 text-center">
                    <img src="{{ asset('front_end/img/sai10.png') }}" alt="Client 4 Logo" class="img-fluid mx-auto"
                        style="max-height:80px; object-fit:contain;">
                </div>
            </div>

            <div class="col-md-3 col-sm-4 col-6 d-flex justify-content-center">
                <div class="card border-0 shadow-sm p-3 w-100 text-center">
                    <img src="{{ asset('front_end/img/sai11.png') }}" alt="Client 5 Logo" class="img-fluid mx-auto"
                        style="max-height:80px; object-fit:contain;">
                </div>
            </div>

        </div>
    </div>
</section>

<!-- About Company -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-md-10">
                <h2 class="fw-bold mb-4">Sai Suppliers</h2>

                <p class="text-muted fs-5">
                    Sai Suppliers is a trusted wholesale and retail distributor providing a wide range of products,
                    including envelope stationery, backpacks, covers, and other office and school essentials.
                    Our commitment to quality, fast delivery, and competitive pricing makes us a reliable partner
                    for businesses and retailers across India.
                </p>

                <p class="text-muted fs-5">
                    With over 15 years of experience, we understand the needs of our clients and ensure consistent
                    service and premium products. Our diverse catalog allows clients to find everything they need
                    under one roof.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Call To Action -->
<section class="py-5 bg-primary text-white mb-5">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-md-9">
                <h2 class="fw-bold mb-3">Looking for More?</h2>

                <p class="mb-4">
                    Browse our online shop or get in touch with us directly.
                    Our team is ready to help you source the products you need.
                </p>

                <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center">

                    <a href="https://shop.saisuppliers.com"
                        target="_blank"
                        class="btn btn-light btn-lg">
                        Browse Products
                    </a>

                    <a href="https://wa.me/919226439223?text=Hello,%20I%20am%20interested%20in%20your%20products"
                        target="_blank"
                        class="btn btn-success btn-lg">
                        Contact on WhatsApp
                    </a>

                </div>
            </div>
        </div>
    </div>
</section>

@endsection