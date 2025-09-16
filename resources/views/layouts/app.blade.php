<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Laravel App') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">

    {{-- Navbar --}}
    <nav class="bg-white shadow p-4">
        <div class="container mx-auto flex justify-between items-center">
            <a href="{{ url('/') }}" class="text-xl font-bold text-blue-600">
                {{ config('app.name', 'Laravel App') }}
            </a>

            <div>
                @auth
                    <a href="{{ url('/dashboard') }}" class="px-4 py-2 text-sm text-gray-700 hover:text-blue-600">Dashboard</a>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="px-4 py-2 text-sm text-red-500 hover:text-red-700">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 text-sm text-gray-700 hover:text-blue-600">Login</a>
                    <a href="{{ route('register') }}" class="ml-2 px-4 py-2 bg-blue-500 text-white rounded text-sm hover:bg-blue-600">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- Main Content --}}
    <main class="flex-grow container mx-auto px-4">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-white shadow mt-6 p-4 text-center text-gray-500 text-sm">
        &copy; {{ date('Y') }} {{ config('app.name', 'Laravel App') }}. All rights reserved.
    </footer>

</body>
</html>
