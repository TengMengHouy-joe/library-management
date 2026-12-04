

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Library Management System')</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5f7f6;
        }

        .navbar {
            background-color: #198754;
        }

        .navbar-brand,
        .navbar .nav-link {
            color: white;
        }

        .navbar .nav-link:hover {
            color: #d1e7dd;
        }

        main {
            min-height: 75vh;
        }
    </style>

    @stack('styles')
</head>
<body>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">

        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            Library Management
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('books.index') }}">
                        Books
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('members.index') }}">
                        Members
                    </a>
                </li>
            </ul>

            <a href="{{ route('books.create') }}"
               class="btn btn-light text-success fw-semibold">
                + Add Book
            </a>

        </div>
    </div>
</nav>

<!-- Main Content -->
<main class="container py-4">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}

            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')

</main>

<!-- Footer -->
<footer class="bg-white border-top py-3 mt-4">
    <div class="container text-center text-muted">
        Library Management System &copy; {{ date('Y') }}
    </div>
</footer>

<!-- Bootstrap 5 JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>
