@extends('layouts.app')

@section('content')
<section class="hero">
    <h2>VENUE PADEL DI JAKARTA</h2>

    <form method="GET">
        <input type="text" name="search" placeholder="Cari Venue Padel..."
        value="{{ request('search') }}">
        <button type="submit">Cari Venue</button>
    </form>
</section>

<section class="venues">
    @forelse ($venues as $venue)
    <a href="{{ route('venue.show', $venue->slug) }}" class="card">
        <img src="{{ asset($venue->image) }}">
        <h3>{{ $venue->name }}</h3>
        <p>{{ $venue->no_telp }}</p>
        <p>{{ $venue->address }}</p>
    </a>
    @empty
    <p>Venue Tidak Ada</p>
    @endforelse
</section>
@endsection
