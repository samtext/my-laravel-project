@extends('layouts.app')

@section('content')
<h2>Withdraw Funds</h2>

<div class="card shadow-sm mt-3">
    <div class="card-body">
        <form>

            <div class="mb-3">
                <label>Phone Number</label>
                <input type="text" class="form-control" placeholder="07XXXXXXXX">
            </div>

            <div class="mb-3">
                <label>Amount</label>
                <input type="number" class="form-control" placeholder="100">
            </div>

            <button class="btn btn-success">Withdraw</button>

        </form>
    </div>
</div>
@endsection
