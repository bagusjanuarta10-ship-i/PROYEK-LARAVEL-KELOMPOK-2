@extends('layouts.bagus_layout')

@section('title', 'BAGUS JANUARTA // FIELD NOTES CRUD')

@section('content')
<!-- Running Marquee Strip -->
<div class="overflow-hidden border-b border-[#2C2B28] accent-bg py-2 font-mono-alt text-xs font-bold uppercase tracking-widest">
    <div class="animate-marquee">
        <span class="mx-6">✦ BAGUS JANUARTA</span>
        <span class="mx-6">✦ LARAVEL MVC CRUD</span>
        <span class="mx-6">✦ FIELD NOTES ARCHIVE</span>
        <span class="mx-6">✦ PROYEK KELOMPOK 2</span>
        <span class="mx-6">✦ BAGUS JANUARTA</span>
        <span class="mx-6">✦ LARAVEL MVC CRUD</span>
        <span class="mx-6">✦ FIELD NOTES ARCHIVE</span>
        <span class="mx-6">✦ PROYEK KELOMPOK 2</span>
    </div>
</div>

<main class="mx-auto max-w-6xl px-5 py-10 sm:py-12">

    <!-- Notifikasi Sukses / Error -->
    @if (session('success'))
        <div class="mb-6 flex items-center justify-between rounded-2xl border border-[var(--accent)] bg-[var(--accent-soft)] px-5 py-3.5 font-mono-alt text-xs text-[#F3EFE6]">
            <span>✓ {{ session('success') }}</span>
            <button onclick="this.parentElement.remove()" class="cursor-pointer font-bold accent-text">✕</button>
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 rounded-2xl border border-red-500/60 bg-red-500/10 px-5 py-3.5 font-mono-alt text-xs text-red-300">
            <ul class="list-disc pl-4 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Hero Section -->
    <section class="mb-10 grid grid-cols-1 items-end gap-6 border-b border-[#2C2B28] pb-8 lg:grid-cols-12">
        <div class="lg:col-span-8">
            <div class="mb-4 inline-flex items-center gap-2 rounded-full px-3.5 py-1 font-mono-alt text-xs uppercase accent-pill">
                <span>VOL. 02</span>
                <span>•</span>
                <span>CRUD FIELD NOTES</span>
            </div>
            <h1 class="font-display text-5xl leading-[0.95] font-extrabold tracking-tight sm:text-7xl">
                BAGUS<br>
                <span class="accent-text">JANUARTA.</span>
            </h1>
        </div>
        <div class="flex flex-col justify-between gap-4 lg:col-span-4 lg:text-right">
            <p class="text-sm leading-relaxed text-[#9E9A90]">
                Halaman profil &amp; catatan dinamis menggunakan <code class="font-mono-alt accent-text">Note Model</code>,
                <code class="font-mono-alt accent-text">BagusController</code>, dan <code class="font-mono-alt accent-text">Blade Templating</code>.
            </p>
            <div class="flex flex-wrap gap-2 lg:justify-end">
                <button onclick="switchTheme()" class="cursor-pointer rounded-full accent-bg px-5 py-2.5 font-mono-alt text-xs font-bold uppercase tracking-wider transition hover:opacity-90">
                    Ganti Palette ↻
                </button>
            </div>
        </div>
    </section>

    <!-- Bento Grid Utama: Form Create (Kiri) + List Read/Update/Delete (Kanan) -->
    <section class="grid grid-cols-1 gap-6 lg:grid-cols-12">

        <!-- Kolom Kiri: Form Tambah Catatan (CREATE) & Vinyl -->
        <div class="space-y-6 lg:col-span-5">
            <div class="zine-card rounded-3xl p-6 sm:p-7">
                <div class="mb-5 flex items-center justify-between font-mono-alt text-xs uppercase text-[#9E9A90]">
                    <span>[ 01 / CREATE NOTE ]</span>
                    <span class="accent-text">POST /bagus/notes</span>
                </div>

                <form action="{{ route('bagus.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="mb-1.5 block font-mono-alt text-xs uppercase text-[#9E9A90]">Judul Catatan</label>
                        <input type="text" name="judul" value="{{ old('judul') }}" required
                               placeholder="Contoh: Progress Tugas 2 Laravel"
                               class="w-full rounded-xl border border-[#2C2B28] bg-[#0E0E0D] px-4 py-2.5 text-sm text-[#F3EFE6] outline-none focus:border-[var(--accent)]">
                    </div>

                    <div>
                        <label class="mb-1.5 block font-mono-alt text-xs uppercase text-[#9E9A90]">Kategori</label>
                        <select name="kategori" required
                                class="w-full rounded-xl border border-[#2C2B28] bg-[#0E0E0D] px-4 py-2.5 text-sm text-[#F3EFE6] outline-none focus:border-[var(--accent)]">
                            <option value="Coding">Coding</option>
                            <option value="Kuliah">Kuliah</option>
                            <option value="Musik">Musik</option>
                            <option value="Kopi & Ide">Kopi &amp; Ide</option>
                        </select>
                    </div>

                    <div>
                        <label class="mb-1.5 block font-mono-alt text-xs uppercase text-[#9E9A90]">Isi Catatan</label>
                        <textarea name="isi" rows="4" required
                                  placeholder="Tulis catatan atau ide singkat di sini..."
                                  class="w-full rounded-xl border border-[#2C2B28] bg-[#0E0E0D] px-4 py-2.5 text-sm text-[#F3EFE6] outline-none focus:border-[var(--accent)]">{{ old('isi') }}</textarea>
                    </div>

                    <button type="submit"
                            class="w-full cursor-pointer rounded-full accent-bg py-3 font-mono-alt text-xs font-bold uppercase tracking-wider transition hover:opacity-90 active:scale-95">
                        + Simpan ke Database
                    </button>
                </form>
            </div>

            <!-- Mini Vinyl Card -->
            <div class="zine-card flex items-center gap-4 rounded-3xl p-5">
                <button onclick="toggleVinyl()" id="vinylDisc" title="Klik Play/Pause"
                        class="relative flex h-16 w-16 shrink-0 cursor-pointer items-center justify-center rounded-full border-2 border-[#2C2B28] bg-[#0B0B0A] vinyl-spin">
                    <div class="h-10 w-10 rounded-full border border-white/10"></div>
                    <div class="absolute flex h-5 w-5 items-center justify-center rounded-full accent-bg">
                        <div class="h-1.5 w-1.5 rounded-full bg-[#0E0E0D]"></div>
                    </div>
                </button>
                <div class="min-w-0">
                    <p class="font-mono-alt text-[11px] uppercase text-[#9E9A90]">DATABASE STATUS</p>
                    <p class="truncate font-bold text-[#F3EFE6]">{{ $notes->count() }} Catatan Tersimpan</p>
                    <p id="vinylStatus" class="font-mono-alt text-[11px] accent-text">● MYSQL CONNECTED</p>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Daftar Catatan dari MySQL (READ, UPDATE, DELETE) -->
        <div class="zine-card rounded-3xl p-6 sm:p-7 lg:col-span-7">
            <div class="mb-6 flex items-center justify-between font-mono-alt text-xs uppercase text-[#9E9A90]">
                <span>[ 02 / ARCHIVE NOTES ]</span>
                <span id="themeName" class="accent-text">THEME: TERRACOTTA</span>
            </div>

            <div class="space-y-4">
                @forelse ($notes as $note)
                    <article class="rounded-2xl border border-[#2C2B28] bg-[#0E0E0D] p-5 transition hover:border-[#46443F]">
                        <div class="flex flex-wrap items-start justify-between gap-2">
                            <div>
                                <span class="inline-block rounded-md px-2.5 py-0.5 font-mono-alt text-[11px] uppercase accent-pill">
                                    {{ $note->kategori }}
                                </span>
                                <h3 class="mt-2 font-display text-xl font-bold text-[#F3EFE6]">{{ $note->judul }}</h3>
                            </div>
                            <span class="font-mono-alt text-[11px] text-[#9E9A90]">
                                {{ $note->created_at->format('d M Y, H:i') }}
                            </span>
                        </div>

                        <p class="mt-3 text-sm leading-relaxed text-[#C9C4B8] whitespace-pre-line">{{ $note->isi }}</p>

                        <div class="mt-4 flex items-center justify-end gap-2 border-t border-[#2C2B28] pt-3.5">
                            <!-- Tombol Buka Modal Edit -->
                            <button type="button"
                                    onclick="openEditModal(this)"
                                    data-url="{{ route('bagus.update', $note->id) }}"
                                    data-judul="{{ $note->judul }}"
                                    data-kategori="{{ $note->kategori }}"
                                    data-isi="{{ $note->isi }}"
                                    class="cursor-pointer rounded-full border border-[#2C2B28] px-4 py-1.5 font-mono-alt text-xs uppercase transition hover:border-[var(--accent)] hover:text-[var(--accent)]">
                                Edit
                            </button>

                            <!-- Form Delete -->
                            <form action="{{ route('bagus.destroy', $note->id) }}" method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus catatan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="cursor-pointer rounded-full border border-red-500/40 px-4 py-1.5 font-mono-alt text-xs uppercase text-red-400 transition hover:bg-red-500 hover:text-white">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </article>
                @empty
                    <div class="rounded-2xl border border-dashed border-[#2C2B28] p-10 text-center">
                        <p class="font-mono-alt text-sm text-[#9E9A90]">Belum ada catatan di database.</p>
                        <p class="mt-1 text-xs text-[#6F6C65]">Tambahkan catatan pertamamu lewat form di sebelah kiri.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
</main>

<!-- Modal Edit Catatan (UPDATE) -->
<div id="editModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/75 p-4 backdrop-blur-sm">
    <div class="w-full max-w-lg rounded-3xl border border-[#2C2B28] bg-[#171715] p-6 sm:p-7 shadow-2xl">
        <div class="mb-5 flex items-center justify-between">
            <span class="font-mono-alt text-xs uppercase accent-text">[ EDIT FIELD NOTE ]</span>
            <button onclick="closeEditModal()" class="cursor-pointer text-sm text-[#9E9A90] hover:text-white">✕ Tutup</button>
        </div>

        <form id="editForm" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="mb-1.5 block font-mono-alt text-xs uppercase text-[#9E9A90]">Judul Catatan</label>
                <input type="text" id="editJudul" name="judul" required
                       class="w-full rounded-xl border border-[#2C2B28] bg-[#0E0E0D] px-4 py-2.5 text-sm text-[#F3EFE6] outline-none focus:border-[var(--accent)]">
            </div>

            <div>
                <label class="mb-1.5 block font-mono-alt text-xs uppercase text-[#9E9A90]">Kategori</label>
                <select id="editKategori" name="kategori" required
                        class="w-full rounded-xl border border-[#2C2B28] bg-[#0E0E0D] px-4 py-2.5 text-sm text-[#F3EFE6] outline-none focus:border-[var(--accent)]">
                    <option value="Coding">Coding</option>
                    <option value="Kuliah">Kuliah</option>
                    <option value="Musik">Musik</option>
                    <option value="Kopi & Ide">Kopi &amp; Ide</option>
                </select>
            </div>

            <div>
                <label class="mb-1.5 block font-mono-alt text-xs uppercase text-[#9E9A90]">Isi Catatan</label>
                <textarea id="editIsi" name="isi" rows="4" required
                          class="w-full rounded-xl border border-[#2C2B28] bg-[#0E0E0D] px-4 py-2.5 text-sm text-[#F3EFE6] outline-none focus:border-[var(--accent)]"></textarea>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeEditModal()"
                        class="cursor-pointer rounded-full border border-[#2C2B28] px-5 py-2.5 font-mono-alt text-xs uppercase text-[#9E9A90] hover:text-white">
                    Batal
                </button>
                <button type="submit"
                        class="cursor-pointer rounded-full accent-bg px-6 py-2.5 font-mono-alt text-xs font-bold uppercase">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Jam WITA
    function updateClock() {
        const wita = new Intl.DateTimeFormat('id-ID', {
            timeZone: 'Asia/Makassar',
            hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false
        }).format(new Date());
        document.getElementById('liveClock').textContent = wita.replace(/\./g, ':');
    }
    updateClock();
    setInterval(updateClock, 1000);

    // Ganti Tema Warna
    const themes = [
        { name: 'TERRACOTTA', color: '#FF5C1B', soft: 'rgba(255, 92, 27, 0.14)' },
        { name: 'ACID LIME',  color: '#C8FF2E', soft: 'rgba(200, 255, 46, 0.14)' },
        { name: 'MATCHA',     color: '#7AE582', soft: 'rgba(122, 229, 130, 0.14)' },
        { name: 'COBALT',     color: '#5CA4FF', soft: 'rgba(92, 164, 255, 0.14)' }
    ];
    let themeIdx = 0;
    function switchTheme() {
        themeIdx = (themeIdx + 1) % themes.length;
        document.documentElement.style.setProperty('--accent', themes[themeIdx].color);
        document.documentElement.style.setProperty('--accent-soft', themes[themeIdx].soft);
        document.getElementById('themeName').textContent = 'THEME: ' + themes[themeIdx].name;
    }

    // Play/Pause Vinyl
    function toggleVinyl() {
        document.getElementById('vinylDisc').classList.toggle('vinyl-paused');
    }

    // Kontrol Modal Edit
    function openEditModal(button) {
        document.getElementById('editForm').action = button.dataset.url;
        document.getElementById('editJudul').value = button.dataset.judul;
        document.getElementById('editKategori').value = button.dataset.kategori;
        document.getElementById('editIsi').value = button.dataset.isi;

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