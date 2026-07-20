<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Sai Suppliers Admin Panel</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('back_end/assets/vendor/bootstrap/css/bootstrap.min.css') }}">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('back_end/assets/vendor/font-awesome/css/font-awesome.min.css') }}">

    <!-- Icons -->
    <link rel="stylesheet" href="{{ asset('back_end/assets/css/font.css') }}">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" rel="stylesheet">

    <!-- Theme CSS -->
    <link rel="stylesheet" href="{{ asset('back_end/assets/css/style.default.css') }}">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f4f6f9;
        }

        /* Navbar */
        .header .navbar {
            background: #1e293b;
            padding: 12px 20px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.15);
        }

        .navbar-brand {
            text-decoration: none !important;
        }

        .brand-text strong {
            font-size: 22px;
            letter-spacing: 1px;
        }

        /* Sidebar */
        #sidebar {
            background: #111827;
            min-width: 260px;
            max-width: 260px;
        }

        .sidebar-header {
            padding: 25px 15px;
            background: #1f2937;
        }

        .sidebar-header img {
            width: 65px;
            height: 65px;
            object-fit: cover;
            border: 3px solid #3b82f6;
        }

        .sidebar-header .title h1 {
            color: #fff;
            font-size: 17px;
            margin-bottom: 2px;
        }

        .sidebar-header .title p {
            color: #9ca3af;
            margin-bottom: 0;
        }

        #sidebar .heading {
            color: #9ca3af;
            font-size: 12px;
            letter-spacing: 1px;
            text-transform: uppercase;
            padding: 15px 20px;
        }

        #sidebar ul li a {
            color: #d1d5db;
            padding: 14px 20px;
            display: block;
            transition: .3s;
            font-size: 15px;
            text-decoration: none;
        }

        #sidebar ul li a i {
            margin-right: 10px;
            width: 20px;
        }

        #sidebar ul li a:hover {
            background: #2563eb;
            color: white;
            padding-left: 25px;
        }

        #sidebar ul li.active>a {
            background: #2563eb;
            color: white;
        }

        #sidebar ul ul {
            background: #1f2937;
        }

        #sidebar ul ul li a {
            padding-left: 50px;
            font-size: 14px;
        }

        /* Page Header */
        .page-header {
            background: white;
            padding: 20px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }

        .page-header h2 {
            font-weight: 600;
            color: #111827;
            margin: 0;
        }

        /* Content Area */
        .page-content {
            width: 100%;
            min-height: 100vh;
            background: #f4f6f9;

            display: flex;
            flex-direction: column;
        }

        /* Logout Button */
        .logout-btn {
            background: #ef4444;
            border: none;
            color: white;
            padding: 8px 18px;
            border-radius: 6px;
            font-weight: 500;
            transition: .3s;
        }

        .logout-btn:hover {
            background: #dc2626;
        }

        /* Footer */
        .footer__block {
            background: #1e293b;
            color: white;
            padding: 15px 0;
            margin-top: 30px;
        }

        .footer__block a {
            color: #60a5fa;
        }

        /* Dashboard Cards */
        .dashboard-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.08);
            transition: .3s;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
        }

        .dashboard-card h5 {
            color: #6b7280;
            font-size: 15px;
        }

        .dashboard-card h2 {
            color: #111827;
            font-weight: 700;
            margin-top: 10px;
        }
    </style>
</head>

<body>

    <header class="header">
        <nav class="navbar navbar-expand-lg">

            <div class="container-fluid d-flex align-items-center justify-content-between">

                <div class="navbar-header">

                    <a href="{{ url('/') }}" class="navbar-brand">

                        <div class="brand-text brand-big text-uppercase">
                            <strong class="text-primary">Sai</strong>
                            <strong class="text-white">Suppliers</strong>
                        </div>

                        <div class="brand-text brand-sm">
                            <strong class="text-primary">SS</strong>
                        </div>

                    </a>

                    <button class="sidebar-toggle">
                        <i class="fa fa-bars"></i>
                    </button>

                </div>

                <div>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf

                        <button type="submit" class="logout-btn">
                            <i class="fa fa-sign-out"></i>
                            Logout
                        </button>
                    </form>
                </div>

            </div>

        </nav>
    </header>

    <div class="d-flex align-items-stretch">

        <!-- Sidebar -->
        <nav id="sidebar">

            <div class="sidebar-header d-flex align-items-center">

                <div class="avatar">
                    <img src="{{ asset('back_end/assets/img/avatar-6.jpg') }}"
                        class="img-fluid rounded-circle">
                </div>

                <div class="title ml-3">
                    <h1>Administrator</h1>
                    <p>Admin Panel</p>
                </div>

            </div>

            <span class="heading">Main Menu</span>

            <ul class="list-unstyled">

                <li class="active">
                    <a href="{{ route('admin.index') }}">
                        <i class="fa fa-home"></i> Dashboard
                    </a>
                </li>

                <!-- <li>
                    <a href="{{ url('add_category') }}">
                        <i class="fa fa-list"></i> Categories
                    </a>
                </li>

                <li>
                    <a href="#productMenu" data-toggle="collapse">
                        <i class="fa fa-shopping-bag"></i> Products
                    </a>

                    <ul id="productMenu" class="collapse list-unstyled">
                        <li>
                            <a href="{{ url('add_product') }}">
                                Add Product
                            </a>
                        </li>

                        <li>
                            <a href="{{ url('view_product') }}">
                                View Products
                            </a>
                        </li>
                    </ul>
                </li> -->
                <li>
                    <a href="{{ route('category.index') }}">
                        <i class="fa fa-list"></i> Categories
                    </a>
                </li>

                <li>
                    <a href="{{ route('product.index') }}">
                        <i class="fa fa-list"></i> Products
                    </a>
                </li>

                <li>
                    <a href="{{ route('slider.index') }}">
                        <i class="fa fa-image"></i>
                        Slider Management
                    </a>
                </li>

                <li>
                    <a href="{{ route('client.index') }}">
                        <i class="fa fa-image"></i>
                        Client Management
                    </a>
                </li>



                <li>
                    <a href="{{ route('admin.contacts') }}">
                        <i class="fa fa-envelope"></i> Contact
                    </a>
                </li>

                <li>
                    <a href="{{ url('review') }}">
                        <i class="fa fa-star"></i> Reviews
                    </a>
                </li>

                <li class="nav-item">

                    <a href="{{ route('admin.orders') }}"
                        class="nav-link">

                        <i class="fas fa-shopping-cart me-2"></i>

                        Orders

                    </a>

                </li>

            </ul>

        </nav>

        <!-- Page Content -->
        <div class="page-content">

            <div class="page-header">
                <div class="container-fluid">
                    <h2>Welcome to Admin Dashboard</h2>
                </div>
            </div>
            <main class="content-wrapper">
                @yield('content')
            </main>

            <footer class="footer">
                <div class="footer__block">
                    <div class="container-fluid text-center">
                        <p class="mb-0">
                            © {{ date('Y') }}
                            Sai Suppliers Admin Panel |
                            Developed with Laravel
                        </p>
                    </div>
                </div>
            </footer>

        </div>

    </div>

    <!-- JS -->
    <script src="{{ asset('back_end/assets/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('back_end/assets/vendor/popper.js/umd/popper.min.js') }}"></script>
    <script src="{{ asset('back_end/assets/vendor/bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('back_end/assets/vendor/jquery.cookie/jquery.cookie.js') }}"></script>
    <script src="{{ asset('back_end/assets/vendor/chart.js/Chart.min.js') }}"></script>
    <script src="{{ asset('back_end/assets/vendor/jquery-validation/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('back_end/assets/js/front.js') }}"></script>

</body>

</html>