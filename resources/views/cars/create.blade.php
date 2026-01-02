<!DOCTYPE html>
<html>
<head>
    <title>Tambah Mobil Baru</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10">
    <div class="max-w-lg mx-auto bg-white p-8 rounded-xl shadow">
        <h2 class="text-2xl font-bold mb-6 text-center text-blue-600">Input Mobil Baru</h2>
        
        <form action="{{ route('cars.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-4">
                <label class="block mb-1 font-semibold">Nama Mobil</label>
                <input type="text" name="nama_mobil" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-500" required>
            </div>
            <div class="mb-4">
                <label class="block mb-1 font-semibold">Merk</label>
                <input type="text" name="merk" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-500" required>
            </div>
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block mb-1 font-semibold">Tahun</label>
                    <input type="number" name="tahun" class="w-full border p-2 rounded" required>
                </div>
                <div>
                    <label class="block mb-1 font-semibold">Harga</label>
                    <input type="number" name="harga" class="w-full border p-2 rounded" required>
                </div>
            </div>
            <div class="mb-4">
                <label class="block mb-1 font-semibold">Foto Mobil</label>
                <input type="file" name="foto" class="w-full text-sm text-gray-500" required>
            </div>
            <div class="mb-4">
                <label class="block mb-1 font-semibold">Deskripsi</label>
                <textarea name="deskripsi" class="w-full border p-2 rounded h-24"></textarea>
            </div>
            
            <button class="w-full bg-blue-600 text-white py-3 rounded-lg font-bold hover:bg-blue-700 transition">Simpan ke Katalog</button>
            <a href="{{ route('cars.index') }}" class="block text-center mt-4 text-gray-500 hover:text-black">Kembali ke Katalog</a>
        </form>
    </div>
</body>
</html>