<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mahasiswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">
    <nav class="bg-blue-600 p-4 text-white flex justify-between">
        <h1 class="text-xl font-semibold">Tambah Mahasiswa</h1>
        <a href="/mahasiswa" class="hover:underline">Kembali</a>
    </nav>

    <div class="max-w-lg mx-auto mt-8 bg-white p-6 shadow-md rounded-lg">
        <form>
            <label class="block mb-2 text-sm text-gray-700">NIM</label>
            <input type="text" class="w-full border rounded p-2 mb-4" placeholder="Masukkan NIM">

            <label class="block mb-2 text-sm text-gray-700">Nama</label>
            <input type="text" class="w-full border rounded p-2 mb-4" placeholder="Masukkan Nama">

            <label class="block mb-2 text-sm text-gray-700">Program Studi</label>
            <input type="text" class="w-full border rounded p-2 mb-4" placeholder="Masukkan Prodi">

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Simpan</button>
        </form>
    </div>
</body>

</html>