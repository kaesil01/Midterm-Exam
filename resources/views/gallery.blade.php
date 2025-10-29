<!DOCTYPE html>
<html>
<head>
    <title>Gallery</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="gallery">
    <header>
        <h1>My Gallery</h1>
    </header>
    <main>
        <p>Here is my favorite photo.</p>
        <img src="{{ asset('images/vence.jpg') }}" alt="My Photo">
        <div>
            <a href="/">Home</a> |
            <a href="/about">About Me</a> |
            <a href="/gallery">Gallery</a>
        </div>
    </main>
    <footer>
        <p>© 2025 My Laravel Website</p>
    </footer>
</body>
</html>
