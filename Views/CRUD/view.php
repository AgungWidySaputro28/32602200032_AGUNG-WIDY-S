<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>

<div class="title">
    <h1>Data Mahasiswa</h1>
    <a href="/crud/tambah"><button class="button">Tambah Data</button></a>
</div>

<div class="table">
    <table border="1" cellspacing="0" cellpadding="10">
        <tr>
            <th>No</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Prodi</th>
            <th>Universitas</th>
            <th>No HP</th>
            <th>Action</th>
        </tr>

        <?php if (empty($mahasiswa)) : ?>
            <tr>
                <td colspan="7">Tidak ada data</td>
            </tr>
        <?php else : ?>
            <?php $i = 1; ?>
            <?php foreach ($mahasiswa as $mhs) : ?>
                <tr>
                    <td><?= $i++; ?></td>
                    <td><?= esc($mhs['nim']); ?></td>
                    <td><?= esc($mhs['nama']); ?></td>
                    <td><?= esc($mhs['prodi']); ?></td>
                    <td><?= esc($mhs['universitas']); ?></td>
                    <td><?= esc($mhs['no_hp']); ?></td>
                    <td class="action">
                        <a href="/crud/hapus/<?= $mhs['nim']; ?>" onclick="return confirm('Are you sure to delete NIM <?= $mhs['nim']; ?>?')">
                            <button class="btn-delete">Delete</button>
                        </a>
                        <a href="/crud/edit/<?= $mhs['nim']; ?>">
                            <button class="btn-update">Update</button>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </table>
</div>

<?= $this->endSection(); ?>
