@extends('website.master')

@section('content')

<main class="about-page" style="margin-top:120px;">

    <!-- Hero Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9 text-center">

                    <h1 class="display-4 fw-bold text-primary mb-3">
                        Who We Are
                    </h1>

                    <p class="lead text-muted mb-4">
                        Welcome to Sai Suppliers
                    </p>

                    <p class="fs-5 text-dark">
                        We provide Gold Loan Envelopes designed with high precision.
                        Our envelopes undergo rigorous quality checks under expert supervision
                        to ensure superior standards. We offer customized solutions and
                        reliable products at competitive prices across India.
                    </p>

                </div>
            </div>
        </div>
    </section>

    <!-- Vision & Mission -->
    <section class="py-5">
        <div class="container">

            <div class="row g-4">

                <!-- Vision -->
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4 p-lg-5">

                            <div class="d-flex align-items-center mb-4">
                                <img src="{{ asset('front_end/img/our_vision.webp') }}"
                                    alt="Our Vision"
                                    class="rounded-circle me-3"
                                    style="width:80px;height:80px;object-fit:cover;">

                                <h2 class="h3 fw-bold mb-0">
                                    Our Vision
                                </h2>
                            </div>

                            <p class="text-muted mb-0">
                                To be a leading supplier of high-quality gold loan envelopes
                                and banking stationery products, recognized for reliability,
                                innovation, and exceptional customer service.
                            </p>

                        </div>
                    </div>
                </div>

                <!-- Mission -->
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4 p-lg-5">

                            <div class="d-flex align-items-center mb-4">
                                <img src="{{ asset('front_end/img/our_mission.webp') }}"
                                    alt="Our Mission"
                                    class="rounded-circle me-3"
                                    style="width:80px;height:80px;object-fit:cover;">

                                <h2 class="h3 fw-bold mb-0">
                                    Our Mission
                                </h2>
                            </div>

                            <p class="text-muted mb-0">
                                We are dedicated to providing superior quality products
                                and exceptional service while delivering innovative,
                                reliable, and sustainable solutions for our customers.
                            </p>

                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="py-5 bg-light">
        <div class="container">

            <div class="row justify-content-center mb-5">
                <div class="col-lg-10 text-center">

                    <h2 class="display-5 fw-bold mb-3">
                        Why Choose
                        <span class="text-primary">Our Products</span>
                    </h2>

                    <p class="lead text-muted">
                        Engineered for security, designed for efficiency, and trusted by financial institutions.
                    </p>

                </div>
            </div>

            <div class="row g-4">

                <div class="col-md-6 col-lg-3">
                    <div class="feature-card p-4 text-center border rounded-4 h-100 bg-white">
                        <div class="icon-box mx-auto mb-4">
                            <i class="bi bi-shield-check"></i>
                        </div>

                        <h4 class="fw-bold mb-3">
                            Bank-Grade Security
                        </h4>

                        <p class="text-muted mb-0">
                            Tamper-evident designs with multi-layered protection for valuable contents.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="feature-card p-4 text-center border rounded-4 h-100 bg-white">
                        <div class="icon-box mx-auto mb-4">
                            <i class="bi bi-speedometer2"></i>
                        </div>

                        <h4 class="fw-bold mb-3">
                            Operational Efficiency
                        </h4>

                        <p class="text-muted mb-0">
                            Streamlined designs that integrate seamlessly with banking workflows.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="feature-card p-4 text-center border rounded-4 h-100 bg-white">
                        <div class="icon-box mx-auto mb-4">
                            <i class="bi bi-cash-coin"></i>
                        </div>

                        <h4 class="fw-bold mb-3">
                            Cost Optimization
                        </h4>

                        <p class="text-muted mb-0">
                            Durable materials reduce replacement costs and logistical expenses.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="feature-card p-4 text-center border rounded-4 h-100 bg-white">
                        <div class="icon-box mx-auto mb-4">
                            <i class="bi bi-gear-wide-connected"></i>
                        </div>

                        <h4 class="fw-bold mb-3">
                            Custom Solutions
                        </h4>

                        <p class="text-muted mb-0">
                            Tailored configurations to meet specific institutional requirements.
                        </p>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- Core Values -->
    <section class="py-5">
        <div class="container">

            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">

                    <img src="{{ asset('front_end/img/core_value.webp') }}"
                        alt="Core Values"
                        class="rounded-circle shadow-sm mb-4"
                        style="width:100px;height:100px;object-fit:cover;">

                    <h2 class="fw-bold mb-3">
                        Core Values
                    </h2>

                    <p class="lead text-muted">
                        We are committed to operational excellence, continuous improvement,
                        and environmental responsibility. Our values are built on integrity,
                        quality, customer satisfaction, innovation, and long-term partnerships.
                    </p>

                </div>
            </div>

        </div>
    </section>

</main>

<style>
.feature-card{
    transition: all .3s ease;
}

.feature-card:hover{
    transform: translateY(-8px);
    box-shadow: 0 15px 35px rgba(0,0,0,.1);
}

.icon-box{
    width:80px;
    height:80px;
    background:#eaf3ff;
    border-radius:20px;
    display:flex;
    align-items:center;
    justify-content:center;
}

.icon-box i{
    font-size:35px;
    color:#0d6efd;
}
</style>

@endsection