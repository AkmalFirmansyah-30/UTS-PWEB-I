<?php
namespace App\Models;
use CodeIgniter\Model;

class PesananModel extends Model {
    protected $table = 'penjualan_tani';
    protected $primaryKey = 'id_pesanan';
    protected $allowedFields = ['Nama_Petani','Barang','Jumlah','Total','Tanggal'];
}
