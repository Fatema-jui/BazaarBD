<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BazaarBD | @yield('title')</title>

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        main {
            flex: 1;
        }

        .navbar {
            background-color: #ffffff;
            border-bottom: 1px solid #e5e7eb;
            padding: 12px 0;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 22px;
            color: #185FA5 !important;
            color: white !important;
        }

        .search-form {
            max-width: 420px;
            width: 100%;
        }

        .nav-icon-link {
            color: #444;
            font-size: 20px;
            position: relative;
            margin-left: 18px;
        }

        .nav-icon-link .badge {
            position: absolute;
            top: -6px;
            right: -8px;
            font-size: 10px;
            padding: 2px 5px;
        }

        .category-bar {
            background-color: #ffffff;
            border-bottom: 1px solid #e5e7eb;
        }

        .category-bar .nav-link {
            color: #333;
            font-size: 14px;
            padding: 8px 14px;
        }

        .category-bar .nav-link:hover {
            color: #185FA5;
        }

        footer {
            background-color: #1e2a38;
            color: #cfd8e3;
            padding: 40px 0 20px;
            margin-top: 40px;
        }

        footer h6 {
            color: #ffffff;
            font-weight: 600;
            margin-bottom: 16px;
        }

        footer a {
            color: #cfd8e3;
            text-decoration: none;
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
        }

        footer a:hover {
            color: #4a90e2;
        }

        footer .social-icons a {
            display: inline-block;
            margin-right: 12px;
            font-size: 18px;
        }

        footer .footer-bottom {
            border-top: 1px solid #344256;
            margin-top: 24px;
            padding-top: 16px;
            font-size: 13px;
            text-align: center;
            color: #8a96a6;
        }
    </style>

    @stack('styles')
</head>
<body>

{{-- ========== NAVBAR ========== --}}


@include('Frontend.Partials.webnavbar')



{{-- ========== CATEGORY BAR ========== --}}
<div class="category-bar">
    <div class="container">
        <ul class="nav">
            <li class="nav-item"><a class="nav-link" href="#">All Categories</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Electronics</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Men's Fashion</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Women's Fashion</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Books & Stationery</a></li>
            <li class="nav-item"><a class="nav-link" href="#">Home & Living</a></li>
        </ul>
    </div>
</div>

{{-- ========== MAIN CONTENT ========== --}}
<main class="py-4">
    <div class="container">
        @yield('content')
    </div>
</main>

{{-- ========== FOOTER ========== --}}

@include('Frontend.Partials.footer')



{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>