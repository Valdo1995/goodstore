@extends('layouts.app')

@section('content')
<div class="product-detail">
    <div class="product-image">
        <img src="{{ asset($product->image) }}" height="100">
    </div>

    <div class="product-info">
        <h1>{{ $product->name }}</h1>
        <p class="price">Rp{{ number_format($product->price) }}</p>

        <p class="desc">
            {{ $product->description }}
        </p>

        <form action="{{ route('cart.add', $product->id) }}" method="POST">
            @csrf
            <button class="btn-primary">Tambah Keranjang Sini</button>
            </form>
    </div>
</div>
@endsection
