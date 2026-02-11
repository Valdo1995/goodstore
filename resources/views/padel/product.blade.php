@extends('layouts.app')

@section('content')
<div class="product-detail">
    <div class="product-image">
        <img src="{{ asset($padelProduct->image) }}" height="150">
    </div>

    <div class="product-info">
        <h1>{{ $padelProduct->name }}</h1>
        <p class="price">Rp{{ number_format($padelProduct->price) }}</p>
    </div>
</div>
@endsection
