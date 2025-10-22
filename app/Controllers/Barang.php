<?php

namespace App\Controllers;

use App\Models\BarangModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Barang extends BaseController
{
    protected $BarangModel;

    public function __construct()
    {
        $this->BarangModel = new BarangModel();
    }

    // ============================================================
    // 🏠 HALAMAN UTAMA (DAFTAR BARANG)
    // ============================================================
    public function index()
    {
        $cari = $this->request->getVar('cari');
        $current = $this->request->getVar('page_Barang') ?? 1;

        if ($cari) {
            $barangData = $this->BarangModel
                ->like('Barang', $cari)
                ->orLike('Nama_Petani', $cari)
                ->orderBy('No', 'DESC')
                ->paginate(5, 'Barang');
        } else {
            $barangData = $this->BarangModel
                ->orderBy('No', 'DESC')
                ->paginate(5, 'Barang');
        }

        $data = [
            'title'   => 'Daftar Barang Tani',
            'barang'  => $barangData,
            'pager'   => $this->BarangModel->pager,
            'current' => $current,
            'cari'    => $cari,
            'pesan'   => session()->getFlashdata('pesan')
        ];

        return view('barang/index', $data);
    }

    // ============================================================
    // ➕ TAMBAH DATA BARANG
    // ============================================================
    public function tambah()
    {
        $data = [
            'title' => 'Form Tambah Data Barang'
        ];
        return view('barang/tambah', $data);
    }

    public function simpan()
    {
        $fileGambar = $this->request->getFile('Gambar');
        $namaGambar = 'default.png';

        // Jika ada gambar diupload
        if ($fileGambar && $fileGambar->isValid() && !$fileGambar->hasMoved()) {
            $ext = $fileGambar->getClientExtension();
            $namaAsli = pathinfo($fileGambar->getName(), PATHINFO_FILENAME);
            $namaGambar = $namaAsli . '.' . $ext;
            $fileGambar->move(FCPATH . 'img', $namaGambar);
        }

        // No manual
        $noBarang = $this->request->getVar('No');

        $cekDuplikat = $this->BarangModel->where('No', $noBarang)->first();
        if ($cekDuplikat) {
            session()->setFlashdata('pesan', "❌ Nomor <b>$noBarang</b> sudah digunakan, silakan pakai nomor lain.");
            return redirect()->back()->withInput();
        }

        $this->BarangModel->insert([
            'No'          => $noBarang,
            'Gambar'      => $namaGambar,
            'Nama_Petani' => $this->request->getVar('Nama_Petani'),
            'Barang'      => $this->request->getVar('Barang'),
            'Harga'       => $this->request->getVar('Harga'),
            'Jenis'       => $this->request->getVar('Jenis')
        ]);

        session()->setFlashdata('pesan', '✅ Data berhasil ditambahkan!');
        return redirect()->to('/barang');
    }

    // ============================================================
    // ✏️ EDIT DATA BARANG
    // ============================================================
    public function edit($no)
    {
        $barang = $this->BarangModel->find($no);

        if (!$barang) {
            throw new PageNotFoundException("Data dengan No $no tidak ditemukan.");
        }

        $data = [
            'title'  => 'Form Edit Data Barang',
            'barang' => $barang
        ];

        return view('barang/edit', $data);
    }

    public function update($no)
    {
        $fileGambar = $this->request->getFile('Gambar');
        $gambarLama = $this->request->getVar('gambarLama');
        $namaGambar = $gambarLama;

        // Jika upload gambar baru
        if ($fileGambar && $fileGambar->isValid() && !$fileGambar->hasMoved()) {
            $ext = $fileGambar->getClientExtension();
            $namaAsli = pathinfo($fileGambar->getName(), PATHINFO_FILENAME);
            $namaGambar = $namaAsli . '.' . $ext;

            $fileGambar->move(FCPATH . 'img', $namaGambar);

            // Hapus gambar lama jika bukan default
            if ($gambarLama != 'default.png' && file_exists(FCPATH . 'img/' . $gambarLama)) {
                unlink(FCPATH . 'img/' . $gambarLama);
            }
        }

        $this->BarangModel->update($no, [
            'Gambar'      => $namaGambar,
            'Nama_Petani' => $this->request->getVar('Nama_Petani'),
            'Barang'      => $this->request->getVar('Barang'),
            'Harga'       => $this->request->getVar('Harga'),
            'Jenis'       => $this->request->getVar('Jenis')
        ]);

        session()->setFlashdata('pesan', '✏️ Data berhasil diubah!');
        return redirect()->to('/barang');
    }

    // ============================================================
    // 🗑️ HAPUS DATA BARANG
    // ============================================================
    public function hapus($no = null)
    {
        if ($no === null) {
            session()->setFlashdata('pesan', '❌ Gagal menghapus: Nomor barang tidak ditemukan.');
            return redirect()->to('/barang');
        }

        $barang = $this->BarangModel->find($no);

        if (!$barang) {
            session()->setFlashdata('pesan', '⚠️ Data barang tidak ditemukan.');
            return redirect()->to('/barang');
        }

        // Hapus file gambar jika bukan default
        if ($barang['Gambar'] != 'default.png' && file_exists(FCPATH . 'img/' . $barang['Gambar'])) {
            unlink(FCPATH . 'img/' . $barang['Gambar']);
        }

        $this->BarangModel->delete($no);

        session()->setFlashdata('pesan', '🗑️ Data berhasil dihapus!');
        return redirect()->to('/barang');
    }

    // ============================================================
    // 🛒 PESANAN BARANG
    // ============================================================
    public function pesan($namaBarang)
    {
        $barang = $this->BarangModel
            ->where('Barang', urldecode($namaBarang))
            ->first();

        if (!$barang) {
            throw PageNotFoundException::forPageNotFound("Barang $namaBarang tidak ditemukan.");
        }

        $data = [
            'title'  => 'Detail Pesanan',
            'Barang' => $barang
        ];

        return view('barang/pesan', $data);
    }

    public function simpanPesanan()
    {
        $namaPetani = $this->request->getVar('Nama_Petani');
        $barang     = $this->request->getVar('Barang');

        session()->setFlashdata('pesan', "Pesanan untuk barang <b>$barang</b> dari petani <b>$namaPetani</b> berhasil dilakukan!");
        return redirect()->to('/barang');
    }
}
