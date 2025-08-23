<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Anggota</title>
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

    <!-- Kontainer Utama -->
    <div class="w-full max-w-5xl bg-white rounded-lg shadow-lg overflow-hidden">

        <!-- Header Kuning -->
        <header class="bg-yellow-500 p-6 flex justify-between items-center">
            <h1 class="text-3xl font-bold text-white">Daftar Anggota</h1>
            <a href="/dashboard" class="text-yellow-100 hover:text-white font-medium transition-colors">
                &larr; Kembali ke Dashboard
            </a>
        </header>

        <!-- Konten Utama -->
        <main class="p-8">
            <!-- Tombol Tambah Anggota -->
            <div class="mb-6">
                <a href="{{ route('members.create') }}" class="inline-block bg-yellow-500 text-white font-semibold py-2 px-5 rounded-lg hover:bg-yellow-600 transition-colors">
                    + Tambah Anggota Baru
                </a>
            </div>

            <!-- Tabel Daftar Anggota -->
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white border border-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="text-left text-sm font-semibold text-gray-600 uppercase tracking-wider">Nama</th>
                            <th class="text-left text-sm font-semibold text-gray-600 uppercase tracking-wider">Email</th>
                            <th class="text-left text-sm font-semibold text-gray-600 uppercase tracking-wider">Peran</th>
                            <th class="text-left text-sm font-semibold text-gray-600 uppercase tracking-wider">Tanggal Bergabung</th>
                            <th class="text-left text-sm font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-700">
                        {{-- Data pengguna akan ditampilkan di sini --}}
                        @forelse ($users as $user)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="font-medium">{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->role ?? 'Anggota' }}</td>
                            <td>{{ $user->created_at->format('d M Y') }}</td>
                            <td class="flex items-center space-x-4">
                                <a href="{{ route('members.edit', $user->id) }}" class="text-yellow-500 hover:text-yellow-700 font-medium">Edit</a>
                                <form action="{{ route('members.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus anggota ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 font-medium">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-8 text-gray-500">
                                Belum ada anggota yang terdaftar.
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
