<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\API\ResponseTrait;

class TransaksiController extends ResourceController
{
    use ResponseTrait;

    public function index()
    {
        $db = \Config\Database::connect();

        $builder = $db->table('transaksi');
        $builder->select('transaksi.id_transaksi, transaksi.tanggal, transaksi.total, pelanggan.nama_pelanggan, produk.nama_produk, produk.harga');
        $builder->join('pelanggan', 'pelanggan.id_pelanggan = transaksi.id_pelanggan');
        $builder->join('produk', 'produk.id_produk = transaksi.id_produk');

        $data = $builder->get()->getResult();

        return $this->respond($data);
    }

    public function show($id = null)
    {
        $db = \Config\Database::connect();

        $builder = $db->table('transaksi');
        $builder->select('transaksi.id_transaksi, transaksi.tanggal, transaksi.total, pelanggan.nama_pelanggan, produk.nama_produk, produk.harga');
        $builder->join('pelanggan', 'pelanggan.id_pelanggan = transaksi.id_pelanggan');
        $builder->join('produk', 'produk.id_produk = transaksi.id_produk');
        $builder->where('transaksi.id_transaksi', $id);

        $data = $builder->get()->getRow();

        if ($data) {
            return $this->respond($data);
        } else {
            return $this->failNotFound('Data transaksi tidak ditemukan');
        }
    }
}
