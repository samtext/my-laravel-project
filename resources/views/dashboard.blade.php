@extends('layouts.app')

@section('content')
<h2>Dashboard Overview</h2>

<div class="row text-center mb-4">
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5>Total Transactions</h5>
                <h2>1,240</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5>Today’s Revenue</h5>
                <h2>KES 45,000</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5>Pending Payments</h5>
                <h2>8</h2>
            </div>
        </div>
    </div>
</div>
@endsection
