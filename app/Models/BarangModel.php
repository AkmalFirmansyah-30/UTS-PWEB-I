<?php

namespace App\Models;

use CodeIgniter\Model;

class BarangModel extends Model
{
    protected $table = 'penjualan_tani';
    protected $primaryKey = 'No';
    protected $allowedFields = ['No', 'Gambar', 'Nama_Petani', 'Barang', 'Harga', 'Jenis'];
    protected $useTimestamps = false; // tidak pakai created_at/updated_at

    // ✅ Tambahkan fungsi pencarian agar index() bisa jalan
    public function cari($keyword)
    {
        return $this->like('Nama_Petani', $keyword)
                    ->orLike('Barang', $keyword)
                    ->orLike('Jenis', $keyword);
    }
}
