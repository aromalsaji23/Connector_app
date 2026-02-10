@php
    $allKeys = $allKeys ?? [];
    $metaMap = $metaMap ?? [];
@endphp
<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Edit Product</h2>
    <form method="POST" action="{{ route('products.update', $product->id) }}" onsubmit="return confirm('Are you sure you want to save changes?');">
        @csrf
        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" class="form-control" id="title" name="title" value="{{ $product->title }}" required>
        </div>
        <h5>Metafields</h5>
        @foreach ($allKeys as $key)
            @php
                $val = $metaMap[$key] ?? '';
            @endphp
            @if (!(is_string($val) && str_starts_with($val, 'gid://')))
                <div class="mb-3">
                    <label class="form-label">{{ ucfirst(str_replace('_', ' ', $key)) }}</label>
                    <input type="text" class="form-control" name="{{ $key }}" value="{{ $val }}">
                </div>
            @endif
        @endforeach
        <button type="submit" class="btn btn-success">Save</button>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
</body>
</html> 