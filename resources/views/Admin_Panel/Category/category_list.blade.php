@extends('Admin_panel.partials.master')
@section('content')
<h2>Category</h2>
<a  href="{{ route('category.form')}}" class="btn btn-primary">Add New Category</a>
@endsection