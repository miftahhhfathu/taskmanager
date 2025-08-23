<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen p-4">

    <div class="w-full max-w-4xl bg-white rounded-lg shadow-lg overflow-hidden">
        <header class="bg-blue-600 p-6">
            <h1 class="text-3xl font-bold text-white">Dashboard</h1>
        </header>

        <main class="p-8">
            <p class="text-lg text-gray-700 mb-8">
                Selamat datang di <strong>Task Management System</strong> 🎯
            </p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
                <!-- Kartu Proyek -->
                <div class="border border-gray-200 rounded-lg p-6 flex flex-col items-center justify-between hover:shadow-md transition-shadow">
                    <div>
                        <h3 class="text-xl font-semibold text-gray-800 mb-2">Proyek</h3>
                        <p class="text-gray-600 mb-6">Kelola daftar proyek yang sedang dikerjakan.</p>
                    </div>
                    <a href="{{ route('projects.index') }}" class="inline-block bg-white text-blue-600 font-semibold py-2 px-6 border border-blue-600 rounded-lg hover:bg-blue-600 hover:text-white transition-colors">
                        Lihat Proyek
                    </a>
                </div>

                <!-- Kartu Tugas -->
                <div class="border border-gray-200 rounded-lg p-6 flex flex-col items-center justify-between hover:shadow-md transition-shadow">
                    <div>
                        <h3 class="text-xl font-semibold text-gray-800 mb-2">Tugas</h3>
                        <p class="text-gray-600 mb-6">Buat dan pantau tugas tim kamu.</p>
                    </div>
                     <a href="{{ route('tasks.index') }}" class="inline-block bg-white text-green-600 font-semibold py-2 px-6 border border-green-600 rounded-lg hover:bg-green-600 hover:text-white transition-colors">
                        Lihat Tugas
                    </a>
                </div>

                <!-- Kartu Anggota -->
                <div class="border border-gray-200 rounded-lg p-6 flex flex-col items-center justify-between hover:shadow-md transition-shadow">
                    <div>
                        <h3 class="text-xl font-semibold text-gray-800 mb-2">Anggota</h3>
                        <p class="text-gray-600 mb-6">Atur anggota tim yang terlibat dalam proyek.</p>
                    </div>
                    <a href="{{ route('members.index') }}" class="inline-block bg-white text-yellow-600 font-semibold py-2 px-6 border border-yellow-600 rounded-lg hover:bg-yellow-600 hover:text-white transition-colors">
                        Lihat Anggota
                    </a>
                </div>
            </div>
        </main>

        <footer class="border-t border-gray-200 px-8 py-4">
            <div class="flex justify-between items-center">
                <!-- Tombol Logout diubah menjadi Form -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="bg-red-600 text-white font-semibold py-2 px-5 rounded-lg hover:bg-red-700 transition-colors">
                        Logout
                    </button>
                </form>
                <p class="text-gray-500 text-sm">
                    © 2025 Task Manager
                </p>
            </div>
        </footer>
    </div>

</body>
</html>
