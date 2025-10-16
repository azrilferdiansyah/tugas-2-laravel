<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Perpustakaan</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5f5f5; /* abu muda monokrom */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Navbar */
        .navbar {
            background-color: #212529; /* dark */
            padding: 12px 0;
        }
        .navbar .navbar-brand {
            font-size: 1.3rem;
            color: #fff !important;
        }
        .navbar img {
            border-radius: 6px;
        }
        .navbar .btn-nav {
            border: none;
            color: #fff;
            font-weight: 500;
            margin-left: 10px;
            transition: 0.3s;
        }
        .navbar .btn-nav:hover, 
        .navbar .btn-nav.active {
            background-color: #495057;
            color: #fff;
        }

        /* Card */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }

        /* Table */
        .table {
            border-radius: 10px;
            overflow: hidden;
        }
        .table thead {
            background-color: #343a40;
            color: #fff;
        }
        .table tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        .table tbody tr:hover {
            background-color: #e9ecef;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg mb-4">
        <div class="container d-flex justify-content-between align-items-center">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="{{ route('books.index') }}">
                <img src="{{ asset('images/buku.jpg') }}" alt="Logo" height="32" class="me-2">
                Perpustakaan
            </a>
            <div>
                <a class="btn btn-nav {{ request()->routeIs('books.index') ? 'active' : '' }}" href="{{ route('books.index') }}">Buku</a>
                <a class="btn btn-nav {{ request()->routeIs('authors.index') ? 'active' : '' }}" href="{{ route('authors.index') }}">Penulis</a>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <div class="container">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
