<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Mahasiswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 font-sans">
    <nav class="bg-blue-600 p-4 text-white flex justify-between">
        <h1 class="text-xl font-semibold">Detail Mahasiswa</h1>
        <a href="/mahasiswa" class="hover:underline">Kembali</a>
    </nav>

    <div class="max-w-2xl mx-auto mt-10 bg-white shadow-lg rounded-lg p-8">
        <div class="flex items-center gap-6">
            <img src="https://ui-avatars.com/api/?name=I+Gede+Sathya+Adi+Wijaya&background=0D8ABC&color=fff"
                alt="Foto Mahasiswa"
                class="w-28 h-28 rounded-full shadow-md">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">I Gede Sathya Adi Wijaya</h2>
                <p class="text-gray-600">NIM: 2313231015</p>
                <p class="text-gray-600">Program Studi: Informatika</p>
            </div>
        </div>

        <hr class="my-6">

        <div class="grid grid-cols-2 gap-4 text-gray-700">
            <p><strong>Jenis Kelamin:</strong> Laki-laki</p>
            <p><strong>Semester:</strong> 5</p>
            <p><strong>Email:</strong> blisathya04@gmail.com</p>
            <p><strong>Telepon:</strong> 0897-0305-289</p>
            <p><strong>Alamat:</strong> Jl. Perumahan Dalung Permai Blok L No. 1, Br. Campuan Asri Kauh, Kuta Utara, Badung, Bali, Indonesia</p>
            <p><strong>Status:</strong> Aktif</p>
        </div>

        <div class="mt-8 flex justify-end gap-3">
            <a href="/mahasiswa/edit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Edit</a>
            <a href="/mahasiswa/delete" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">Hapus</a>
        </div>
    </div>
</body>

</html>