<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Formulir Data Mahasiswa</h2>

        <?= form_open('/mahasiswa') ?>
        
            <div class="mb-3">
                <label for="nama" class="form-label">Nama</label>
                <input type="text" class="form-control" id="nama" name="nama" required>
            </div>
            <div class="mb-3">
                <label for="nim" class="form-label">NIM</label>
                <input type="text" class="form-control" id="nim" name="nim" required>
            </div>
            <div class="mb-3">
                <label for="kelas" class="form-label">Kelas</label>
                <input type="text" class="form-control" id="kelas" name="kelas" required>
            </div>
            <div class="mb-3">
                <label for="matakuliah" class="form-label">Mata Kuliah</label>
                <input type="text" class="form-control" id="matakuliah" name="matakuliah" required>
            </div>
            <div class="mb-3">
                <label for="dosen_pengampu" class="form-label">Dosen Pengampu</label>
                <input type="text" class="form-control" id="dosen_pengampu" name="dosen_pengampu" required>
            </div>
            <div class="mb-3">
                <label for="asisten_praktikum" class="form-label">Asisten Praktikum</label>
                <input type="text" class="form-control" id="asisten_praktikum" name="asisten_praktikum" required>
            </div>
            <button type="submit" class="btn btn-primary">Kirim Data</button>
            
        <?= form_close() ?>
    </div>
</body>
</html>