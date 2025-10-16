<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Data Mahasiswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 font-sans">
    <nav class="bg-blue-600 p-4 text-white flex justify-between">
        <h1 class="text-xl font-semibold">Dashboard Mahasiswa</h1>
        <div>
            <a href="/" class="mr-4 hover:underline">Home</a>
            <a href="/mahasiswa" class="hover:underline">Data Mahasiswa</a>
        </div>
    </nav>

    <div class="max-w-5xl mx-auto mt-10 bg-white shadow-lg p-8 rounded-lg">
        <h2 class="text-2xl font-bold text-gray-700 mb-4">Selamat Datang di Dashboard Mahasiswa</h2>
        <p class="text-gray-600 mb-6">Aplikasi ini menampilkan simulasi CRUD Data Mahasiswa tanpa database.</p>

        <a href="/mahasiswa" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-md transition">Lihat Data Mahasiswa</a>
    </div>
</body>

</html>