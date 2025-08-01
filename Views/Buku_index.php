<!DOCTYPE html>
<html>
<head>
    <title>Daftar Buku Perpustakaan</title>
    <style>body{font-family:sans-serif;margin:0;background-color:#f4f4f9}.container{width:80%;margin:2rem auto}.toolbar{display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem}h1{color:#333}.btn{text-decoration:none;padding:.6rem 1rem;border-radius:5px;color:#fff;font-size:.9rem}.btn-tambah{background-color:#28a745}table{width:100%;border-collapse:collapse;box-shadow:0 2px 5px rgba(0,0,0,.1)}th,td{padding:12px 15px;border:1px solid #ddd;text-align:left}th{background-color:#007bff;color:#fff}tr:nth-child(even){background-color:#f2f2f2}tr:hover{background-color:#ddd}.action-buttons{display:flex;gap:.5rem}.btn-edit{background-color:#ffc107;color:#212529;padding:.3rem .8rem}.btn-delete{background-color:#dc3545;border:none;padding:.4rem .8rem;cursor:pointer}</style>
</head>
<body>
<div class="container">
    <div class="toolbar">
        <h1>📚 Daftar Buku Perpustakaan</h1>
        <a href="/buku/tambah" class="btn btn-tambah">Tambah Buku</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Judul Buku</th>
                <th>Penulis</th>
                <th>Penerbit</th>
                <th>Tahun Terbit</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($buku as $bk) : ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= esc($bk['judul_buku']) ?></td>
                <td><?= esc($bk['penulis']) ?></td>
                <td><?= esc($bk['penerbit']) ?></td>
                <td><?= esc($bk['tahun_terbit']) ?></td>
                <td>
                    <div class="action-buttons">
                        <a href="/buku/edit/<?= $bk['id_buku'] ?>" class="btn btn-edit">Edit</a>
                        <form action="/buku/hapus/<?= $bk['id_buku'] ?>" method="post" onsubmit="return confirm('Yakin ingin menghapus buku ini?');">
                            <button type="submit" class="btn btn-delete">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>