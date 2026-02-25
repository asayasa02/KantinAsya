<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table            = 'orders';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['user_id', 'total_harga', 'status', 'catatan'];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    // Enum status yang valid
    const STATUS_PENDING    = 'pending';
    const STATUS_DIBAYAR    = 'dibayar';
    const STATUS_DIPROSES   = 'diproses';
    const STATUS_SELESAI    = 'selesai';
    const STATUS_DIBATALKAN = 'dibatalkan';

    // Relasi: Order memiliki banyak OrderDetail
    public function getDetails($orderId)
    {
        $detailModel = new OrderDetailModel();
        return $detailModel
            ->select('order_details.*, products.nama_produk, products.gambar')
            ->join('products', 'products.id = order_details.product_id')
            ->where('order_id', $orderId)
            ->findAll();
    }

    // Method: Hitung total dari detail
    public function hitungTotal($orderId)
    {
        $details = $this->getDetails($orderId);
        $total   = 0;
        foreach ($details as $detail) {
            $total += $detail['subtotal'];
        }
        $this->update($orderId, ['total_harga' => $total]);
        return $total;
    }

    // Method: Update status pesanan
    public function updateStatus($orderId, $status)
    {
        $validStatus = [
            self::STATUS_PENDING,
            self::STATUS_DIBAYAR,
            self::STATUS_DIPROSES,
            self::STATUS_SELESAI,
            self::STATUS_DIBATALKAN,
        ];

        if (in_array($status, $validStatus)) {
            return $this->update($orderId, ['status' => $status]);
        }
        return false;
    }

    // Method: Ambil order dengan info pembeli
    public function getWithUser($id = null)
    {
        $builder = $this->db->table('orders')
            ->select('orders.*, users.name as buyer_name, users.email as buyer_email')
            ->join('users', 'users.id = orders.user_id')
            ->orderBy('orders.created_at', 'DESC');

        if ($id) {
            return $builder->where('orders.id', $id)->get()->getRowArray();
        }
        return $builder->get()->getResultArray();
    }
}