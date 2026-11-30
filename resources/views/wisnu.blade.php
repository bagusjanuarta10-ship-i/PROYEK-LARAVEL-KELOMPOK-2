@extends('layouts.wisnu_layout')

@section('title', 'Koleksi Kata-Kata — Wisnu & Rachel')

@section('content')
@php
    $categoryStyles = [
        'Semangat'   => ['emoji' => '✨', 'badge' => 'bg-amber-50 text-amber-600 border-amber-200'],
        'Romantis'   => ['emoji' => '💖', 'badge' => 'bg-pink-50 text-pink-600 border-pink-200'],
        'Good Vibes' => ['emoji' => '🌷', 'badge' => 'bg-emerald-50 text-emerald-600 border-emerald-200'],
        'Lucu'       => ['emoji' => '🎀', 'badge' => 'bg-purple-50 text-purple-600 border-purple-200'],
    ];

    // Daftar gambar background slideshow (letakkan foto tambahan di folder public/images/)
    $bgSlides = [
        [
            'src'      => asset('rachel.jpeg'),
            'fallback' => 'linear-gradient(135deg, #fce7f3 0%, #fbcfe8 50%, #f9a8d4 100%)',
        ],
        [
            'src'      => asset('rachel1.jpeg'),
            'fallback' => 'linear-gradient(135deg, #ffe4e6 0%, #fecdd3 50%, #fda4af 100%)',
        ],
        [
            'src'      => asset('rachel2.jpeg'),
            'fallback' => 'linear-gradient(135deg, #fdf2f8 0%, #fce7f3 50%, #f5d0fe 100%)',
        ],
        [
            'src'      => asset('rachel3.jpeg'),
            'fallback' => 'linear-gradient(135deg, #fff1f2 0%, #ffe4e6 50%, #fbcfe8 100%)',
        ],
    ];
@endphp

<!-- BACKGROUND SLIDESHOW LAYER -->
<div id="bgSlideshow" class="pointer-events-none fixed inset-0 z-0 overflow-hidden bg-pink-100">
    @foreach ($bgSlides as $index => $slide)
        <div class="bg-slide absolute inset-0 transition-opacity duration-1000 ease-in-out {{ $index === 0 ? 'opacity-100' : 'opacity-0' }}"
             style="background: {{ $slide['fallback'] }};">
            <img src="{{ $slide['src'] }}"
                 alt="Background Slide {{ $index + 1 }}"
                 onerror="this.remove()"
                 class="bg-slide-img h-full w-full object-cover object-center transition-transform duration-[6000ms] ease-out {{ $index === 0 ? 'scale-100' : 'scale-110' }}">
        </div>
    @endforeach

    <!-- Overlay Tint Pink Lembut agar Kartu & Teks Tetap Kontras -->
    <div class="absolute inset-0 bg-gradient-to-br from-pink-100/75 via-rose-50/65 to-pink-200/75 backdrop-blur-[2px]"></div>
</div>

<!-- Kontrol Indikator Slide (Pojok Kanan Bawah) -->
<div class="fixed bottom-4 right-4 z-20 flex items-center gap-1.5 rounded-full border border-pink-200/80 bg-white/85 px-3 py-1.5 shadow-md backdrop-blur-sm">
    <span class="mr-1 text-[10px] font-bold text-pink-500">🖼️ Slide</span>
    @foreach ($bgSlides as $index => $slide)
        <button type="button"
                onclick="goToBgSlide({{ $index }})"
                aria-label="Slide {{ $index + 1 }}"
                class="bg-dot h-2 cursor-pointer rounded-full transition-all duration-300 {{ $index === 0 ? 'w-5 bg-pink-500' : 'w-2 bg-pink-200 hover:bg-pink-400' }}">
        </button>
    @endforeach
</div>

<main class="relative z-10 mx-auto max-w-5xl space-y-6 px-4 py-6 sm:px-6">

    <!-- Notifikasi Sukses / Validasi Error -->
    @if (session('success'))
        <div id="flashAlert" class="flex items-center justify-between rounded-2xl border border-pink-300 bg-white/95 px-5 py-3.5 text-sm font-semibold text-pink-600 shadow-md shadow-pink-100">
            <div class="flex items-center gap-2.5">
                <span class="flex h-7 w-7 items-center justify-center rounded-full bg-pink-100 text-base">💖</span>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="cursor-pointer rounded-lg px-2 py-1 text-pink-400 transition hover:bg-pink-50 hover:text-pink-600">✕</button>
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-2xl border border-rose-300 bg-rose-50/95 px-5 py-4 text-sm text-rose-600 shadow-sm">
            <p class="mb-1 font-bold">⚠️ Periksa kembali input berikut:</p>
            <ul class="list-disc space-y-1 pl-5 text-xs sm:text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Hero Profil & Spotlight Kata-Kata -->
    <section class="rounded-3xl border border-pink-100 bg-white/95 p-6 shadow-xl shadow-pink-200/40 backdrop-blur-xs sm:p-8">
        <div class="flex flex-col items-center gap-6 md:flex-row md:items-center md:text-left">
            <!-- Avatar -->
            <div class="relative shrink-0">
                <div class="h-24 w-24 overflow-hidden rounded-full border-4 border-pink-400 p-1 shadow-md sm:h-28 sm:w-28">
                    <img src="{{ asset('rachel.jpeg') }}"
                         alt="Foto Rachel"
                         onerror="this.src='https://ui-avatars.com/api/?name=Rachel&background=fce7f3&color=db2777&size=256'"
                         class="h-full w-full rounded-full bg-pink-50 object-cover">
                </div>
                <span class="absolute -bottom-1 right-0 rounded-full border border-pink-200 bg-white px-2.5 py-0.5 text-[11px] font-bold text-pink-600 shadow-sm">
                    🎀 Rachel
                </span>
            </div>

            <!-- Info & Spotlight -->
            <div class="flex-1 text-center md:text-left">
                <div class="flex flex-wrap items-center justify-center gap-2 md:justify-start">
                    <span class="rounded-full bg-pink-50 px-3 py-1 text-xs font-bold text-pink-600">💖 Kelompok 2</span>
                    <span class="rounded-full bg-rose-50 px-3 py-1 text-xs font-bold text-rose-600">🌷 {{ $quotes->count() }} Koleksi Tersimpan</span>
                </div>

                <h1 class="font-cute mt-2 text-2xl font-bold text-[#d81b60] sm:text-3xl">
                    Ruang Kata-Kata Wisnu &amp; Rachel
                </h1>
                <p class="mt-1 text-xs text-gray-500 sm:text-sm">
                    Simpan, kelola, dan bagikan catatan penyemangat favorit dalam satu tempat.
                </p>

                <!-- Kotak Quote Acak -->
                <div class="mt-4 flex flex-col justify-between gap-3 rounded-2xl border border-pink-200/80 bg-gradient-to-r from-pink-50/80 to-rose-50/60 px-4 py-3.5 sm:flex-row sm:items-center">
                    <p id="moodQuote" class="text-sm font-semibold text-pink-700">
                        ✨ {{ $quotes->first()->kata_kata ?? 'Semoga harimu semanis permen kapas hari ini, Rachel!' }} ✨
                    </p>
                    <div class="flex shrink-0 items-center justify-center gap-2">
                        <button type="button" onclick="salinSpotlight(this)"
                                class="cursor-pointer rounded-full border border-pink-200 bg-white px-3.5 py-1.5 text-xs font-bold text-pink-600 transition hover:bg-pink-100">
                            📋 Salin
                        </button>
                        <button type="button" onclick="acakSemangat()"
                                class="btn-pink cursor-pointer rounded-full px-4 py-1.5 text-xs font-bold text-white transition">
                            🎲 Acak
                        </button>
                    </div>
                </div>
            </div>

            <!-- Navigasi Beranda -->
            <div class="shrink-0">
                <a href="/"
                   class="inline-flex items-center gap-1.5 rounded-full border border-pink-200 bg-white px-5 py-2.5 text-xs font-bold text-pink-600 transition hover:bg-pink-50">
                    🏠 Beranda
                </a>
            </div>
        </div>
    </section>

    <!-- Grid Utama CRUD: Kiri = CREATE, Kanan = READ / UPDATE / DELETE -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-start">

        <!-- KOLOM KIRI: FORM TAMBAH DATA (CREATE) -->
        <section class="rounded-3xl border border-pink-100 bg-white/95 p-6 shadow-lg shadow-pink-200/30 backdrop-blur-xs lg:sticky lg:top-6 lg:col-span-5">
            <div class="mb-4 flex items-center justify-between border-b border-pink-100 pb-3">
                <div>
                    <h2 class="font-cute text-lg font-bold text-[#d81b60]">💌 Tulis Kata-Kata</h2>
                    <p class="text-[11px] text-gray-400">Tambahkan pesan baru ke koleksi</p>
                </div>
                <span class="rounded-full bg-pink-50 px-2.5 py-1 text-[11px] font-bold text-pink-600">+ Baru</span>
            </div>

            <form action="{{ route('wisnu.store') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Pengirim -->
                <div>
                    <label for="createPengirim" class="mb-1.5 block text-xs font-bold uppercase tracking-wide text-pink-500">
                        Dari / Pengirim
                    </label>
                    <input type="text" id="createPengirim" name="pengirim" value="{{ old('pengirim', 'Wisnu') }}" required
                           placeholder="Nama pengirim..."
                           class="w-full rounded-xl border border-pink-200 bg-pink-50/30 px-4 py-2.5 text-sm text-gray-700 outline-none transition focus:border-pink-400 focus:bg-white focus:ring-2 focus:ring-pink-100">
                </div>

                <!-- Pilihan Kategori Interaktif -->
                <div>
                    <label class="mb-1.5 block text-xs font-bold uppercase tracking-wide text-pink-500">
                        Pilih Kategori / Vibe
                    </label>
                    <div class="grid grid-cols-2 gap-2">
                        @foreach ($categoryStyles as $catName => $style)
                            <label class="cursor-pointer">
                                <input type="radio" name="kategori" value="{{ $catName }}"
                                       {{ old('kategori', 'Semangat') === $catName ? 'checked' : '' }}
                                       class="peer sr-only" required>
                                <div class="flex items-center justify-center gap-1.5 rounded-xl border border-pink-200 bg-pink-50/20 px-3 py-2 text-xs font-bold text-gray-600 transition peer-checked:border-pink-500 peer-checked:bg-pink-500 peer-checked:text-white hover:bg-pink-50">
                                    <span>{{ $style['emoji'] }}</span>
                                    <span>{{ $catName }}</span>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Isi Kata-Kata -->
                <div>
                    <div class="mb-1.5 flex items-center justify-between">
                        <label for="createKata" class="text-xs font-bold uppercase tracking-wide text-pink-500">
                            Isi Kata-Kata
                        </label>
                        <span id="createCharCount" class="text-[11px] font-semibold text-gray-400">0 karakter</span>
                    </div>
                    <textarea id="createKata" name="kata_kata" rows="4" required
                              oninput="updateCharCount('createKata', 'createCharCount')"
                              placeholder="Tulis pesan manis atau penyemangat di sini..."
                              class="w-full rounded-xl border border-pink-200 bg-pink-50/30 px-4 py-2.5 text-sm text-gray-700 outline-none transition focus:border-pink-400 focus:bg-white focus:ring-2 focus:ring-pink-100">{{ old('kata_kata') }}</textarea>
                </div>

                <button type="submit"
                        class="btn-pink w-full cursor-pointer rounded-full py-3 text-sm font-bold text-white shadow-md shadow-pink-200 transition hover:opacity-95">
                    💖 Simpan ke Koleksi
                </button>
            </form>
        </section>

        <!-- KOLOM KANAN: DAFTAR KOLEKSI (READ, UPDATE, DELETE) -->
        <section class="rounded-3xl border border-pink-100 bg-white/95 p-6 shadow-lg shadow-pink-200/30 backdrop-blur-xs lg:col-span-7">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-2 border-b border-pink-100 pb-3">
                <div>
                    <h2 class="font-cute text-lg font-bold text-[#d81b60]">📖 Daftar Koleksi</h2>
                    <p class="text-[11px] text-gray-400">Menampilkan <span id="visibleCount">{{ $quotes->count() }}</span> dari {{ $quotes->count() }} pesan</p>
                </div>

                <!-- Pencarian Cepat -->
                <div class="relative w-full sm:w-56">
                    <input type="text" id="searchInput" oninput="filterQuotes()"
                           placeholder="🔍 Cari kata atau pengirim..."
                           class="w-full rounded-full border border-pink-200 bg-pink-50/30 px-4 py-1.5 text-xs text-gray-700 outline-none transition focus:border-pink-400 focus:bg-white">
                </div>
            </div>

            <!-- Tab Filter Kategori -->
            <div class="mb-5 flex flex-wrap gap-1.5">
                <button type="button" onclick="setCategoryFilter('ALL', this)"
                        class="filter-btn active cursor-pointer rounded-full bg-pink-500 px-3.5 py-1.5 text-xs font-bold text-white transition">
                    Semua ({{ $quotes->count() }})
                </button>
                @foreach ($categoryStyles as $catName => $style)
                    @php $countByCat = $quotes->where('kategori', $catName)->count(); @endphp
                    <button type="button" onclick="setCategoryFilter('{{ $catName }}', this)"
                            class="filter-btn cursor-pointer rounded-full border border-pink-200 bg-white px-3.5 py-1.5 text-xs font-bold text-gray-600 transition hover:bg-pink-50">
                        {{ $style['emoji'] }} {{ $catName }} ({{ $countByCat }})
                    </button>
                @endforeach
            </div>

            <!-- List Kartu Kata-Kata -->
            <div id="quotesContainer" class="space-y-4">
                @forelse ($quotes as $quote)
                    @php
                        $catStyle = $categoryStyles[$quote->kategori] ?? ['emoji' => '🌸', 'badge' => 'bg-pink-50 text-pink-600 border-pink-200'];
                    @endphp
                    <article class="quote-card group rounded-2xl border border-pink-100 bg-pink-50/30 p-5 transition hover:border-pink-300 hover:bg-white hover:shadow-md hover:shadow-pink-100/50"
                             data-category="{{ $quote->kategori }}"
                             data-search="{{ strtolower($quote->pengirim . ' ' . $quote->kata_kata . ' ' . $quote->kategori) }}">

                        <!-- Header Kartu -->
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-2">
                                <span class="inline-flex items-center gap-1 rounded-full border px-3 py-0.5 text-xs font-bold {{ $catStyle['badge'] }}">
                                    <span>{{ $catStyle['emoji'] }}</span>
                                    <span>{{ $quote->kategori }}</span>
                                </span>
                                <span class="text-xs font-bold text-gray-600">oleh {{ $quote->pengirim }}</span>
                            </div>
                            <span class="text-[11px] font-medium text-gray-400">
                                {{ $quote->created_at->format('d M Y, H:i') }}
                            </span>
                        </div>

                        <!-- Isi Kutipan -->
                        <p class="mt-3 whitespace-pre-line text-sm font-semibold leading-relaxed text-[#4a2c3a] sm:text-base">
                            “{{ $quote->kata_kata }}”
                        </p>

                        <!-- Aksi Kartu: Salin, Edit (UPDATE), Hapus (DELETE) -->
                        <div class="mt-4 flex flex-wrap items-center justify-between gap-2 border-t border-pink-100/80 pt-3">
                            <button type="button"
                                    onclick="salinTeks({{ $quote->id }}, this)"
                                    class="cursor-pointer rounded-full px-3 py-1 text-xs font-bold text-gray-400 transition hover:bg-pink-50 hover:text-pink-600">
                                📋 Salin Teks
                            </button>

                            <div class="flex items-center gap-2">
                                <button type="button"
                                        onclick="openEditModal({{ $quote->id }})"
                                        class="cursor-pointer rounded-full border border-pink-300 bg-white px-4 py-1.5 text-xs font-bold text-pink-600 transition hover:bg-pink-500 hover:text-white">
                                    ✏️ Edit
                                </button>

                                <button type="button"
                                        onclick="openDeleteModal({{ $quote->id }})"
                                        class="cursor-pointer rounded-full border border-rose-200 bg-white px-4 py-1.5 text-xs font-bold text-rose-500 transition hover:bg-rose-500 hover:text-white">
                                    🗑️ Hapus
                                </button>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="rounded-2xl border border-dashed border-pink-200 py-12 text-center">
                        <p class="text-2xl">💌</p>
                        <p class="mt-2 text-sm font-bold text-pink-500">Belum ada kata-kata tersimpan</p>
                        <p class="mt-1 text-xs text-gray-400">Gunakan formulir di samping untuk menulis pesan pertamamu.</p>
                    </div>
                @endforelse
            </div>

            <!-- State Kosong Saat Filter/Pencarian Tidak Ditemukan -->
            <div id="emptyFilterState" class="hidden rounded-2xl border border-dashed border-pink-200 py-10 text-center">
                <p class="text-sm font-bold text-pink-500">Tidak ada kata-kata yang cocok dengan pencarianmu.</p>
                <button type="button" onclick="resetFilter()"
                        class="mt-3 cursor-pointer rounded-full bg-pink-50 px-4 py-1.5 text-xs font-bold text-pink-600 hover:bg-pink-100">
                    Reset Filter
                </button>
            </div>
        </section>

    </div>
</main>

<!-- MODAL UPDATE (EDIT KATA-KATA) -->
<div id="editModal" onclick="handleBackdropClick(event, 'editModal')"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-pink-950/40 p-4 backdrop-blur-sm">
    <div class="w-full max-w-md rounded-3xl border border-pink-100 bg-white p-6 shadow-2xl sm:p-7">
        <div class="mb-4 flex items-center justify-between border-b border-pink-100 pb-3">
            <h3 class="font-cute text-lg font-bold text-[#d81b60]">✏️ Edit Kata-Kata</h3>
            <button type="button" onclick="closeModal('editModal')" class="cursor-pointer rounded-lg px-2 py-1 text-sm font-bold text-gray-400 hover:bg-pink-50 hover:text-pink-600">✕</button>
        </div>

        <form id="editForm" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="editPengirim" class="mb-1 block text-xs font-bold uppercase text-pink-500">Dari / Pengirim</label>
                <input type="text" id="editPengirim" name="pengirim" required
                       class="w-full rounded-xl border border-pink-200 px-4 py-2.5 text-sm outline-none focus:border-pink-400 focus:ring-2 focus:ring-pink-100">
            </div>

            <div>
                <label for="editKategori" class="mb-1 block text-xs font-bold uppercase text-pink-500">Kategori / Vibe</label>
                <select id="editKategori" name="kategori" required
                        class="w-full rounded-xl border border-pink-200 px-4 py-2.5 text-sm outline-none focus:border-pink-400 focus:ring-2 focus:ring-pink-100">
                    <option value="Semangat">✨ Semangat</option>
                    <option value="Romantis">💖 Romantis</option>
                    <option value="Good Vibes">🌷 Good Vibes</option>
                    <option value="Lucu">🎀 Lucu</option>
                </select>
            </div>

            <div>
                <div class="mb-1 flex items-center justify-between">
                    <label for="editKata" class="text-xs font-bold uppercase text-pink-500">Isi Kata-Kata</label>
                    <span id="editCharCount" class="text-[11px] font-semibold text-gray-400">0 karakter</span>
                </div>
                <textarea id="editKata" name="kata_kata" rows="4" required
                          oninput="updateCharCount('editKata', 'editCharCount')"
                          class="w-full rounded-xl border border-pink-200 px-4 py-2.5 text-sm outline-none focus:border-pink-400 focus:ring-2 focus:ring-pink-100"></textarea>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('editModal')"
                        class="cursor-pointer rounded-full border border-pink-200 px-5 py-2 text-xs font-bold text-gray-500 transition hover:bg-pink-50">
                    Batal
                </button>
                <button type="submit"
                        class="btn-pink cursor-pointer rounded-full px-6 py-2 text-xs font-bold text-white shadow-sm">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL DELETE (KONFIRMASI HAPUS) -->
<div id="deleteModal" onclick="handleBackdropClick(event, 'deleteModal')"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-pink-950/40 p-4 backdrop-blur-sm">
    <div class="w-full max-w-sm rounded-3xl border border-rose-100 bg-white p-6 text-center shadow-2xl">
        <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-rose-50 text-2xl">
            🗑️
        </div>
        <h3 class="font-cute text-lg font-bold text-gray-800">Hapus Kata-Kata Ini?</h3>
        <p id="deletePreview" class="mt-2 line-clamp-2 rounded-xl bg-rose-50/70 px-3 py-2 text-xs italic text-rose-600"></p>
        <p class="mt-2 text-xs text-gray-400">Data yang sudah dihapus tidak dapat dikembalikan.</p>

        <form id="deleteForm" method="POST" class="mt-5 flex justify-center gap-2">
            @csrf
            @method('DELETE')
            <button type="button" onclick="closeModal('deleteModal')"
                    class="cursor-pointer rounded-full border border-gray-200 px-5 py-2 text-xs font-bold text-gray-500 transition hover:bg-gray-50">
                Batal
            </button>
            <button type="submit"
                    class="cursor-pointer rounded-full bg-rose-500 px-5 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-rose-600">
                Ya, Hapus
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // === BACKGROUND SLIDESHOW ===
    const bgSlides = document.querySelectorAll('.bg-slide');
    const bgDots = document.querySelectorAll('.bg-dot');
    let currentBgIndex = 0;
    let bgSlideTimer = null;

    function goToBgSlide(index) {
        if (!bgSlides.length) return;
        currentBgIndex = (index + bgSlides.length) % bgSlides.length;

        bgSlides.forEach((slide, i) => {
            const img = slide.querySelector('.bg-slide-img');
            if (i === currentBgIndex) {
                slide.classList.remove('opacity-0');
                slide.classList.add('opacity-100');
                if (img) {
                    img.classList.remove('scale-110');
                    img.classList.add('scale-100');
                }
            } else {
                slide.classList.remove('opacity-100');
                slide.classList.add('opacity-0');
                if (img) {
                    img.classList.remove('scale-100');
                    img.classList.add('scale-110');
                }
            }
        });

        bgDots.forEach((dot, i) => {
            if (i === currentBgIndex) {
                dot.classList.remove('w-2', 'bg-pink-200');
                dot.classList.add('w-5', 'bg-pink-500');
            } else {
                dot.classList.remove('w-5', 'bg-pink-500');
                dot.classList.add('w-2', 'bg-pink-200');
            }
        });

        restartBgTimer();
    }

    function restartBgTimer() {
        if (bgSlideTimer) clearInterval(bgSlideTimer);
        if (bgSlides.length > 1) {
            bgSlideTimer = setInterval(() => {
                goToBgSlide(currentBgIndex + 1);
            }, 5000); // Berganti otomatis setiap 5 detik
        }
    }

    // === DATA & CRUD INTERAKSI ===
    @php
        $quotesPayload = $quotes->mapWithKeys(fn ($q) => [
            $q->id => [
                'id'         => $q->id,
                'pengirim'   => $q->pengirim,
                'kategori'   => $q->kategori,
                'kata_kata'  => $q->kata_kata,
                'update_url' => route('wisnu.update', $q->id),
                'delete_url' => route('wisnu.destroy', $q->id),
            ]
        ]);
    @endphp

    const quotesData = @json($quotesPayload);
    const allTexts = Object.values(quotesData).map(item => item.kata_kata);
    const fallbackQuotes = [
        'Semoga harimu semanis permen kapas hari ini, Rachel!',
        'Jangan lupa senyum hari ini, semangat terus ya!',
        'Kamu hebat, satu langkah kecil hari ini tetap berarti!'
    ];

    let lastIndex = 0;
    let activeCategory = 'ALL';

    document.addEventListener('DOMContentLoaded', () => {
        updateCharCount('createKata', 'createCharCount');
        restartBgTimer();
    });

    function updateCharCount(textareaId, counterId) {
        const el = document.getElementById(textareaId);
        const counter = document.getElementById(counterId);
        if (el && counter) {
            counter.textContent = el.value.length + ' karakter';
        }
    }

    function acakSemangat() {
        const sumber = allTexts.length > 0 ? allTexts : fallbackQuotes;
        let idx = Math.floor(Math.random() * sumber.length);
        if (sumber.length > 1 && idx === lastIndex) {
            idx = (idx + 1) % sumber.length;
        }
        lastIndex = idx;
        document.getElementById('moodQuote').textContent = '✨ ' + sumber[idx] + ' ✨';
    }

    function salinSpotlight(btn) {
        const raw = document.getElementById('moodQuote').textContent.replace(/^✨\s*|\s*✨$/g, '').trim();
        copyToClipboard(raw, btn, '📋 Salin');
    }

    function salinTeks(id, btn) {
        const item = quotesData[id];
        if (!item) return;
        copyToClipboard(item.kata_kata, btn, '📋 Salin Teks');
    }

    function copyToClipboard(text, btn, defaultLabel) {
        navigator.clipboard.writeText(text).then(() => {
            btn.textContent = '✓ Tersalin!';
            setTimeout(() => { btn.textContent = defaultLabel; }, 1500);
        });
    }

    // Filter Kategori & Pencarian (READ)
    function setCategoryFilter(category, btnEl) {
        activeCategory = category;
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.classList.remove('bg-pink-500', 'text-white', 'active');
            btn.classList.add('border', 'border-pink-200', 'bg-white', 'text-gray-600');
        });
        btnEl.classList.remove('border', 'border-pink-200', 'bg-white', 'text-gray-600');
        btnEl.classList.add('bg-pink-500', 'text-white', 'active');
        filterQuotes();
    }

    function filterQuotes() {
        const keyword = (document.getElementById('searchInput')?.value || '').toLowerCase().trim();
        const cards = document.querySelectorAll('.quote-card');
        let visible = 0;

        cards.forEach(card => {
            const matchCat = activeCategory === 'ALL' || card.dataset.category === activeCategory;
            const matchText = !keyword || card.dataset.search.includes(keyword);

            if (matchCat && matchText) {
                card.classList.remove('hidden');
                visible++;
            } else {
                card.classList.add('hidden');
            }
        });

        const countEl = document.getElementById('visibleCount');
        if (countEl) countEl.textContent = visible;

        const emptyFilter = document.getElementById('emptyFilterState');
        if (emptyFilter) {
            emptyFilter.classList.toggle('hidden', visible > 0 || cards.length === 0);
        }
    }

    function resetFilter() {
        document.getElementById('searchInput').value = '';
        const firstFilterBtn = document.querySelector('.filter-btn');
        if (firstFilterBtn) setCategoryFilter('ALL', firstFilterBtn);
    }

    // Modal Update & Delete
    function openEditModal(id) {
        const item = quotesData[id];
        if (!item) return;

        document.getElementById('editForm').action = item.update_url;
        document.getElementById('editPengirim').value = item.pengirim;
        document.getElementById('editKategori').value = item.kategori;
        document.getElementById('editKata').value = item.kata_kata;
        updateCharCount('editKata', 'editCharCount');

        openModal('editModal');
    }

    function openDeleteModal(id) {
        const item = quotesData[id];
        if (!item) return;

        document.getElementById('deleteForm').action = item.delete_url;
        document.getElementById('deletePreview').textContent = '“' + item.kata_kata + '”';

        openModal('deleteModal');
    }

    function openModal(modalId) {
        const modal = document.getElementById(modalId);
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeModal(modalId) {
        const modal = document.getElementById(modalId);
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function handleBackdropClick(event, modalId) {
        if (event.target.id === modalId) {
            closeModal(modalId);
        }
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeModal('editModal');
            closeModal('deleteModal');
        }
    });
</script>
@endpush