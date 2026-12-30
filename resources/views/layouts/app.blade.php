<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name', 'Trackr'))</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="app-shell">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-brand">
                <a href="{{ route('products.index') }}" class="brand-link">
                    {{ config('app.name', 'Trackr') }}
                </a>
            </div>

            <nav class="sidebar-nav">
                <a href="{{ route('products.index') }}"
                   class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
                    Products
                </a>
                <a href="{{ route('categories.index') }}"
                   class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                    Categories
                </a>
            </nav>

            @auth
                <div class="sidebar-footer">
                    <div class="sidebar-user">
                        {{ auth()->user()->name }}
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-secondary btn-block btn-left">
                            Log out
                        </button>
                    </form>
                </div>
            @endauth
        </aside>

        <!-- Main content -->
        <div class="main-column">
            <!-- Top navbar (mobile + header bar) -->
            <header class="topbar">
                <a href="{{ route('products.index') }}" class="brand-link mobile-only">
                    {{ config('app.name', 'Trackr') }}
                </a>

                @auth
                    <div class="topbar-user mobile-only">
                        <span class="topbar-username">{{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-secondary btn-sm">
                                Log out
                            </button>
                        </form>
                    </div>
                @endauth
            </header>

            <main class="main-content">
                <div class="container">
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-error">
                            {{ session('error') }}
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>
        </div>
    </div>
</body>
</html>
