@extends('layout.app')

@section('content')

<table class="table table-success table-striped table-hover mt-3">
    <thead>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Image</th>
            <th>Price</th>
            <th>Created_at</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>

        @foreach ($products as $product)

        <tr>
            <td>{{ $product->id }}</td>

            <td>{{ $product->name }}</td>

            <td>
                <img 
                    src="{{ asset('images/' . $product->image) }}" 
                    width="70"
                    height="70"
                >
            </td>

            <td>
                {{ $product->price }} L.E
            </td>

            <td>
                {{ $product->created_at->format('Y-m-d') }}
            </td>

            <td>

                <form 
                    action="{{ route('product.delete', $product->id) }}" 
                    method="POST"
                >
                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger">
                        Delete
                    </button>

                </form>

            </td>
        </tr>

        @endforeach

    </tbody>

</table>

@endsection