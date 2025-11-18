<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mpesa App Dashboard</title>

    <!-- Bootstrap CDN -->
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
        .sidebar a:hover {
            background-color: #0a6a2d;
        }
        .active-link {
            background-color: #0a6a2d;
        }
        .content {
            margin-left: 250px;
            padding: 20px;
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <h4 class="text-center mb-4">M-Pesa App</h4>

        <a href="/" class="active-link">Dashboard</a>
        <a href="/transactions">Transactions</a>
        <a href="/send money">Send Money</a>
        <a href="/withdraw">Withdraw</a>
         <a href="/buyairtime">Buy Artime</a>
        <a href="/settings">Settings</a>
        <a href="/profile">Profile</a>
    </div>

    <!-- Content Area -->
    <div class="content">

        <h3 class="mb-4">Dashboard Overview</h3>

        <!-- Summary Cards -->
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

        <!-- Transactions Table -->
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">
                Recent Mpesa Transactions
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
                            <td>QW12AB34</td>
                            <td>0712345678</td>
                            <td>KES 500</td>
                            <td><span class="badge bg-success">Completed</span></td>
                            <td>2025-01-12 11:23 AM</td>
                        </tr>

                        <tr>
                            <td>RT56CD78</td>
                            <td>0798765432</td>
                            <td>KES 300</td>
                            <td><span class="badge bg-warning">Pending</span></td>
                            <td>2025-01-12 09:18 AM</td>
                        </tr>
                    </tbody>

                </table>
            </div>
        </div>

    </div>

</body>
</html>
