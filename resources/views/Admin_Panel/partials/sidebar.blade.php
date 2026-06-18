{{-- ========== SIDEBAR ========== --}}
<div class="sidebar">

    {{-- Brand --}}
    <div class="brand">
        <h4><i class="bi bi-bag-heart-fill me-2" style="color:#4a90e2"></i>BazaarBD</h4>
        <span>Admin Panel</span>
    </div>

    {{-- Navigation --}}
    <nav class="mt-2">

        <div class="nav-section">Main</div>

        <a href="{{ route('admin.dashboard')}}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <div class="nav-section">Manage</div>

        <a href="#" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> Users
        </a>

        <a href="#" class="nav-link {{ request()->routeIs('admin.sellers.*') ? 'active' : '' }}">
            <i class="bi bi-shop"></i> Sellers
        </a>

        <a href="{{route('category.list')}}" class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
            <i class="bi bi-tags"></i> Categories
        </a>

        <a href="#" class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i> Products
        </a>

        <div class="nav-section">Orders</div>

        <a href="#" class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
            <i class="bi bi-cart-check"></i> All Orders
        </a>

        <a href="#" class="nav-link {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
            <i class="bi bi-credit-card"></i> Payments
        </a>

        <div class="nav-section">Reports</div>

        <a href="#" class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
            <i class="bi bi-bar-chart-line"></i> Sales Report
        </a>

        <div class="nav-section">Account</div>

        <a href="#" class="nav-link">
            <i class="bi bi-gear"></i> Settings
        </a>

        <a href="#" class="nav-link text-danger"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>

        <form id="logout-form" action="#" method="POST" class="d-none">
            @csrf
        </form>

    </nav>
</div>