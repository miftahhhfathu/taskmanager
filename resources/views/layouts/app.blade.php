<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Manager</title>
    @vite('resources/css/app.css') {{-- kalau pakai vite + tailwind --}}
</head>
<body class="bg-gray-100">
    <div>
        {{-- Navbar (opsional, bisa kosong dulu) --}}
        <nav class="bg-white shadow mb-6">
            <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between">
                <span class="font-bold text-xl">TaskManager</span>
                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-red-500">Logout</button>
                    </form>
                @endauth
            </div>
        </nav>

        {{-- Konten utama --}}
        <main>
            @yield('content')
        </main>
    </div>
</body>
</html>
