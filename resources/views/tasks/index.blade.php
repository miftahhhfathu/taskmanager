<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Tugas</title>
    <!-- Memuat Tailwind CSS dari CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        th, td { padding: 12px 16px; }
    </style>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen p-4">

    <!-- Kontainer Utama diperlebar untuk kolom baru -->
    <div class="w-full max-w-6xl bg-white rounded-lg shadow-lg overflow-hidden">

        <!-- Header Hijau -->
        <header class="bg-green-600 p-6 flex justify-between items-center">
            <h1 class="text-3xl font-bold text-white">Daftar Tugas</h1>
            <a href="/dashboard" class="text-green-100 hover:text-white font-medium transition-colors">
                &larr; Kembali ke Dashboard
            </a>
        </header>

        <!-- Konten Utama -->
        <main class="p-8">

            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <!-- Tombol Tambah Tugas -->
            <div class="mb-6">
                <a href="{{ route('tasks.create') }}" class="inline-block bg-green-600 text-white font-semibold py-2 px-5 rounded-lg hover:bg-green-700 transition-colors">
                    + Tambah Tugas Baru
                </a>
            </div>

            <!-- Tabel Daftar Tugas -->
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white border border-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="text-left text-sm font-semibold text-gray-600 uppercase tracking-wider">Nama Tugas</th>
                            <th class="text-left text-sm font-semibold text-gray-600 uppercase tracking-wider">Proyek</th>
                            <th class="text-left text-sm font-semibold text-gray-600 uppercase tracking-wider">Anggota</th>
                            <th class="text-left text-sm font-semibold text-gray-600 uppercase tracking-wider">Deadline</th>
                            <th class="text-left text-sm font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                            <th class="text-left text-sm font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-700">
                        @forelse ($tasks as $task)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="font-medium">{{ $task->name }}</td>
                            <td>{{ $task->project->name ?? 'Tidak ada' }}</td>
                            {{-- Menampilkan nama anggota dari relasi 'user' --}}
                            <td>{{ $task->user->name ?? 'Belum ditugaskan' }}</td>
                            <td>{{ $task->deadline }}</td>
                            <td>
                                <span class="px-3 py-1 text-xs font-semibold rounded-full 
                                    @if($task->status == 'completed') bg-green-100 text-green-800 
                                    @elseif($task->status == 'pending') bg-yellow-100 text-yellow-800 
                                    @else bg-blue-100 text-blue-800 @endif">
                                    {{ str_replace('_', ' ', ucfirst($task->status)) }}
                                </span>
                            </td>
                            <td class="flex items-center space-x-4">
                                <a href="{{ route('tasks.edit', $task->id) }}" class="text-yellow-500 hover:text-yellow-700 font-medium">Edit</a>
                                <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus tugas ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 font-medium">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            {{-- colspan diubah menjadi 6 karena ada kolom baru --}}
                            <td colspan="6" class="text-center py-8 text-gray-500">
                                Belum ada tugas yang ditambahkan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </main>
        
        <footer class="border-t border-gray-200 px-8 py-4 text-right">
             <p class="text-gray-500 text-sm">© 2025 Task Manager</p>
        </footer>

    </div>

</body>
</html>
