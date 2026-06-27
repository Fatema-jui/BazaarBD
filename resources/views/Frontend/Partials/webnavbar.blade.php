<nav class="navbar navbar-expand-lg navbar-dark py-2" style="background-color: #1e2a38;">
    <div class="container">

        {{-- Brand --}}
        <a class="navbar-brand fw-bold text-white" href="{{ route('website') }}" style="color:white;">
            <i class="bi bi-bag-heart-fill  me-1"></i>BazaarBD
        </a>

        {{-- Mobile Toggle --}}
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">

            {{-- Search --}}
            <form action="#" method="GET" class="d-flex mx-auto">
                <div class="input-group">
                    <input type="text" name="q" class="form-control" placeholder="Search products...">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>

            {{-- Icons + Auth --}}
            <div class="d-flex gap-2 align-items-center ms-3">

                <a href="#" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-heart"></i>
                </a>

                <a href="#" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-cart3"></i>
                    <span class="badge bg-danger rounded-pill">0</span>
                </a>

                @auth
                    <div class="dropdown">
                        <button class="btn btn-outline-light btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            {{ auth()->user()->name }}
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li style="border-bottom: 1px solid #d1d5db;">
                                <a class="dropdown-item" href="#">My Profile</a>
                            </li>
                            <li style="border-bottom: 1px solid #d1d5db;">
                                <a class="dropdown-item" href="#">My Orders</a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="#">Wishlist</a>
                            </li>
                        </ul>
                    </div>

                    <a href="#" class="btn btn-outline-light btn-sm"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
                    <form id="logout-form" action="{{route('logout')}}" method="POST" class="d-none">
                        @csrf
                    </form>

                @else
                    <a href="{{route('seller.registration')}}" class="btn btn-outline-light btn-sm">Become a Seller</a>
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-outline-light btn-sm">Register</a>
                @endauth

            </div>
        </div>
    </div>
</nav>