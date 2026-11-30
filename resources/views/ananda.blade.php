@extends('layouts.ananda_dashboard')

@section('title', 'Tugas Kuliah // I Putu Agus Ananda Guna Prasetya')

@section('content')
<main class="main-panel" id="main">
    <header class="topbar">
        <div class="topbar-label">DASHBOARD / TUGAS KULIAH</div>
        <div class="topbar-user">I Putu Agus Ananda Guna Prasetya</div>
    </header>

    @if (session('success'))
        <div role="status" class="alert">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div role="alert" class="alert">
            <strong>Periksa kembali data tugas:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($activeMenu === 'ringkasan')
        <section class="welcome-banner" aria-labelledby="welcome-title">
            <div>
                <p class="welcome-kicker">I Putu Agus Ananda Guna Prasetya / {{ now()->format('d/m/Y') }}</p>
                <h1 id="welcome-title">Selamat datang, Ananda</h1>
                <p>Semua tugas kuliahmu, tersusun dalam satu tempat.</p>
            </div>
            <div class="welcome-total" aria-label="{{ $totalCount }} tugas tersimpan">
                <strong>{{ $totalCount }}</strong>
                <span>TUGAS TERSIMPAN</span>
            </div>
        </section>

        <section class="summary-grid" aria-label="Ringkasan status tugas">
            <article class="summary-card">
                <p>Belum dikerjakan</p>
                <strong>{{ $pendingCount }}</strong>
            </article>
            <article class="summary-card summary-card--active">
                <p>Sedang dikerjakan</p>
                <strong>{{ $inProgressCount }}</strong>
            </article>
            <article class="summary-card summary-card--done">
                <p>Selesai</p>
                <strong>{{ $completedCount }}</strong>
            </article>
        </section>

        <section aria-labelledby="recent-title">
            <div class="section-heading">
                <div>
                    <h2 id="recent-title">Tugas terbaru</h2>
                    <p>Maksimal lima tugas yang terakhir ditambahkan.</p>
                </div>
                <a href="{{ route('ananda.index', ['menu' => 'daftar-tugas']) }}">Lihat semua</a>
            </div>
            <div class="task-list">
                @forelse ($recentTasks as $task)
                    <article class="task-row">
                        <div>
                            <div class="task-title">{{ $task->judul }}</div>
                            <div class="task-meta">{{ $task->mata_kuliah }}</div>
                        </div>
                        <div>
                            <span class="status-chip @if ($task->status === \App\Models\Task::STATUSES[1]) status-chip--active @elseif ($task->status === \App\Models\Task::STATUSES[2]) status-chip--done @endif">
                                {{ $task->status }}
                            </span>
                        </div>
                        <time class="task-date" datetime="{{ $task->tenggat->toDateString() }}">
                            Tenggat {{ $task->tenggat->format('d/m/Y') }}
                        </time>
                        <a class="button button--quiet" href="{{ route('ananda.edit', $task) }}">Edit</a>
                    </article>
                @empty
                    <div class="empty-state">
                        <h2>Belum ada tugas</h2>
                        <p>Tugas yang ditambahkan akan muncul di sini.</p>
                        <a class="button" href="{{ route('ananda.index', ['menu' => 'tambah-tugas']) }}">Tambah tugas</a>
                    </div>
                @endforelse
            </div>
        </section>
    @elseif ($activeMenu === 'daftar-tugas')
        <section aria-labelledby="tasks-title">
            <div class="section-heading">
                <div>
                    <h1 id="tasks-title">Daftar tugas</h1>
                    <p>{{ $tasks->count() }} hasil ditampilkan dari {{ $totalCount }} tugas.</p>
                </div>
            </div>

            <form class="search-form" action="{{ route('ananda.index') }}" method="GET" role="search">
                <input type="hidden" name="menu" value="daftar-tugas">
                <div class="search-field">
                    <label class="field-label" for="query">Cari tugas atau mata kuliah</label>
                    <input class="field-control" id="query" type="search" name="q" value="{{ $query }}"
                           placeholder="Ketik kata kunci">
                </div>
                <button class="button" type="submit">Cari</button>
                @if ($query !== '')
                    <a class="button button--quiet" href="{{ route('ananda.index', ['menu' => 'daftar-tugas']) }}">Reset</a>
                @endif
            </form>

            <div class="task-list">
                @forelse ($tasks as $task)
                    <article class="task-row">
                        <div>
                            <div class="task-title">{{ $task->judul }}</div>
                            <div class="task-meta">{{ $task->mata_kuliah }}</div>
                        </div>
                        <div>
                            <span class="status-chip @if ($task->status === \App\Models\Task::STATUSES[1]) status-chip--active @elseif ($task->status === \App\Models\Task::STATUSES[2]) status-chip--done @endif">
                                {{ $task->status }}
                            </span>
                        </div>
                        <time class="task-date" datetime="{{ $task->tenggat->toDateString() }}">
                            Tenggat {{ $task->tenggat->format('d/m/Y') }}
                        </time>
                        <div class="task-actions">
                            <a class="button button--quiet" href="{{ route('ananda.edit', $task) }}">Edit</a>
                            <form action="{{ route('ananda.destroy', $task) }}" method="POST"
                                  onsubmit="return confirm('Hapus tugas ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="button button--danger" type="submit" aria-label="Hapus tugas {{ $task->judul }}">Hapus</button>
                            </form>
                        </div>
                    </article>
                @empty
                    <div class="empty-state">
                        @if ($query !== '')
                            <h2>Tidak ada tugas yang cocok</h2>
                            <p>Coba kata kunci lain atau reset pencarian.</p>
                        @else
                            <h2>Belum ada tugas</h2>
                            <p>Tugas yang ditambahkan akan muncul di sini.</p>
                        @endif
                        <a class="button button--quiet" href="{{ route('ananda.index', ['menu' => 'tambah-tugas']) }}">Tambah tugas</a>
                    </div>
                @endforelse
            </div>
        </section>
    @elseif ($activeMenu === 'tambah-tugas')
        <section aria-labelledby="create-title">
            <div class="section-heading">
                <div>
                    <h1 id="create-title">Tambah tugas</h1>
                    <p>Isi informasi tugas kuliah yang ingin dicatat.</p>
                </div>
            </div>
            <form class="panel" action="{{ route('ananda.store') }}" method="POST">
                @csrf
                <div class="form-grid">
                    <div>
                        <label class="field-label" for="judul">Nama tugas</label>
                        <input class="field-control" id="judul" name="judul" value="{{ old('judul') }}"
                               maxlength="120" required placeholder="Contoh: Laporan praktikum">
                    </div>
                    <div>
                        <label class="field-label" for="mata_kuliah">Mata kuliah</label>
                        <input class="field-control" id="mata_kuliah" name="mata_kuliah" value="{{ old('mata_kuliah') }}"
                               maxlength="100" required placeholder="Contoh: Pemrograman Web">
                    </div>
                    <div>
                        <label class="field-label" for="tenggat">Tenggat</label>
                        <input class="field-control" id="tenggat" type="date" name="tenggat" value="{{ old('tenggat') }}" required>
                    </div>
                    <div>
                        <label class="field-label" for="status">Status</label>
                        <select class="field-control" id="status" name="status" required>
                            @foreach (\App\Models\Task::STATUSES as $status)
                                <option value="{{ $status }}" @selected(old('status', \App\Models\Task::STATUSES[0]) === $status)>{{ $status }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-field--wide task-actions">
                        <a class="button button--quiet" href="{{ route('ananda.index', ['menu' => 'daftar-tugas']) }}">Batal</a>
                        <button class="button" type="submit">Simpan tugas</button>
                    </div>
                </div>
            </form>
        </section>
    @else
        <section aria-labelledby="deadlines-title">
            <div class="section-heading">
                <div>
                    <h1 id="deadlines-title">Jadwal tenggat</h1>
                    <p>{{ $upcomingTasks->count() }} tugas memiliki tenggat hari ini atau mendatang.</p>
                </div>
            </div>
            <div class="deadline-list">
                @forelse ($upcomingTasks as $task)
                    <article class="deadline-item">
                        <time class="deadline-date" datetime="{{ $task->tenggat->toDateString() }}"
                              aria-label="{{ $task->tenggat->format('d/m/Y') }}">
                            <strong>{{ $task->tenggat->format('d') }}</strong>
                            <span>{{ $task->tenggat->format('m/Y') }}</span>
                        </time>
                        <div>
                            <div class="deadline-name">{{ $task->judul }}</div>
                            <div class="deadline-course">{{ $task->mata_kuliah }} · {{ $task->status }}</div>
                        </div>
                        <a class="button button--quiet" href="{{ route('ananda.edit', $task) }}">Edit</a>
                    </article>
                @empty
                    <div class="empty-state">
                        <h2>Tidak ada tenggat mendatang</h2>
                        <p>Tugas dengan tenggat hari ini atau setelahnya akan muncul di sini.</p>
                        <a class="button" href="{{ route('ananda.index', ['menu' => 'tambah-tugas']) }}">Tambah tugas</a>
                    </div>
                @endforelse
            </div>
        </section>
    @endif
</main>
@endsection

@section('aside')
@if ($activeMenu === 'ringkasan')
    <section aria-labelledby="deadlines-title">
        <h2 id="deadlines-title">Tenggat terdekat</h2>
        <p class="aside-intro">Lima tanggal tugas terdekat.</p>
        <div class="deadline-list">
            @forelse ($upcomingTasks->take(5) as $task)
                <article class="deadline-item">
                    <time class="deadline-date" datetime="{{ $task->tenggat->toDateString() }}"
                          aria-label="{{ $task->tenggat->format('d/m/Y') }}">
                        <strong>{{ $task->tenggat->format('d') }}</strong>
                        <span>{{ $task->tenggat->format('m/Y') }}</span>
                    </time>
                    <div>
                        <div class="deadline-name">{{ $task->judul }}</div>
                        <div class="deadline-course">{{ $task->mata_kuliah }}</div>
                    </div>
                </article>
            @empty
                <div class="empty-state">
                    <h3>Tidak ada tenggat mendatang</h3>
                    <p>Tanggal tugas akan tampil di sini.</p>
                </div>
            @endforelse
        </div>
    </section>
    <section class="right-note" aria-label="Informasi pengelolaan tugas">
        <strong>Catatan</strong>
        <p>Perbarui status tugas setelah progres berubah agar ringkasan tetap sesuai.</p>
    </section>
@elseif ($activeMenu === 'daftar-tugas')
    <section aria-labelledby="status-title">
        <h2 id="status-title">Status tugas</h2>
        <p class="aside-intro">Ringkasan dari semua tugas tersimpan.</p>
        <div class="deadline-list">
            <article class="deadline-item"><span>Belum dikerjakan</span><strong>{{ $pendingCount }}</strong></article>
            <article class="deadline-item"><span>Sedang dikerjakan</span><strong>{{ $inProgressCount }}</strong></article>
            <article class="deadline-item"><span>Selesai</span><strong>{{ $completedCount }}</strong></article>
        </div>
    </section>
@elseif ($activeMenu === 'tambah-tugas')
    <section class="right-note" aria-label="Petunjuk pengisian">
        <strong>Data yang diperlukan</strong>
        <p>Judul maksimal 120 karakter, mata kuliah maksimal 100 karakter, tanggal tenggat, dan status tugas.</p>
    </section>
@else
    <section aria-labelledby="upcoming-title">
        <h2 id="upcoming-title">Ringkasan progres</h2>
        <p class="aside-intro">Jumlah tugas berdasarkan status.</p>
        <div class="deadline-list">
            <article class="deadline-item"><span>Total tugas</span><strong>{{ $totalCount }}</strong></article>
            <article class="deadline-item"><span>Belum dikerjakan</span><strong>{{ $pendingCount }}</strong></article>
            <article class="deadline-item"><span>Selesai</span><strong>{{ $completedCount }}</strong></article>
        </div>
    </section>
@endif
@endsection
