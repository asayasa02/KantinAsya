<?php

namespace App\Controllers;

use App\Models\CartModel;
use App\Models\ProductModel;

class CartController extends BaseController
{
    protected $cartModel;
    protected $productModel;

    public function __construct()
    {
        $this->cartModel    = new CartModel();
        $this->productModel = new ProductModel();
    }

    public function index()
    {
        $userId = session()->get('user_id');
        $items  = $this->cartModel->getCartItems($userId);
        $total  = $this->cartModel->hitungTotal($userId);

        $data = [
            'title' => 'Keranjang Belanja',
            'items' => $items,
            'total' => $total,
        ];
        return view('cart/index', $data);
    }

    public function add()
    {
        $userId    = session()->get('user_id');
        $productId = $this->request->getPost('product_id');
        $jumlah    = (int)($this->request->getPost('jumlah') ?? 1);

        // Cek produk ada & stok cukup
        $product = $this->productModel->find($productId);
        if (!$product) {
            return redirect()->back()->with('error', 'Produk tidak ditemukan!');
        }

        // Cek stok
        $existing   = $this->cartModel->where('user_id', $userId)
                                      ->where('product_id', $productId)->first();
        $currentQty = $existing ? $existing['jumlah'] : 0;

        if (($currentQty + $jumlah) > $product['stok']) {
            return redirect()->back()
                ->with('error', 'Stok tidak cukup! Tersisa ' . $product['stok'] . ' 😕');
        }

        $this->cartModel->addToCart($userId, $productId, $jumlah);

        return redirect()->back()
            ->with('success', $product['nama_produk'] . ' ditambahkan ke keranjang! 🛒');
    }

    public function update($id)
    {
        $userId = session()->get('user_id');
        $jumlah = (int)$this->request->getPost('jumlah');

        $cartItem = $this->cartModel->find($id);
        if (!$cartItem || $cartItem['user_id'] != $userId) {
            return redirect()->to('/cart')->with('error', 'Item tidak ditemukan!');
        }

        // Cek stok
        $product = $this->productModel->find($cartItem['product_id']);
        if ($jumlah > $product['stok']) {
            return redirect()->to('/cart')
                ->with('error', 'Stok tidak cukup! Tersisa ' . $product['stok']);
        }

        if ($jumlah <= 0) {
            $this->cartModel->delete($id);
        } else {
            $this->cartModel->update($id, ['jumlah' => $jumlah]);
        }

        return redirect()->to('/cart')->with('success', 'Keranjang diupdate! ✅');
    }

    public function remove($id)
    {
        $userId   = session()->get('user_id');
        $cartItem = $this->cartModel->find($id);

        if (!$cartItem || $cartItem['user_id'] != $userId) {
            return redirect()->to('/cart')->with('error', 'Item tidak ditemukan!');
        }

        $this->cartModel->delete($id);
        return redirect()->to('/cart')->with('success', 'Item dihapus dari keranjang! 🗑️');
    }
}