<!DOCTYPE html>
<html>
<head>
    <title>Home - Laravel Website</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="home">
    <header>
        <h1>Welcome to Laravel</h1>
    </header>
    <main>
        <p>Laravel is a PHP framework for building web applications. It provides tools for routing, authentication, and more.</p>
        <h2>How to Set Up Laravel</h2>
        <ol>
            <li>Install Composer and PHP.</li>
            <li>Run <code>composer create-project laravel/laravel projectname</code>.</li>
            <li>Run <code>php artisan serve</code> to start the server.</li>
        </ol>
        <div>
            <a href="/about">About Me</a> |
            <a href="/gallery">Gallery</a>
        </div>
    </main>
    <footer>
        <p>© 2025 My Laravel Website</p>
    </footer>
</body>
</html>
