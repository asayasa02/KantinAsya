<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderDetailModel extends Model
{
    protected $table            = 'order_details';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'order_id', 'product_id', 'jumlah', 'harga_satuan', 'subtotal'
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Method: Hitung subtotal otomatis
    public function hitungSubtotal($hargaSatuan, $jumlah)
    {
        return $hargaSatuan * $jumlah;
    }

    // Method: Buat detail dari cart item
    public function createFromCart($orderId, $cartItem, $product)
    {
        $subtotal = $this->hitungSubtotal($product['harga'], $cartItem['jumlah']);

        return $this->insert([
            'order_id'     => $orderId,
            'product_id'   => $cartItem['product_id'],
            'jumlah'       => $cartItem['jumlah'],
            'harga_satuan' => $product['harga'],
            'subtotal'     => $subtotal,
        ]);
    }
}