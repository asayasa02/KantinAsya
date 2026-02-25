<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table            = 'products';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'user_id', 'nama_produk', 'harga', 'stok',
        'deskripsi', 'gambar', 'kategori'
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Relasi: Product dimiliki oleh User (penjual)
    public function getSeller($productId)
    {
        $product   = $this->find($productId);
        $userModel = new UserModel();
        return $userModel->find($product['user_id']);
    }

    // Method: Cek apakah stok tersedia
    public function isAvailable($productId, $jumlah = 1)
    {
        $product = $this->find($productId);
        return $product && $product['stok'] >= $jumlah;
    }

    // Method: Kurangi stok
    public function kurangiStok($productId, $jumlah)
    {
        $product = $this->find($productId);
        if ($product) {
            $stokBaru = $product['stok'] - $jumlah;
            return $this->update($productId, ['stok' => max(0, $stokBaru)]);
        }
        return false;
    }

    // Method: Ambil produk berdasarkan kategori
    public function getByKategori($kategori)
    {
        return $this->where('kategori', $kategori)
                    ->where('stok >', 0)
                    ->findAll();
    }

    // Method: Ambil produk dengan info penjual
    public function getWithSeller($id = null)
    {
        $builder = $this->db->table('products')
            ->select('products.*, users.name as seller_name')
            ->join('users', 'users.id = products.user_id');

        if ($id) {
            return $builder->where('products.id', $id)->get()->getRowArray();
        }
        return $builder->orderBy('products.created_at', 'DESC')->get()->getResultArray();
    }
}