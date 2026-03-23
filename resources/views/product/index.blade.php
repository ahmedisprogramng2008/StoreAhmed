@extends('layout.app')

@section('content')
<div class="row mt-3">
    <div class="col-6">
        <form action="{{ route('product.store') }}" method="post" enctype="multipart/form-data">
            @csrf

            <div class="mt-3">
                <label>Image</label>
                <input type="file" class="form-control" name="image">
            </div>

            <div class="mt-3">
                <label>Name Product</label>
                <input type="text" class="form-control" name="name">
            </div>

            <div class="mt-3">
                <label>Description</label>
                <input type="text" class="form-control" name="content">
            </div>

            <div class="mt-3">
                <label>Price</label>
                <input type="number" class="form-control" name="price">
            </div>

            <div class="mt-3">
                <button class="btn btn-success">Add Product</button>
            </div>
        </form>
    </div>
    <div class="col-6">
        <div class="card mb-3">
            <img src="{{ asset('/images/1.jfif') }}" class="card-img-top">
            <div class="card-header">
                <h2>iphone 16</h2>
            </div>
            <div class="card-body">
                <p class="fw-bolder">
                    This is iphone <br>
                    size is 256GB / 8RAM
                </p>
            </div>
            <div class="card-footer">
                <span>Price : <mark>65,350 L.E</mark></span>
                <br><br>
                <a href="{{ route('add.static.cart', 1) }}" class="btn btn-primary">
                    Add To Cart
                </a>
            </div>
        </div>

        <div class="card mb-3">
            <img src="{{ asset('/images/2.jfif') }}" class="card-img-top">
            <div class="card-header">
                <h2>iphone 17 Pro Max</h2>
            </div>
            <div class="card-body">
                <p class="fw-bolder">
                    This is iphone <br>
                    size is 256GB / 8RAM
                </p>
            </div>
            <div class="card-footer">
                <span>Price : <mark>100,000 L.E</mark></span>
                <br><br>
                <a href="{{ route('add.static.cart', 2) }}" class="btn btn-primary">
                    Add To Cart
                </a>
            </div>
        </div>
        <div class="card mb-3">
            <img src="{{ asset('/images/3.webp') }}" class="card-img-top">
            <div class="card-header">
                <h2>Laptop</h2>
            </div>
            <div class="card-body">
                <p class="fw-bolder">
                    This is Laptop <br>
                    size is 500GB / 16RAM
                </p>
            </div>
            <div class="card-footer">
                <span>Price : <mark>100,000 L.E</mark></span>
                <br><br>
                <a href="{{ route('add.static.cart', 2) }}" class="btn btn-primary">
                    Add To Cart
                </a>
            </div>
        </div>
        @foreach ($products as $product)
        <div class="card mb-3">
            <img src="{{ asset('images/' . $product->image) }}" class="card-img-top">
            <div class="card-header">
                <h2>{{ $product->name }}</h2>
            </div>
            <div class="card-body">
                <p class="fw-bolder">{{ $product->content }}</p>
            </div>
            <div class="card-footer">
                <span>Price : <mark>{{ $product->price }} L.E</mark></span>
                <br><br>
                <a href="{{ route('add.to.cart', $product->id) }}" class="btn btn-primary">
                    Add To Cart
                </a>
            </div>
        </div>
        @endforeach

    </div>
</div>
@endsection