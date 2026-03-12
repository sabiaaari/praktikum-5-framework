<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Matkul</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-warning text-dark">
                        <h4 class="mb-0">Form Edit Data Mata Kuliah</h4>
                    </div>
                    <div class="card-body p-4">
                        
                        <form action="{{ route('matkul.update', $matkul->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Kode Matkul</label>
                                <input type="text" name="kode" class="form-control" value="{{ $matkul->kode }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Nama Mata Kuliah</label>
                                <input type="text" name="nama" class="form-control" value="{{ $matkul->nama }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Jurusan</label>
                                <input type="text" name="jurusan" class="form-control" value="{{ $matkul->jurusan }}" required>
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <a href="{{ route('matkul.index') }}" class="btn btn-secondary px-4">Batal</a>
                                <button type="submit" class="btn btn-success px-4">Update Data</button>
                            </div>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

</body>
</html>