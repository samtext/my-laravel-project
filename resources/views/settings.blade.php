@extends('layouts.app')

@section('content')
<h2>Settings</h2>

<div class="card shadow-sm mt-3">
    <div class="card-body">

        <div class="mb-3">
            <label>API Key</label>
            <input type="text" class="form-control" placeholder="Enter your API key">
        </div>

        <div class="mb-3">
            <label>Webhook URL</label>
            <input type="text" class="form-control" placeholder="https://yourdomain.com/callback">
        </div>

        <button class="btn btn-success">Save Settings</button>

    </div>
</div>
@endsection
