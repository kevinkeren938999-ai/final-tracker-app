<?php

namespace App\Http\Controllers;

use App\Models\Pic;
use Illuminate\Http\Request;

class PicController extends Controller
{
    /**
     * Menampilkan daftar semua PIC dengan fitur pencarian.
     */
    public function index(Request $request)
    {
        // 1. Ambil kata kunci pencarian dari URL
        $search = $request->input('search');

        // 2. Buat query dasar, lalu filter jika ada pencarian
        $pics = Pic::query()
            ->when($search, function ($query, $search) {
                // Cari di beberapa kolom sekaligus
                return $query->where('name', 'like', "%{$search}%")
                             ->orWhere('phone_number', 'like', "%{$search}%")
                             ->orWhere('pic_id_number', 'like', "%{$search}%");
            })
            ->latest() // Urutkan dari yang terbaru
            ->paginate(10); // Tampilkan 10 data per halaman

        // 3. Tampilkan view beserta data hasil pencarian
        return view('pics.index', compact('pics'));
    }

    /**
     * Menampilkan formulir untuk membuat PIC baru.
     */
    public function create()
    {
        return view('pics.create');
    }

    /**
     * Menyimpan PIC baru ke database.
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'name' => 'required|string|max:255|unique:pics,name',
            'phone_number' => 'nullable|string|max:20',
            'pic_id_number' => 'nullable|string|max:50',
        ]);

        // Membuat data baru
        Pic::create([
            'name' => $request->name,
            'phone_number' => $request->phone_number,
            'pic_id_number' => $request->pic_id_number,
        ]);

        return redirect()->route('pics.index')
                         ->with('success', 'PIC berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir untuk mengedit PIC.
     */
    public function edit(Pic $pic)
{
    // Ambil semua PIC lain KECUALI PIC yang sedang diedit
    $all_pics = \App\Models\Pic::where('id', '!=', $pic->id)->orderBy('name')->get();

    // Kirim data PIC yang akan diedit DAN daftar semua PIC lain ke view
    return view('pics.edit', compact('pic', 'all_pics'));
}

    /**
     * Memperbarui data PIC di database.
     */
    // GANTI FUNGSI UPDATE LAMA DENGAN YANG INI
/**
     * Memperbarui data PIC di database.
     */
    public function update(Request $request, Pic $pic)
    {
        // 1. Pastikan validasi menyertakan partner_id
        $request->validate([
            'name' => 'required|string|max:255|unique:pics,name,' . $pic->id,
            'phone_number' => 'nullable|string|max:20',
            'pic_id_number' => 'nullable|string|max:50',
            'partner_id' => 'nullable|exists:pics,id', // <-- PASTIKAN BARIS INI ADA
        ]);

        // 2. Pastikan partner_id ikut disimpan saat update
        $pic->update([
            'name' => $request->name,
            'phone_number' => $request->phone_number,
            'pic_id_number' => $request->pic_id_number,
            'partner_id' => $request->partner_id, // <-- PASTIKAN BARIS INI ADA
        ]);

        return redirect()->route('pics.index')
                         ->with('success', 'PIC berhasil diperbarui.');
    }

    /**
     * Menghapus PIC dari database.
     */
    public function destroy(Pic $pic)
    {
        $pic->delete();

        return redirect()->route('pics.index')
                         ->with('success', 'PIC berhasil dihapus.');
    }
}