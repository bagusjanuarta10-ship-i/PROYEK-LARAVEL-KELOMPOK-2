<?php

namespace App\Http\Controllers;

use App\Models\Quote;
use Illuminate\Http\Request;

class WisnuController extends Controller
{
    // READ: Ambil semua kata-kata dari tabel quotes
    public function index()
    {
        $quotes = Quote::latest()->get();
        return view('wisnu', compact('quotes'));
    }

    // CREATE: Simpan kata-kata baru ke database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'pengirim' => 'required|string|max:50',
            'kategori' => 'required|string|max:50',
            'kata_kata' => 'required|string|max:500',
        ]);

        Quote::create($validated);

        return redirect()->route('wisnu.index')
            ->with('success', 'Kata-kata manis berhasil disimpan!');
    }

    // UPDATE: Ubah kata-kata yang sudah ada
    public function update(Request $request, Quote $quote)
    {
        $validated = $request->validate([
            'pengirim' => 'required|string|max:50',
            'kategori' => 'required|string|max:50',
            'kata_kata' => 'required|string|max:500',
        ]);

        $quote->update($validated);

        return redirect()->route('wisnu.index')
            ->with('success', 'Kata-kata berhasil diperbarui!');
    }

    // DELETE: Hapus kata-kata dari database
    public function destroy(Quote $quote)
    {
        $quote->delete();

        return redirect()->route('wisnu.index')
            ->with('success', 'Kata-kata berhasil dihapus!');
    }
}