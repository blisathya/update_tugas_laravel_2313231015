<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">
    <nav class="bg-blue-600 p-4 text-white flex justify-between">
        <h1 class="text-xl font-semibold">Edit Mahasiswa</h1>
        <a href="/mahasiswa" class="hover:underline">Kembali</a>
    </nav>

    <div class="max-w-lg mx-auto mt-8 bg-white p-6 shadow-md rounded-lg">
        <form>
            <label class="block mb-2 text-sm text-gray-700">NIM</label>
            <input type="text" value="2313231015" class="w-full border rounded p-2 mb-4">

            <label class="block mb-2 text-sm text-gray-700">Nama</label>
            <input type="text" value="I Gede Sathya Adi Wijaya" class="w-full border rounded p-2 mb-4">

            <label class="block mb-2 text-sm text-gray-700">Program Studi</label>
            <input type="text" value="Informatika" class="w-full border rounded p-2 mb-4">

            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Update</button>
        </form>
    </div>
</body>

</html>