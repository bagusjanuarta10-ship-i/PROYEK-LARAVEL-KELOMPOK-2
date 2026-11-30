<?php

namespace App\Http\Controllers;

use App\Models\GusadeCatatan;
use Illuminate\Http\Request;

class GusadeController extends Controller
{
    // Menampilkan halaman profil + daftar catatan (Read)
    public function index(Request $request)
    {
        $catatans = GusadeCatatan::latest()->get();
        $editItem = null;

        if ($request->has('edit')) {
            $editItem = GusadeCatatan::find($request->edit);
        }

        return view('gusade', compact('catatans', 'editItem'));
    }

    // Menyimpan catatan baru (Create)
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|max:255',
            'kategori' => 'required|max:100',
            'deskripsi' => 'nullable',
        ]);

        GusadeCatatan::create($request->only(['judul', 'kategori', 'deskripsi']));

        return redirect()->route('gusade.index')->with('success', 'Catatan berhasil ditambahkan!');
    }

    // Memperbarui catatan yang dipilih (Update)
    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|max:255',
            'kategori' => 'required|max:100',
            'deskripsi' => 'nullable',
        ]);

        $catatan = GusadeCatatan::findOrFail($id);
        $catatan->update($request->only(['judul', 'kategori', 'deskripsi']));

        return redirect()->route('gusade.index')->with('success', 'Catatan berhasil diperbarui!');
    }

    // Menghapus catatan (Delete)
    public function destroy($id)
    {
        $catatan = GusadeCatatan::findOrFail($id);
        $catatan->delete();

        return redirect()->route('gusade.index')->with('success', 'Catatan berhasil dihapus!');
    }
}