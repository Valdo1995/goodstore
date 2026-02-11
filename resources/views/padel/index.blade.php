@extends('layouts.app')

@section('content')
<section class="hero">
    <h2>Produk Padel</h2>

    <form method="GET">
        <input type="text" name="search" placeholder="Cari Padel....."
        value="{{ request('search') }}">
        <button type="submit">Cari Sini</button>
    </form>
</section>

<section class="products">
    @forelse ($padelProducts as $padelProduct)
    <a href="{{ route('padel.show', $padelProduct->slug) }}" class="card">
        <img src="{{ asset($padelProduct->image) }}">
        <h3>{{ $padelProduct->name }}</h3>
        <p>Rp {{ number_format($padelProduct->price) }}</p>
    </a>
    @empty
    <p>Produk tidak ditemukan</p>
    @endforelse
</section>
@endsection
