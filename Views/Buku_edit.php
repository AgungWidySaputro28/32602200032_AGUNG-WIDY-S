<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Buku</title>
    <style>body{font-family:sans-serif;background-color:#f4f4f9}.form-container{width:50%;margin:2rem auto;padding:2rem;background-color:#fff;box-shadow:0 2px 5px rgba(0,0,0,.1);border-radius:8px}.form-group{margin-bottom:1rem}.form-group label{display:block;margin-bottom:.5rem}.form-group input{width:100%;padding:.5rem;box-sizing:border-box}.btn-submit{padding:.7rem 1.5rem;background-color:#28a745;color:#fff;border:none;border-radius:5px;cursor:pointer}</style>
</head>
<body>
<div class="form-container">
    <h1>Edit Data Buku</h1>
    <form action="/buku/update/<?= $buku['id_buku'] ?>" method="post">
        <div class="form-group"><label>Judul Buku</label><input type="text" name="judul_buku" value="<?= esc($buku['judul_buku']) ?>" required></div>
        <div class="form-group"><label>Penulis</label><input type="text" name="penulis" value="<?= esc($buku['penulis']) ?>" required></div>
        <div class="form-group"><label>Penerbit</label><input type="text" name="penerbit" value="<?= esc($buku['penerbit']) ?>"></div>
        <div class="form-group"><label>Tahun Terbit</label><input type="number" name="tahun_terbit" min="1800" max="2099" value="<?= esc($buku['tahun_terbit']) ?>"></div>
        <button type="submit" class="btn-submit">Update</button>
    </form>
</div>
</body>
</html>