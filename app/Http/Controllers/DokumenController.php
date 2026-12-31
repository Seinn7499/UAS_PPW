<?php

namespace App\Http\Controllers;

use App\Models\Dokumen;
use App\Models\Kategori;
use Illuminate\Http\Request;

class DokumenController extends Controller
{
    // Menampilkan daftar dokumen
    public function index(Request $request)
    {
        $query = Dokumen::with('kategori');

        // Pencarian berdasarkan judul
        if ($request->filled('cari')) {
            $query->where('judul', 'like', '%' . $request->cari . '%');
        }

        // Filter berdasarkan kategori
        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        $dokumens = $query->latest()->get();
        $kategoris = Kategori::all();

        return view('dokumen.index', compact('dokumens', 'kategoris'));
    }

    // Menampilkan form tambah dokumen
    public function create()
    {
        $kategoris = Kategori::all();

        return view('dokumen.create', compact('kategoris'));
    }

    // Menyimpan dokumen baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor' => 'required|unique:dokumens,nomor',
            'judul' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
        ]);

        Dokumen::create($validated);

        return redirect('/dokumen')->with('success', 'Dokumen berhasil ditambahkan.');
    }

    // Menampilkan form edit
    public function edit(Dokumen $dokumen)
    {
        $kategoris = Kategori::all();

        return view('dokumen.edit', compact('dokumen', 'kategoris'));
    }

    // Memperbarui dokumen
    public function update(Request $request, Dokumen $dokumen)
    {
        $validated = $request->validate([
            'nomor' => 'required|unique:dokumens,nomor,' . $dokumen->id,
            'judul' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
        ]);

        $dokumen->update($validated);

        return redirect('/dokumen')->with('success', 'Dokumen berhasil diperbarui.');
    }

    // Menghapus dokumen
    public function destroy(Dokumen $dokumen)
    {
        $dokumen->delete();

        return redirect('/dokumen')->with('success', 'Dokumen berhasil dihapus.');
    }
}