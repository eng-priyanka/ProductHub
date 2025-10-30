@extends('layouts.app')
@section('content')

    <div class="container mt-4">
    <h2>Your Cart</h2>

    @if(empty($cart))
        <p>Your cart is empty!</p>
    @else
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Cost</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cart as $id => $item)
                    <tr>
                        <td>{{ $item['title'] }}</td>
                        <td>₹{{ $item['cost'] }}</td>
                        <td>{{ $item['quantity'] }}</td>
                        <td>₹{{ $item['cost'] * $item['quantity'] }}</td>
                        <td>
                            <a href="{{ route('cart.remove', $id) }}" class="btn btn-danger btn-sm">Remove</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <a href="{{ route('cart.clear') }}" class="btn btn-warning">Clear Cart</a>
    @endif
</div>
@endsection