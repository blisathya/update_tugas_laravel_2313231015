<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa (Asli & Faker)</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

    <!-- ===================================================== -->
    <!-- ================ BAGIAN 1: DATA ASLI ================= -->
    <!-- ===================================================== -->
    <nav class="bg-blue-600 p-4 text-white flex justify-between">
        <h1 class="text-xl font-semibold">Data Mahasiswa (Asli)</h1>
        <div>
            <a href="/" class="mr-4 hover:underline">Dashboard</a>
            <a href="/mahasiswa/create" class="bg-white text-blue-600 px-3 py-1 rounded hover:bg-gray-200">+ Tambah</a>
        </div>
    </nav>

    <div class="max-w-6xl mx-auto mt-8 bg-white shadow-lg rounded-lg p-6">
        <table class="min-w-full border">
            <thead class="bg-blue-100">
                <tr>
                    <th class="border px-4 py-2 text-left">No</th>
                    <th class="border px-4 py-2 text-left">NIM</th>
                    <th class="border px-4 py-2 text-left">Nama</th>
                    <th class="border px-4 py-2 text-left">Prodi</th>
                    <th class="border px-4 py-2 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="border px-4 py-2">1</td>
                    <td class="border px-4 py-2">2313231015</td>
                    <td class="border px-4 py-2">I Gede Sathya Adi Wijaya</td>
                    <td class="border px-4 py-2">Informatika</td>
                    <td class="border px-4 py-2 text-center">
                        <a href="/mahasiswa/detail" class="text-blue-600 hover:underline">Detail</a> |
                        <a href="/mahasiswa/edit" class="text-green-600 hover:underline">Edit</a> |
                        <a href="/mahasiswa/delete" class="text-red-600 hover:underline">Hapus</a>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- PEMISAH VISUAL -->
    <div class="text-center my-12">
        <hr class="border-t-4 border-blue-600 w-1/2 mx-auto mb-4">
        <h2 class="text-2xl font-bold text-gray-700">PEMISAH DATA</h2>
        <p class="text-gray-500">Berikut di bawah ini adalah tabel versi Faker (Laravel)</p>
        <hr class="border-t-4 border-blue-600 w-1/2 mx-auto mt-4">
    </div>

    <!-- ===================================================== -->
    <!-- ================ BAGIAN 2: DATA FAKER ================ -->
    <!-- ===================================================== -->
    <nav class="bg-green-600 p-4 text-white flex justify-between">
        <h1 class="text-xl font-semibold">Data Mahasiswa (Faker)</h1>
        <div>
            <a href="/" class="mr-4 hover:underline">Dashboard</a>
        </div>
    </nav>

    <div class="max-w-6xl mx-auto mt-8 bg-white shadow-lg rounded-lg p-6">
        <h2 class="text-2xl font-bold text-center mb-4">Daftar Mahasiswa (Dari Faker)</h2>

        @if($mahasiswas->count() > 0)
        <table class="min-w-full border border-gray-300">
            <thead class="bg-green-100">
                <tr>
                    <th class="border px-4 py-2 text-left">No</th>
                    <th class="border px-4 py-2 text-left">NIM</th>
                    <th class="border px-4 py-2 text-left">Nama</th>
                    <th class="border px-4 py-2 text-left">Jurusan</th>
                    <th class="border px-4 py-2 text-left">Email</th>
                    <th class="border px-4 py-2 text-left">Alamat</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($mahasiswas as $index => $mhs)
                <tr class="hover:bg-gray-50">
                    <td class="border px-4 py-2">{{ $index + 1 }}</td>
                    <td class="border px-4 py-2">{{ $mhs->nim }}</td>
                    <td class="border px-4 py-2">{{ $mhs->nama }}</td>
                    <td class="border px-4 py-2">{{ $mhs->jurusan }}</td>
                    <td class="border px-4 py-2">{{ $mhs->email }}</td>
                    <td class="border px-4 py-2">{{ $mhs->alamat }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="text-center text-gray-500 mt-6">Belum ada data mahasiswa.</div>
        @endif
    </div>

</body>

</html>
