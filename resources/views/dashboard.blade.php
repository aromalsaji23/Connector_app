<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shopify Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            background-color: #f5f9f6;
            font-family: 'Segoe UI', sans-serif;
        }

        .sidebar {
            background-color: #030303;
            min-height: 100vh;
            padding-top: 2rem;
        }

        .sidebar a {
            color: #d1fae5;
            text-decoration: none;
            display: block;
            padding: 1rem 1.5rem;
            font-weight: 500;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: #047857;
            color: #ffffff;
        }

        .dashboard-header {
            padding: 2rem 1rem;
        }

        .card-stat {
            border-radius: 10px;
            background: #ffffff;
            padding: 1.25rem;
            min-height: 120px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            box-shadow: 0 1px 5px rgba(0,0,0,0.07);
            text-align: center;
        }

        .card-stat h6 {
            font-size: 0.9rem;
            color: #6b7280;
            margin-bottom: 0.3rem;
        }

        .card-stat p {
            font-size: 1.3rem;
            font-weight: bold;
            margin: 0;
        }

        .nav-title {
            color: #ffffff;
            text-align: center;
            font-size: 1.25rem;
            font-weight: bold;
            margin-bottom: 2rem;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <aside class="col-md-2 sidebar text-white">
            <div class="nav-title">Shopify Admin</div>
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Home</a>
            <a href="{{ route('products.view') }}">View Products</a>
            <a href="{{ route('locations.fetch') }}">Warehouse Locations</a>
            <a href="{{ route('customers.index') }}">View Customers</a>


        </aside>

        <!-- Main Content -->
        <main class="col-md-10 bg-light">
            <div class="dashboard-header">
                <h3 class="fw-bold">Welcome </h3>
                <p class="text-muted">Let’s take a look at your stats today!</p>
            </div>

            <!-- Stats Cards -->
            <div class="row mt-4 g-3">


                <div class="col-sm-6 col-md-3">
                    <div class="card-stat">
                        <h6>Gross Profit Margin</h6>
                        <p>{{ $grossProfitMargin }}</p>
                    </div>
                </div>
                <div class="col-sm-6 col-md-3">
                    <div class="card-stat">
                        <h6>Net Sales</h6>
                        <p>₹{{ number_format($netSales, 2) }}</p>
                    </div>
                </div>
                <div class="col-sm-6 col-md-3">
                    <div class="card-stat">
                        <h6>Total Products</h6>
                        <p>{{ $productsSold }}</p>
                    </div>
                </div>
                <div class="col-sm-6 col-md-3">
                    <div class="card-stat" style="border-left: 4px solid #047857;">
                        <h6>Total Customers</h6>
                        <p> 1</p>
                    </div>
                </div>
            </div>

            <!-- Warehouse Details Table -->
            @if (!empty($locations))
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card shadow-sm rounded-4 p-4">
                            <h6 class="fw-bold text-muted mb-3">Warehouse Details</h6>
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Location Name</th>
                                            <th>Address</th>
                                            <th>City</th>
                                            <th>Country</th>
                                            <th>Zip</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($locations as $index => $location)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $location['name'] ?? '-' }}</td>
                                                <td>{{ $location['address1'] ?? '-' }}</td>
                                                <td>{{ $location['city'] ?? '-' }}</td>
                                                <td>{{ $location['country_code'] ?? '-' }}</td>
                                                <td>{{ $location['zip'] ?? '-' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Product Type Doughnut Chart -->
            <div class="row mt-5">
                <div class="col-md-6 offset-md-3">
                    <div class="card shadow-sm rounded-4 p-4 text-center">
                        <h6 class="mb-3 fw-bold text-muted">Product Type Breakdown</h6>
                        <canvas id="typeChart" style="max-width: 220px; height: 220px; margin: auto;"></canvas>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<!-- Chart JS -->
<script>
    const typeCtx = document.getElementById('typeChart').getContext('2d');
    new Chart(typeCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode(array_keys($typeCounts)) !!},
            datasets: [{
                label: 'Product Types',
                data: {!! json_encode(array_values($typeCounts)) !!},
                backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF'],
                hoverOffset: 6
            }]
        },
        options: {
            cutout: '70%',
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        boxWidth: 15,
                        padding: 10
                    }
                }
            }
        }
    });
</script>

</body>
</html>
