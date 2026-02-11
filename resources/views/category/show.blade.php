@extends('layouts.app')

@section('content')
<section class="hero">
    <h2>Kategori: {{ $category->name }}</h2>
</section>

<section class="products">
    @forelse ($products as $product)
    <a href="{{ route('products.show', $product->slug) }}" class="card">
        <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
        <h3>{{ $product->name }}</h3>
        <p>Rp{{ number_format($product->price) }}</p>
    </a>
    @empty
        <p>Produk belum di kategori ini</p>
    @endforelse
</section>
@endsection
