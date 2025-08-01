<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Mahasiswa</title>
    <style>
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
    }
    header {
        background-color: #e74c3c; /* Warna header diubah sedikit lebih merah */
        color: white;
        padding: 1rem;
        font-size: 0.9rem;
    }
    .container {
        max-width: 800px;
        margin: 2rem auto; /* Tetap di tengah tapi tanpa efek box */
        padding: 2rem;
        background-color: #fff;
    }
    h2 {
        color: #333;
        margin-top: 0;
        margin-bottom: 1.5rem;
        font-weight: normal; /* Dibuat tidak tebal */
        font-size: 2rem;
    }
    .form-group {
        margin-bottom: 1.25rem;
        display: flex;
        align-items: center;
    }
    .form-group label {
        width: 150px;
        flex-shrink: 0;
        color: #555;
    }
    .form-group input[type="text"] {
        flex-grow: 1;
        padding: 0.5rem; /* Padding lebih kecil */
        border: 1px solid #ccc;
        border-radius: 0; /* Menghilangkan sudut melengkung */
        font-size: 1rem;
    }
    .form-group input[type="text"]:focus {
        outline: 1px solid blue; /* Outline standar browser */
        border-color: #3498db;
    }
    .form-actions {
        text-align: right;
        margin-top: 2rem;
    }
    .btn-submit {
        background-color: #00008B; /* Warna Biru Gelap */
        color: white;
        border: 1px solid black; /* Ditambah border hitam */
        padding: 0.5rem 1.2rem;
        font-size: 1rem;
        cursor: pointer;
    }
</style>
</head>
<body>
    <header>
        <div>Nama: ABDUL LATIF/ Kelas TIF A / Praktikum Web Programming</div>
        <div>Nim: 32602200025</div>
    </header>

    <div class="container">
        <h2>Tambah Data Mahasiswa</h2>

        <form action="/mahasiswa/simpan" method="post">
            <?= csrf_field() ?> <div class="form-group">
                <label for="nim">Nim</label>
                <input type="text" id="nim" name="nim" value="32602100108">
            </div>

            <div class="form-group">
                <label for="nama">Nama</label>
                <input type="text" id="nama" name="nama" value="Raehan Supriantono Putri">
            </div>

            <div class="form-group">
                <label for="prodi">Prodi</label>
                <input type="text" id="prodi" name="prodi">
            </div>

            <div class="form-group">
                <label for="universitas">Universitas</label>
                <input type="text" id="universitas" name="universitas">
            </div>

            <div class="form-group">
                <label for="nomor_handphone">Nomor Handphone</label>
                <input type="text" id="nomor_handphone" name="nomor_handphone">
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-submit">Submit</button>
            </div>
        </form>
    </div>
</body>
</html>