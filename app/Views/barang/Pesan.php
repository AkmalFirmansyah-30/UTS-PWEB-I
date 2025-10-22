<?= $this->extend('layout/header') ?>
<?= $this->section('content'); ?>

<div class="container mt-4">
    <h2>Detail Pesanan</h2>
    <table class="table table-bordered">
        <tr><th>Nama Petani</th><td><?= esc($Barang['Nama_Petani']); ?></td></tr>
        <tr><th>Nama Barang</th><td><?= esc($Barang['Barang']); ?></td></tr>
        <tr><th>Harga</th><td><?= number_format($Barang['Harga'], 0, ',', '.'); ?></td></tr>
        <tr><th>Jenis</th><td><?= esc($Barang['Jenis']); ?></td></tr>
        <tr>
            <th>Gambar</th>
            <td>
                <?php if ($Barang['Gambar']): ?>
                    <img src="<?= base_url('/img/' . $Barang['Gambar']); ?>" width="200">
                <?php else: ?>
                    Tidak ada gambar
                <?php endif; ?>
            </td>
        </tr>
    </table>

    <form action="/barang/simpanPesanan" method="post">
        <input type="hidden" name="Nama_Petani" value="<?= esc($Barang['Nama_Petani']); ?>">
        <input type="hidden" name="Barang" value="<?= esc($Barang['Barang']); ?>">
        <button type="submit" class="btn btn-primary">Pesan Sekarang</button>
        <a href="/barang" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<?= $this->endSection(); ?>
