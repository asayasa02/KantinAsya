<?php

namespace App\Models;

use CodeIgniter\Model;

class CartModel extends Model
{
    protected $table            = 'carts';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['user_id', 'product_id', 'jumlah'];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    // Method: Ambil semua item cart user beserta info produk
    public function getCartItems($userId)
    {
        return $this->select('carts.*, products.nama_produk, products.harga, products.stok, products.gambar, products.kategori')
                    ->join('products', 'products.id = carts.product_id')
                    ->where('carts.user_id', $userId)
                    ->findAll();
    }

    // Method: Tambah ke keranjang (atau update jumlah jika sudah ada)
    public function addToCart($userId, $productId, $jumlah = 1)
    {
        $existing = $this->where('user_id', $userId)
                         ->where('product_id', $productId)
                         ->first();

        if ($existing) {
            $newQty = $existing['jumlah'] + $jumlah;
            return $this->update($existing['id'], ['jumlah' => $newQty]);
        }

        return $this->insert([
            'user_id'    => $userId,
            'product_id' => $productId,
            'jumlah'     => $jumlah,
        ]);
    }

    // Method: Hitung total harga keranjang
    public function hitungTotal($userId)
    {
        $items = $this->getCartItems($userId);
        $total = 0;
        foreach ($items as $item) {
            $total += ($item['harga'] * $item['jumlah']);
        }
        return $total;
    }

    // Method: Hitung jumlah item di cart
    public function countItems($userId)
    {
        return $this->where('user_id', $userId)->countAllResults();
    }

    // Method: Kosongkan keranjang user
    public function clearCart($userId)
    {
        return $this->where('user_id', $userId)->delete();
    }
}