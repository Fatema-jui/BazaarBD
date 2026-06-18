@extends('Admin_panel.partials.master')
@section('content')

<div class="card">
    <div class="card-header fw-bold fs-4">Category List</div>
    <div class="card-body">
        <a  href="{{ route('category.form')}}" class="btn btn-primary">Add New Category</a>
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th scope="col">Name</th>
                        <th scope="col">Decription</th>
                        <th scope="col">Image</th>
                        <th scope="col">Status</th>
                        <th scope="col"  width="25%">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                    <tr>
                        <td>
                           {{$category->name}}
                        </td>
                        <td>
                            {{$category->description}}
                        </td>
                        <td>
                            {{$category->image}}
                        </td>
                        <td>
                            {{$category->status}}
                        </td>
                        <td>
                            <div class="btn-group" role="group" style="gap:5px;">
                                <a href="" class="btn btn-primary">View</a>
                                <a href="" class="btn btn-warning">Edit</a>
                                <a herf="" class="btn btn-danger">Delete</a>
                            </div>
                        </td>

                    </tr>
                    @endforeach
                </tbody>

            </table>
        </div>

    </div>
</div>

@endsection