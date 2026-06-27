@extends('Frontend.Partials.master')
@section('content')

<div class="row justify-content-center">
    <div class="col-md-5">

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">

                <div class="text-center mb-4">
                    <i class="bi bi-lock-fill fs-2 text-primary"></i>
                    <h4 class="fw-bold mt-2 mb-0">Welcome back</h4>
                    <p class="text-muted small">Login to your BazaarBD account</p>
                </div>

                {{-- Error Messages --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Success Message (e.g. after register) --}}
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{route('login.store')}}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="Enter your email" value="{{ old('email') }}">
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Enter password">
                    </div>

                    <div class="text-end mb-4">
                        <a href="#" class="small text-decoration-none">Forgot password?</a>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Login</button>

                </form>

                <p class="text-center text-muted small mt-3 mb-0">
                    New here? <a href="{{route('register')}}">Create account</a>
                </p>

            </div>
        </div>

    </div>
</div>

@endsection