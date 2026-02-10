<!DOCTYPE html>
<html>
<head>
    <title>Shopify Warehouse Locations</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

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

        .main-content {
            padding: 2rem;
        }

        h2 {
            color: #222;
            font-weight: 600;
        }

        .table thead {
            background-color: #4a4e69;
            color: white;
        }

        .table tbody tr:hover {
            background-color: #eef7f2;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <aside class="col-md-2 sidebar text-white">
            <div class="nav-title px-3 mb-3 fs-5 fw-bold">Shopify Admin</div>
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ route('products.view') }}" class="{{ request()->routeIs('products.view') ? 'active' : '' }}">View Products</a>
            <a href="{{ route('locations.fetch') }}" class="{{ request()->routeIs('locations.fetch') ? 'active' : '' }}">Warehouse Locations</a>
            <a href="{{ route('customers.index') }}" class="{{ request()->routeIs('customers.index') ? 'active' : '' }}">View Customers</a>
        </aside>

        <!-- Main Content -->
        <main class="col-md-10 main-content">
            <h2 class="mb-4">Shopify Warehouse Locations</h2>

            <table class="table table-bordered table-hover align-middle">
                <thead>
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
                    @forelse($locations as $index => $location)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $location['name'] }}</td>
                            <td>{{ $location['address1'] ?? '-' }}</td>
                            <td>{{ $location['city'] ?? '-' }}</td>
                            <td>{{ $location['country'] ?? '-' }}</td>
                            <td>{{ $location['zip'] ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center">No locations found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
