<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Campus Events</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="{{ asset('css/theme.css') }}" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-dark bg-primary">
        <div class="container">
           <a class="navbar-brand" href="{{ route('home') }}">Campus Events</a>
            <div class="d-flex gap-3">
                <a class="text-white" href="{{ route('home') }}">home</a>
                <a class="text-white" href="{{ route('about') }}">About</a>
                <a class="text-white" href="{{ route('contact') }}">Contact</a>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        <h1>Welcome to Campus Events</h1>
        <p class="lead">Find out what is happening on campus.</p>
    </main>
</body>
</html>