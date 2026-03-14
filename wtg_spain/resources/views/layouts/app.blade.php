<?php

use \Illuminate\Support\Facades\Auth
    ?>
    <!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Messaging App')</title>
    <script>
        window.userId = "{{ Auth::id() ?? null }}";
        window.userName = "{{ Auth::user()->name ?? null }}";
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
<nav class="bg-white shadow-md">
    <div class="container mx-auto px-4 py-4 flex justify-between items-center">
        <h1 class="text-2xl font-bold text-blue-600">Messaging</h1>
        @auth
            <div class="flex items-center gap-4">
                <span class="text-gray-700">{{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-red-600 hover:text-red-800">
                        Вихід
                    </button>
                </form>
            </div>
        @endauth
    </div>
</nav>

<main class="container mx-auto px-4 py-8">
    @yield('content')
</main>


</body>
</html>
