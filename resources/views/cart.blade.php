@extends('layouts.app')

@section('content')
<h2 class="title">Keranjang Kamu</h2>

<div class="cart">
    @php $total = 0; @endphp

    @foreach($cart as $id => $item)
     @php $total += $item['price'] * $item['qty']; @endphp

     <div class="cart-item">
        <img src="{{ asset($item['image']) }}" height="100">
        <div>
            <h4>{{ $item['name'] }}</h4>
            <p>Qty: {{ $item['qty'] }}</p>
            <p>Rp {{ number_format($item['price']) }}</p>
     </div>
     <form action="{{ route('cart.remove', $id) }}" method="POST">
        @csrf
        <button class="remove">Hapus</button>
     </form>
</div>
@endforeach

<div class="cart-total">
    <h3>Total: Rp{{ number_format($total) }}</h3>
    <a href="{{ route('checkout') }}" class="btn-primary">Checkout</a>
</div>
</div>
@endsection
