<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Library Management System')</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>
        body {
            background-color: #f5f7f6;
            min-height: 100vh;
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

        .page-container {
            padding-top: 35px;
            padding-bottom: 50px;
        }

        .card {
            border: none;
            border-radius: 12px;
        }

        .table th {
            background-color: #f8f9fa;
        }

        footer {
            background: white;
            border-top: 1px solid #dee2e6;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">

        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            Library System
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarContent"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarContent">

            <ul class="navbar-nav me-auto">

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">
                        About
                    </a>
                </li>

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

            <a href="{{ route('books.create') }}" class="btn btn-light">
                + New book
            </a>

        </div>
    </div>
</nav>

<main class="container page-container">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
            ></button>
        </div>
    @endif

    @yield('content')

</main>

<footer class="py-3 text-center text-muted">
    <div class="container">
        <small>
            &copy; {{ date('Y') }} Library Management System.
            All rights reserved.
        </small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>
