<!DOCTYPE html>
<html>
<head>
    <title>All Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .navbar-brand         { 
            font-weight: bold; 
            color:white;
        }
        .mn{
            color:white;
        }
        .cart{
            margin-left: 7px;
        }
    </style>
</head>
<body>

{{-- Header Navbar --}} 
<nav class="navbar navbar-expand-lg navbar-light bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">My Shop</a>

        <div class="d-flex">
            @if(session('customer'))
                <span class="me-3 mn">Hi, {{ session('customer')->name }}</span>
                <a href="{{ route('customer.logout') }}" class="btn btn-outline-danger btn-sm">Logout</a>
            @else
                <a href="{{ route('customer.login') }}" class="btn btn-outline-primary btn-sm">Login</a>
            @endif
            <a href="{{ route('cart.index') }}" class="btn btn-outline-primary btn-sm cart">Cart</a>
        </div>
    </div>
</nav>
@yield('content')
    </body>
</html>