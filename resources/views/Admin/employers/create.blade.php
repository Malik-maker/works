@extends('layouts.admindashboard')

@section('content')

@if($errors->any())
    <div class="alert alert-danger">
        <strong>Whoops! Something went wrong:</strong>
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif


    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

<div class="container mt-4">
    <h4>Add New Employer</h4>
    <form action="{{ route('admin.employers.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('admin.employers.partials.form')
        <button class="btn btn-success mt-3">Save Employer</button>
    </form>
</div>
@endsection
