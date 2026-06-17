<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BazaarBD Admin | @yield('title')</title>

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
        }


        .sidebar {
            min-height: 100vh;
            width: 250px;
            background-color: #1e2a38;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
            overflow-y: auto;
            height:100vh;
            max-height:100vh;
            scrollbar-width:none;
        }

        .sidebar:-webkit-scrollbar{
            display:none;
        }

        .sidebar .brand {
            padding: 20px;
            border-bottom: 1px solid #2e3f52;
        }

        .sidebar .brand h4 {
            color: #ffffff;
            margin: 0;
            font-weight: 700;
            font-size: 20px;
        }

        .sidebar .brand span {
            color: #7a8fa6;
            font-size: 12px;
        }

        .sidebar .nav-section {
            padding: 16px 20px 6px;
            color: #7a8fa6;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .sidebar .nav-link {
            color: #a0b0c0;
            padding: 10px 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            transition: all 0.2s;
            border-left: 3px solid transparent;
        }

        .sidebar .nav-link:hover {
            color: #ffffff;
            background-color: #2e3f52;
            border-left: 3px solid #4a90e2;
        }

        .sidebar .nav-link.active {
            color: #ffffff;
            background-color: #2e3f52;
            border-left: 3px solid #4a90e2;
        }

        .sidebar .nav-link i {
            font-size: 16px;
            width: 20px;
        }

        .main-content {
            margin-left: 250px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            background-color: #ffffff;
            border-bottom: 1px solid #e0e6ed;
            padding: 12px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 99;
        }

        .topbar .page-title {
            font-size: 18px;
            font-weight: 600;
            color: #1e2a38;
            margin: 0;
        }

        .topbar .admin-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .topbar .admin-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background-color: #4a90e2;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 600;
        }

        .topbar .admin-name {
            font-size: 14px;
            font-weight: 500;
            color: #1e2a38;
        }

        .content-area {
            padding: 24px;
            flex: 1;
        }

        .stat-card {
            background: #ffffff;
            border-radius: 10px;
            padding: 20px;
            border: 1px solid #e0e6ed;
        }

        .stat-card .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .stat-card .stat-value {
            font-size: 26px;
            font-weight: 700;
            color: #1e2a38;
        }

        .stat-card .stat-label {
            font-size: 13px;
            color: #7a8fa6;
        }

        .card {
            border: 1px solid #e0e6ed;
            border-radius: 10px;
        }

        .card-header {
            background-color: #ffffff;
            border-bottom: 1px solid #e0e6ed;
            padding: 14px 20px;
            font-weight: 600;
            color: #1e2a38;
            border-radius: 10px 10px 0 0 !important;
        }
    </style>

    @stack('styles')
</head>
<body>



{{-- ========== SIDEBAR ========== --}}
@include('Admin_Panel.partials.sidebar')






{{-- ========== MAIN CONTENT ========== --}}
<div class="main-content">

    {{-- Topbar --}}
    


    @include('Admin_Panel.partials.navbar')





    {{-- Page Content --}}
    <div class="content-area">


        @yield('content')



    </div>

</div>

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>