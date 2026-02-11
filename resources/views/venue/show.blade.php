@extends('layouts.app')

@section('content')
<div class="venue-detail">
    <div class="venue-image">
        <img src="{{ asset($venue->image) }}" height="100">
    </div>

    <div class="venue-info">
        <h1>{{ $venue->name }}</h1>
        <p>{{ $venue->no_telp }}</p>

        <p class="desc">
            {{ $venue->description }}
        </p>

        <p>{{ $venue->address }}</p>
    </div>
</div>
@endsection
