<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<main>
    <div class="title">
        <h1>Edit Data Mahasiswa</h1>
    </div>

    <div class="form">
        <form action="/crud/editan" method="POST">
            <!-- NIM -->
            <div class="input">
                <label for="nim">NIM</label>
                <input type="text" name="nim" id="nim" value="<?= esc($edit['nim']); ?>" readonly>
            </div>

            <!-- Nama -->
            <div class="input">
                <label for="nama">Nama</label>
                <input type="text" name="nama" id="nama" value="<?= esc($edit['nama']); ?>" required>
            </div>

            <!-- Prodi -->
            <div class="input">
                <label for="prodi">Prodi</label>
                <input type="text" name="prodi" id="prodi" value="<?= esc($edit['prodi']); ?>" required>
            </div>

            <!-- Universitas -->
            <div class="input">
                <label for="universitas">Universitas</label>
                <input type="text" name="universitas" id="universitas" value="<?= esc($edit['universitas']); ?>" required>
            </div>

            <!-- No HP -->
            <div class="input">
                <label for="no_hp">Nomor Handphone</label>
                <input type="text" name="no_hp" id="no_hp" value="<?= esc($edit['no_hp']); ?>" required>
            </div>

            <!-- Tombol Submit -->
            <div class="button">
                <button type="submit">Submit</button>
            </div>
        </form>
    </div>
</main>

<?= $this->endSection(); ?>
