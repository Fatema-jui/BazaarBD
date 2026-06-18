<nav class="navbar">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between w-100">

            {{-- Brand --}}
            <a class="navbar-brand" href="{{ url('/') }}">
                <i class="bi bi-bag-heart-fill me-1"></i>BazaarBD
            </a>

            {{-- Search --}}
            <form action="#" method="GET" class="search-form mx-3 d-none d-md-flex">
                <div class="input-group">
                    <input type="text" name="q" class="form-control" placeholder="Search products...">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>

            {{-- Icons --}}
            <div class="d-flex align-items-center">

                <a href="#" class="nav-icon-link">
                    <i class="bi bi-heart"></i>
                </a>

                <a href="#" class="nav-icon-link">
                    <i class="bi bi-cart3"></i>
                    <span class="badge bg-danger rounded-pill">0</span>
                </a>

                @auth
                    <div class="dropdown ms-3">
                        <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                            <span class="d-inline-flex align-items-center justify-content-center bg-primary text-white rounded-circle"
                                  style="width:34px;height:34px;font-size:13px;">
                                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                            </span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#">My Profile</a></li>
                            <li><a class="dropdown-item" href="#">My Orders</a></li>
                            <li><a class="dropdown-item" href="#">Wishlist</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="#" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a href="{{route('login')}}" class="btn btn-outline-primary btn-sm ms-3">Login</a>
                    <a href="{{route('register')}}" class="btn btn-primary btn-sm ms-2">Register</a>
                @endauth

            </div>
        </div>
    </div>
</nav>
