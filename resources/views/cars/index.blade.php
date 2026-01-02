<!DOCTYPE html>
<html>
<head>
    <title>Katalog Showroom</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-white shadow-sm p-4 mb-6">
        <div class="container mx-auto flex justify-between items-center">
            <a href="{{ route('cars.index') }}" class="text-xl font-bold text-blue-600">SHOWROOM JAYA</a>
            <a href="{{ route('cars.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm"> + Tambah Mobil</a>
        </div>
    </nav>

    <div class="container mx-auto p-4">
        <h1 class="text-2xl font-bold mb-6">Katalog Mobil Tersedia</h1>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse($cars as $car)
            <div class="bg-white rounded-xl shadow-md overflow-hidden">
                <img src="{{ asset('storage/' . $car->foto) }}" class="h-48 w-full object-cover">
                <div class="p-5">
                    <h3 class="text-xl font-bold">{{ $car->merk }} {{ $car->nama_mobil }}</h3>
                    <p class="text-blue-600 font-bold">Rp {{ number_format($car->harga, 0, ',', '.') }}</p>
                    <p class="text-sm text-gray-500 mt-1">Tahun: {{ $car->tahun }}</p>
                    
                    <form action="{{ route('cars.destroy', $car->id) }}" method="POST" class="mt-4">
                        @csrf @method('DELETE')
                        <button class="text-red-500 text-sm hover:underline" onclick="return confirm('Hapus mobil ini?')">Hapus dari Katalog</button>
                    </form>
                </div>
            </div>
            @empty
            <div class="col-span-3 text-center py-10">
                <p class="text-gray-500">Belum ada mobil di katalog. Silahkan klik "Tambah Mobil".</p>
            </div>
            @endforelse
        </div>
    </div>
</body>
</html>