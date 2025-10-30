<!DOCTYPE html>
<html>
<head>
    <title>Create Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .divLay{
            border: 1px solid gray;
            padding: 20px;
        }
        .catLD{
            overflow-y: scroll;
            height: 94px;
        }
    </style>
</head>
<body class="bg-light">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <div class="container mt-5 divLay">
        <div class="d-flex justify-content-between">
            <h2>Create Product</h2>
            <div>
                <a href="/welcome" class="btn btn-secondary me-2">Back</a>
                <a href="/logout" class="btn btn-danger">Logout</a>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <form method="POST" action="/product/store" enctype="multipart/form-data" class="p-4 bg-white rounded shadow">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Product Title</label>
                        <input type="text" name="title" class="form-control" placeholder="Enter title" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Cost</label>
                        <input type="number" name="cost" class="form-control" placeholder="Enter cost" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Image</label>
                        <input type="file" name="image" class="form-control" required>
                    </div>

                    <label class="form-label mt-3">Categories</label>
                    <div class="mb-3 catLD">
                        @foreach ($categories as $cat)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="categories[]" value="{{ $cat->id }}" id="cat{{ $cat->id }}">
                                <label class="form-check-label" for="cat{{ $cat->id }}">
                                    {{ $cat->name }}
                                </label>
                            </div>
                        @endforeach
                    </div>

                    <button type="submit" class="btn btn-primary">Submit</button>
                </form>

            </div>
        </div>
    </div>
</body>
</html>
