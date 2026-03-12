<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mata Kuliah</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container mt-5">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold text-primary">📚 Sistem Informasi Akademik</h2>
            <a href="{{ route('matkul.create') }}" class="btn btn-primary shadow-sm">
                + Tambah Data Matkul
            </a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                
                <table class="table table-hover table-striped mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="ps-4">Kode</th>
                            <th>Nama Mata Kuliah</th>
                            <th>Jurusan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($matkul as $mk)
                        <tr>
                            <td class="ps-4 fw-bold">{{ $mk->kode }}</td>
                            <td>{{ $mk->nama }}</td>
                            <td>{{ $mk->jurusan }}</td>
                            <td class="text-center">
                                <a href="{{ route('matkul.edit', $mk->id) }}" class="btn btn-warning btn-sm text-white">
                                    Edit
                                </a>

                                <form action="{{ route('matkul.destroy', $mk->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">
                                Belum ada data mata kuliah yang terdaftar.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                
            </div>
        </div>

    </div>

</body>
</html>