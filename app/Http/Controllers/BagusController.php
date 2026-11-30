<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\Request;

class BagusController extends Controller
{
    // READ: Mengambil semua data dari database lalu mengirimnya ke View
    public function index()
    {
        $notes = Note::latest()->get();
        return view('bagusjanuarta', compact('notes'));
    }

    // CREATE: Memvalidasi input form lalu menyimpannya ke tabel notes
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:100',
            'kategori' => 'required|string|max:50',
            'isi' => 'required|string',
        ]);

        Note::create($validated);

        return redirect()->route('bagus.index')
            ->with('success', 'Catatan baru berhasil ditambahkan!');
    }

    // UPDATE: Memperbarui data catatan yang dipilih
    public function update(Request $request, Note $note)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:100',
            'kategori' => 'required|string|max:50',
            'isi' => 'required|string',
        ]);

        $note->update($validated);

        return redirect()->route('bagus.index')
            ->with('success', 'Catatan berhasil diperbarui!');
    }

    // DELETE: Menghapus catatan dari database
    public function destroy(Note $note)
    {
        $note->delete();

        return redirect()->route('bagus.index')
            ->with('success', 'Catatan berhasil dihapus!');
    }
}