<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Tugas Baru</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen p-4">

    <div class="w-full max-w-2xl bg-white rounded-lg shadow-lg overflow-hidden">
        <header class="bg-green-600 p-6">
            <h1 class="text-3xl font-bold text-white">Tambah Tugas Baru</h1>
        </header>

        <main class="p-8">
            <form action="{{ route('tasks.store') }}" method="POST">
                @csrf

                <!-- Pilih Proyek -->
                <div class="mb-5">
                    <label for="project_id" class="block mb-2 text-sm font-medium text-gray-700">Pilih Proyek</label>
                    <select id="project_id" name="project_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5" required>
                        <option value="">-- Pilih Proyek --</option>
                        @foreach ($projects as $project)
                            <option value="{{ $project->id }}">{{ $project->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Nama Tugas -->
                <div class="mb-5">
                    <label for="name" class="block mb-2 text-sm font-medium text-gray-700">Nama Tugas</label>
                    <input type="text" id="name" name="name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5" placeholder="Contoh: Buat halaman login" required>
                </div>

                <!-- Tugaskan Kepada (Dropdown Baru) -->
                <div class="mb-5">
                    <label for="user_id" class="block mb-2 text-sm font-medium text-gray-700">Tugaskan Kepada</label>
                    <select id="user_id" name="user_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                        <option value="">-- Pilih Anggota --</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Deskripsi -->
                <div class="mb-5">
                    <label for="description" class="block mb-2 text-sm font-medium text-gray-700">Deskripsi</label>
                    <textarea id="description" name="description" rows="4" class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-green-500 focus:border-green-500" placeholder="Jelaskan detail tugas ini..."></textarea>
                </div>

                <!-- Deadline -->
                <div class="mb-5">
                    <label for="deadline" class="block mb-2 text-sm font-medium text-gray-700">Deadline</label>
                    <input type="date" id="deadline" name="deadline" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5" required>
                </div>

                <!-- Status -->
                <div class="mb-5">
                    <label for="status" class="block mb-2 text-sm font-medium text-gray-700">Status Awal</label>
                    <select id="status" name="status" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-green-500 focus:border-green-500 block w-full p-2.5">
                        <option value="in_progress">Berjalan</option>
                        <option value="pending">Tertunda</option>
                        <option value="completed">Selesai</option>
                    </select>
                </div>

                <div class="flex items-center justify-end space-x-4 mt-8">
                    <a href="{{ route('tasks.index') }}" class="text-gray-600 font-medium hover:text-gray-900">Batal</a>
                    <button type="submit" class="bg-green-600 text-white font-semibold py-2 px-5 rounded-lg hover:bg-green-700 transition-colors">
                        Simpan Tugas
                    </button>
                </div>
            </form>
        </main>
    </div>
</body>
</html>
