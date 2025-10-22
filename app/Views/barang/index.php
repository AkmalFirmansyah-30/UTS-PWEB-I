<?= $this->extend('layout/header') ?>
<?= $this->section('content'); ?>

<div class="container mt-4">
    <div class="row">
        <div class="col">
            <h1 class="mb-3 text-center">SEMUA BARANG YANG DI LELANG</h1>

            <!-- Form Pencarian -->
            <form action="/barang" method="get">
                <div class="input-group mb-3">
                    <input type="text" 
                           class="form-control" 
                           placeholder="Masukan Pencarian Data Tani" 
                           name="cari" 
                           value="<?= esc($cari ?? '') ?>">
                    <button class="btn btn-outline-secondary" type="submit">Cari</button>
                </div>
            </form>

            <!-- Flash Message -->
            <?php if (session()->getFlashdata('pesan')) : ?>
                <div class="alert alert-success" role="alert">
                    <?= session()->getFlashdata('pesan'); ?>
                </div>
            <?php endif; ?>

            <!-- Tombol Tambah Data -->
            <a href="/barang/tambah" class="btn btn-primary mb-3">Tambah Data</a>

            <!-- Tabel Data -->
            <table class="table table-bordered table-striped text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Nama Petani</th>
                        <th>Barang</th>
                        <th>Harga</th>
                        <th>Jenis</th>
                        <th>Pilihan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($barang)): ?>
                        <tr>
                            <td colspan="7">Tidak ada data ditemukan.</td>
                        </tr>
                    <?php else: ?>
                        <?php $i = 1; ?>
                        <?php foreach ($barang as $b): ?>
                            <tr>
                                <td><?= $i++; ?></td>
                                <td>
                                    <?php 
                                        // pastikan nama kolom di database (ubah ke huruf kecil kalau perlu)
                                        $namaGambar = $b['Gambar'] ?? $b['gambar'] ?? '';

                                        // buat URL gambar dari folder public/img
                                        $gambarUrl = base_url('img/' . $namaGambar);
                                    ?>

                                    <?php if (!empty($namaGambar)): ?>
                                            <img src="<?= base_url('img/' . $b['Gambar']); ?>" 
                                            alt="Gambar <?= esc($b['Barang']); ?>" 
                                            width="80" class="rounded shadow-sm">
                                    <?php else: ?>
                                        <span class="text-muted">Tidak ada gambar</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= esc($b['Nama_Petani'] ?? $b['nama_petani']); ?></td>
                                <td><?= esc($b['Barang'] ?? $b['barang']); ?></td>
                                <td>Rp <?= number_format($b['Harga'] ?? $b['harga'], 0, ',', '.'); ?></td>
                                <td><?= esc($b['Jenis'] ?? $b['jenis']); ?></td>
                                <td>
                                    <a href="<?= base_url('barang/pesan/' . urlencode($b['Barang'] ?? $b['barang'])) ?>" class="btn btn-success btn-sm">Pesan</a>
                                    <a href="/barang/edit/<?= $b['No'] ?? $b['no']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                    <a href="/barang/hapus/<?= $b['No'] ?? $b['no']; ?>" 
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Yakin ingin menghapus <?= esc($b['Barang'] ?? $b['barang']); ?>?');">
                                       Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>

        </div>
    </div>
</div>

<?= $this->endSection(); ?>
