<?= $this->extend('layout/header'); ?>
<?= $this->section('content'); ?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-8">
            <h2>Form Tambah Data Penjualan Tani</h2>
            
            <form action="/barang/simpan" method="post" enctype="multipart/form-data">
                <?= csrf_field(); ?>

                <!-- 🆔 Nomor Barang -->
                <div class="mb-3">
                    <label for="No" class="form-label">Nomor</label>
                    <input type="number" class="form-control" id="No" name="No" value="<?= old('No'); ?>" required>
                </div>

                <!-- 🖼️ Gambar -->
                <div class="mb-3">
                    <label for="Gambar" class="form-label">Gambar</label>
                    <input type="file" class="form-control" id="Gambar" name="Gambar">
                </div>

                <!-- 👨‍🌾 Nama Petani -->
                <div class="mb-3">
                    <label for="Nama_Petani" class="form-label">Nama Petani</label>
                    <input type="text" class="form-control" id="Nama_Petani" name="Nama_Petani" value="<?= old('Nama_Petani'); ?>" required>
                </div>

                <!-- 🌾 Nama Barang -->
                <div class="mb-3">
                    <label for="Barang" class="form-label">Nama Barang</label>
                    <input type="text" class="form-control" id="Barang" name="Barang" value="<?= old('Barang'); ?>" required>
                </div>

                <!-- 💰 Harga -->
                <div class="mb-3">
                    <label for="Harga" class="form-label">Harga</label>
                    <input type="number" class="form-control" id="Harga" name="Harga" value="<?= old('Harga'); ?>" required>
                </div>

                <!-- 🧺 Jenis -->
                <div class="mb-3">
                    <label for="Jenis" class="form-label">Jenis Barang</label>
                    <input type="text" class="form-control" id="Jenis" name="Jenis" value="<?= old('Jenis'); ?>" required>
                </div>

                <button type="submit" class="btn btn-primary">Tambah Data</button>
                <a href="/barang" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>
