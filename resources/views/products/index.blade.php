<!DOCTYPE html>
<html>
<head>
    <title>Shopify Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(120deg, #f8fafc 0%, #e2eafc 100%);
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
            color: #22223b;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .btn-fetch {
            background: linear-gradient(90deg, #ffffff 0%, #38f9d7 100%);
            color: #22223b;
            border: none;
            padding: 12px 28px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 1.1rem;
            box-shadow: 0 2px 8px rgba(56, 249, 215, 0.08);
            transition: background 0.2s, color 0.2s;
        }

        .btn-fetch:hover {
            background: linear-gradient(90deg, #38f9d7 0%, #43e97b 100%);
            color: #111;
        }

        .card {
            border-radius: 16px;
            box-shadow: 0 4px 24px rgba(34, 34, 59, 0.08);
            border: none;
        }

        .card-header {
            background: linear-gradient(90deg, #22223b 0%, #4a4e69 100%);
            color: #fff;
            padding: 18px 28px;
        }

        .table thead th {
            background: #4a4e69;
            color: #fff;
            text-align: center;
            font-weight: 600;
        }

        .table tbody tr:hover {
            background: #f1f6f9;
        }

        .table td, .table th {
            vertical-align: middle;
            text-align: center;
        }

        .btn-primary {
            background: linear-gradient(90deg, #43e97b 0%, #38f9d7 100%);
            border: none;
            color: #22223b;
            font-weight: 600;
        }

        .btn-primary:hover {
            background: linear-gradient(90deg, #38f9d7 0%, #43e97b 100%);
            color: #111;
        }

        .btn-danger {
            background-color: #dc3545;
            border: none;
            font-weight: 600;
        }

        .btn-danger:hover {
            background-color: #c82333;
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
            <!-- Top Navigation -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="text-start">Shopify Products</h2>
                <a href="{{ route('products.fetch') }}" class="btn-fetch">Fetch Latest Products</a>
            </div>

            <!-- Search Form -->
            <form action="{{ route('products.view') }}" method="GET" class="mb-4">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Search by product title" value="{{ request('search') }}">
                    <button class="btn btn-primary" type="submit">Search</button>
                </div>
            </form>

            <!-- Alerts -->
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <!-- Products Table -->
            @php
                $allMetaKeys = [];
                foreach ($products as $product) {
                    $metafields = is_string($product->metafields) ? json_decode($product->metafields, true) : $product->metafields;
                    if (is_array($metafields)) {
                        foreach ($metafields as $field) {
                            if (isset($field['key']) && !in_array($field['key'], $allMetaKeys)) {
                                $allMetaKeys[] = $field['key'];
                            }
                        }
                    }
                }
                sort($allMetaKeys);
            @endphp

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Product List</h5>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-striped table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Title</th>
                                <th>Price</th>
                                @foreach ($allMetaKeys as $key)
                                    <th>{{ ucwords(str_replace('_', ' ', $key)) }}</th>
                                @endforeach
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($products as $index => $product)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        @if(request('search'))
                                            {!! str_ireplace(request('search'), '<mark>' . request('search') . '</mark>', $product->title) !!}
                                        @else
                                            {{ $product->title }}
                                        @endif
                                    </td>
                                    <td>₹{{ number_format($product->price, 2) }}</td>
                                    @foreach ($allMetaKeys as $key)
                                        <td>
                                            @php
                                                $resolved = is_string($product->resolved_value) ? json_decode($product->resolved_value, true) : $product->resolved_value;
                                                $value = $resolved[$key] ?? '-';
                                            @endphp
                                            {{ $value ?: '-' }}
                                        </td>
                                    @endforeach
                                    <td>
                                        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-primary mb-1">Edit</a>
                                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="{{ 4 + count($allMetaKeys) }}" class="text-center">No products found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</div>

</body>
</html>
