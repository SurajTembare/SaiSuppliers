@extends('website.master')
@section('content')
<style>
    .hero-section {
        background: #0f5b69;
        position: relative;
        overflow: hidden;
    }

    .hero-section::before {
        content: '';
        position: absolute;
        width: 350px;
        height: 350px;
        border-radius: 50%;
        background: rgba(255, 255, 255, .05);
        top: -120px;
        right: -100px;
    }

    .hero-section::after {
        content: '';
        position: absolute;
        width: 250px;
        height: 250px;
        border-radius: 50%;
        background: rgba(255, 255, 255, .05);
        bottom: -100px;
        left: -80px;
    }

    .hero-content {
        color: #fff;
        z-index: 2;
        position: relative;
    }

    .hero-badge {
        display: block;
        font-size: 22px;
        font-weight: 600;
        margin-bottom: 15px;
    }

    .hero-title {
        font-size: 70px;
        font-weight: 800;
        line-height: 1.1;
        margin-bottom: 20px;
    }

    .hero-subtitle {
        font-size: 28px;
        line-height: 1.4;
        margin-bottom: 40px;
        color: #f5f5f5;
    }

    .hero-btn {
        display: inline-block;
        background: #fff;
        color: #000;
        text-decoration: none;
        padding: 15px 35px;
        border-radius: 10px;
        font-weight: 600;
        transition: .4s;
    }

    .hero-btn:hover {
        background: #f8f9fa;
        transform: translateY(-3px);
        color: #000;
    }

    .hero-image {
        text-align: center;
    }

    .hero-image img {
        max-height: 500px;
        background: #fff;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, .20);
    }

    /* Content Animation */

    .carousel-item.active .hero-content {
        animation: contentAnimation 1s ease;
    }

    .carousel-item.active .hero-image {
        animation: imageAnimation 1.2s ease;
    }

    @keyframes contentAnimation {

        from {
            opacity: 0;
            transform: translateX(-80px);
        }

        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes imageAnimation {

        from {
            opacity: 0;
            transform: translateX(100px) scale(.9);
        }

        to {
            opacity: 1;
            transform: translateX(0) scale(1);
        }
    }

    .slider-arrow {
        width: 55px;
        height: 55px;
        background: rgba(255, 255, 255, .15);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        backdrop-filter: blur(10px);
    }

    .slider-arrow i {
        color: #fff;
        font-size: 24px;
    }

    .carousel-control-prev,
    .carousel-control-next {
        width: 8%;
    }

    .carousel-indicators {
        bottom: 25px;
    }

    .carousel-indicators button {
        width: 12px !important;
        height: 12px !important;
        border-radius: 50%;
    }

    @media(max-width:991px) {

        .hero-section {
            padding: 120px 0 80px;
        }

        .hero-title {
            font-size: 42px;
        }

        .hero-subtitle {
            font-size: 18px;
        }

        .hero-image {
            margin-top: 40px;
        }

        .hero-image img {
            max-height: 350px;
        }


    }

    /* ==========================
   CLIENT LOGO SLIDER
========================== */
.logo-slider{
    width:100%;
    overflow:hidden;
    position:relative;
    background:#fff;
    padding:20px 0;
}

.logo-track{
    display:flex;
    align-items:center;
    gap:70px;              /* Space between logos */
    width:max-content;
    animation:clientslider 15s linear infinite;
}

.logo-item{
    flex:0 0 auto;
}

.logo-item img{
    width:280px;           /* Increase width */
    height:160px;          /* Increase height */
    object-fit:contain;
    border-radius:10px;
    background:#fff;
    border:1px solid #ddd;
    padding:10px;
    transition:0.3s;
}

.logo-item img:hover{
    transform:scale(1.05);
}

@keyframes clientslider{

    0%{
        transform:translateX(100%);
    }

    100%{
        transform:translateX(-100%);
    }

}
</style>


<div class="container-fluid p-0 hero-wrapper">

    @if($sliders->count())

    <div id="heroSlider"
        class="carousel slide"
        data-bs-ride="carousel"
        data-bs-interval="5000">

        <div class="carousel-inner">

            @foreach($sliders as $key => $slider)

            <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">

                <section class="hero-section">

                    <div class="container">

                        <div class="row align-items-center min-vh-100">

                            <!-- Left Content -->

                            <div class="col-lg-6">

                                <div class="hero-content">

                                    <span class="hero-badge">
                                        Starting at
                                    </span>

                                    <h1 class="hero-title">
                                        {{ $slider->title }}
                                    </h1>

                                    <p class="hero-subtitle">
                                        {{ $slider->subtitle }}
                                    </p>

                                    <a href="{{route('website.product')}}"
                                        class="hero-btn">
                                        Shop Now
                                        <i class="bi bi-arrow-right ms-2"></i>
                                    </a>

                                </div>

                            </div>

                            <!-- Right Image -->

                            <div class="col-lg-6">

                                <div class="hero-image">

                                    <img src="{{ asset('uploads/sliders/'.$slider->image) }}"
                                        alt="{{ $slider->title }}"
                                        class="img-fluid">

                                </div>

                            </div>

                        </div>

                    </div>

                </section>

            </div>

            @endforeach

        </div>

        <!-- Previous -->

        <button class="carousel-control-prev"
            type="button"
            data-bs-target="#heroSlider"
            data-bs-slide="prev">

            <span class="slider-arrow">
                <i class="bi bi-chevron-left"></i>
            </span>

        </button>

        <!-- Next -->

        <button class="carousel-control-next"
            type="button"
            data-bs-target="#heroSlider"
            data-bs-slide="next">

            <span class="slider-arrow">
                <i class="bi bi-chevron-right"></i>
            </span>

        </button>

        <!-- Indicators -->

        <div class="carousel-indicators">

            @foreach($sliders as $key => $slider)

            <button type="button"
                data-bs-target="#heroSlider"
                data-bs-slide-to="{{ $key }}"
                class="{{ $key == 0 ? 'active' : '' }}">
            </button>

            @endforeach

        </div>

    </div>

    @endif

</div>


<!-- Featurs Section Start -->
<section class="tp-feature-area tp-feature-border-radius pb-70 mt-5">
    <div class="container">
        <div class="row gx-1 gy-1 gy-xl-0">
            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6">
                <div class="tp-feature-item d-flex align-items-start">
                    <div class="tp-feature-icon mr-15"><span><svg width="33" height="27" viewBox="0 0 33 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M10.7222 1H31.5555V19.0556H10.7222V1Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M10.7222 7.94446H5.16667L1.00001 12.1111V19.0556H10.7222V7.94446Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M25.3055 26C23.3879 26 21.8333 24.4454 21.8333 22.5278C21.8333 20.6101 23.3879 19.0555 25.3055 19.0555C27.2232 19.0555 28.7778 20.6101 28.7778 22.5278C28.7778 24.4454 27.2232 26 25.3055 26Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M7.25001 26C5.33235 26 3.77778 24.4454 3.77778 22.5278C3.77778 20.6101 5.33235 19.0555 7.25001 19.0555C9.16766 19.0555 10.7222 20.6101 10.7222 22.5278C10.7222 24.4454 9.16766 26 7.25001 26Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg></span></div>
                    <div class="tp-feature-content">
                        <h3 class="tp-feature-title">Free Delivery</h3>
                        <p>Orders from all item</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6">
                <div class="tp-feature-item d-flex align-items-start">
                    <div class="tp-feature-icon mr-15"><span><svg width="21" height="35" viewBox="0 0 21 35" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M10.3636 1V34" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M17.8636 7H6.61365C5.22126 7 3.8859 7.55312 2.90134 8.53769C1.91677 9.52226 1.36365 10.8576 1.36365 12.25C1.36365 13.6424 1.91677 14.9777 2.90134 15.9623C3.8859 16.9469 5.22126 17.5 6.61365 17.5H14.1136C15.506 17.5 16.8414 18.0531 17.826 19.0377C18.8105 20.0223 19.3636 21.3576 19.3636 22.75C19.3636 24.1424 18.8105 25.4777 17.826 26.4623C16.8414 27.4469 15.506 28 14.1136 28H1.36365" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg></span></div>
                    <div class="tp-feature-content">
                        <h3 class="tp-feature-title">Return &amp; Refund</h3>
                        <p>Money back guarantee</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6">
                <div class="tp-feature-item d-flex align-items-start">
                    <div class="tp-feature-icon mr-15"><span><svg width="31" height="30" viewBox="0 0 31 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <mask id="mask0_1211_583" maskUnits="userSpaceOnUse" x="0" y="0" width="31" height="30" style="mask-type: alpha;">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M0 0H30.0024V29.9998H0V0Z" fill="white"></path>
                                </mask>
                                <g mask="url(#mask0_1211_583)">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M13.4168 27.1116C14.3017 27.9756 15.7266 27.9651 16.6056 27.0816L17.6885 26.0017C18.5285 25.1632 19.6894 24.6848 20.8728 24.6848H22.4178C23.6687 24.6848 24.6856 23.6678 24.6856 22.4184V20.875C24.6856 19.6736 25.1506 18.5441 25.9995 17.6937L27.0795 16.6122C27.519 16.1713 27.7544 15.5998 27.7529 14.9938C27.7514 14.3894 27.513 13.8209 27.0825 13.3919L26.001 12.309C25.1506 11.4525 24.6856 10.3246 24.6856 9.12318V7.58277C24.6856 6.33184 23.6687 5.3149 22.4178 5.3149H20.8758C19.6744 5.3149 18.545 4.84842 17.6945 4.00397L16.6116 2.91954C15.7101 2.02709 14.2717 2.03159 13.3913 2.91804L12.3128 3.99947C11.4519 4.84992 10.3225 5.3149 9.12553 5.3149H7.58212C6.33269 5.3164 5.31575 6.33334 5.31575 7.58277V9.12018C5.31575 10.3216 4.84927 11.451 4.00332 12.303L2.93839 13.3694C2.92789 13.3814 2.91739 13.3904 2.90689 13.4009C2.02644 14.2874 2.03094 15.7258 2.91739 16.6062L4.00032 17.6892C4.84927 18.5411 5.31575 19.6706 5.31575 20.872V22.4184C5.31575 23.6678 6.33119 24.6848 7.58212 24.6848H9.12253C10.3255 24.6863 11.4549 25.1527 12.3053 26.0002L13.3868 27.0786C13.3958 27.0891 13.4063 27.0996 13.4168 27.1116ZM14.9972 30.0002C13.8468 30.0002 12.6963 29.5652 11.8159 28.6923C11.8039 28.6803 11.7919 28.6683 11.7799 28.6548L10.715 27.5914C10.2905 27.1699 9.72352 26.9359 9.12055 26.9344H7.58164C5.09029 26.9344 3.06541 24.908 3.06541 22.4182V20.8717C3.06541 20.2688 2.82992 19.7033 2.40694 19.2773L1.32851 18.2004C-0.423392 16.4575 -0.444391 13.6197 1.27601 11.8498C1.28951 11.8363 1.30301 11.8228 1.31651 11.8093L2.40844 10.7143C2.82992 10.2899 3.06541 9.72139 3.06541 9.11993V7.58252C3.06541 5.09266 5.09029 3.06628 7.58014 3.06478H9.12505C9.72652 3.06478 10.2935 2.82929 10.724 2.40482L11.7964 1.32938C13.5498 -0.436017 16.4161 -0.445016 18.1845 1.31288L19.281 2.40932C19.7054 2.83079 20.2724 3.06478 20.8754 3.06478H22.4173C24.9086 3.06478 26.935 5.09116 26.935 7.58252V9.12293C26.935 9.72439 27.169 10.2929 27.5935 10.7203L28.6704 11.7988C29.5239 12.6462 29.9978 13.7787 30.0023 14.9861C30.0068 16.1935 29.5404 17.329 28.6899 18.1854L27.5905 19.2818C27.169 19.7063 26.935 20.2718 26.935 20.8747V22.4182C26.935 24.908 24.9086 26.9344 22.4188 26.9344H20.8724C20.2784 26.9344 19.6979 27.1744 19.2765 27.5929L18.1995 28.6698C17.3191 29.5562 16.1581 30.0002 14.9972 30.0002Z" fill="currentColor"></path>
                                </g>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M11.145 19.9811C10.857 19.9811 10.569 19.8716 10.3501 19.6511C9.91058 19.2116 9.91058 18.5006 10.3501 18.0612L18.0596 10.3501C18.4991 9.91064 19.2115 9.91064 19.651 10.3501C20.0905 10.7896 20.0905 11.502 19.651 11.9415L11.94 19.6511C11.721 19.8716 11.433 19.9811 11.145 19.9811Z" fill="currentColor"></path>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M18.7544 20.2476C17.925 20.2476 17.247 19.5772 17.247 18.7477C17.247 17.9183 17.9115 17.2478 18.7409 17.2478H18.7544C19.5839 17.2478 20.2543 17.9183 20.2543 18.7477C20.2543 19.5772 19.5839 20.2476 18.7544 20.2476Z" fill="currentColor"></path>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M11.2548 12.748C10.4254 12.748 9.74744 12.0775 9.74744 11.2481C9.74744 10.4186 10.4119 9.74817 11.2413 9.74817H11.2548C12.0843 9.74817 12.7548 10.4186 12.7548 11.2481C12.7548 12.0775 12.0843 12.748 11.2548 12.748Z" fill="currentColor"></path>
                            </svg></span></div>
                    <div class="tp-feature-content">
                        <h3 class="tp-feature-title">Member Discount</h3>
                        <p>Onevery order over $140.00</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6">
                <div class="tp-feature-item d-flex align-items-start">
                    <div class="tp-feature-icon mr-15"><span><svg width="31" height="30" viewBox="0 0 31 30" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M1.5 24.3333V15C1.5 11.287 2.975 7.72602 5.60051 5.10051C8.22602 2.475 11.787 1 15.5 1C19.213 1 22.774 2.475 25.3995 5.10051C28.025 7.72602 29.5 11.287 29.5 15V24.3333" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M29.5 25.8889C29.5 26.714 29.1722 27.5053 28.5888 28.0888C28.0053 28.6722 27.214 29 26.3889 29H24.8333C24.0082 29 23.2169 28.6722 22.6335 28.0888C22.05 27.5053 21.7222 26.714 21.7222 25.8889V21.2222C21.7222 20.3971 22.05 19.6058 22.6335 19.0223C23.2169 18.4389 24.0082 18.1111 24.8333 18.1111H29.5V25.8889ZM1.5 25.8889C1.5 26.714 1.82778 27.5053 2.41122 28.0888C2.99467 28.6722 3.78599 29 4.61111 29H6.16667C6.99179 29 7.78311 28.6722 8.36656 28.0888C8.95 27.5053 9.27778 26.714 9.27778 25.8889V21.2222C9.27778 20.3971 8.95 19.6058 8.36656 19.0223C7.78311 18.4389 6.99179 18.1111 6.16667 18.1111H1.5V25.8889Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg></span></div>
                    <div class="tp-feature-content">
                        <h3 class="tp-feature-title">Support 24/7</h3>
                        <p>Contact us 24 hours a day</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Featurs Section End -->


<section class="py-5">
    <div class="container">

        <div class="mb-5">
            <h2 class="fw-bold">
                Trending Products
            </h2>
        </div>

        <div class="row g-4">

            @foreach($products as $product)

            <div class="col-lg-3 col-md-4 col-sm-6">

                <div class="card border-0 shadow h-100">

                    <img src="{{ asset('uploads/product/'.$product->product_image) }}"
                        class="card-img-top"
                        style="height:250px;object-fit:cover;">

                    <div class="card-body text-center">

                        <h5>
                            {{ $product->product_name }}
                        </h5>

                        <p class="text-muted">
                            ₹{{ $product->price }}
                        </p>
                        <a href="{{ route('website.product.details', $product->id) }}"
                            class="btn btn-primary">
                            View Details
                        </a>

                    </div>

                </div>

            </div>

            @endforeach

        </div>

    </div>
</section>

<!-- Tastimonial Start -->
<section class="py-5 bg-light mb-5">
    <div class="container">
        <h2 class="text-center mb-5">Our Clients</h2>

        <div class="logo-slider">
            <div class="logo-track">

                @foreach($clients as $client)
                <div class="logo-item">
                    <img src="{{ asset('uploads/clients/'.$client->client_logo) }}">
                </div>
                @endforeach

                @foreach($clients as $client)
                <div class="logo-item">
                    <img src="{{ asset('uploads/clients/'.$client->client_logo) }}">
                </div>
                @endforeach

            </div>
        </div>
    </div>
</section>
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