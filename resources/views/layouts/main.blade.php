<!doctype html>
<html lang="id" class="h-100">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Academic System</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --brand-color: #0d6efd; 
            --brand-hover: #0b5ed7;
            --bg-light: #f4f7f9;
            --text-dark: #2c3e50;
            --card-radius: 16px;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-dark);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Card Modern */
        .card-custom {
            border: none;
            border-radius: var(--card-radius);
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.02), 0 0.5rem 1rem rgba(0, 0, 0, 0.03);
            background: #ffffff;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        /* Table Modern */
        .table-custom { margin-bottom: 0; }
        .table-custom thead th {
            text-transform: uppercase;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            color: #6c757d;
            border-bottom: 2px solid #e9ecef;
            padding: 1.25rem 1rem;
            background-color: #f8f9fa;
        }
        .table-custom tbody td {
            padding: 1rem;
            vertical-align: middle;
            border-bottom: 1px solid #f1f3f5;
        }
        .table-custom tbody tr:hover { background-color: #f8faff; }

        /* Input Form */
        .form-control, .form-select {
            padding: 0.75rem 1rem;
            border-radius: 10px;
            border: 1px solid #dee2e6;
            background-color: #fcfcfc;
            font-size: 0.95rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--brand-color);
            background-color: #fff;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.1);
        }

        /* Input Group Icons */
        .input-group-text-custom {
            background-color: #fcfcfc;
            border: 1px solid #dee2e6;
            border-right: none;
            border-radius: 10px 0 0 10px;
            color: #adb5bd;
        }
        .input-group-custom .form-control {
            border-left: none;
            border-radius: 0 10px 10px 0;
            padding-left: 0;
        }

        /* Badges */
        .badge-soft-primary { background-color: rgba(13, 110, 253, 0.1); color: #0d6efd; font-weight: 600; padding: 0.5em 0.8em; }
        .badge-soft-success { background-color: rgba(25, 135, 84, 0.1); color: #198754; font-weight: 600; padding: 0.5em 0.8em; }

        /* Navbar */
        .navbar-main {
            background-color: #ffffff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.03);
            border-bottom: 1px solid #f1f3f5;
        }
        .navbar-brand { font-weight: 800; color: var(--text-dark); letter-spacing: -0.5px; }
        .nav-link { font-weight: 500; color: #6c757d; padding: 0.5rem 1rem; transition: color 0.2s; }
        .nav-link:hover, .nav-link.active { color: var(--brand-color); }
        
        main { flex-shrink: 0; padding-top: 2rem; padding-bottom: 3rem; }
    </style>
</head>
<body>

    @include('layouts.header')    

    <main>
        @yield('content')
    </main>

    @include('layouts.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                timer: 3000,
                showConfirmButton: false,
                toast: true,
                position: 'top-end'
            });
        @endif
    </script>
</body>
</html>