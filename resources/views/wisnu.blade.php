@extends('layouts.wisnu_layout')

@section('title', 'Halaman Wisnu & Rachel // Koleksi Kata-Kata')

@section('content')
<main class="relative z-10 mx-auto max-w-3xl space-y-6">

    <!-- Notifikasi Sukses / Error -->
    @if (session('success'))
        <div class="flex items-center justify-between rounded-2xl border border-pink-300 bg-white/95 px-5 py-3.5 text-sm font-semibold text-pink-600 shadow-sm">
            <span>💖 {{ session('success') }}</span>
            <button onclick="this.parentElement.remove()" class="cursor-pointer font-bold text-pink-400 hover:text-pink-600">✕</button>
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-2xl border border-rose-300 bg-rose-50 px-5 py-3.5 text-sm text-rose-600">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Kartu Profil Utama -->
    <section class="rounded-[2rem] border border-pink-100 bg-white/95 p-7 text-center shadow-xl shadow-pink-200/40 sm:p-9">
        <div class="mx-auto mb-3 h-28 w-28 overflow-hidden rounded-full border-4 border-pink-400 p-1 shadow-md">
            <img src="{{ asset('rachel.jpeg') }}"
                 alt="Foto Rachel"
                 onerror="this.src='https://ui-avatars.com/api/?name=Rachel&background=fce7f3&color=db2777&size=256'"
                 class="h-full w-full rounded-full bg-pink-50 object-cover">
        </div>

        <div class="mb-2 inline-flex items-center gap-1.5 rounded-full bg-pink-50 px-3.5 py-1 text-xs font-bold text-pink-600">
            <span>🎀 Rachel 💖</span>
        </div>

        <h1 class="font-cute text-3xl font-bold text-[#d81b60] sm:text-4xl">
            Halo, Ini Halaman Wisnu &amp; Rachel!
        </h1>

        <p class="mt-2 text-sm text-gray-500">
            Halaman ini dibuat menggunakan
            <code class="rounded bg-pink-50 px-1.5 py-0.5 text-xs font-bold text-pink-600">WisnuController</code>
            dan view
            <code class="rounded bg-pink-50 px-1.5 py-0.5 text-xs font-bold text-pink-600">wisnu.blade.php</code>
            di Laravel.
        </p>

        <!-- Badge Info -->
        <div class="mt-4 flex flex-wrap justify-center gap-2 text-xs font-bold">
            <span class="rounded-full bg-pink-50 px-3 py-1 text-pink-600">💖 Kelompok 2</span>
            <span class="rounded-full bg-purple-50 px-3 py-1 text-purple-600">⚡ Laravel CRUD</span>
            <span class="rounded-full bg-rose-50 px-3 py-1 text-rose-600">🌷 {{ $quotes->count() }} Kata-Kata</span>
        </div>

        <!-- Kotak Kata-Kata Acak (Terhubung dengan Data Database) -->
        <div class="mt-5 rounded-2xl border border-pink-200 bg-pink-50/60 px-5 py-4">
            <p id="moodQuote" class="text-sm font-semibold text-pink-700">
                ✨ {{ $quotes->first()->kata_kata ?? 'Semoga harimu semanis permen kapas hari ini, Rachel!' }} ✨
            </p>
        </div>

        <!-- Tombol Aksi Utama -->
        <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
            <button type="button" onclick="acakSemangat()"
                    class="btn-pink cursor-pointer rounded-full px-6 py-3 text-sm font-bold text-white transition">
                🌹 Kirim Semangat
            </button>
            <a href="/"
               class="rounded-full border border-pink-200 bg-white px-6 py-3 text-sm font-bold text-pink-600 transition hover:bg-pink-50">
                🏠 Kembali ke Beranda
            </a>
        </div>
    </section>

    <!-- Form Tambah Kata-Kata (CREATE) -->
    <section class="rounded-[2rem] border border-pink-100 bg-white/95 p-6 shadow-lg shadow-pink-200/30 sm:p-8">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="font-cute text-xl font-bold text-[#d81b60]">💌 Tulis Kata-Kata Baru</h2>
            <span class="rounded-full bg-pink-50 px-3 py-1 text-xs font-bold text-pink-500">CREATE</span>
        </div>

        <form action="{{ route('wisnu.store') }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-xs font-bold uppercase text-pink-500">Dari / Pengirim</label>
                    <input type="text" name="pengirim" value="{{ old('pengirim', 'Wisnu') }}" required
                           placeholder="Contoh: Wisnu"
                           class="w-full rounded-xl border border-pink-200 bg-pink-50/30 px-4 py-2.5 text-sm outline-none focus:border-pink-400 focus:bg-white">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-bold uppercase text-pink-500">Kategori / Vibe</label>
                    <select name="kategori" required
                            class="w-full rounded-xl border border-pink-200 bg-pink-50/30 px-4 py-2.5 text-sm outline-none focus:border-pink-400 focus:bg-white">
                        <option value="Semangat">✨ Semangat</option>
                        <option value="Romantis">💖 Romantis</option>
                        <option value="Good Vibes">🌷 Good Vibes</option>
                        <option value="Lucu">🎀 Lucu</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="mb-1 block text-xs font-bold uppercase text-pink-500">Isi Kata-Kata</label>
                <textarea name="kata_kata" rows="3" required
                          placeholder="Tulis kata-kata semangat atau pesan manis di sini..."
                          class="w-full rounded-xl border border-pink-200 bg-pink-50/30 px-4 py-2.5 text-sm outline-none focus:border-pink-400 focus:bg-white">{{ old('kata_kata') }}</textarea>
            </div>

            <button type="submit"
                    class="btn-pink w-full cursor-pointer rounded-full py-3 text-sm font-bold text-white transition">
                + Simpan Kata-Kata ke Database
            </button>
        </form>
    </section>

    <!-- Daftar Koleksi Kata-Kata dari Database (READ, UPDATE, DELETE) -->
    <section class="rounded-[2rem] border border-pink-100 bg-white/95 p-6 shadow-lg shadow-pink-200/30 sm:p-8">
        <div class="mb-5 flex items-center justify-between">
            <h2 class="font-cute text-xl font-bold text-[#d81b60]">📖 Koleksi Kata-Kata</h2>
            <span class="text-xs font-bold text-gray-400">Total: {{ $quotes->count() }}</span>
        </div>

        <div class="space-y-4">
            @forelse ($quotes as $quote)
                <article class="rounded-2xl border border-pink-100 bg-pink-50/40 p-5 transition hover:border-pink-300">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <span class="rounded-full bg-white px-3 py-0.5 text-xs font-bold text-pink-600 shadow-xs">
                                {{ $quote->kategori }}
                            </span>
                            <span class="text-xs font-bold text-gray-500">oleh {{ $quote->pengirim }}</span>
                        </div>
                        <span class="text-[11px] font-semibold text-gray-400">
                            {{ $quote->created_at->format('d M Y, H:i') }}
                        </span>
                    </div>

                    <p class="mt-3 text-base font-semibold leading-relaxed text-[#4a2c3a] whitespace-pre-line">
                        “{{ $quote->kata_kata }}”
                    </p>

                    <div class="mt-4 flex items-center justify-end gap-2 border-t border-pink-100 pt-3">
                        <!-- Tombol Edit -->
                        <button type="button"
                                onclick="openEditModal(this)"
                                data-url="{{ route('wisnu.update', $quote->id) }}"
                                data-pengirim="{{ $quote->pengirim }}"
                                data-kategori="{{ $quote->kategori }}"
                                data-kata="{{ $quote->kata_kata }}"
                                class="cursor-pointer rounded-full border border-pink-300 bg-white px-4 py-1.5 text-xs font-bold text-pink-600 transition hover:bg-pink-100">
                            ✏️ Edit
                        </button>

                        <!-- Form Hapus -->
                        <form action="{{ route('wisnu.destroy', $quote->id) }}" method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus kata-kata ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="cursor-pointer rounded-full border border-rose-300 bg-white px-4 py-1.5 text-xs font-bold text-rose-500 transition hover:bg-rose-500 hover:text-white">
                                🗑️ Hapus
                            </button>
                        </form>
                    </div>
                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-pink-200 py-10 text-center">
                    <p class="text-sm font-semibold text-pink-400">Belum ada kata-kata tersimpan di database.</p>
                    <p class="mt-1 text-xs text-gray-400">Yuk tulis kata-kata pertamamu lewat form di atas!</p>
                </div>
            @endforelse
        </div>
    </section>

</main>

<!-- Modal Pop-up Edit Kata-Kata (UPDATE) -->
<div id="editModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-pink-950/40 p-4 backdrop-blur-xs">
    <div class="w-full max-w-md rounded-[2rem] border border-pink-100 bg-white p-6 shadow-2xl sm:p-7">
        <div class="mb-4 flex items-center justify-between">
            <h3 class="font-cute text-lg font-bold text-[#d81b60]">✏️ Edit Kata-Kata</h3>
            <button onclick="closeEditModal()" class="cursor-pointer text-sm font-bold text-gray-400 hover:text-pink-600">✕</button>
        </div>

        <form id="editForm" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="mb-1 block text-xs font-bold uppercase text-pink-500">Dari / Pengirim</label>
                <input type="text" id="editPengirim" name="pengirim" required
                       class="w-full rounded-xl border border-pink-200 px-4 py-2.5 text-sm outline-none focus:border-pink-400">
            </div>

            <div>
                <label class="mb-1 block text-xs font-bold uppercase text-pink-500">Kategori / Vibe</label>
                <select id="editKategori" name="kategori" required
                        class="w-full rounded-xl border border-pink-200 px-4 py-2.5 text-sm outline-none focus:border-pink-400">
                    <option value="Semangat">✨ Semangat</option>
                    <option value="Romantis">💖 Romantis</option>
                    <option value="Good Vibes">🌷 Good Vibes</option>
                    <option value="Lucu">🎀 Lucu</option>
                </select>
            </div>

            <div>
                <label class="mb-1 block text-xs font-bold uppercase text-pink-500">Isi Kata-Kata</label>
                <textarea id="editKata" name="kata_kata" rows="3" required
                          class="w-full rounded-xl border border-pink-200 px-4 py-2.5 text-sm outline-none focus:border-pink-400"></textarea>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeEditModal()"
                        class="cursor-pointer rounded-full border border-pink-200 px-5 py-2 text-xs font-bold text-gray-500 hover:bg-pink-50">
                    Batal
                </button>
                <button type="submit"
                        class="btn-pink cursor-pointer rounded-full px-6 py-2 text-xs font-bold text-white">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const dbQuotes = @json($quotes->pluck('kata_kata'));
    const fallbackQuotes = [
        'Semoga harimu semanis permen kapas hari ini, Rachel!',
        'Jangan lupa senyum hari ini, semangat terus ya!',
        'Kamu hebat, satu langkah kecil hari ini tetap berarti!'
    ];

    let lastIndex = 0;

    function acakSemangat() {
        const sumber = dbQuotes.length > 0 ? dbQuotes : fallbackQuotes;
        let idx = Math.floor(Math.random() * sumber.length);

        if (sumber.length > 1 && idx === lastIndex) {
            idx = (idx + 1) % sumber.length;
        }
        lastIndex = idx;

        document.getElementById('moodQuote').textContent = '✨ ' + sumber[idx] + ' ✨';
    }

    function openEditModal(button) {
        document.getElementById('editForm').action = button.dataset.url;
        document.getElementById('editPengirim').value = button.dataset.pengirim;
        document.getElementById('editKategori').value = button.dataset.kategori;
        document.getElementById('editKata').value = button.dataset.kata;

        const modal = document.getElementById('editModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeEditModal() {
        const modal = document.getElementById('editModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endpush