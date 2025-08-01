<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        header {
            background-color: #e74c3c;
            color: white;
            padding: 1rem;
            font-size: 0.9rem;
        }
        .container {
            max-width: 1000px;
            margin: 2rem auto;
            padding: 2rem;
            background-color: #fff;
        }
        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        .toolbar h2 {
            margin: 0;
            font-weight: normal;
            font-size: 2rem;
        }
        .btn {
            text-decoration: none;
            color: white;
            padding: 0.6rem 1rem;
            border-radius: 5px;
            font-size: 0.9rem;
        }
        .btn-tambah {
            background-color: #2ecc71; /* Hijau */
            border: 1px solid #27ae60;
        }
        .btn-delete {
            background-color: #e74c3c; /* Merah */
            border: 1px solid #c0392b;
            padding: 0.3rem 0.8rem;
            font-size: 0.8rem;
        }
        .btn-edit {
            background-color: #f1c40f; /* Kuning */
            color: #333;
            border: 1px solid #f39c12;
            padding: 0.3rem 0.8rem;
            font-size: 0.8rem;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 0.8rem;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .action-buttons {
            display: flex;
            gap: 0.5rem; /* Jarak antar tombol */
        }
    </style>
</head>
<body>
    <header>
        <div>Nama: ABDUL LATIF / Kelas TIF A / Praktikum Web Programming</div>
        <div>Nim: 32602200025</div>
    </header>

    <div class="container">
        <div class="toolbar">
            <h2>Data Mahasiswa</h2>
            <a href="/mahasiswa/tambah" class="btn btn-tambah">Tambah Data</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Nim</th>
                    <th>Prodi</th>
                    <th>Universitas</th>
                    <th>No HP</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; ?>
                <?php foreach ($mahasiswa as $mhs) : ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= esc($mhs['nama']) ?></td>
                    <td><?= esc($mhs['nim']) ?></td>
                    <td><?= esc($mhs['prodi']) ?></td>
                    <td><?= esc($mhs['universitas']) ?></td>
                    <td><?= esc($mhs['nomor_handphone']) ?></td>
                    <td>
                        <div class="action-buttons">
    <form action="/mahasiswa/delete/<?= esc($mhs['nim']) ?>" method="post" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
        <?= csrf_field() ?>
        <button type="submit" class="btn btn-delete">Delete</button>
    </form>
    
    <a href="/mahasiswa/edit/<?= esc($mhs['nim']) ?>" class="btn btn-edit">Edit</a>
</div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>