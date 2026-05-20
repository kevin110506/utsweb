
<!doctype html>
<html lang="en" class="h-100">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <title>@yield('title', 'Sistem Informasi Jurusan TI')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <style>
        :root {
            --app-bg: #f6f7fb;
            --app-text: #202938;
            --app-muted: #6b7280;
            --app-primary: #2563eb;
            --app-border: #e5e7eb;
        }

        body {
            background: var(--app-bg);
            color: var(--app-text);
            font-size: .92rem;
        }

        main > .container {
            max-width: 1120px;
            padding: 78px 16px 28px;
        }

        .navbar {
            background: rgba(255, 255, 255, .92) !important;
            border-bottom: 1px solid var(--app-border);
            backdrop-filter: blur(14px);
            box-shadow: 0 8px 24px rgba(15, 23, 42, .04);
        }

        .navbar .container-fluid {
            max-width: 1120px;
            padding-left: 16px;
            padding-right: 16px;
        }

        .navbar-brand {
            color: var(--app-text) !important;
            font-size: .98rem;
            font-weight: 700;
            letter-spacing: 0;
        }

        .navbar-dark .navbar-nav .nav-link {
            color: var(--app-muted);
            font-size: .86rem;
            font-weight: 500;
            padding: .45rem .7rem;
            border-radius: 7px;
        }

        .navbar-dark .navbar-nav .nav-link.active,
        .navbar-dark .navbar-nav .nav-link:hover {
            color: var(--app-primary);
            background: #eff6ff;
        }

        h1, h2, h3, h4 {
            letter-spacing: 0;
        }

        h2 {
            font-size: 1.3rem;
            font-weight: 700;
        }

        h3 {
            font-size: 1.1rem;
            font-weight: 700;
        }

        h4 {
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 0;
        }

        .card {
            border: 1px solid var(--app-border) !important;
            border-radius: 8px;
            box-shadow: 0 10px 28px rgba(15, 23, 42, .05) !important;
        }

        .card-header {
            border-bottom: 1px solid var(--app-border);
            padding: .75rem 1rem;
        }

        .card-body {
            padding: 1rem;
        }

        .table {
            font-size: .86rem;
            margin-bottom: 0;
        }

        .table > :not(caption) > * > * {
            padding: .55rem .65rem;
        }

        .table thead th {
            background: #f9fafb;
            color: #4b5563;
            font-size: .78rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .btn {
            border-radius: 7px;
            font-size: .85rem;
            font-weight: 600;
            padding: .42rem .72rem;
        }

        .btn-sm {
            font-size: .78rem;
            padding: .28rem .5rem;
        }

        .form-control,
        .form-select {
            border-color: var(--app-border);
            border-radius: 7px;
            font-size: .88rem;
            padding: .48rem .7rem;
        }

        .form-label {
            color: #374151;
            font-size: .84rem;
            font-weight: 600;
            margin-bottom: .35rem;
        }

        .alert {
            border: 0;
            border-radius: 8px;
            font-size: .88rem;
            padding: .75rem 1rem;
        }

        .footer {
            background: transparent !important;
            border-top: 1px solid var(--app-border);
            color: var(--app-muted);
            font-size: .82rem;
        }

      .bd-placeholder-img {
        font-size: 1.125rem;
        text-anchor: middle;
        -webkit-user-select: none;
        -moz-user-select: none;
        user-select: none;
      }

      @media (min-width: 768px) {
        .bd-placeholder-img-lg {
          font-size: 3.5rem;
        }
      }
    </style>

  </head>
    <body class="d-flex flex-column h-100">
        @include('layouts.header')    

        <!-- Begin page content -->
        <main class="flex-0">
        <div class="container">
            @yield('content')
        </div>
        </main>

        @include('layouts.footer')

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

        <script>
          @if (session('success'))
              Swal.fire({
                  icon: 'success',
                  title: 'Berhasil',
                  text: '{{ session('success') }}',
                  timer: 3000,
                  showConfirmButton: false
              })
          @endif
        </script>
        
    </body>
</html>
