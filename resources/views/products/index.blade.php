<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Import Export System</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="container">
        <h1>Product Import Export System</h1>
        <div class="subtitle">A simple shop database management system</div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Error Messages -->
        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Errors:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Import Section -->
        <div class="section">
            <h2>Import Products</h2>
            <form action="{{ route('products.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label for="file">Select Excel or CSV File:</label>
                    <input type="file" name="file" id="file" required>
                </div>
                <button type="submit" class="btn">Import Products</button>
            </form>
        </div>

        <!-- Export Section -->
        <div class="section">
            <h2>Export Products</h2>
            <p>Click the button below to download all products as an Excel spreadsheet.</p>
            <a href="{{ route('products.export') }}" class="btn btn-export">Export Products</a>
        </div>

        <!-- Table Section -->
        <div class="section">
            <h2>Product Inventory List</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Created At</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td>{{ $product->id }}</td>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->description ?? 'No description' }}</td>
                            <td>${{ number_format($product->price, 2) }}</td>
                            <td>{{ $product->quantity }} pcs</td>
                            <td>{{ $product->created_at ? $product->created_at->format('Y-m-d H:i') : 'N/A' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center;">No products found. Please upload a file to import products.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="footer">
            &copy; 2026 Shop System. Southern de Oro Philippines College - College of Computer Studies.
        </div>
    </div>
</body>
</html>
