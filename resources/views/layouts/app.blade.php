<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title') - Aplikasi Artikel</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f6fa;
            color: #333;
        }

        /* NAVBAR */
        nav {
            background: #2c3e50;
            padding: 1rem 2rem;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        nav .brand {
            font-size: 1.4rem;
            font-weight: bold;
        }

        nav a {
            color: #ecf0f1;
            text-decoration: none;
            margin-left: 1rem;
        }

        nav a:hover {
            text-decoration: underline;
        }

        /* MAIN WRAPPER */
        .container {
            max-width: 960px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        /* CARD */
        .card {
            background: white;
            padding: 1.25rem;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgb(0 0 0 / 10%);
            margin-bottom: 1.5rem;
        }

        /* GRID ROW */
        .row {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1rem;
        }

        .muted {
            color: #777;
            font-size: .9rem;
        }

        footer {
            text-align: center;
            padding: 1rem;
            margin-top: 3rem;
            color: #777;
        }
    </style>
</head>

<body>

    {{-- NAVBAR --}}
    <nav>
        <div class="brand">
            Aplikasi Artikel
        </div>

        <div>
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('articles.index') }}">Artikel</a>
            <a href="{{ route('dashboard') }}">Dashboard</a>

            @auth
                <a href="#" onclick="event.preventDefault(); document.getElementById('logoutForm').submit();">Logout</a>

                <form id="logoutForm" method="POST" action="{{ route('logout') }}" style="display:none;">
                    @csrf
                </form>
            @endauth

            @guest
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Register</a>
            @endguest
        </div>
    </nav>

    {{-- CONTENT WRAPPER --}}
    <main class="container">
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer>
        &copy; {{ date('Y') }} Aplikasi Artikel. All rights reserved.
    </footer>

</body>

</html>
