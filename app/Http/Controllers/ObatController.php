<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use Illuminate\Http\Request;

class ObatController extends Controller
{
    // Menampilkan daftar obat
    public function index(Request $request)
    {
        $obats = Obat::query()
            ->when($request->search, function ($query, $search) {
                $query->where('nama_obat', 'like', "%$search%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('obat.index', compact('obats'));
    }

    // Menampilkan form tambah obat
    public function create()
    {
        return view('obat.create');
    }

    // Menyimpan obat baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_obat' => 'required|string|max:100',
            'jenis' => 'required|string|max:100',
            'stok' => 'required|integer|min:0',
            'satuan' => 'required|string|max:50',
        ], [
            'nama_obat.required' => 'Nama obat wajib diisi.',
            'nama_obat.max' => 'Nama obat maksimal 100 karakter.',
            'jenis.required' => 'Jenis obat wajib diisi.',
            'stok.required' => 'Stok wajib diisi.',
            'stok.integer' => 'Stok harus berupa angka bulat.',
            'stok.min' => 'Stok tidak boleh kurang dari 0.',
            'satuan.required' => 'Satuan obat wajib diisi.',
        ]);

        Obat::create($validated);

        return redirect()->route('obat.index')
            ->with('success', 'Obat berhasil ditambahkan.');
    }

    // Menampilkan detail obat
    public function show(Obat $obat)
    {
        return view('obat.show', compact('obats'));
    }

    // Menampilkan form edit obat
    public function edit(Obat $obat)
    {
        return view('obat.edit', compact('obat'));
    }

    // Memperbarui data obat
    public function update(Request $request, Obat $obat)
    {
        $validated = $request->validate([
            'nama_obat' => 'required|string|max:100',
            'jenis' => 'required|string|max:100',
            'stok' => 'required|integer|min:0',
            'satuan' => 'required|string|max:50',
        ], [
            'nama_obat.required' => 'Nama obat wajib diisi.',
            'nama_obat.max' => 'Nama obat maksimal 100 karakter.',
            'jenis.required' => 'Jenis obat wajib diisi.',
            'stok.required' => 'Stok wajib diisi.',
            'stok.integer' => 'Stok harus berupa angka bulat.',
            'stok.min' => 'Stok tidak boleh kurang dari 0.',
            'satuan.required' => 'Satuan obat wajib diisi.',
        ]);

        $obat->update($validated);

        return redirect()->route('obat.index')
            ->with('success', 'Obat berhasil diperbarui.');
    }

    // Menghapus obat
    public function destroy(Obat $obat)
    {
        if ($obat->kunjungans()->exists()) {
            return back()->with(
                'error',
                'Obat tidak dapat dihapus karena sudah digunakan pada riwayat kunjungan.'
            );
        }

        $obat->delete();

        return redirect()->route('obat.index')
            ->with('success', 'Obat berhasil dihapus.');
    }
}