<!DOCTYPE html>
<html>
<head>
    <title>Booking Venue Padel</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
</head>
<body>
    <section class="padel-slider">
    <div class="swiper padelSwiper">
        <div class="swiper-wrapper">

            <div class="swiper-slide">
                <img src="{{ asset('images/padel.jpg') }}" alt="Padel 1" height="100">
                <div class="slide-content">
                    <h2>PADEL MAKES YOUR LIFE FOR FUN</h2>
                    <p>Mari Bermain Padel Bersama GoodStore</p>
                    <a href="#" class="btn">INFO</a>
                </div>
            </div>

            <div class="swiper-slide">
                <img src="{{ asset('images/good.jpg') }}" alt="Padel 2" height="100">
                <div class="slide-content">
                    <h2>GoodStore Padel Help your to growth</h2>
                    <p>Kami Berusaha Memberikan Layanan Terbaik</p>
                    <a href="#" class="btn">INFO</a>
                </div>
            </div>

            <div class="swiper-slide">
                <img src="{{ asset('images/fun.jpg') }}" alt="Padel 3" height="100">
                <div class="slide-content">
                    <h2>Let's More Fun NOW!</h2>
                    <p>Mari Bersenang dengan teman & kerabat</p>
                    <a href="#" class="btn">INFO</a>
                </div>
            </div>

        </div>

        <div class="swiper-pagination"></div>
    </div>
</section>

<br><br>

<h1>Reservasi Venue Padel 🎾</h1>

    @if(session('success'))
    <p style="color: green">{{ session('success') }}</p>
    @endif

    <form method="POST" action="/booking">
    @csrf

    <label>Tanggal Bermain</label>
    <input type="date" name="date" required>

    <label>Jam Bermain</label>
    <input type="time" name="time" required>

    <label>Email Kustomer</label>
    <input type="email" name="email" required>

    <label>Jumlah Pemain</label>
    <input type="number" name="people" required>

    <select name="venue" required>
        <option value="">--PILIH VENUE PADEL</option>
        <option value="airpadel">AIR PADEL</option>
        <option value="courtyardpadel">COURTYARD PADEL</option>
        <option value="domepadel">DOME PADEL</option>
        <option value="republicpadel">REPUBLIC PADEL</option>
        <option value="padelstation">PADEL STATION</option>
    </select>
    <button class="btn">BOOKING SEKARANG</button>
    </form>


    <script src="{{ asset('js/form.js') }}"></script>
    <script src="{{ asset('js/swiper.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
</body>
</html>
