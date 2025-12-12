<!-- resources/views/layouts/app.blade.php -->
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title', 'Vending Printer')</title>

    <!-- Tailwind (opsional) - jika belum setup, styling fallback sederhana -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <style>
        /* fallback minimal supaya tampilan rapi tanpa Tailwind */
        :root {
            --accent: #2563eb
        }

        body {
            font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
            margin: 0;
            padding: 0;
            background: #f7fafc;
            color: #111827
        }

        .container {
            max-width: 960px;
            margin: 32px auto;
            padding: 16px
        }

        .btn {
            display: inline-block;
            padding: 10px 16px;
            border-radius: 8px;
            background: var(--accent);
            color: #fff;
            text-decoration: none
        }

        header h1 {
            margin: 0 0 8px
        }

        .card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06)
        }
    </style>
</head>

<body>
    <header style="background:#fff; border-bottom:1px solid #e5e7eb;">
        <div class="container" style="display:flex;align-items:center;gap:12px;">
            <a href="{{ route('home') }}" style="text-decoration:none;color:inherit;">
                <h2 style="margin:8px 0 8px;">Print Now</h2>
            </a>
            <nav style="margin-left:auto;">
                <!-- bisa ditambah link lain nanti -->
            </nav>
        </div>
    </header>

    <main class="container">
        @yield('content')
    </main>

    <footer style="text-align:center;padding:24px 0;color:#6b7280;">
        © {{ date('Y') }} Vending Printer — dibuat dengan Laravel
    </footer>
</body>

</html>
