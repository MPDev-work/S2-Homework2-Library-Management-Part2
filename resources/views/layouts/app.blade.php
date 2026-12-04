<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'RUPP Library')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --rupp-green: #147a4c;
            --rupp-green-dark: #10633d;
        }
        body {
            background-color: #f8f9fa;
        }
        .navbar-rupp {
            background-color: var(--rupp-green);
        }
        .btn-success {
            background-color: var(--rupp-green);
            border-color: var(--rupp-green);
        }
        .btn-success:hover,
        .btn-success:focus {
            background-color: var(--rupp-green-dark);
            border-color: var(--rupp-green-dark);
        }
        .bg-success {
            background-color: var(--rupp-green) !important;
        }
        .text-rupp {
            color: var(--rupp-green);
        }
        .pagination .page-link {
            color: var(--rupp-green);
        }
        .pagination .page-item.active .page-link {
            background-color: var(--rupp-green);
            border-color: var(--rupp-green);
            color: #fff;
        }
        .table thead th {
            background-color: #f8f9fa;
            font-size: 0.875rem;
            font-weight: 600;
            color: #212529;
            border-bottom-width: 1px;
        }
        .form-control.is-invalid,
        .form-select.is-invalid {
            border-color: #dc3545;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-dark navbar-rupp shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-semibold d-flex align-items-center gap-2" href="{{ route('home') }}">
                <i class="bi bi-book-half"></i>
                <span>RUPP Library</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active fw-semibold' : '' }}" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active fw-semibold' : '' }}" href="{{ route('about') }}">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('books.*') ? 'active fw-semibold' : '' }}" href="{{ route('books.index') }}">Books</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('members.*') ? 'active fw-semibold' : '' }}" href="{{ route('members.index') }}">Members</a>
                    </li>
                </ul>

                <a href="{{ route('books.create') }}" class="btn btn-light btn-sm fw-semibold text-dark px-3">
                    <i class="bi bi-plus-lg me-1"></i>New book
                </a>
            </div>
        </div>
    </nav>

    <main class="container py-4 flex-grow-1">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center shadow-sm" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                <div>{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-white border-top py-3 mt-auto">
        <div class="container text-center text-muted small">
            Web &amp; Cloud Technology | Faculty of Engineering, RUPP
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
