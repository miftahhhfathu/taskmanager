<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Proyek</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen p-4">

    <!-- Kontainer Utama -->
    <div class="w-full max-w-2xl bg-white rounded-lg shadow-lg overflow-hidden">

        <!-- Header Biru (Diubah dari kuning) -->
        <header class="bg-blue-600 p-6">
            <h1 class="text-3xl font-bold text-white">Edit Proyek</h1>
        </header>

        <!-- Form -->
        <main class="p-8">
            <form action="{{ route('projects.update', $project->id) }}" method="POST">
                @csrf
                @method('PUT') {{-- Method untuk update --}}

                <!-- Nama Proyek -->
                <div class="mb-5">
                    <label for="name" class="block mb-2 text-sm font-medium text-gray-700">Nama Proyek</label>
                    <input type="text" id="name" name="name" value="{{ $project->name }}" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
                </div>

                <!-- Deskripsi -->
                <div class="mb-5">
                    <label for="description" class="block mb-2 text-sm font-medium text-gray-700">Deskripsi</label>
                    <textarea id="description" name="description" rows="4" class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500" required>{{ $project->description }}</textarea>
                </div>

                <!-- Deadline -->
                <div class="mb-5">
                    <label for="deadline" class="block mb-2 text-sm font-medium text-gray-700">Deadline</label>
                    <input type="date" id="deadline" name="deadline" value="{{ $project->deadline }}" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
                </div>

                <!-- Status -->
                <div class="mb-5">
                    <label for="status" class="block mb-2 text-sm font-medium text-gray-700">Status</label>
                    <select id="status" name="status" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                        <option value="in_progress" @if($project->status == 'in_progress') selected @endif>Berjalan</option>
                        <option value="pending" @if($project->status == 'pending') selected @endif>Tertunda</option>
                        <option value="completed" @if($project->status == 'completed') selected @endif>Selesai</option>
                    </select>
                </div>

                <!-- Tombol Aksi -->
                <div class="flex items-center justify-end space-x-4 mt-8">
                    <a href="{{ route('projects.index') }}" class="text-gray-600 font-medium hover:text-gray-900">Batal</a>
                    <button type="submit" class="bg-blue-600 text-white font-semibold py-2 px-5 rounded-lg hover:bg-blue-700 transition-colors">
                        Simpan Perubahan
                    </button>
                </div>

            </form>
        </main>

    </div>

</body>
</html>
