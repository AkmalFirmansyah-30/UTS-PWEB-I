<?= $this->extend('layout/header') ?>
<?= $this->section('content'); ?>

<div class="container mt-4">
    <h2>Detail Barang</h2>
    <table class="table table-bordered">
        <tr><th>Nama Petani</th><td><?= esc($barang['Nama_Petani']); ?></td></tr>
        <tr><th>Nama Barang</th><td><?= esc($barang['Barang']); ?></td></tr>
        <tr><th>Harga</th><td><?= number_format($barang['Harga'], 0, ',', '.'); ?></td></tr>
        <tr><th>Jenis</th><td><?= esc($barang['Jenis']); ?></td></tr>
        <tr>
            <th>Gambar</th>
            <td>
                <?php if ($barang['Gambar']): ?>
                    <img src="<?= base_url('/img/' . $barang['Gambar']); ?>" width="200">
                <?php else: ?>
                    Tidak ada gambar
                <?php endif; ?>
            </td>
        </tr>
    </table>

    <hr>

    <h3>Form Pemesanan</h3>
    <form action="/barang/simpanPesanan" method="post">
        <input type="hidden" name="Nama_Petani" value="<?= esc($barang['Nama_Petani']); ?>">
        <input type="hidden" name="Barang" value="<?= esc($barang['Barang']); ?>">
        <input type="hidden" name="Harga" value="<?= esc($barang['Harga']); ?>">

        <div class="mb-3">
            <label for="Jumlah" class="form-label">Jumlah Barang</label>
            <input type="number" name="Jumlah" id="Jumlah" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="Total" class="form-label">Total Harga</label>
            <input type="number" name="Total" id="Total" class="form-control" readonly>
        </div>

        <button type="submit" class="btn btn-primary">Pesan Sekarang</button>
        <a href="/barang" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<script>
    // Otomatis hitung total harga
    document.getElementById('Jumlah').addEventListener('input', function() {
        const harga = <?= $barang['Harga']; ?>;
        const jumlah = this.value;
        document.getElementById('Total').value = harga * jumlah;
    });
</script>

<?= $this->endSection(); ?>
