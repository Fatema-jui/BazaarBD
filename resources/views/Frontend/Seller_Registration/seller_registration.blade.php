
@extends('Frontend.partials.master')
@section('content')

<div class="row justify-content-center">
    <div class="col-md-7">
        
        <div class="card-border-0 shadaw-sm">
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <i class="bi bi-shop fs-2 text-success"></i>
                    <h4 class="fw-bold mt-22 mb-0">Become a Seller</h4>
                    <p class="text-muted small">Register your shop on BazaarBD</p>
                </div>

                @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                          <li>{{$error}}</li>
                        @endforeach  
                    </ul>
                </div>
              @endif
              
              <form action="route{{registration.submit}}" method="POST">
                @csrf 
                <h6 class="fw-semibold mb-3 text-muted">Personal Information</h6>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="name" class="form-label">Name:</label>
                        <input name="name" type="text" class="form-control" placeholder="Enter your name..">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">Email:</label>
                        <input name="email" type="email" class="form-control" placeholder="Enter your email..">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="phone" class="form-label">Phone:</label>
                        <input name="phone" type="text" class="form-control" placeholder="Enter phone number..">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="password" class="form-label">Password:</label>
                        <input name="password" type="password" class="form-control" placeholder="Enter password..">
                    </div>

                    <div class="mb-3">
                            <label for="confirm_password" class="form-label">Confirm_Password:</label>
                            <input name="confirm_password" type="password" class="form-control" placeholder="Confirm Password..">
                        
                    </div>

                    <hr class="my-3">
                    <h6 class="fw-semibold mb-3 text-muted">Shop Information</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="shop_name" class="form-label">Shop Name:</label>
                            <input name="shop_name" type="text" class="form-control" placeholder="Enter shop name..">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="shop_address" class="form-label">Shop Address:</label>
                            <input name="shop_address"  type="text" class="form-control" placeholder="Enter shop address..">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="shop_description" class="form-label">Shop Description:</label>
                        <textarea name="shop_description" class="form-control" row="3" placeholer="Describe your shop.."></textarea>
                    </div>

                </div>

                <button type="submit" class="btn btn-success w-100">Submit Application</button>
              </form>

              <p class="text-center text-muted small mt-3 mb-0">
                already have an account?<a href="{{route('login')}}">Login</a>
              </p>


            </div>
         
        </div>
    </div>
</div>

@endsection