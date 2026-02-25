<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\OrderModel;
use App\Models\OrderDetailModel;

class SellerController extends BaseController
{
    protected $productModel;
    protected $orderModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
        $this->orderModel   = new OrderModel();
    }

    public function index()
    {
        $userId   = session()->get('user_id');
        $products = $this->productModel->where('user_id', $userId)->findAll();

        // Statistik
        $totalProduk = count($products);
        $totalStok   = array_sum(array_column($products, 'stok'));

        // Hitung pesanan yang mengandung produk penjual ini
        $orderIds = $this->getSellerOrderIds($userId);
        $totalPesanan   = count($orderIds);
        $pesananPending = 0;

        if (!empty($orderIds)) {
            $pesananPending = $this->orderModel
                ->whereIn('id', $orderIds)
                ->where('status', 'pending')
                ->countAllResults();
        }

        $data = [
            'title'          => 'Dashboard Penjual',
            'totalProduk'    => $totalProduk,
            'totalStok'      => $totalStok,
            'totalPesanan'   => $totalPesanan,
            'pesananPending' => $pesananPending,
        ];
        return view('seller/dashboard', $data);
    }

    public function orders()
    {
        $userId   = session()->get('user_id');
        $orderIds = $this->getSellerOrderIds($userId);
        $orders   = [];

        if (!empty($orderIds)) {
            $orders = $this->orderModel
                ->select('orders.*, users.name as buyer_name')
                ->join('users', 'users.id = orders.user_id')
                ->whereIn('orders.id', $orderIds)
                ->orderBy('orders.created_at', 'DESC')
                ->findAll();
        }

        $data = [
            'title'  => 'Pesanan Masuk',
            'orders' => $orders,
        ];
        return view('seller/orders', $data);
    }

    public function orderDetail($id)
    {
        $order   = $this->orderModel->getWithUser($id);
        $details = $this->orderModel->getDetails($id);

        if (!$order) {
            return redirect()->to('/seller/orders')
                ->with('error', 'Pesanan tidak ditemukan!');
        }

        $data = [
            'title'   => 'Detail Pesanan #' . $id,
            'order'   => $order,
            'details' => $details,
        ];
        return view('seller/order_detail', $data);
    }

    public function updateStatus($id)
    {
        $status = $this->request->getPost('status');
        $result = $this->orderModel->updateStatus($id, $status);

        if ($result) {
            return redirect()->to('/seller/orders/' . $id)
                ->with('success', 'Status pesanan diupdate! ✅');
        }

        return redirect()->back()
            ->with('error', 'Gagal update status!');
    }

    // Helper: Ambil order ID yang mengandung produk penjual
    private function getSellerOrderIds($sellerId)
    {
        $db     = \Config\Database::connect();
        $result = $db->table('order_details')
            ->select('DISTINCT(order_details.order_id)')
            ->join('products', 'products.id = order_details.product_id')
            ->where('products.user_id', $sellerId)
            ->get()
            ->getResultArray();

        return array_column($result, 'order_id');
    }
}