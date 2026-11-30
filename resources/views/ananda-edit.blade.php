@extends('layouts.ananda_dashboard')

@section('title', 'Edit Tugas // I Putu Agus Ananda Guna Prasetya')

@section('content')
<main class="main-panel" id="main">
    <header class="topbar">
        <div class="topbar-label">DAFTAR TUGAS / EDIT</div>
        <a class="button button--quiet" href="{{ route('ananda.index') }}">Kembali ke dashboard</a>
    </header>

    <section class="welcome-banner" id="ringkasan">
        <div>
            <p class="welcome-kicker">I Putu Agus Ananda Guna Prasetya</p>
            <h1>Perbarui tugas</h1>
            <p>Simpan perubahan untuk memperbarui catatan tugas ini.</p>
        </div>
    </section>

    <section class="panel" aria-label="Form edit tugas">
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

        <form action="{{ route('ananda.update', $task) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-grid">
                <div>
                    <label class="field-label" for="judul">Nama tugas</label>
                    <input class="field-control" id="judul" name="judul" value="{{ old('judul', $task->judul) }}"
                           maxlength="120" required>
                </div>
                <div>
                    <label class="field-label" for="mata_kuliah">Mata kuliah</label>
                    <input class="field-control" id="mata_kuliah" name="mata_kuliah"
                           value="{{ old('mata_kuliah', $task->mata_kuliah) }}" maxlength="100" required>
                </div>
                <div>
                    <label class="field-label" for="tenggat">Tenggat</label>
                    <input class="field-control" id="tenggat" type="date" name="tenggat"
                           value="{{ old('tenggat', $task->tenggat->format('Y-m-d')) }}" required>
                </div>
                <div>
                    <label class="field-label" for="status">Status</label>
                    <select class="field-control" id="status" name="status" required>
                        @foreach (\App\Models\Task::STATUSES as $status)
                            <option value="{{ $status }}" @selected(old('status', $task->status) === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-field--wide task-actions">
                    <a class="button button--quiet" href="{{ route('ananda.index') }}">Batal</a>
                    <button class="button" type="submit">Simpan perubahan</button>
                </div>
            </div>
        </form>
    </section>
</main>
@endsection

@section('aside')
<section aria-labelledby="task-detail-title">
    <h2 id="task-detail-title">Detail tugas</h2>
    <p class="aside-intro">Data yang sedang kamu ubah.</p>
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
    <p class="right-note">Status saat ini: <strong>{{ $task->status }}</strong></p>
</section>
@endsection
