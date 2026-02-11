@extends('layouts.app')

@section('content')
<section class="hero">
    <h2>Penawaran Keren Bulan Akhir Ini</h2>
</section>

<section class="products">
    @foreach ($products as $product)
        <div class="card">
            <a href="{{ route('products.show', $product->slug) }}" class="card"></a>
            <img src="{{ asset($product->image) }}" height="100">
            <h3>{{ $product->name }}</h3>
            <p>Rp{{ number_format($product->price) }}</p>
        </div>
    @endforeach

    <br><br>

    <a href="/padelproduct" class="btn">Produk Padel</a>

    <br><br>

    <a href="/venue" class="btn">Lapangan Padel</a>

    <br><br>

    <a href="/booking" class="btn">Booking Venue Padel</a>
</section>
@endsection
