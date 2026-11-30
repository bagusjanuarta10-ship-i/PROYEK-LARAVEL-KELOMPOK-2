<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Pembuat - Gusade</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f1f5f9;
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 40px 16px;
            gap: 24px;
        }

        .card {
            background-color: #ffffff;
            width: 100%;
            max-width: 720px;
            border-radius: 12px;
            padding: 36px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
            border: 1px solid #e2e8f0;
        }

        .profile-card {
            text-align: center;
        }

        .top-nav {
            width: 100%;
            max-width: 720px;
            display: flex;
            justify-content: flex-start;
        }

        .back-link {
            text-decoration: none;
            color: #475569;
            font-size: 14px;
            font-weight: 600;
            background: #ffffff;
            padding: 8px 14px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            transition: background 0.2s;
        }

        .back-link:hover {
            background: #f8fafc;
            color: #0f172a;
        }

        .section-title {
            font-size: 22px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 12px;
            text-align: center;
        }

        .accent-line {
            width: 44px;
            height: 3px;
            background-color: #16a34a;
            border-radius: 2px;
            margin: 0 auto 24px auto;
        }

        .avatar {
            width: 112px;
            height: 112px;
            border-radius: 50%;
            object-fit: cover;
            object-position: center 80%;
            display: block;
            margin: 0 auto 18px auto;
            border: 3px solid #f1f5f9;
        }

        .full-name {
            font-size: 18px;
            font-weight: 700;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin-bottom: 6px;
        }

        .role-subtitle {
            font-size: 14px;
            color: #64748b;
            margin-bottom: 24px;
        }

        .info-box {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 16px 20px;
            text-align: left;
            font-size: 14px;
            color: #334155;
            line-height: 1.7;
        }

        .info-box p {
            margin-bottom: 4px;
        }

        .info-box p:last-child {
            margin-bottom: 0;
        }

        /* Alert Sukses */
        .alert-success {
            background-color: #dcfce7;
            border: 1px solid #86efac;
            color: #166534;
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 20px;
            font-weight: 500;
        }

        /* Form CRUD */
        .form-group {
            margin-bottom: 14px;
            text-align: left;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
        }

        .form-control {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            color: #0f172a;
        }

        .form-control:focus {
            outline: none;
            border-color: #16a34a;
            box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.12);
        }

        .btn-group {
            display: flex;
            gap: 10px;
            margin-top: 16px;
        }

        .btn {
            padding: 10px 18px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: opacity 0.2s;
        }

        .btn:hover {
            opacity: 0.9;
        }

        .btn-primary {
            background-color: #16a34a;
            color: #ffffff;
        }

        .btn-secondary {
            background-color: #e2e8f0;
            color: #334155;
        }

        /* Tabel Data */
        .table-wrapper {
            margin-top: 28px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        th, td {
            padding: 12px 14px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
            vertical-align: top;
        }

        th {
            background-color: #f8fafc;
            font-weight: 600;
            color: #475569;
        }

        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            background-color: #dcfce7;
            color: #15803d;
        }

        .action-buttons {
            display: flex;
            gap: 6px;
        }

        .btn-sm {
            padding: 6px 10px;
            font-size: 12px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            text-decoration: none;
        }

        .btn-edit {
            background-color: #fef3c7;
            color: #b45309;
        }

        .btn-delete {
            background-color: #fee2e2;
            color: #b91c1c;
        }

        .empty-state {
            text-align: center;
            padding: 24px;
            color: #64748b;
            font-size: 14px;
        }
    </style>
</head>
<body>

    <div class="top-nav">
        <a href="/" class="back-link">&larr; Kembali ke Beranda Kelompok 2</a>
    </div>

    <!-- Kartu Profil -->
    <div class="card profile-card">
        <h1 class="section-title">Tentang Pembuat</h1>
        <div class="accent-line"></div>

        <img 
            src="{{ asset('gusade.jpeg') }}" 
            alt="Foto Ida Bagus Ade Artha Yoga" 
            class="avatar"
            onerror="this.src='https://ui-avatars.com/api/?name=Ida+Bagus+Ade+Artha+Yoga&background=16a34a&color=fff&size=200'"
        >

        <h2 class="full-name">IDA BAGUS ADE ARTHA YOGA</h2>
        <p class="role-subtitle">Mahasiswa Pengembangan Web</p>

        <div class="info-box">
            <p><strong>NIM:</strong> 2413231022</p>
            <p><strong>Program Studi:</strong> INFORMATIKA </p>
        </div>
    </div>

    <!-- Kartu CRUD Daftar Tugas -->
    <div class="card">
        <h2 class="section-title">
            {{ $editItem ? 'Edit Tugas' : 'Daftar Tugas' }}
        </h2>
        <div class="accent-line"></div>

        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Form Tambah / Update Tugas -->
        <form action="{{ $editItem ? route('gusade.update', $editItem->id) : route('gusade.store') }}" method="POST">
            @csrf
            @if($editItem)
                @method('PUT')
            @endif

            <div class="form-group">
                <label for="judul">Judul Tugas</label>
                <input 
                    type="text" 
                    id="judul" 
                    name="judul" 
                    class="form-control" 
                    placeholder="Contoh: Membuat Aplikasi CRUD Laravel"
                    value="{{ old('judul', $editItem->judul ?? '') }}" 
                    required
                >
            </div>

            <div class="form-group">
                <label for="kategori">Kategori</label>
                <select id="kategori" name="kategori" class="form-control" required>
                    @php
                        $selectedKategori = old('kategori', $editItem->kategori ?? '');
                        $daftarKategori = [
                            'Visualisasi Data',
                            'Proyek Perangkat Lunak',
                            'Pengembangan Web',
                            'Teknologi Blockchain',
                            'Technopreneurship',
                            'Pembelajaran mesin',
                            'Kewarganegaraan',
                        ];
                    @endphp
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($daftarKategori as $kat)
                        <option value="{{ $kat }}" {{ $selectedKategori == $kat ? 'selected' : '' }}>
                            {{ $kat }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi / Keterangan</label>
                <textarea 
                    id="deskripsi" 
                    name="deskripsi" 
                    rows="3" 
                    class="form-control" 
                    placeholder="Tulis rincian tugas atau tenggat waktu di sini..."
                >{{ old('deskripsi', $editItem->deskripsi ?? '') }}</textarea>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-primary">
                    {{ $editItem ? 'Simpan Perubahan' : 'Tambah Tugas' }}
                </button>

                @if($editItem)
                    <a href="{{ route('gusade.index') }}" class="btn btn-secondary">Batal</a>
                @endif
            </div>
        </form>

        <!-- Tabel Daftar Tugas -->
        <div class="table-wrapper">
            @if($catatans->isEmpty())
                <div class="empty-state">
                    Belum ada daftar tugas. Silakan tambahkan tugas baru melalui formulir di atas.
                </div>
            @else
                <table>
                    <thead>
                        <tr>
                            <th style="width: 5%;">No</th>
                            <th style="width: 30%;">Judul Tugas</th>
                            <th style="width: 22%;">Kategori</th>
                            <th style="width: 28%;">Deskripsi</th>
                            <th style="width: 15%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($catatans as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><strong>{{ $item->judul }}</strong></td>
                                <td><span class="badge">{{ $item->kategori }}</span></td>
                                <td>{{ $item->deskripsi ?: '-' }}</td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('gusade.index', ['edit' => $item->id]) }}" class="btn-sm btn-edit">Edit</a>
                                        
                                        <form action="{{ route('gusade.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus tugas ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-sm btn-delete">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

</body>
</html>