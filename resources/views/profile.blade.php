@extends('layouts.app')

@section('content')
<h2>User Profile</h2>

<div class="card shadow-sm mt-3">
    <div class="card-body">

        <div class="mb-3">
            <label>Full Name</label>
            <input type="text" class="form-control" value="John Doe">
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" class="form-control" value="john@example.com">
        </div>

        <button class="btn btn-success">Update Profile</button>
    </div>
</div>
@endsection
