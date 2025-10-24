<?php

namespace App\Models;

use CodeIgniter\Model;

class TransaksiModel extends Model
{
    protected $table = 'transaksi';
    protected $primaryKey = 'id_transaksi';
    protected $allowedFields = ['id_pelanggan', 'id_produk', 'tanggal', 'jumlah', 'total'];

    public function getAllTransaksi()
    {
        return $this->select('transaksi.*, pelanggan.nama as nama_pelanggan, produk.nama_produk, produk.kategori, produk.harga')
                    ->join('pelanggan', 'pelanggan.id_pelanggan = transaksi.id_pelanggan')
                    ->join('produk', 'produk.id_produk = transaksi.id_produk')
                    ->findAll();
    }

    public function getTransaksiById($id)
    {
        return $this->select('transaksi.*, pelanggan.nama as nama_pelanggan, produk.nama_produk, produk.kategori, produk.harga')
                    ->join('pelanggan', 'pelanggan.id_pelanggan = transaksi.id_pelanggan')
                    ->join('produk', 'produk.id_produk = transaksi.id_produk')
                    ->where('transaksi.id_transaksi', $id)
                    ->first();
    }
}
