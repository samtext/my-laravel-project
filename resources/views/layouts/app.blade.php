<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Mpesa App' }}</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

    <style>
        body {
            background-color: #f8f9fa;
        }
        .sidebar {
            height: 100vh;
            background-color: #0b7a33;
            color: white;
            padding-top: 20px;
            position: fixed;
            left: 0;
            top: 0;
            width: 230px;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 12px 20px;
            margin-bottom: 5px;
        }
        .sidebar a:hover,
        .active-link {
            background-color: #0a6a2d;
        }
        .content {
            margin-left: 250px;
            padding: 25px;
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <h4 class="text-center mb-4">M-Pesa App</h4>

        <a href="/dashboard" class="{{ request()->is('dashboard') ? 'active-link' : '' }}">Dashboard</a>
        <a href="/transactions" class="{{ request()->is('transactions') ? 'active-link' : '' }}">Transactions</a>
        <a href="/send money" class="{{ request()->is('send money') ? 'active-link' : '' }}">Send Money</a>
        <a href="/withdraw" class="{{ request()->is('withdraw') ? 'active-link' : '' }}">Withdraw</a>
        <a href="/settings" class="{{ request()->is('settings') ? 'active-link' : '' }}">Settings</a>
        <a href="/profile" class="{{ request()->is('profile') ? 'active-link' : '' }}">Profile</a>
    </div>

    <!-- Page Content -->
    <div class="content">
        @yield('content')
    </div>

</body>
</html>
