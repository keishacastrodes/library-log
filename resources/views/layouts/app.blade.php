<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Library Log')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="d-flex flex-column min-vh-100">
    <header class="site-header">
        <nav class="container navbar navbar-expand justify-content-between px-3" aria-label="Main navigation">

            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('books.index') }}">
                <span class="brand-icon">
                    <i class="bi bi-book-half"></i>
                </span>
                <span>Library Log</span>
            </a>

            <ul class="navbar-nav flex-row align-items-center">
                @foreach ([
                    'books.index' => ['Books', 'books.*'],
                    'borrowings.create' => ['Borrow a Book', 'borrowings.create'],
                    'borrowings.index' => ['Borrowing Log', 'borrowings.index'],
                ] as $route => [$label, $pattern])
                    <li class="nav-item">
                        <a href="{{ route($route) }}"
                        @class(['nav-link', 'active' => request()->routeIs($pattern)])
                        @if (request()->routeIs($pattern)) aria-current="page" @endif>
                            {{ $label }}
                        </a>
                    </li>
                @endforeach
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