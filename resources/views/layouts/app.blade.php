<!doctype html>
<html lang="pl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title','Uczeń Portal')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/normalize/8.0.1/normalize.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            line-height: 1.6;
            color: #2d3748;
            background: #f7fafc;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        header {
            background: #1a202c;
            border-bottom: 1px solid #2d3748;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
            width: 100%;
        }
        nav {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            align-items: stretch;
            justify-content: space-between;
            flex-wrap: wrap;
        }
        .nav-left {
            display: flex;
            align-items: center;
            gap: 0;
        }
        .nav-right {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        nav a {
            color: #e2e8f0;
            text-decoration: none;
            padding: 16px 20px;
            display: inline-block;
            transition: all 0.2s ease;
            position: relative;
            font-weight: 500;
            border-radius: 0;
            margin: 0;
            border-bottom: 2px solid transparent;
        }
        nav a::after {
            display: none;
        }
        nav a:hover {
            background: #2d3748;
            color: #ffffff;
            border-bottom-color: #4a5568;
        }
        nav a.active {
            background: #2d3748;
            color: #ffffff;
            border-bottom-color: #718096;
        }
        .logo {
            font-size: 1.5rem;
            font-weight: 600;
            padding: 16px 20px;
            margin-right: 20px;
            color: #ffffff;
            border-right: 1px solid #2d3748;
        }
        .logo:hover {
            background: #2d3748;
        }
        main {
            flex: 1;
            max-width: 1200px;
            width: 100%;
            margin: 0 auto;
            padding: 30px 20px;
            background: #ffffff;
            margin-top: 0;
            margin-bottom: 0;
        }
        .alert {
            padding: 12px 16px;
            border-radius: 0;
            margin-bottom: 1rem;
            border: 1px solid;
            border-left: 3px solid;
        }
        .alert-success {
            background: #f0f9f4;
            color: #1a202c;
            border-color: #48bb78;
            border-left-color: #48bb78;
        }
        .alert-error {
            background: #fff5f5;
            color: #1a202c;
            border-color: #f56565;
            border-left-color: #f56565;
        }
        @media (max-width: 768px) {
            nav {
                flex-direction: column;
                padding: 10px;
            }
            .nav-left, .nav-right {
                width: 100%;
                justify-content: center;
                flex-wrap: wrap;
            }
            nav a {
                padding: 12px 16px;
                font-size: 14px;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <header>
        <nav>
            <div class="nav-left">
                <a href="{{ route('home') }}" class="logo">EduSzkoła</a>
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                <a href="{{ route('gallery') }}" class="{{ request()->routeIs('gallery*') ? 'active' : '' }}">Galeria</a>
                <a href="{{ route('schedule') }}" class="{{ request()->routeIs('schedule*') ? 'active' : '' }}">Plan zajęć</a>
                <a href="{{ route('editor') }}" class="{{ request()->routeIs('editor*') ? 'active' : '' }}">Edytor</a>
                <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact*') ? 'active' : '' }}">Kontakt</a>
            </div>
            <div class="nav-right">
                @auth
                    <a href="{{ route('logout') }}" style="border-left: 1px solid #2d3748;">
                        Wyloguj ({{ Auth::user()->name }})
                    </a>
                @else
                    <a href="{{ route('login') }}" style="border-left: 1px solid #2d3748;">
                        Logowanie
                    </a>
                @endauth
            </div>
        </nav>
    </header>

    <main>
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    @stack('scripts')
</body>
</html>
