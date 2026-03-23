@extends('layout.app')

@section('content')

<h2 class="mt-4">🛒 Cart Page</h2>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Image</th>
            <th>Price</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @php $total = 0; @endphp

        @if(session('cart'))
            @foreach(session('cart') as $id => $details)
                @php $total += $details['price']; @endphp
                <tr>
                    <td>{{ $id }}</td>
                    <td>{{ $details['name'] }}</td>
                    <td>
                        <img src="{{ asset('images/' . $details['image']) }}" width="70">
                    </td>
                    <td>{{ $details['price'] }} L.E</td>
                    <td>
                        <a href="{{ route('remove.cart', $id) }}" class="btn btn-danger">
                            Delete
                        </a>
                    </td>
                </tr>
            @endforeach
        @endif
    </tbody>
</table>

<h3>Total: {{ $total }} L.E</h3>

<a href="{{ route('checkout') }}" class="btn btn-success">Checkout</a>

@endsection