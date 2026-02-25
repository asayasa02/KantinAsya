<?php

namespace App\Controllers;

use App\Models\OrderModel;
use App\Models\OrderDetailModel;
use App\Models\CartModel;
use App\Models\ProductModel;

class OrderController extends BaseController
{
    protected $orderModel;
    protected $orderDetailModel;
    protected $cartModel;
    protected $productModel;

    public function __construct()
    {
        $this->orderModel       = new OrderModel();
        $this->orderDetailModel = new OrderDetailModel();
        $this->cartModel        = new CartModel();
        $this->productModel     = new ProductModel();
    }

    public function checkout()
    {
        $userId = session()->get('user_id');
        $items  = $this->cartModel->getCartItems($userId);
        $total  = $this->cartModel->hitungTotal($userId);

        if (empty($items)) {
            return redirect()->to('/cart')
                ->with('error', 'Keranjang masih kosong! 🛒');
        }

        $data = [
            'title' => 'Checkout',
            'items' => $items,
            'total' => $total,
        ];
        return view('orders/checkout', $data);
    }

    public function processCheckout()
    {
        $userId = session()->get('user_id');
        $items  = $this->cartModel->getCartItems($userId);

        if (empty($items)) {
            return redirect()->to('/cart')
                ->with('error', 'Keranjang kosong!');
        }

        // Validasi stok semua item
        foreach ($items as $item) {
            $product = $this->productModel->find($item['product_id']);
            if (!$product || $product['stok'] < $item['jumlah']) {
                return redirect()->to('/cart')
                    ->with('error', 'Stok ' . $item['nama_produk'] . ' tidak cukup!');
            }
        }

        // Hitung total
        $total = 0;
        foreach ($items as $item) {
            $total += ($item['harga'] * $item['jumlah']);
        }

        // Buat order
        $this->orderModel->insert([
            'user_id'     => $userId,
            'total_harga' => $total,
            'status'      => OrderModel::STATUS_PENDING,
            'catatan'     => $this->request->getPost('catatan'),
        ]);
        $orderId = $this->orderModel->getInsertID();

        // Buat detail & kurangi stok
        foreach ($items as $item) {
            $product = $this->productModel->find($item['product_id']);

            $this->orderDetailModel->createFromCart($orderId, $item, $product);
            $this->productModel->kurangiStok($item['product_id'], $item['jumlah']);
        }

        // Kosongkan keranjang
        $this->cartModel->clearCart($userId);

        return redirect()->to('/orders/' . $orderId)
            ->with('success', 'Pesanan berhasil dibuat! 🎉');
    }

    public function index()
    {
        $userId = session()->get('user_id');
        $orders = $this->orderModel->where('user_id', $userId)
                                   ->orderBy('created_at', 'DESC')
                                   ->findAll();

        $data = [
            'title'  => 'Pesanan Saya',
            'orders' => $orders,
        ];
        return view('orders/index', $data);
    }

    public function detail($id)
    {
        $userId = session()->get('user_id');
        $order  = $this->orderModel->getWithUser($id);

        if (!$order || $order['user_id'] != $userId) {
            return redirect()->to('/orders')
                ->with('error', 'Pesanan tidak ditemukan!');
        }

        $details = $this->orderModel->getDetails($id);

        $data = [
            'title'   => 'Detail Pesanan #' . $id,
            'order'   => $order,
            'details' => $details,
        ];
        return view('orders/detail', $data);
    }
}