@extends('Frontend.Partials.master')
@section('content')

{{-- ========== HERO BANNER ========== --}}
<div class="rounded-3 mb-4 d-flex align-items-center justify-content-between px-4 py-5"
     style="background-color:#185FA5; color:#fff;">
    <div>
        <h2 class="fw-bold mb-2">Eid Collection is Here</h2>
        <p class="mb-0">Up to 40% off on fashion and electronics</p>
    </div>
    <a href="#" class="btn btn-light fw-semibold">Shop Now</a>
</div>

{{-- ========== SHOP BY CATEGORY ========== --}}
<h5 class="fw-semibold mb-3">Shop by Category</h5>

<div class="row g-3 mb-5">

    <div class="col-6 col-md-2">
        <a href="#" class="text-decoration-none text-dark">
            <div class="bg-white border rounded-3 text-center py-4">
                <i class="bi bi-phone fs-3 text-primary"></i>
                <p class="mb-0 mt-2 small">Electronics</p>
            </div>
        </a>
    </div>

    <div class="col-6 col-md-2">
        <a href="#" class="text-decoration-none text-dark">
            <div class="bg-white border rounded-3 text-center py-4">
                <i class="bi bi-bag fs-3 text-success"></i>
                <p class="mb-0 mt-2 small">Men's Fashion</p>
            </div>
        </a>
    </div>

    <div class="col-6 col-md-2">
        <a href="#" class="text-decoration-none text-dark">
            <div class="bg-white border rounded-3 text-center py-4">
                <i class="bi bi-handbag fs-3 text-danger"></i>
                <p class="mb-0 mt-2 small">Women's Fashion</p>
            </div>
        </a>
    </div>

    <div class="col-6 col-md-2">
        <a href="#" class="text-decoration-none text-dark">
            <div class="bg-white border rounded-3 text-center py-4">
                <i class="bi bi-book fs-3 text-warning"></i>
                <p class="mb-0 mt-2 small">Books</p>
            </div>
        </a>
    </div>

    <div class="col-6 col-md-2">
        <a href="#" class="text-decoration-none text-dark">
            <div class="bg-white border rounded-3 text-center py-4">
                <i class="bi bi-house-heart fs-3 text-secondary"></i>
                <p class="mb-0 mt-2 small">Home & Living</p>
            </div>
        </a>
    </div>

</div>

{{-- ========== FEATURED PRODUCTS ========== --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-semibold mb-0">Featured Products</h5>
    <a href="#" class="text-decoration-none small">View All</a>
</div>

<div class="row g-3">

    <div class="col-6 col-md-3">
        <div class="card h-100 border-0 shadow-sm">
            <div class="bg-light d-flex align-items-center justify-content-center" style="height:160px;">
                <i class="bi bi-phone fs-1 text-secondary"></i>
            </div>
            <div class="card-body p-3">
                <p class="mb-1 small">Fast Charger 65W</p>
                <p class="fw-semibold mb-1">৳950</p>
                <p class="text-muted small mb-0">
                    <i class="bi bi-star-fill text-warning"></i> 4.5 · TechMart BD
                </p>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card h-100 border-0 shadow-sm">
            <div class="bg-light d-flex align-items-center justify-content-center" style="height:160px;">
                <i class="bi bi-bag fs-1 text-secondary"></i>
            </div>
            <div class="card-body p-3">
                <p class="mb-1 small">Cotton Panjabi</p>
                <p class="fw-semibold mb-1">৳1,200</p>
                <p class="text-muted small mb-0">
                    <i class="bi bi-star-fill text-warning"></i> 4.8 · Deshi Goods
                </p>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card h-100 border-0 shadow-sm">
            <div class="bg-light d-flex align-items-center justify-content-center" style="height:160px;">
                <i class="bi bi-book fs-1 text-secondary"></i>
            </div>
            <div class="card-body p-3">
                <p class="mb-1 small">Bangla Novel Set</p>
                <p class="fw-semibold mb-1">৳650</p>
                <p class="text-muted small mb-0">
                    <i class="bi bi-star-fill text-warning"></i> 4.6 · Book Kona
                </p>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card h-100 border-0 shadow-sm">
            <div class="bg-light d-flex align-items-center justify-content-center" style="height:160px;">
                <i class="bi bi-house fs-1 text-secondary"></i>
            </div>
            <div class="card-body p-3">
                <p class="mb-1 small">Wooden Side Table</p>
                <p class="fw-semibold mb-1">৳2,400</p>
                <p class="text-muted small mb-0">
                    <i class="bi bi-star-fill text-warning"></i> 4.3 · Rana Shop
                </p>
            </div>
        </div>
    </div>

</div>

@endsection