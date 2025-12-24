<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-BizMart 2025 — Rio</title>
    <link href="{{ asset('bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('bootstrap-icons/bootstrap-icons.css') }}">
    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        @media (max-width: 768px) {
            .card-img-top {
                width: 100% !important;
            }

            .navbar-brand {
                font-size: 1.1rem;
            }
        }

        .img-fluid {
            max-width: 100%;
            max-height: 150px;
            object-fit: contain;
        }

        .navbar-brand {
            font-weight: 600;
            font-size: 1.4rem;
            letter-spacing: 1px;
        }

        .navbar-nav .nav-link {
            font-weight: 500;
        }

        .card-title {
            margin-top: 10px;
        }

        .card-welcome {
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            padding: 2rem;
            margin-top: 2rem;
        }

        footer {
            margin-bottom: 20px;
            background-color: #e9ecef;
            color: #6c757d;
            font-size: 0.9rem;
        }

        .dropdown-menu {
            border-radius: 8px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body>
    <div id="app">
        <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">E-BizMart 2025</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportContent">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportContent">
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/') }}">Home</a>
                        </li>
                    </ul>

                    <ul class="navbar-nav ms-auto">
                        @if (!Auth::guard('web')->check() && !Auth::guard('customer')->check())
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Login</a>
                        </li>
                        @endif

                        @if (Auth::guard('web')->check())
                        @php
                        $user = Auth::guard('web')->user();
                        @endphp

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" style="font-size: 20px;" href="#" role="button" data-bs-toggle="dropdown">
                                {{ Auth::guard('web')->user()->name }}
                            </a>
                            <ul class="dropdown-menu">
                                @if ($user->role == 'Admin')
                                <li><a class="dropdown-item" href="{{ url('/admin/dashboard') }}">Dashboard</a></li>
                                <li><a class="dropdown-item" href="{{ url('/admin/products') }}">Products</a></li>
                                <li><a class="dropdown-item" href="{{ url('/admin/categories') }}">Categories</a></li>
                                <li><a class="dropdown-item" href="{{ url('/admin/sales-history') }}">Sales History</a></li>
                                @elseif ($user->role == 'Owner')
                                <li><a class="dropdown-item" href="{{ url('/owner/dashboard') }}">Dashboard</a></li>
                                <li><a class="dropdown-item" href="{{ url('/owner/sales-history') }}">Sales History</a></li>
                                @endif

                                <li><a class="dropdown-item" href="{{ url('/transactions') }}">Sales</a></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                        @endif

                        @if (Auth::guard('customer')->check())
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                {{ Auth::guard('customer')->user()->customer_name }}
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ url('/customer/dashboard') }}">Dashboard</a></li>
                                <li>
                                <li><a class="dropdown-item" href="{{ url('/transactions') }}">Sales</a></li>
                                <li><a class="dropdown-item" href="{{ url('/customer/purchase-history') }}">Purchase History</a></li>
                                <form method="POST" action="{{ route('logoutCustomer') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Logout</button>
                                </form>
                        </li>
                    </ul>
                    </li>
                    @endif
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4">
            <div class="container-fluid">
                @include('partials.alerts')
                @yield('content')
            </div>
        </main>
    </div>

    <footer class="bg-light text-center mt-5 py-3">
        <div class="container">
            <p class="mb-0">&copy; {{ date('Y') }} Laravel Auth. All rights reserved.</p>
        </div>
    </footer>
</body>

</html>