<?= $this->extend('layout/header'); ?>
<?= $this->section('content'); ?>

<div class="container mt-4">
    <h3 class="mb-3">Form Ubah Data Penjualan Tani</h3>

    <form action="/barang/update/<?= $barang['No']; ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field(); ?>

        <!-- Hidden input untuk menyimpan nama gambar lama -->
        <input type="hidden" name="gambarLama" value="<?= esc($barang['Gambar']); ?>">

        <!-- Gambar lama -->
        <div class="mb-3">
            <label for="Gambar" class="form-label fw-bold">Gambar</label>
            <div class="mb-2">
                <?php if (!empty($barang['Gambar']) && file_exists(FCPATH . 'img/' . $barang['Gambar'])): ?>
                    <img src="<?= base_url('img/' . $barang['Gambar']); ?>" 
                         alt="Gambar <?= esc($barang['Barang']); ?>" 
                         width="120" 
                         class="rounded shadow-sm mb-2">
                <?php else: ?>
                    <p class="text-muted">Tidak ada gambar saat ini</p>
                <?php endif; ?>
            </div>
            <input type="file" class="form-control" id="Gambar" name="Gambar" accept="image/*">
            <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar.</small>
        </div>

        <!-- Nama Petani -->
        <div class="mb-3">
            <label for="Nama_Petani" class="form-label fw-bold">Nama Petani</label>
            <input type="text" class="form-control" id="Nama_Petani" name="Nama_Petani" value="<?= esc($barang['Nama_Petani']); ?>">
        </div>

        <!-- Barang -->
        <div class="mb-3">
            <label for="Barang" class="form-label fw-bold">Nama Barang</label>
            <input type="text" class="form-control" id="Barang" name="Barang" value="<?= esc($barang['Barang']); ?>">
        </div>

        <!-- Harga -->
        <div class="mb-3">
            <label for="Harga" class="form-label fw-bold">Harga</label>
            <input type="number" class="form-control" id="Harga" name="Harga" value="<?= esc($barang['Harga']); ?>">
        </div>

        <!-- Jenis -->
        <div class="mb-3">
            <label for="Jenis" class="form-label fw-bold">Jenis</label>
            <input type="text" class="form-control" id="Jenis" name="Jenis" value="<?= esc($barang['Jenis']); ?>">
        </div>

        <button type="submit" class="btn btn-primary">💾 Simpan Perubahan</button>
        <a href="/barang" class="btn btn-secondary">⬅ Kembali</a>
    </form>
</div>

<?= $this->endSection(); ?>
