@extends('Admin_panel.partials.master')
@section('content')

<div class="card">
    <div class="card-header fw-bold fs-4">Add New Category</div>
    <div class="card-body">

        <form action="{{ route('category.store')}}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group mt-2">
                <label for="name" class="form-label">Name:</label>
                <input name="name" type="text" class="form-control" id="name" placeholder="Enter Name..">
            </div>

            <div class="form-group mt-2">
                <label for="description" class="form-label">Description:</label>
                <input name="description" type="text" class="form-control" id="description" placeholder="Enter description..">
            </div>

            <div class="form-group mt-2">
                <label for="image" class="form-label">Image:</label>
                <input name="image" type="file" id="image" class="form-control">
            </div>

            <div class="form-group mt-2">
                <label for="status" class="form-label">Status:</label>
                <select name="status" id="status" class="form-control">
                    <option value="">--select status--</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
            <br>

            <div class="form-group">
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>

        </form>

    </div>
</div>
@endsection