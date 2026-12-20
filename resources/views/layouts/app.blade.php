<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@hasSection('title')@yield('title') &middot; @endif LibraryHub</title>
    <link rel="stylesheet" href="{{ asset('css/pico.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/hub.css') }}">
</head>

<body>
    <header class="topbar">
        <div class="container bar">
            <a class="brand" href="{{ route('home') }}">
                <span class="brand-badge">&#128218;</span> LibraryHub
            </a>

            <nav class="nav-links" aria-label="Main">
                @auth
                    <a href="{{ route('dashboard') }}" @class(['active' => request()->routeIs('dashboard')])>Dashboard</a>
                @endauth
                <a href="{{ route('books.index') }}" @class(['active' => request()->routeIs('books.*')])>Browse books</a>
                @auth
                    <a href="{{ route('reading-list.index') }}" @class(['active' => request()->routeIs('reading-list.*')])>My reading list</a>
                    @if (auth()->user()->isStaff())
                        <a href="{{ route('categories.index') }}" @class(['active' => request()->routeIs('categories.*')])>Categories</a>
                    @endif
                @endauth
            </nav>

            <div class="nav-user">
                @auth
                    <span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                    <span>{{ auth()->user()->name }}</span>
                    <span class="role-tag">{{ auth()->user()->roleLabel() }}</span>
                    <form method="POST" action="{{ route('logout') }}" class="inline-form">
                        @csrf
                        <button type="submit" class="link-btn">Sign out</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-sm btn-light">Sign in</a>
                    <a href="{{ route('register') }}" class="btn btn-sm">Register</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="container page">
        @if (session('success'))
            <x-alert type="success">{{ session('success') }}</x-alert>
        @endif
        @if (session('error'))
            <x-alert type="error">{{ session('error') }}</x-alert>
        @endif

        @yield('content')
    </main>

    <footer class="container site-footer">
        LibraryHub &middot; Built with Laravel
    </footer>
</body>

</html>
