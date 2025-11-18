@extends('layouts.app')

@section('content')
<h2>Transactions</h2>

<div class="card shadow-sm mt-3">
    <div class="card-header bg-success text-white">
        All Transactions
    </div>

    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead>
            <tr>
                <th>Transaction ID</th>
                <th>Phone</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
            </thead>

            <tbody>
            <tr>
                <td>TX98123</td>
                <td>0712345678</td>
                <td>KES 750</td>
                <td><span class="badge bg-success">Completed</span></td>
                <td>2025-01-15</td>
            </tr>

            <tr>
                <td>TX77231</td>
                <td>0798765432</td>
                <td>KES 300</td>
                <td><span class="badge bg-warning">Pending</span></td>
                <td>2025-01-14</td>
            </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection
