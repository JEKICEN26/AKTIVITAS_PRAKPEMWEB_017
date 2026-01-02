<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CarController extends Controller
{
    // Tampilan untuk pengunjung
    public function index() {
        $cars = Car::latest()->get();
        return view('cars.index', compact('cars'));
    }

    // Form Tambah Mobil
    public function create() {
        return view('cars.create');
    }

    // Simpan ke Database
    public function store(Request $request) {
        $request->validate([
            'nama_mobil' => 'required',
            'foto' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $path = $request->file('foto')->store('mobil', 'public');

        Car::create([
            'nama_mobil' => $request->nama_mobil,
            'merk' => $request->merk,
            'tahun' => $request->tahun,
            'harga' => $request->harga,
            'deskripsi' => $request->deskripsi,
            'foto' => $path,
        ]);

        return redirect('/')->with('success', 'Mobil berhasil ditambahkan!');
    }

    // Hapus Mobil
    public function destroy(Car $car) {
        Storage::disk('public')->delete($car->foto);
        $car->delete();
        return back();
    }
}
