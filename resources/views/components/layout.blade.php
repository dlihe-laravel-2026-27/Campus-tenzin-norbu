@props(['title' => 'Campus Events'])
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
 
    {{-- Bootstrap CSS from the CDN. "integrity" makes the browser refuse the file if it was tampered with. --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    {{-- Our colours (red and gold). It comes after Bootstrap, so it wins. --}}
    <link href="{{ asset('css/theme.css') }}" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
 
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">Campus Events</a>
 
            {{-- On small screens the links fold into this "hamburger" button. --}}
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                    aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
 
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        {{-- routeIs() is true on the current page, so that link is highlighted. --}}
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('events.*') ? 'active' : '' }}"
                        href="{{ route('events.index') }}">
                        Events
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('registrations.index') ? 'active' : '' }}"
                        href="{{ route('registrations.index', ['event' => 1]) }}">
                        My Events
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('clubs.*') ? 'active' : '' }}"
                        href="{{ route('clubs.index') }}">
                        Clubs
                        </a>
                    </li>
                    
                </ul>
            </div>
        </div>
    </nav>
 
    {{-- flex-grow-1 makes the main area fill the screen, which pushes the footer to the bottom. --}}

    <main class="container py-4 flex-grow-1">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        {{ $slot }}
    </main>
 
    <footer class="bg-light py-3 border-top">
        <div class="container text-center text-muted">
            &copy; {{ date('Y') }} Campus Events
        </div>
    </footer>
 
    {{-- Bootstrap's JavaScript, needed for the navbar's hamburger button. --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>