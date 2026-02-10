@extends('layouts.app') {{-- Uses the main layout --}}

@section('content')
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
</style>

<div class="container-fluid">
    <div class="row">

        {{-- Sidebar --}}
        <aside class="col-md-2 sidebar">
            <div class="nav-title fw-bold fs-5 mb-3 px-4 text-white">Shopify Admin</div>
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Home</a>
            <a href="{{ route('products.view') }}" class="{{ request()->routeIs('products.view') ? 'active' : '' }}">View Products</a>
            <a href="{{ route('locations.fetch') }}" class="{{ request()->routeIs('locations.fetch') ? 'active' : '' }}">Warehouse Locations</a>
            <a href="{{ route('customers.index') }}" class="{{ request()->routeIs('customers.index') ? 'active' : '' }}">View Customers</a>
        </aside>

        {{-- Main content --}}
        <main class="col-md-10 p-4">
            <h2 class="mb-4">Customer List</h2>

            {{-- Flash Messages --}}
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @elseif(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            {{-- Customer Table --}}
            @if(empty($customers))
                <p>No customers found.</p>
            @else
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($customers as $index => $customer)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $customer['first_name'] ?? 'N/A' }} {{ $customer['last_name'] ?? '' }}</td>
                                <td>{{ $customer['email'] ?? 'N/A' }}</td>
                                <td>{{ \Carbon\Carbon::parse($customer['created_at'])->format('Y-m-d') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </main>

    </div>
</div>
@endsection
