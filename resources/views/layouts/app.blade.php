<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Library Log')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
    <header class="site-header" data-bs-theme="dark">
        <nav class="container navbar navbar-expand justify-content-start gap-3 px-3" aria-label="Main navigation">
            <a class="navbar-brand" href="{{ route('books.index') }}">Library Log</a>

            <ul class="navbar-nav">
                <li class="nav-item">
                    <a href="{{ route('books.index') }}"
                       @class(['nav-link', 'active' => request()->routeIs('books.*')])
                       @if (request()->routeIs('books.*')) aria-current="page" @endif>
                        Books
                    </a>
                </li>
                {{-- These two become named routes on Day 4 --}}
                <li class="nav-item">
                    <a href="{{ url('/borrowings/create') }}"
                       @class(['nav-link', 'active' => request()->is('borrowings/create')])
                       @if (request()->is('borrowings/create')) aria-current="page" @endif>
                        Borrow a Book
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('/borrowings') }}"
                       @class(['nav-link', 'active' => request()->is('borrowings')])
                       @if (request()->is('borrowings')) aria-current="page" @endif>
                        Borrowing Log
                    </a>
                </li>
            </ul>
        </nav>
    </header>

    <main class="container py-4 flex-grow-1">
        @if (session('success'))
            <p class="alert alert-success" role="status">{{ session('success') }}</p>
        @endif

        @if (session('error'))
            <p class="alert alert-danger" role="alert">{{ session('error') }}</p>
        @endif

        @yield('content')
    </main>

    <footer class="border-top py-3 text-center text-secondary">
        <small>&copy; {{ date('Y') }} Library Log</small>
    </footer>
</body>
</html>