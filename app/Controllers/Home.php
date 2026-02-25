<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\CartModel;

class Home extends BaseController
{
    protected $productModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
    }

    public function index()
    {
        $data = [
            'title'    => 'Beranda - Kantin Digital',
            'products' => $this->productModel->getWithSeller(),
        ];
        return view('home/index', $data);
    }

    public function menu()
    {
        $kategori = $this->request->getGet('kategori');

        $builder = $this->productModel->where('stok >', 0);
        if ($kategori && $kategori !== 'semua') {
            $builder->where('kategori', $kategori);
        }

        $data = [
            'title'           => 'Menu - Kantin Digital',
            'products'        => $builder->orderBy('created_at', 'DESC')->findAll(),
            'activeKategori'  => $kategori ?? 'semua',
        ];
        return view('home/menu', $data);
    }

    public function detail($id)
    {
        $product = $this->productModel->getWithSeller($id);

        if (!$product) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'title'   => $product['nama_produk'] . ' - Kantin Digital',
            'product' => $product,
        ];
        return view('home/detail', $data);
    }
}