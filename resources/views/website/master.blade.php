<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Bank And Corporate Stationary Suppliers</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Raleway:wght@600;800&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">


    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Libraries Stylesheet -->
    <link href="{{ asset('front_end/lib/lightbox/css/lightbox.min.css') }}" rel="stylesheet">
    <link href="{{ asset('front_end/lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">


    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ asset('front_end/css/bootstrap.min.css') }}" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Template Stylesheet -->
    <link href="{{ asset('front_end/css/style.css') }}" rel="stylesheet">
</head>
<style>
    .slider-img {
        width: 100%;
        height: 100vh;
        object-fit: cover;

    }

    .carousel-caption {
        bottom: 35%;
        background: rgba(0, 0, 0, 0.4);
        padding: 20px;
        border-radius: 10px;


    }

    .footer-section {
        background: linear-gradient(135deg, #1e6ef0, #114fb8);
        color: #fff;
        padding: 70px 0 30px;
    }

    .footer-logo {
        width: 180px;
        height: auto;
        background: #fff;
        padding: 15px;
        border-radius: 8px;
    }

    .footer-text {
        color: #d9e5ff;
        line-height: 2;
    }

    .footer-tagline {
        color: #9ec1ff;
        margin-top: 25px;
        font-weight: 600;
    }

    .footer-title {
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 25px;
        color: #fff;
    }

    .footer-links {
        list-style: none;
        padding: 0;
    }

    .footer-links li {
        margin-bottom: 18px;
    }

    .footer-links a {
        color: #d9e5ff;
        text-decoration: none;
        transition: 0.3s;
    }

    .footer-links a:hover {
        color: #fff;
        padding-left: 5px;
    }

    .contact-item {
        display: flex;
        gap: 15px;
        margin-bottom: 25px;
        color: #d9e5ff;
    }

    .contact-item i {
        margin-top: 5px;
        font-size: 18px;
    }

    .footer-card {
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.15);
        padding: 35px 25px;
        border-radius: 10px;
    }

    .whatsapp-btn {
        display: block;
        text-align: center;
        background: #25D366;
        color: #fff;
        text-decoration: none;
        padding: 14px;
        border-radius: 8px;
        font-size: 18px;
        font-weight: 600;
        margin-top: 25px;
    }

    .whatsapp-btn:hover {
        color: #fff;
        background: #20c55a;
    }

    .footer-line {
        border-color: rgba(255, 255, 255, 0.15);
        margin: 40px 0 25px;
    }

    .footer-section .row:last-child {
        color: #d9e5ff;
        font-weight: 500;
    }
</style>


<body>

    <!-- Spinner Start -->
    <div id="spinner" class="show w-100 vh-100 bg-white position-fixed translate-middle top-50 start-50  d-flex align-items-center justify-content-center">
        <div class="spinner-grow text-primary" role="status"></div>
    </div>
    <!-- Spinner End -->


    <!-- Navbar start -->
    <div class="container-fluid fixed-top">
        <div class="container topbar bg-primary d-none d-lg-block">
            <div class="d-flex justify-content-between">
                <div class="top-info ps-2">
                    <small class="me-3"><i class="fas fa-map-marker-alt me-2 text-secondary"></i> <a href="#" class="text-white">+91 92264 39223</a></small>
                    <small class="me-3"><i class="fas fa-envelope me-2 text-secondary"></i><a href="#" class="text-white">Kiran.mahamuni@saisuppliers.com</a></small>
                </div>
                <div class="top-link pe-2">
                    <a href="#" class="text-white"><small class="text-white mx-2">Privacy Policy</small>/</a>
                    <a href="#" class="text-white"><small class="text-white mx-2">Terms of Use</small>/</a>
                    <a href="#" class="text-white"><small class="text-white ms-2">Sales and Refunds</small></a>
                </div>
            </div>
        </div>
        <div class="container px-0">
            <nav class="navbar navbar-light bg-white navbar-expand-xl">
                <a href="{{ url('/') }}" class="navbar-brand">
                    <img src="{{ asset('front_end/img/logo.png') }}"
                        alt="Sai Suppliers Logo"
                        style="height: 60px; width: auto;">
                </a>
                <button class="navbar-toggler py-2 px-3" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                    <span class="fa fa-bars text-primary"></span>
                </button>
                <div class="collapse navbar-collapse bg-white" id="navbarCollapse">

    <div class="navbar-nav mx-auto">

        <a href="{{ route('website.index') }}"
            class="nav-item nav-link {{ request()->routeIs('website.index') ? 'active' : '' }}">

            Home

        </a>

        <a href="{{ route('aboutus') }}"
            class="nav-item nav-link {{ request()->routeIs('aboutus') ? 'active' : '' }}">

            About Us

        </a>

        <a href="{{ route('website.product') }}"
            class="nav-item nav-link {{ request()->routeIs('website.product') ? 'active' : '' }}">

            Products

        </a>

        <a href="{{ route('contactus') }}"
            class="nav-item nav-link {{ request()->routeIs('contactus') ? 'active' : '' }}">

            Contact

        </a>

    </div>

    <div class="d-flex align-items-center">

        @auth

            <a href="{{ route('wishlist.index') }}"
                class="btn btn-light position-relative me-2">

                <i class="fas fa-heart text-danger"></i>

            </a>

            <a href="{{ route('cart.index') }}"
                class="btn btn-light position-relative me-3">

                <i class="fas fa-shopping-cart text-primary"></i>

            </a>

            <div class="dropdown">

                <button
                    class="btn btn-primary dropdown-toggle"
                    data-bs-toggle="dropdown">

                    <i class="fas fa-user-circle me-2"></i>

                    {{ Auth::user()->name }}

                </button>

                <ul class="dropdown-menu dropdown-menu-end">

                    <li>

                        <a class="dropdown-item"
                            href="{{ route('account.dashboard') }}">

                            <i class="fas fa-user me-2"></i>

                            My Account

                        </a>

                    </li>

                    <li>

                        <a class="dropdown-item"
                            href="{{ route('account.orders') }}">

                            <i class="fas fa-shopping-bag me-2"></i>

                            My Orders

                        </a>

                    </li>

                    <li>

                        <a class="dropdown-item"
                            href="{{ route('shipping.index') }}">

                            <i class="fas fa-map-marker-alt me-2"></i>

                            Shipping Address

                        </a>

                    </li>

                    <li><hr class="dropdown-divider"></li>

                    <li>

                        <form action="{{ route('logout') }}"
                            method="POST">

                            @csrf

                            <button
                                class="dropdown-item text-danger">

                                <i class="fas fa-sign-out-alt me-2"></i>

                                Logout

                            </button>

                        </form>

                    </li>

                </ul>

            </div>

        @else

            <a href="{{ route('login') }}"
                class="btn btn-outline-primary me-2">

                Login

            </a>

            <a href="{{ route('register') }}"
                class="btn btn-primary">

                Register

            </a>

        @endauth

    </div>

</div>

            </nav>
        </div>
    </div>
    <!-- Navbar End -->


    <!-- Modal Search Start -->
    <div class="modal fade" id="searchModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content rounded-0">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Search by keyword</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body d-flex align-items-center">
                    <div class="input-group w-75 mx-auto d-flex">
                        <input type="search" class="form-control p-3" placeholder="keywords" aria-describedby="search-icon-1">
                        <span id="search-icon-1" class="input-group-text p-3"><i class="fa fa-search"></i></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal Search End -->


    <!-- Hero Start -->
    <!-- Hero Start -->



    @yield('content')


    <!-- Footer Start -->
    <!-- Footer Start -->
    <footer class="footer-section">
        <div class="container">

            <div class="row">

                <!-- Logo Section -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <img src="{{ asset('front_end/img/logo.png') }}"
                        alt="Sai Suppliers"
                        class="footer-logo">

                    <p class="footer-text mt-4">
                        Trusted wholesale & retail supplier delivering quality
                        products, competitive pricing, and reliable service
                        across the region.
                    </p>

                    <h6 class="footer-tagline">
                        Since 2008 • Quality Assured
                    </h6>
                </div>

                <!-- Quick Links -->
                <div class="col-lg-3 col-md-6 mb-4">
                    <h4 class="footer-title">My Account</h4>
<ul class="footer-links">

    @guest

    <li>
        <a href="{{ route('login') }}">
            Login
        </a>
    </li>

    <li>
        <a href="{{ route('register') }}">
            Register
        </a>
    </li>

    @endguest


    @auth

    <li>
        <a href="{{ route('account.dashboard') }}">
            My Account
        </a>
    </li>

    <li>
        <a href="{{ route('account.orders') }}">
            My Orders
        </a>
    </li>

    <li>
        <a href="{{ route('cart.index') }}">
            Cart
        </a>
    </li>

    <li>
        <a href="{{ route('wishlist.index') }}">
            Wishlist
        </a>
    </li>

    <li>

        <form method="POST"
              action="{{ route('logout') }}">

            @csrf

            <button
                class="btn btn-link p-0 text-white text-decoration-none">

                Logout

            </button>

        </form>

    </li>

    @endauth

</ul>
                </div>

                <div class="col-lg-3 col-md-6 mb-4">
                    <h4 class="footer-title">Information</h4>

                    <ul class="footer-links">
                        <li><a href="{{ route('my.orders') }}">My Orders</a></li>
                        <li><a href="{{ route('website.privacypolicy') }}">Privacy Policy</a></li>
                        <li> <a href="{{ route('website.terms') }}">Terms & Conditions</a></li>
                        <li><a href="{{ route('website.refundpolicy') }}">Refund Policy</a></li>


                    </ul>
                </div>



                <div class="col-lg-3 col-md-6 mb-4">
                    <h4 class="footer-title">Talk To Us</h4>

                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>
                            265 Kasba Peth, Shankar Market Road,
                            Phaltan, Dist. Satara – 415523
                        </span>
                    </div>

                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <span>+91 92264 39223</span>
                    </div>

                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <span>kiran.mahamuni@saisuppliers.com</span>
                    </div>
                </div>

                <!-- WhatsApp Box
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="footer-card">

                        <h4 class="text-center fw-bold mb-4">
                            Get in Touch
                        </h4>

                        <p class="text-center">
                            Need quick assistance or bulk pricing?
                            Chat with us directly on WhatsApp.
                        </p>

                        <a href="https://wa.me/919226439223"
                            target="_blank"
                            class="whatsapp-btn">
                            <i class="fab fa-whatsapp"></i>
                            Chat on WhatsApp
                        </a>

                    </div>
                </div> -->

            </div>

            <hr class="footer-line">

            <div class="row">
                <div class="col-md-6 text-center text-md-start">
                    © {{ date('Y') }} Sai Suppliers. All rights reserved.
                </div>

                <div class="col-md-6 text-center text-md-end">
                    Designed for Trust • Built for Growth
                </div>
            </div>

        </div>
    </footer>
    <!-- Footer End -->




    <!-- Back to Top -->
    <a href="#" class="btn btn-primary border-3 border-primary rounded-circle back-to-top"><i class="fa fa-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('front_end/lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('front_end/lib/waypoints/waypoints.min.js') }}"></script>
    <script src="{{ asset('front_end/lib/lightbox/js/lightbox.min.js') }}"></script>
    <script src="{{ asset('front_end/lib/owlcarousel/owl.carousel.min.js') }}"></script>

    <!-- Template Javascript -->
    <script src="{{ asset('front_end/js/main.js') }}"></script>
</body>

</html>