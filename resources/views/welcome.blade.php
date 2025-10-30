<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome - ProductHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .divLay{
            border: 1px solid gray;
            padding: 30px;
        }
    </style>
</head>
<body>
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="container mt-5 divLay">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Welcome to ProductHub</h2>
            <div>
                <a href="{{ route('product.create') }}" class="btn btn-primary me-2">Create Product</a>
                <a href="{{ route('logout') }}" class="btn btn-danger">Logout</a>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Import Products (CSV)</h5>
                <form action="{{ route('product.import') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="input-group">
                        <input type="file" name="file" class="form-control" required>
                        <button class="btn btn-outline-success" type="submit">Import</button>
                    </div>
                </form>
            </div>
        </div>
       

        <div class="container mt-5">
            <div class="row">
                <div class="col-6 col-md-6 col-sm-12">
                     <h4>All Products List</h4>
                </div>
                <div class="col-6 col-md-6 col-sm-12">
                    <div style="float:right;">
                       <a href="{{ route('product.export') }}" class="btn btn-info">Export to CSV</a>
                    </div>
                </div>
            </div>    
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>Sr.No.</th>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Cost</th>
                            <th>Categories</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $index => $product)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <img src="{{ asset('images/thumb/' . $product->image) }}" alt="Product Image" width="80" height="80" style="object-fit: cover;">
                                </td>
                                <td>{{ $product->title }}</td>
                                <td>₹{{ $product->cost }}</td>
                                <td>
                                    @foreach($product->categories as $cat)
                                        <span class="badge bg-primary">{{ $cat->name }}</span>
                                    @endforeach
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5">No products found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    
                </table>
                <div>
                    {!! $products->links() !!}
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
