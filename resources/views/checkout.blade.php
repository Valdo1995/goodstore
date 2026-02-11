@extends('layouts.app')

@section('content')
<h2 class="title">Checkout</h2>

<div class="checkout">
    <form>
        <input type="text" placeholder="Nama Lengkap" required>
        <input type="text" placeholder="Alamat Lengkap" required>
        <input type="text" placeholder="No Hp" required>

        <button class="btn-primary">Bayar Sekarang</button>
    </form>
</div>
@endsection
