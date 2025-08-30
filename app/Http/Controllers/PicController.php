<?php

namespace App\Http\Controllers;

use App\Models\Pic;
use Illuminate\Http\Request;

class PicController extends Controller
{
    /**
     * Menampilkan daftar semua PIC.
     */
    public function index()
    {
        $pics = Pic::latest()->paginate(10);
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
        return view('pics.edit', compact('pic'));
    }

    /**
     * Memperbarui data PIC di database.
     */
    public function update(Request $request, Pic $pic)
    {
        // Validasi input
        $request->validate([
            'name' => 'required|string|max:255|unique:pics,name,' . $pic->id,
            'phone_number' => 'nullable|string|max:20',
            'pic_id_number' => 'nullable|string|max:50',
        ]);

        // Memperbarui data
        $pic->update([
            'name' => $request->name,
            'phone_number' => $request->phone_number,
            'pic_id_number' => $request->pic_id_number,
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