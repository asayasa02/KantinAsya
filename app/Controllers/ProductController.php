<?php

namespace App\Controllers;

use App\Models\ProductModel;

class ProductController extends BaseController
{
    protected $productModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
    }

    public function index()
    {
        $userId = session()->get('user_id');
        $data = [
            'title'    => 'Produk Saya',
            'products' => $this->productModel->where('user_id', $userId)
                                             ->orderBy('created_at', 'DESC')
                                             ->findAll(),
        ];
        return view('products/index', $data);
    }

    public function create()
    {
        $data = ['title' => 'Tambah Produk'];
        return view('products/create', $data);
    }

    public function store()
    {
        $rules = [
            'nama_produk' => 'required|min_length[3]',
            'harga'       => 'required|numeric|greater_than[0]',
            'stok'        => 'required|numeric|greater_than_equal_to[0]',
            'kategori'    => 'required|in_list[makanan,minuman,snack,lainnya]',
            'deskripsi'   => 'required',
            'gambar'      => 'permit_empty|uploaded[gambar]|max_size[gambar,2048]|is_image[gambar]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $gambar    = $this->request->getFile('gambar');
        $namaGambar = null;

        if ($gambar && $gambar->isValid() && !$gambar->hasMoved()) {
            $namaGambar = $gambar->getRandomName();
            $gambar->move(FCPATH . 'uploads/products', $namaGambar);
        }

        $this->productModel->save([
            'user_id'     => session()->get('user_id'),
            'nama_produk' => $this->request->getPost('nama_produk'),
            'harga'       => $this->request->getPost('harga'),
            'stok'        => $this->request->getPost('stok'),
            'deskripsi'   => $this->request->getPost('deskripsi'),
            'gambar'      => $namaGambar,
            'kategori'    => $this->request->getPost('kategori'),
        ]);

        return redirect()->to('/seller/products')
            ->with('success', 'Produk berhasil ditambahkan! 🎉');
    }

    public function edit($id)
    {
        $product = $this->productModel->find($id);

        if (!$product || $product['user_id'] != session()->get('user_id')) {
            return redirect()->to('/seller/products')
                ->with('error', 'Produk tidak ditemukan! 😕');
        }

        $data = [
            'title'   => 'Edit Produk',
            'product' => $product,
        ];
        return view('products/edit', $data);
    }

    public function update($id)
    {
        $product = $this->productModel->find($id);

        if (!$product || $product['user_id'] != session()->get('user_id')) {
            return redirect()->to('/seller/products')
                ->with('error', 'Produk tidak ditemukan!');
        }

        $rules = [
            'nama_produk' => 'required|min_length[3]',
            'harga'       => 'required|numeric|greater_than[0]',
            'stok'        => 'required|numeric|greater_than_equal_to[0]',
            'kategori'    => 'required|in_list[makanan,minuman,snack,lainnya]',
            'deskripsi'   => 'required',
            'gambar'      => 'permit_empty|max_size[gambar,2048]|is_image[gambar]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $gambar    = $this->request->getFile('gambar');
        $namaGambar = $product['gambar'];

        if ($gambar && $gambar->isValid() && !$gambar->hasMoved()) {
            // Hapus gambar lama
            if ($namaGambar && file_exists(FCPATH . 'uploads/products/' . $namaGambar)) {
                unlink(FCPATH . 'uploads/products/' . $namaGambar);
            }
            $namaGambar = $gambar->getRandomName();
            $gambar->move(FCPATH . 'uploads/products', $namaGambar);
        }

        $this->productModel->update($id, [
            'nama_produk' => $this->request->getPost('nama_produk'),
            'harga'       => $this->request->getPost('harga'),
            'stok'        => $this->request->getPost('stok'),
            'deskripsi'   => $this->request->getPost('deskripsi'),
            'gambar'      => $namaGambar,
            'kategori'    => $this->request->getPost('kategori'),
        ]);

        return redirect()->to('/seller/products')
            ->with('success', 'Produk berhasil diupdate! ✅');
    }

    public function delete($id)
    {
        $product = $this->productModel->find($id);

        if (!$product || $product['user_id'] != session()->get('user_id')) {
            return redirect()->to('/seller/products')
                ->with('error', 'Produk tidak ditemukan!');
        }

        // Hapus gambar
        if ($product['gambar'] && file_exists(FCPATH . 'uploads/products/' . $product['gambar'])) {
            unlink(FCPATH . 'uploads/products/' . $product['gambar']);
        }

        $this->productModel->delete($id);

        return redirect()->to('/seller/products')
            ->with('success', 'Produk berhasil dihapus! 🗑️');
    }
}