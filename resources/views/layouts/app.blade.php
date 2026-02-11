<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>GoodStore</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <header class="navbar">
        <h1>GoodStore</h1>
        <nav>
            <a href="{{ route('category.show', 'iphone') }}">Iphone</a>
            <a href="{{ route('category.show', 'asus') }}">Asus</a>
            <a href="{{ route('category.show', 'samsung') }}">Samsung</a>
            <a href="{{ route('category.show', 'adidas') }}">Adidas</a>
        </nav>
    </header>

    @yield('content')

    <script src="/js/app.js"></script>
</body>
</html>
