<!DOCTYPE html>
<html>
<head>
    <title>Music Festival</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-gray-100">

    <!-- Navbar -->
    <nav class="bg-white shadow p-4 flex justify-between items-center">
        <!-- Left side: logo + store -->
        <div class="flex items-center space-x-6">
            <a href="{{ route('home') }}" class="text-xl hover:text-indigo-600 {{ request()->routeIs('home') ? 'font-bold' : '' }}">MusicFest</a>
            <a href="{{ route('store.index') }}" class="text-lg hover:text-indigo-600 {{ request()->routeIs('store.index') ? 'font-bold' : '' }}">Merchandise Store</a>
        </div>

        <!-- Right side: auth links -->
        <div class="flex items-center space-x-4">
            @auth
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="px-4 py-1 bg-red-500 text-white rounded hover:bg-red-600">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="px-4 py-1 bg-indigo-600 text-white rounded hover:bg-indigo-700">Login</a>
                <a href="{{ route('register') }}" class="px-4 py-1 bg-green-600 text-white rounded hover:bg-green-700">Register</a>
            @endauth
        </div>
    </nav>

    <!-- Main content -->
    <div class="container mx-auto py-6">
        @yield('content')
    </div>
</body>
</html>
