<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Anggota</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen p-4">
    <div class="w-full max-w-2xl bg-white rounded-lg shadow-lg">
        <header class="bg-yellow-500 p-6">
            <h1 class="text-3xl font-bold text-white">Edit Anggota</h1>
        </header>
        <main class="p-8">
            <form action="{{ route('members.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')
                <!-- Nama Lengkap -->
                <div class="mb-5">
                    <label for="name" class="block mb-2 text-sm font-medium text-gray-700">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ $user->name }}" class="bg-gray-50 border border-gray-300 text-sm rounded-lg focus:ring-yellow-500 focus:border-yellow-500 block w-full p-2.5" required>
                </div>
                <!-- Alamat Email -->
                <div class="mb-5">
                    <label for="email" class="block mb-2 text-sm font-medium text-gray-700">Alamat Email</label>
                    <input type="email" id="email" name="email" value="{{ $user->email }}" class="bg-gray-50 border border-gray-300 text-sm rounded-lg focus:ring-yellow-500 focus:border-yellow-500 block w-full p-2.5" required>
                </div>
                <!-- Password Baru -->
                <div class="mb-5">
                    <label for="password" class="block mb-2 text-sm font-medium text-gray-700">Password Baru (Kosongkan jika tidak diubah)</label>
                    <input type="password" id="password" name="password" class="bg-gray-50 border border-gray-300 text-sm rounded-lg focus:ring-yellow-500 focus:border-yellow-500 block w-full p-2.5">
                </div>
                <div class="flex items-center justify-end space-x-4 mt-8">
                    <a href="{{ route('members.index') }}" class="text-gray-600 font-medium hover:text-gray-900">Batal</a>
                    <button type="submit" class="bg-yellow-500 text-white font-semibold py-2 px-5 rounded-lg hover:bg-yellow-600">Simpan Perubahan</button>
                </div>
            </form>
        </main>
    </div>
</body>
</html>
