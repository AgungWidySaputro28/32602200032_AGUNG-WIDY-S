<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($judul) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Style sederhana agar mirip dengan gambar */
        body {
            font-size: 1.2rem;
        }
        h2 {
            font-weight: bold;
            margin-bottom: 1.5rem;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h2><?= esc($judul) ?></h2>

        <p>Nama: <?= esc($nama) ?></p>
        <p>NIM: <?= esc($nim) ?></p>
        <p>Kelas: <?= esc($kelas) ?></p>
        <p>Mata Kuliah: <?= esc($matakuliah) ?></p>
        <p>Dosen Pengampu: <?= esc($dosen_pengampu) ?></p>
        <p>Asisten Praktikum: <?= esc($asisten_praktikum) ?></p>

        <br>
        <a href="/mahasiswa" class="btn btn-primary mt-3">Kembali ke Form</a>
    </div>
</body>
</html>