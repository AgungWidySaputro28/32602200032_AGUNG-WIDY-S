<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Mahasiswa</title>
    <style>
        /* Anda bisa salin semua CSS dari file mahasiswa_tambah.php ke sini */
        body{font-family:Arial,sans-serif;margin:0;padding:0}header{background-color:#e74c3c;color:#fff;padding:1rem;font-size:.9rem}.container{max-width:800px;margin:2rem auto;padding:2rem;background-color:#fff}h2{color:#333;margin-top:0;margin-bottom:1.5rem;font-weight:400;font-size:2rem}.form-group{margin-bottom:1.25rem;display:flex;align-items:center}.form-group label{width:150px;flex-shrink:0;color:#555}.form-group input[type=text]{flex-grow:1;padding:.5rem;border:1px solid #ccc;border-radius:0;font-size:1rem}.form-group input[type=text]:focus{outline:1px solid #00f;border-color:#3498db}.form-group input[readonly]{background-color:#eee;cursor:not-allowed}.form-actions{text-align:right;margin-top:2rem}.btn-submit{background-color:#00008b;color:#fff;border:1px solid #000;padding:.5rem 1.2rem;font-size:1rem;cursor:pointer}
    </style>
</head>
<body>
    <header>
        <div>Nama: ABDUL LATIF / Kelas TIF A / Praktikum Web Programming</div>
        <div>Nim: 32602200025</div>
    </header>

    <div class="container">
        <h2>Edit Data Mahasiswa</h2>

        <form action="/mahasiswa/update/<?= esc($mahasiswa['nim']) ?>" method="post">
            <?= csrf_field() ?>
            
            <div class="form-group">
                <label for="nim">Nim</label>
                <input type="text" id="nim" name="nim" value="<?= esc($mahasiswa['nim']) ?>">
            </div>

            <div class="form-group">
                <label for="nama">Nama</label>
                <input type="text" id="nama" name="nama" value="<?= esc($mahasiswa['nama']) ?>">
            </div>

            <div class="form-group">
                <label for="prodi">Prodi</label>
                <input type="text" id="prodi" name="prodi" value="<?= esc($mahasiswa['prodi']) ?>">
            </div>

            <div class="form-group">
                <label for="universitas">Universitas</label>
                <input type="text" id="universitas" name="universitas" value="<?= esc($mahasiswa['universitas']) ?>">
            </div>

            <div class="form-group">
                <label for="nomor_handphone">Nomor Handphone</label>
                <input type="text" id="nomor_handphone" name="nomor_handphone" value="<?= esc($mahasiswa['nomor_handphone']) ?>">
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-submit">Update</button>
            </div>
        </form>
    </div>
</body>
</html>