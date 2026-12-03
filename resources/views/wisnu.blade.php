@extends('layouts.wisnu_layout')

@section('title', 'Koleksi Kata-Kata — Wisnu & Rachel')

@section('content')
@php
    $categoryStyles = [
        'Semangat'   => [
            'emoji'  => '✨',
            'badge'  => 'bg-amber-50/90 text-amber-700 border-amber-200',
            'accent' => 'border-l-amber-400',
            'dot'    => 'bg-amber-400',
        ],
        'Romantis'   => [
            'emoji'  => '💖',
            'badge'  => 'bg-pink-50/90 text-pink-600 border-pink-200',
            'accent' => 'border-l-pink-500',
            'dot'    => 'bg-pink-500',
        ],
        'Good Vibes' => [
            'emoji'  => '🌷',
            'badge'  => 'bg-emerald-50/90 text-emerald-700 border-emerald-200',
            'accent' => 'border-l-emerald-400',
            'dot'    => 'bg-emerald-400',
        ],
        'Lucu'       => [
            'emoji'  => '🎀',
            'badge'  => 'bg-purple-50/90 text-purple-600 border-purple-200',
            'accent' => 'border-l-purple-400',
            'dot'    => 'bg-purple-400',
        ],
    ];

    $quickTemplates = [
        'Jangan lupa istirahat ya hari ini, kamu sudah hebat banget! ✨',
        'Semoga harimu semanis senyummu hari ini 💖',
        'Pelan-pelan aja, yang penting tetap jalan bareng 🌷',
        'Awas kebanyakan mikirin aku nanti lupa makan 🎀',
    ];

    $firstQuote = $quotes->first();

    // Daftar gambar background slideshow (letakkan foto tambahan di folder public/)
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

<style>
    .glass-panel {
        background: rgba(255, 255, 255, 0.88);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
    }
    .quote-fade {
        transition: opacity 0.28s ease, transform 0.28s ease;
    }
    .quote-fade.is-changing {
        opacity: 0;
        transform: translateY(4px);
    }
    @keyframes popModal {
        from { opacity: 0; transform: scale(0.95) translateY(8px); }
        to   { opacity: 1; transform: scale(1) translateY(0); }
    }
    .modal-pop {
        animation: popModal 0.22s ease-out forwards;
    }
    @keyframes floatHeart {
        0%   { opacity: 1; transform: translate(-50%, 0) scale(0.7); }
        100% { opacity: 0; transform: translate(var(--tx), -70px) scale(1.25); }
    }
    .heart-burst {
        position: fixed;
        pointer-events: none;
        z-index: 60;
        font-size: 1.1rem;
        animation: floatHeart 0.9s ease-out forwards;
    }
</style>

<!-- BACKGROUND SLIDESHOW LAYER (TIDAK DIUBAH) -->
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

<!-- Kontrol Indikator Slide (Pojok Kanan Bawah - TIDAK DIUBAH) -->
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

<!-- Pemutar Musik Latar (Sumber dimuat via Blob agar bisa skip bebas di php artisan serve) -->
<audio id="bgMusic" loop preload="auto"></audio>

<!-- Mini Music Player: Mundur, Play/Pause, Maju, Durasi & Slider -->
<div id="musicPlayerWidget"
     class="fixed bottom-14 left-4 z-20 flex items-center gap-2 rounded-2xl border border-pink-200/90 bg-white/92 px-3 py-2 shadow-lg shadow-pink-200/40 backdrop-blur-md sm:bottom-4">
    <div class="flex shrink-0 items-center gap-1">
        <button type="button" onclick="skipMusic(-10)" title="Mundur 10 detik"
                class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-full border border-pink-200 bg-pink-50/80 text-[10px] font-bold text-pink-600 transition hover:bg-pink-100 active:scale-95">
            ⏪
        </button>
        <button type="button" id="musicToggleBtn" onclick="toggleMusic()" title="Putar / Jeda Lagu"
                class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-full bg-gradient-to-br from-pink-500 to-rose-500 text-sm text-white shadow-sm transition hover:brightness-105 active:scale-95">
            <span id="musicIcon" class="inline-block">🎵</span>
        </button>
        <button type="button" onclick="skipMusic(10)" title="Maju 10 detik"
                class="flex h-7 w-7 cursor-pointer items-center justify-center rounded-full border border-pink-200 bg-pink-50/80 text-[10px] font-bold text-pink-600 transition hover:bg-pink-100 active:scale-95">
            ⏩
        </button>
    </div>

    <div class="w-28 sm:w-40">
        <div class="flex items-center justify-between gap-2 text-[10px] font-bold">
            <span id="musicLabel" class="truncate text-pink-600">Putar Lagu</span>
            <span class="shrink-0 font-mono text-gray-500">
                <span id="musicCurrentTime">0:00</span> / <span id="musicDuration">0:00</span>
            </span>
        </div>
        <input type="range" id="musicSeek" min="0" max="100" value="0" step="0.1"
               aria-label="Progres lagu"
               class="mt-1 h-1.5 w-full cursor-pointer rounded-full bg-pink-100 accent-pink-500">
    </div>
</div>

<!-- Toast Notifikasi Melayang (Copy / Sorot / Audio) -->
<div id="toastNotice"
     class="pointer-events-none fixed bottom-28 left-1/2 z-50 -translate-x-1/2 translate-y-4 whitespace-nowrap rounded-full border border-pink-200 bg-white/95 px-5 py-2.5 text-xs font-bold text-pink-600 opacity-0 shadow-lg shadow-pink-200/50 backdrop-blur-md transition-all duration-300 sm:bottom-20">
</div>

<main class="relative z-10 mx-auto max-w-5xl space-y-6 px-4 py-4 pb-28 sm:px-6 sm:py-6 sm:pb-24">

    <!-- Top Navigation Bar Ringkas -->
    <nav class="glass-panel flex flex-wrap items-center justify-between gap-3 rounded-full border border-white/90 px-4 py-2.5 shadow-md shadow-pink-200/30">
        <div class="flex items-center gap-2.5">
            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-gradient-to-br from-pink-400 to-rose-500 text-sm text-white shadow-sm">
                💌
            </span>
            <div class="leading-tight">
                <p class="font-cute text-sm font-bold text-[#d81b60]">Wisnu &amp; Rachel</p>
                <p id="greetingBadge" class="text-[11px] font-semibold text-gray-500">Selamat datang di Ruang Kata-Kata</p>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <a href="#formTulis"
               class="hidden items-center gap-1 rounded-full border border-pink-100 bg-pink-50/90 px-3 py-1.5 text-[11px] font-bold text-pink-600 transition hover:bg-pink-100 sm:inline-flex">
                <span>✍️</span>
                <span>Tulis Pesan</span>
            </a>
            <a href="/"
               class="inline-flex items-center gap-1.5 rounded-full border border-pink-200 bg-white px-4 py-1.5 text-xs font-bold text-pink-600 shadow-sm transition hover:-translate-y-0.5 hover:bg-pink-50">
                <span>🏠</span>
                <span>Beranda</span>
            </a>
        </div>
    </nav>

    <!-- Notifikasi Sukses / Validasi Error -->
    @if (session('success'))
        <div id="flashAlert" class="glass-panel flex items-center justify-between rounded-2xl border border-pink-300 px-5 py-3.5 text-sm font-semibold text-pink-600 shadow-lg shadow-pink-200/40 transition-opacity duration-500">
            <div class="flex items-center gap-3">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-pink-100 to-rose-100 text-base">💖</span>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()"
                    class="cursor-pointer rounded-full px-2.5 py-1 text-pink-400 transition hover:bg-pink-50 hover:text-pink-600">
                ✕
            </button>
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-2xl border border-rose-300 bg-rose-50/95 px-5 py-4 text-sm text-rose-600 shadow-md backdrop-blur-sm">
            <p class="mb-1.5 font-bold">⚠️ Periksa kembali input berikut:</p>
            <ul class="list-disc space-y-1 pl-5 text-xs sm:text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- HERO BENTO: Kiri = Profil & Spotlight, Kanan = Video Momen 9:16 -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-stretch">

        <!-- Hero Profil & Spotlight Kata-Kata -->
        <section class="glass-panel relative flex flex-col justify-between overflow-hidden rounded-[2rem] border border-white/90 p-6 shadow-xl shadow-pink-200/40 sm:p-8 lg:col-span-8">
            <!-- Ornamen Gradien Halus di Sudut -->
            <div class="pointer-events-none absolute -right-12 -top-12 h-44 w-44 rounded-full bg-pink-200/40 blur-2xl"></div>
            <div class="pointer-events-none absolute -bottom-12 -left-12 h-40 w-40 rounded-full bg-rose-200/35 blur-2xl"></div>

            <div class="relative flex flex-col items-center gap-5 sm:flex-row sm:items-center">
                <!-- Avatar dengan Ring Gradien -->
                <div class="relative shrink-0">
                    <div class="rounded-full bg-gradient-to-tr from-pink-500 via-rose-400 to-fuchsia-400 p-1 shadow-lg shadow-pink-300/50">
                        <div class="h-24 w-24 overflow-hidden rounded-full border-2 border-white bg-pink-50 sm:h-28 sm:w-28">
                            <img src="{{ asset('rachel.jpeg') }}"
                                 alt="Foto Rachel"
                                 onerror="this.src='https://ui-avatars.com/api/?name=Rachel&background=fce7f3&color=db2777&size=256'"
                                 class="h-full w-full object-cover transition duration-500 hover:scale-105">
                        </div>
                    </div>
                    <span class="absolute -bottom-1.5 left-1/2 -translate-x-1/2 whitespace-nowrap rounded-full border border-pink-200 bg-white px-3 py-0.5 text-[11px] font-bold text-pink-600 shadow-sm">
                        🎀 Rachel
                    </span>
                </div>

                <!-- Judul & Badge -->
                <div class="w-full flex-1 text-center sm:text-left">
                    <div class="flex flex-wrap items-center justify-center gap-2 sm:justify-start">
                        <span class="inline-flex items-center gap-1 rounded-full border border-pink-200/70 bg-pink-50/90 px-3 py-1 text-xs font-bold text-pink-600">
                            💖 Kelompok 2
                        </span>
                        <span class="inline-flex items-center gap-1 rounded-full border border-rose-200/70 bg-rose-50/90 px-3 py-1 text-xs font-bold text-rose-500">
                            🌷 {{ $quotes->count() }} Koleksi
                        </span>
                        <span class="inline-flex items-center gap-1 rounded-full border border-amber-200/70 bg-amber-50/90 px-3 py-1 text-xs font-bold text-amber-600">
                            ✨ {{ $quotes->pluck('kategori')->unique()->count() }} Vibe
                        </span>
                    </div>

                    <h1 class="font-cute mt-2.5 text-2xl font-bold tracking-tight text-[#d81b60] sm:text-3xl">
                        Ruang Kata-Kata Wisnu &amp; Rachel
                    </h1>
                    <p class="mt-1 text-xs leading-relaxed text-gray-500 sm:text-sm">
                        Simpan, kelola, dan bagikan catatan penyemangat favorit dalam satu tempat penuh kenangan.
                    </p>
                </div>
            </div>

            <!-- Kotak Spotlight Quote -->
            <div class="relative mt-6 overflow-hidden rounded-2xl border border-pink-200/90 bg-gradient-to-r from-pink-50/90 via-white/95 to-rose-50/90 p-4 shadow-inner sm:p-5">
                <span class="pointer-events-none absolute -top-2 left-3 select-none font-serif text-5xl leading-none text-pink-200/80">“</span>

                <div class="relative z-10 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                    <div class="min-w-0 flex-1 pl-4 text-left">
                        <p id="moodQuote" class="quote-fade text-sm font-bold leading-relaxed text-pink-700 sm:text-[15px]">
                            ✨ {{ $firstQuote->kata_kata ?? 'Semoga harimu semanis permen kapas hari ini, Rachel!' }} ✨
                        </p>
                        <p id="moodMeta" class="mt-1.5 text-[11px] font-semibold text-pink-400">
                            @if ($firstQuote)
                                — {{ $firstQuote->pengirim }} • {{ $firstQuote->kategori }}
                            @else
                                — Wisnu • Penyemangat Harian
                            @endif
                        </p>
                    </div>

                    <div class="flex shrink-0 items-center justify-center gap-2 sm:flex-col sm:items-stretch lg:flex-row lg:items-center">
                        <button type="button" onclick="salinSpotlight(this)"
                                class="cursor-pointer rounded-full border border-pink-200 bg-white px-3.5 py-2 text-xs font-bold text-pink-600 shadow-sm transition hover:bg-pink-50 active:scale-95">
                            📋 Salin
                        </button>
                        <button type="button" onclick="acakSemangat(event)"
                                class="btn-pink cursor-pointer rounded-full px-4 py-2 text-xs font-bold text-white transition active:scale-95">
                            🌹 Kirim Semangat
                        </button>
                    </div>
                </div>
            </div>

            <!-- Statistik Ringkas Kategori -->
            <div class="relative mt-5 grid grid-cols-2 gap-2.5 sm:grid-cols-4">
                @foreach ($categoryStyles as $catName => $style)
                    <div class="flex items-center justify-between rounded-xl border border-pink-100/90 bg-white/75 px-3 py-2 shadow-sm">
                        <span class="flex items-center gap-1.5 text-xs font-bold text-gray-600">
                            <span>{{ $style['emoji'] }}</span>
                            <span class="truncate">{{ $catName }}</span>
                        </span>
                        <span class="rounded-full bg-pink-50 px-2 py-0.5 text-[11px] font-bold text-pink-600">
                            {{ $quotes->where('kategori', $catName)->count() }}
                        </span>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- KARTU VIDEO MOMEN SPESIAL (RASIO 9:16) -->
        <section id="videoCardWidget"
                 class="glass-panel flex flex-col items-center justify-between rounded-[2rem] border border-white/90 p-5 shadow-xl shadow-pink-200/40 lg:col-span-4">
            <div class="mb-3 flex w-full items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="flex h-7 w-7 items-center justify-center rounded-xl bg-pink-100 text-sm">🎬</span>
                    <div class="leading-tight">
                        <h2 class="font-cute text-sm font-bold text-[#d81b60]">Video Momen</h2>
                        <p class="text-[10px] font-semibold text-gray-400">Rasio Vertikal 9:16</p>
                    </div>
                </div>
                <span class="rounded-full border border-pink-200 bg-pink-50 px-2.5 py-0.5 text-[10px] font-bold text-pink-600">
                    9:16
                </span>
            </div>

            <!-- Bingkai Video 9:16 -->
            <div class="relative w-full max-w-[230px] overflow-hidden rounded-[1.5rem] border-4 border-white bg-pink-100 shadow-lg shadow-pink-300/40 sm:max-w-[250px] lg:max-w-[215px]">
                <div class="relative aspect-[9/16] w-full bg-gradient-to-b from-pink-200 via-rose-100 to-pink-200">
                    <video id="momentVideo"
                           class="h-full w-full object-cover"
                           poster="{{ asset('rachel.jpeg') }}"
                           playsinline
                           loop
                           muted
                           controls
                           preload="metadata">
                        <source src="{{ asset('video.mov') }}">
                    </video>

                    <!-- Fallback jika file public/video.mp4 belum tersedia -->
                    <div id="videoFallback"
                         class="absolute inset-0 hidden flex-col items-center justify-center bg-gradient-to-br from-pink-100/95 via-rose-50/95 to-pink-200/95 p-4 text-center">
                        <span class="mb-2 flex h-12 w-12 items-center justify-center rounded-full bg-white text-2xl shadow-sm">🎥</span>
                        <p class="font-cute text-xs font-bold text-pink-600">Video Belum Dipasang</p>
                        <p class="mt-1 text-[10px] leading-relaxed text-gray-500">
                            Simpan video vertikal 9:16 kamu di folder <code class="rounded bg-white px-1 py-0.5 font-bold text-pink-600">public/video.mp4</code>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Kontrol Cepat Video -->
            <div class="mt-3 flex w-full max-w-[250px] items-center justify-center gap-2 lg:max-w-full">
                <button type="button" id="videoPlayBtn" onclick="toggleMomentVideo()"
                        class="btn-pink flex-1 cursor-pointer rounded-full px-3.5 py-1.5 text-xs font-bold text-white transition active:scale-95">
                    ▶️ Putar Video
                </button>
                <button type="button" id="videoMuteBtn" onclick="toggleMomentVideoMute()" title="Suara Video"
                        class="cursor-pointer rounded-full border border-pink-200 bg-white px-3 py-1.5 text-xs font-bold text-pink-600 shadow-sm transition hover:bg-pink-50 active:scale-95">
                    🔇 Bisu
                </button>
            </div>
        </section>

    </div>

    <!-- Grid Utama CRUD: Kiri = CREATE, Kanan = READ / UPDATE / DELETE -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-start">

        <!-- KOLOM KIRI: FORM TAMBAH DATA (CREATE) -->
        <section id="formTulis" class="glass-panel rounded-[2rem] border border-white/90 p-6 shadow-lg shadow-pink-200/35 lg:sticky lg:top-6 lg:col-span-5">
            <div class="mb-4 flex items-center justify-between border-b border-pink-100 pb-3.5">
                <div class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-2xl bg-pink-100/80 text-lg">💌</span>
                    <div>
                        <h2 class="font-cute text-lg font-bold text-[#d81b60]">Tulis Kata-Kata</h2>
                        <p class="text-[11px] font-medium text-gray-400">Tambahkan pesan baru ke database</p>
                    </div>
                </div>
                <span class="rounded-full border border-pink-200 bg-pink-50 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-pink-600">
                    Create
                </span>
            </div>

            <form action="{{ route('wisnu.store') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Pengirim -->
                <div>
                    <label for="createPengirim" class="mb-1.5 block text-xs font-bold uppercase tracking-wide text-pink-500">
                        Dari / Pengirim
                    </label>
                    <div class="relative">
                        <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-sm opacity-75">✍️</span>
                        <input type="text" id="createPengirim" name="pengirim" maxlength="50"
                               value="{{ old('pengirim', 'Wisnu') }}" required
                               placeholder="Nama pengirim..."
                               class="w-full rounded-xl border border-pink-200/90 bg-white/80 py-2.5 pl-10 pr-4 text-sm font-medium text-gray-700 outline-none transition focus:border-pink-400 focus:bg-white focus:ring-2 focus:ring-pink-100">
                    </div>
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
                                <div class="flex items-center justify-center gap-1.5 rounded-xl border border-pink-200/80 bg-white/75 px-3 py-2.5 text-xs font-bold text-gray-600 transition-all hover:border-pink-300 hover:bg-pink-50/80 peer-checked:border-pink-500 peer-checked:bg-gradient-to-r peer-checked:from-pink-500 peer-checked:to-rose-500 peer-checked:text-white peer-checked:shadow-md peer-checked:shadow-pink-200">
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
                        <span id="createCharCount" class="text-[11px] font-bold text-gray-400">0 / 500</span>
                    </div>
                    <textarea id="createKata" name="kata_kata" rows="4" maxlength="500" required
                              oninput="updateCharCount('createKata', 'createCharCount')"
                              placeholder="Tulis pesan manis atau penyemangat di sini..."
                              class="w-full rounded-xl border border-pink-200/90 bg-white/80 px-4 py-3 text-sm leading-relaxed text-gray-700 outline-none transition focus:border-pink-400 focus:bg-white focus:ring-2 focus:ring-pink-100">{{ old('kata_kata') }}</textarea>

                    <!-- Chip Inspirasi Cepat -->
                    <div class="mt-2">
                        <p class="mb-1.5 text-[10px] font-bold uppercase tracking-wider text-gray-400">✨ Inspirasi Cepat (klik untuk pakai):</p>
                        <div class="flex flex-wrap gap-1.5">
                            @foreach ($quickTemplates as $idx => $tpl)
                                <button type="button"
                                        onclick="pakaiTemplate(@js($tpl))"
                                        class="cursor-pointer rounded-full border border-pink-200/80 bg-pink-50/70 px-2.5 py-1 text-[11px] font-semibold text-pink-600 transition hover:border-pink-400 hover:bg-pink-100">
                                    Ide #{{ $idx + 1 }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>

                <button type="submit"
                        class="btn-pink flex w-full cursor-pointer items-center justify-center gap-2 rounded-full py-3 text-sm font-bold text-white transition active:scale-[0.98]">
                    <span>💖</span>
                    <span>Simpan ke Koleksi</span>
                </button>
            </form>
        </section>

        <!-- KOLOM KANAN: DAFTAR KOLEKSI (READ, UPDATE, DELETE) -->
        <section class="glass-panel rounded-[2rem] border border-white/90 p-6 shadow-lg shadow-pink-200/35 lg:col-span-7">
            <div class="mb-4 flex flex-col gap-3 border-b border-pink-100 pb-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-2xl bg-rose-100/80 text-lg">📖</span>
                    <div>
                        <h2 class="font-cute text-lg font-bold text-[#d81b60]">Daftar Koleksi</h2>
                        <p class="text-[11px] font-medium text-gray-400">
                            Menampilkan <span id="visibleCount" class="font-bold text-pink-600">{{ $quotes->count() }}</span> dari {{ $quotes->count() }} pesan
                        </p>
                    </div>
                </div>

                <!-- Pencarian & Urutan -->
                <div class="flex flex-wrap items-center gap-2">
                    <div class="relative flex-1 sm:w-44 sm:flex-none">
                        <input type="text" id="searchInput" oninput="filterQuotes()"
                               placeholder="🔍 Cari kata..."
                               class="w-full rounded-full border border-pink-200 bg-white/85 px-3.5 py-1.5 text-xs text-gray-700 outline-none transition focus:border-pink-400 focus:bg-white focus:ring-2 focus:ring-pink-100">
                    </div>

                    <select id="sortSelect" onchange="sortQuotes()"
                            aria-label="Urutkan koleksi"
                            class="cursor-pointer rounded-full border border-pink-200 bg-white/85 px-3 py-1.5 text-xs font-bold text-pink-600 outline-none transition focus:border-pink-400">
                        <option value="newest">Terbaru</option>
                        <option value="oldest">Terlama</option>
                    </select>
                </div>
            </div>

            <!-- Tab Filter Kategori -->
            <div class="mb-5 flex flex-wrap gap-1.5">
                <button type="button" onclick="setCategoryFilter('ALL', this)"
                        class="filter-btn active cursor-pointer rounded-full bg-gradient-to-r from-pink-500 to-rose-500 px-3.5 py-1.5 text-xs font-bold text-white shadow-sm shadow-pink-200 transition">
                    Semua ({{ $quotes->count() }})
                </button>
                @foreach ($categoryStyles as $catName => $style)
                    @php $countByCat = $quotes->where('kategori', $catName)->count(); @endphp
                    <button type="button" onclick="setCategoryFilter(@js($catName), this)"
                            class="filter-btn cursor-pointer rounded-full border border-pink-200/80 bg-white/80 px-3.5 py-1.5 text-xs font-bold text-gray-600 transition hover:border-pink-300 hover:bg-pink-50">
                        {{ $style['emoji'] }} {{ $catName }} ({{ $countByCat }})
                    </button>
                @endforeach
            </div>

            <!-- List Kartu Kata-Kata -->
            <div id="quotesContainer" class="space-y-4">
                @forelse ($quotes as $quote)
                    @php
                        $catStyle = $categoryStyles[$quote->kategori] ?? [
                            'emoji'  => '🌸',
                            'badge'  => 'bg-pink-50 text-pink-600 border-pink-200',
                            'accent' => 'border-l-pink-400',
                            'dot'    => 'bg-pink-400',
                        ];
                    @endphp
                    <article class="quote-card group rounded-2xl border border-pink-100/90 border-l-4 {{ $catStyle['accent'] }} bg-white/85 p-5 shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:border-pink-200 hover:bg-white hover:shadow-md hover:shadow-pink-200/40"
                             data-id="{{ $quote->id }}"
                             data-timestamp="{{ $quote->created_at->timestamp }}"
                             data-category="{{ $quote->kategori }}"
                             data-search="{{ mb_strtolower($quote->pengirim . ' ' . $quote->kata_kata . ' ' . $quote->kategori) }}">

                        <!-- Header Kartu -->
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-2">
                                <span class="inline-flex items-center gap-1 rounded-full border px-3 py-0.5 text-xs font-bold {{ $catStyle['badge'] }}">
                                    <span>{{ $catStyle['emoji'] }}</span>
                                    <span>{{ $quote->kategori }}</span>
                                </span>
                                <span class="text-xs font-bold text-gray-600">oleh {{ $quote->pengirim }}</span>
                            </div>
                            <span class="rounded-full bg-gray-50 px-2.5 py-0.5 text-[11px] font-semibold text-gray-400">
                                🕒 {{ $quote->created_at->format('d M Y, H:i') }}
                            </span>
                        </div>

                        <!-- Isi Kutipan -->
                        <p class="mt-3.5 whitespace-pre-line text-sm font-semibold leading-relaxed text-[#4a2c3a] sm:text-[15px]">
                            “{{ $quote->kata_kata }}”
                        </p>

                        <!-- Aksi Kartu: Sorot, Salin, Edit (UPDATE), Hapus (DELETE) -->
                        <div class="mt-4 flex flex-wrap items-center justify-between gap-2 border-t border-pink-100/70 pt-3">
                            <div class="flex items-center gap-1.5">
                                <button type="button"
                                        onclick="sorotKeAtas({{ $quote->id }})"
                                        title="Tampilkan di kotak spotlight atas"
                                        class="cursor-pointer rounded-full px-3 py-1 text-xs font-bold text-pink-500 transition hover:bg-pink-50">
                                    ✨ Sorot
                                </button>
                                <button type="button"
                                        onclick="salinTeks({{ $quote->id }}, this)"
                                        class="cursor-pointer rounded-full px-3 py-1 text-xs font-bold text-gray-500 transition hover:bg-pink-50 hover:text-pink-600">
                                    📋 Salin
                                </button>
                            </div>

                            <div class="flex items-center gap-2">
                                <button type="button"
                                        onclick="openEditModal({{ $quote->id }})"
                                        class="cursor-pointer rounded-full border border-pink-200 bg-pink-50/50 px-3.5 py-1.5 text-xs font-bold text-pink-600 transition hover:border-pink-500 hover:bg-pink-500 hover:text-white">
                                    ✏️ Edit
                                </button>

                                <button type="button"
                                        onclick="openDeleteModal({{ $quote->id }})"
                                        class="cursor-pointer rounded-full border border-rose-200 bg-rose-50/50 px-3.5 py-1.5 text-xs font-bold text-rose-500 transition hover:border-rose-500 hover:bg-rose-500 hover:text-white">
                                    🗑️ Hapus
                                </button>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="rounded-2xl border-2 border-dashed border-pink-200 bg-pink-50/30 py-14 text-center">
                        <p class="text-3xl">💌</p>
                        <p class="mt-2.5 text-sm font-bold text-pink-500">Belum ada kata-kata tersimpan</p>
                        <p class="mt-1 text-xs text-gray-400">Gunakan formulir di samping untuk menulis pesan pertamamu.</p>
                    </div>
                @endforelse
            </div>

            <!-- State Kosong Saat Filter/Pencarian Tidak Ditemukan -->
            <div id="emptyFilterState" class="hidden rounded-2xl border-2 border-dashed border-pink-200 bg-pink-50/30 py-10 text-center">
                <p class="text-2xl">🔍</p>
                <p class="mt-2 text-sm font-bold text-pink-500">Tidak ada kata-kata yang cocok dengan pencarianmu.</p>
                <button type="button" onclick="resetFilter()"
                        class="mt-3 cursor-pointer rounded-full bg-pink-500 px-4 py-1.5 text-xs font-bold text-white shadow-sm transition hover:bg-pink-600">
                    Reset Filter
                </button>
            </div>
        </section>

    </div>
</main>

<!-- MODAL UPDATE (EDIT KATA-KATA) -->
<div id="editModal" onclick="handleBackdropClick(event, 'editModal')"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-pink-950/45 p-4 backdrop-blur-sm">
    <div class="modal-pop w-full max-w-md rounded-3xl border border-pink-100 bg-white p-6 shadow-2xl sm:p-7">
        <div class="mb-4 flex items-center justify-between border-b border-pink-100 pb-3">
            <div class="flex items-center gap-2">
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-pink-100 text-sm">✏️</span>
                <h3 class="font-cute text-lg font-bold text-[#d81b60]">Edit Kata-Kata</h3>
            </div>
            <button type="button" onclick="closeModal('editModal')"
                    class="cursor-pointer rounded-full px-2.5 py-1 text-sm font-bold text-gray-400 transition hover:bg-pink-50 hover:text-pink-600">
                ✕
            </button>
        </div>

        <form id="editForm" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="editPengirim" class="mb-1 block text-xs font-bold uppercase text-pink-500">Dari / Pengirim</label>
                <input type="text" id="editPengirim" name="pengirim" maxlength="50" required
                       class="w-full rounded-xl border border-pink-200 px-4 py-2.5 text-sm outline-none focus:border-pink-400 focus:ring-2 focus:ring-pink-100">
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-bold uppercase text-pink-500">Kategori / Vibe</label>
                <div class="grid grid-cols-2 gap-2">
                    @foreach ($categoryStyles as $catName => $style)
                        <label class="cursor-pointer">
                            <input type="radio" name="kategori" value="{{ $catName }}"
                                   class="edit-cat-radio peer sr-only" required>
                            <div class="flex items-center justify-center gap-1.5 rounded-xl border border-pink-200 bg-pink-50/30 px-3 py-2 text-xs font-bold text-gray-600 transition peer-checked:border-pink-500 peer-checked:bg-pink-500 peer-checked:text-white">
                                <span>{{ $style['emoji'] }}</span>
                                <span>{{ $catName }}</span>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            <div>
                <div class="mb-1 flex items-center justify-between">
                    <label for="editKata" class="text-xs font-bold uppercase text-pink-500">Isi Kata-Kata</label>
                    <span id="editCharCount" class="text-[11px] font-bold text-gray-400">0 / 500</span>
                </div>
                <textarea id="editKata" name="kata_kata" rows="4" maxlength="500" required
                          oninput="updateCharCount('editKata', 'editCharCount')"
                          class="w-full rounded-xl border border-pink-200 px-4 py-2.5 text-sm leading-relaxed outline-none focus:border-pink-400 focus:ring-2 focus:ring-pink-100"></textarea>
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
     class="fixed inset-0 z-50 hidden items-center justify-center bg-pink-950/45 p-4 backdrop-blur-sm">
    <div class="modal-pop w-full max-w-sm rounded-3xl border border-rose-100 bg-white p-6 text-center shadow-2xl">
        <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-full bg-rose-50 text-2xl shadow-inner">
            🗑️
        </div>
        <h3 class="font-cute text-lg font-bold text-gray-800">Hapus Kata-Kata Ini?</h3>
        <p id="deletePreview" class="mt-2.5 line-clamp-3 rounded-2xl border border-rose-100 bg-rose-50/70 px-3.5 py-2.5 text-xs font-medium italic text-rose-600"></p>
        <p class="mt-2 text-xs text-gray-400">Data yang sudah dihapus tidak dapat dikembalikan.</p>

        <form id="deleteForm" method="POST" class="mt-5 flex justify-center gap-2.5">
            @csrf
            @method('DELETE')
            <button type="button" onclick="closeModal('deleteModal')"
                    class="cursor-pointer rounded-full border border-gray-200 px-5 py-2 text-xs font-bold text-gray-500 transition hover:bg-gray-50">
                Batal
            </button>
            <button type="submit"
                    class="cursor-pointer rounded-full bg-gradient-to-r from-rose-500 to-pink-600 px-5 py-2 text-xs font-bold text-white shadow-sm transition hover:brightness-105">
                Ya, Hapus
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // === BACKGROUND SLIDESHOW (TIDAK DIUBAH) ===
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
            }, 5000);
        }
    }

    // === KONTROL MUSIK LATAR (BLOB PRELOAD + SKIP MAJU/MUNDUR + SLIDER) ===
    const musicUrl = @json(asset('lagu.mp3'));
    const bgMusic = document.getElementById('bgMusic');
    const musicIcon = document.getElementById('musicIcon');
    const musicLabel = document.getElementById('musicLabel');
    const musicCurrentTime = document.getElementById('musicCurrentTime');
    const musicDuration = document.getElementById('musicDuration');
    const musicSeek = document.getElementById('musicSeek');

    let isSeeking = false;
    let audioReadyPromise = null;

    function formatTime(seconds) {
        if (!isFinite(seconds) || seconds < 0) return '0:00';
        const mins = Math.floor(seconds / 60);
        const secs = Math.floor(seconds % 60);
        return mins + ':' + (secs < 10 ? '0' : '') + secs;
    }

    function syncMusicDuration() {
        if (bgMusic && musicDuration && isFinite(bgMusic.duration)) {
            musicDuration.textContent = formatTime(bgMusic.duration);
        }
    }

    function syncSeekUI(seconds) {
        if (musicCurrentTime) {
            musicCurrentTime.textContent = formatTime(seconds);
        }
        if (musicSeek && bgMusic && isFinite(bgMusic.duration) && bgMusic.duration > 0) {
            musicSeek.value = (seconds / bgMusic.duration) * 100;
        }
    }

    function updateMusicUI(playing) {
        if (!musicIcon || !musicLabel) return;
        if (playing) {
            musicIcon.textContent = '💿';
            musicIcon.classList.add('animate-spin');
            musicLabel.textContent = 'Sedang Diputar';
        } else {
            musicIcon.textContent = '🎵';
            musicIcon.classList.remove('animate-spin');
            musicLabel.textContent = 'Putar Lagu';
        }
    }

    // Muat MP3 menjadi Blob lokal agar bisa skip & geser slider tanpa reset di php artisan serve
    function prepareAudio() {
        if (audioReadyPromise) return audioReadyPromise;

        audioReadyPromise = fetch(musicUrl)
            .then(response => {
                if (!response.ok) throw new Error('File lagu tidak ditemukan');
                return response.blob();
            })
            .then(blob => {
                const blobUrl = URL.createObjectURL(blob);
                bgMusic.src = blobUrl;
                bgMusic.load();

                return new Promise(resolve => {
                    const done = () => {
                        syncMusicDuration();
                        resolve(true);
                    };
                    if (bgMusic.readyState >= 1) {
                        done();
                    } else {
                        bgMusic.addEventListener('loadedmetadata', done, { once: true });
                        bgMusic.addEventListener('error', () => resolve(false), { once: true });
                    }
                });
            })
            .catch(() => {
                bgMusic.src = musicUrl;
                bgMusic.load();
                return false;
            });

        return audioReadyPromise;
    }

    if (bgMusic) {
        bgMusic.volume = 0.4;

        // Sinkronisasi UI otomatis dengan status asli elemen <audio>
        bgMusic.addEventListener('play', () => updateMusicUI(true));
        bgMusic.addEventListener('pause', () => updateMusicUI(false));
        bgMusic.addEventListener('loadedmetadata', syncMusicDuration);
        bgMusic.addEventListener('durationchange', syncMusicDuration);

        bgMusic.addEventListener('timeupdate', () => {
            if (isSeeking) return;
            syncSeekUI(bgMusic.currentTime);
        });
    }

    if (musicSeek && bgMusic) {
        ['pointerdown', 'mousedown', 'touchstart'].forEach(evt => {
            musicSeek.addEventListener(evt, () => { isSeeking = true; });
        });

        musicSeek.addEventListener('input', () => {
            isSeeking = true;
            if (isFinite(bgMusic.duration) && bgMusic.duration > 0) {
                const targetTime = (parseFloat(musicSeek.value) / 100) * bgMusic.duration;
                if (musicCurrentTime) {
                    musicCurrentTime.textContent = formatTime(targetTime);
                }
            }
        });

        musicSeek.addEventListener('change', async () => {
            await prepareAudio();
            if (isFinite(bgMusic.duration) && bgMusic.duration > 0) {
                const maxSafe = Math.max(0, bgMusic.duration - 0.1);
                const targetTime = Math.min((parseFloat(musicSeek.value) / 100) * bgMusic.duration, maxSafe);
                bgMusic.currentTime = targetTime;
                syncSeekUI(targetTime);
            }
            isSeeking = false;
        });

        ['pointerup', 'mouseup', 'touchend'].forEach(evt => {
            musicSeek.addEventListener(evt, () => {
                setTimeout(() => { isSeeking = false; }, 180);
            });
        });
    }

    async function skipMusic(deltaSeconds) {
        if (!bgMusic) return;
        await prepareAudio();
        if (!isFinite(bgMusic.duration) || bgMusic.duration <= 0) return;

        const maxSafe = Math.max(0, bgMusic.duration - 0.1);
        const targetTime = Math.min(Math.max(bgMusic.currentTime + deltaSeconds, 0), maxSafe);
        bgMusic.currentTime = targetTime;
        syncSeekUI(targetTime);
    }

    async function tryStartMusic() {
        if (!bgMusic || !bgMusic.paused) return;
        await prepareAudio();
        bgMusic.play().catch(() => updateMusicUI(false));
    }

    function handleFirstInteraction(e) {
        if (e.target.closest('#musicPlayerWidget') || e.target.closest('#videoCardWidget')) return;
        tryStartMusic();
        document.removeEventListener('click', handleFirstInteraction);
        document.removeEventListener('touchstart', handleFirstInteraction);
    }

    async function toggleMusic() {
        if (!bgMusic) return;
        document.removeEventListener('click', handleFirstInteraction);
        document.removeEventListener('touchstart', handleFirstInteraction);

        await prepareAudio();
        if (bgMusic.paused) {
            bgMusic.play().catch(() => showToast('⚠️ File public/lagu.mp3 belum ditemukan.'));
        } else {
            bgMusic.pause();
        }
    }

    // === KONTROL VIDEO MOMEN 9:16 ===
    const momentVideo = document.getElementById('momentVideo');
    const videoFallback = document.getElementById('videoFallback');
    const videoPlayBtn = document.getElementById('videoPlayBtn');
    const videoMuteBtn = document.getElementById('videoMuteBtn');

    function syncVideoControls() {
        if (!momentVideo) return;
        if (videoPlayBtn) {
            videoPlayBtn.textContent = momentVideo.paused ? '▶️ Putar Video' : '⏸️ Jeda Video';
        }
        if (videoMuteBtn) {
            videoMuteBtn.textContent = momentVideo.muted ? '🔇 Bisu' : '🔊 Suara';
        }
    }

    function pauseMusicIfVideoHasSound() {
        if (momentVideo && !momentVideo.paused && !momentVideo.muted && bgMusic && !bgMusic.paused) {
            bgMusic.pause();
            showToast('🎬 Musik latar dijeda agar suara video jelas');
        }
    }

    if (momentVideo) {
        const videoSource = momentVideo.querySelector('source');
        const showFallback = () => {
            if (videoFallback) {
                videoFallback.classList.remove('hidden');
                videoFallback.classList.add('flex');
            }
            if (videoPlayBtn) videoPlayBtn.disabled = true;
            if (videoMuteBtn) videoMuteBtn.disabled = true;
        };

        momentVideo.addEventListener('error', showFallback);
        if (videoSource) {
            videoSource.addEventListener('error', showFallback);
        }

        momentVideo.addEventListener('play', () => {
            syncVideoControls();
            pauseMusicIfVideoHasSound();
        });
        momentVideo.addEventListener('pause', syncVideoControls);
        momentVideo.addEventListener('volumechange', () => {
            syncVideoControls();
            pauseMusicIfVideoHasSound();
        });
    }

    function toggleMomentVideo() {
        if (!momentVideo) return;
        if (momentVideo.paused) {
            momentVideo.play().catch(() => showToast('⚠️ File public/video.mp4 belum ditemukan.'));
        } else {
            momentVideo.pause();
        }
    }

    function toggleMomentVideoMute() {
        if (!momentVideo) return;
        momentVideo.muted = !momentVideo.muted;
        syncVideoControls();
        pauseMusicIfVideoHasSound();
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
    const allItems = Object.values(quotesData);
    const fallbackItems = [
        { kata_kata: 'Semoga harimu semanis permen kapas hari ini, Rachel!', pengirim: 'Wisnu', kategori: 'Semangat' },
        { kata_kata: 'Jangan lupa senyum hari ini, semangat terus ya!', pengirim: 'Wisnu', kategori: 'Good Vibes' },
        { kata_kata: 'Kamu hebat, satu langkah kecil hari ini tetap berarti!', pengirim: 'Wisnu', kategori: 'Semangat' }
    ];

    let lastIndex = 0;
    let activeCategory = 'ALL';
    let toastTimer = null;

    document.addEventListener('DOMContentLoaded', () => {
        updateCharCount('createKata', 'createCharCount');
        setDynamicGreeting();
        restartBgTimer();
        syncVideoControls();

        // Hilangkan notifikasi flash otomatis setelah 4,5 detik
        const flashAlert = document.getElementById('flashAlert');
        if (flashAlert) {
            setTimeout(() => {
                flashAlert.classList.add('opacity-0');
                setTimeout(() => flashAlert.remove(), 500);
            }, 4500);
        }

        // Preload audio sebagai Blob, lalu coba putar otomatis atau pada interaksi pertama
        prepareAudio().then(() => {
            tryStartMusic();
        });
        document.addEventListener('click', handleFirstInteraction);
        document.addEventListener('touchstart', handleFirstInteraction);
    });

    function setDynamicGreeting() {
        const hour = new Date().getHours();
        let text = 'Selamat malam, jangan lupa istirahat 🌙';
        if (hour >= 5 && hour < 11) text = 'Selamat pagi, semangat jalani hari ☀️';
        else if (hour >= 11 && hour < 15) text = 'Selamat siang, tetap jaga mood ya 🌷';
        else if (hour >= 15 && hour < 18) text = 'Selamat sore, waktunya santai sejenak ✨';

        const el = document.getElementById('greetingBadge');
        if (el) el.textContent = text;
    }

    function showToast(message) {
        const toast = document.getElementById('toastNotice');
        if (!toast) return;
        toast.textContent = message;
        toast.classList.remove('opacity-0', 'translate-y-4');
        toast.classList.add('opacity-100', 'translate-y-0');

        if (toastTimer) clearTimeout(toastTimer);
        toastTimer = setTimeout(() => {
            toast.classList.remove('opacity-100', 'translate-y-0');
            toast.classList.add('opacity-0', 'translate-y-4');
        }, 2200);
    }

    function spawnHearts(event) {
        if (!event) return;
        const icons = ['💖', '✨', '🌸', '🎀'];
        const x = event.clientX || window.innerWidth / 2;
        const y = event.clientY || window.innerHeight / 2;

        for (let i = 0; i < 6; i++) {
            const span = document.createElement('span');
            span.className = 'heart-burst';
            span.textContent = icons[i % icons.length];
            span.style.left = x + 'px';
            span.style.top = y + 'px';
            span.style.setProperty('--tx', ((Math.random() - 0.5) * 110) + 'px');
            document.body.appendChild(span);
            setTimeout(() => span.remove(), 950);
        }
    }

    function updateCharCount(textareaId, counterId) {
        const el = document.getElementById(textareaId);
        const counter = document.getElementById(counterId);
        if (!el || !counter) return;
        const len = el.value.length;
        counter.textContent = len + ' / 500';
        counter.classList.toggle('text-rose-500', len >= 450);
        counter.classList.toggle('text-gray-400', len < 450);
    }

    function pakaiTemplate(teks) {
        const area = document.getElementById('createKata');
        if (!area) return;
        area.value = teks;
        area.focus();
        updateCharCount('createKata', 'createCharCount');
        showToast('✨ Inspirasi diterapkan ke form!');
    }

    function renderSpotlight(item) {
        const quoteEl = document.getElementById('moodQuote');
        const metaEl = document.getElementById('moodMeta');
        if (!quoteEl || !item) return;

        quoteEl.classList.add('is-changing');
        setTimeout(() => {
            quoteEl.textContent = '✨ ' + item.kata_kata + ' ✨';
            if (metaEl) metaEl.textContent = '— ' + item.pengirim + ' • ' + item.kategori;
            quoteEl.classList.remove('is-changing');
        }, 200);
    }

    function acakSemangat(event) {
        const sumber = allItems.length > 0 ? allItems : fallbackItems;
        let idx = Math.floor(Math.random() * sumber.length);
        if (sumber.length > 1 && idx === lastIndex) {
            idx = (idx + 1) % sumber.length;
        }
        lastIndex = idx;
        renderSpotlight(sumber[idx]);
        spawnHearts(event);
    }

    function sorotKeAtas(id) {
        const item = quotesData[id];
        if (!item) return;
        const idx = allItems.findIndex(q => q.id === id);
        if (idx !== -1) lastIndex = idx;
        renderSpotlight(item);
        window.scrollTo({ top: 0, behavior: 'smooth' });
        showToast('✨ Ditampilkan di kotak Spotlight!');
    }

    function salinSpotlight(btn) {
        const raw = document.getElementById('moodQuote').textContent.replace(/^✨\s*|\s*✨$/g, '').trim();
        copyToClipboard(raw, btn, '📋 Salin');
    }

    function salinTeks(id, btn) {
        const item = quotesData[id];
        if (!item) return;
        copyToClipboard(item.kata_kata, btn, '📋 Salin');
    }

    function copyToClipboard(text, btn, defaultLabel) {
        const onSuccess = () => {
            btn.textContent = '✓ Tersalin';
            showToast('📋 Kata-kata berhasil disalin!');
            setTimeout(() => { btn.textContent = defaultLabel; }, 1500);
        };

        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(text).then(onSuccess).catch(() => fallbackCopy(text, onSuccess));
        } else {
            fallbackCopy(text, onSuccess);
        }
    }

    function fallbackCopy(text, onSuccess) {
        const temp = document.createElement('textarea');
        temp.value = text;
        temp.style.position = 'fixed';
        temp.style.opacity = '0';
        document.body.appendChild(temp);
        temp.select();
        try {
            document.execCommand('copy');
            onSuccess();
        } catch (err) {
            showToast('⚠️ Gagal menyalin teks');
        }
        document.body.removeChild(temp);
    }

    // Filter Kategori, Pencarian, & Urutan (READ)
    function setCategoryFilter(category, btnEl) {
        activeCategory = category;
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.classList.remove('bg-gradient-to-r', 'from-pink-500', 'to-rose-500', 'text-white', 'shadow-sm', 'shadow-pink-200', 'active');
            btn.classList.add('border', 'border-pink-200/80', 'bg-white/80', 'text-gray-600');
        });
        btnEl.classList.remove('border', 'border-pink-200/80', 'bg-white/80', 'text-gray-600');
        btnEl.classList.add('bg-gradient-to-r', 'from-pink-500', 'to-rose-500', 'text-white', 'shadow-sm', 'shadow-pink-200', 'active');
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

    function sortQuotes() {
        const mode = document.getElementById('sortSelect')?.value || 'newest';
        const container = document.getElementById('quotesContainer');
        if (!container) return;

        const cards = Array.from(container.querySelectorAll('.quote-card'));
        cards.sort((a, b) => {
            const timeA = Number(a.dataset.timestamp || 0);
            const timeB = Number(b.dataset.timestamp || 0);
            return mode === 'oldest' ? timeA - timeB : timeB - timeA;
        });

        cards.forEach(card => container.appendChild(card));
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
        document.getElementById('editKata').value = item.kata_kata;

        document.querySelectorAll('.edit-cat-radio').forEach(radio => {
            radio.checked = radio.value === item.kategori;
        });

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
        if (!modal) return;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    }

    function closeModal(modalId) {
        const modal = document.getElementById(modalId);
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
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