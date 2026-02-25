<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AllSeeder extends Seeder
{
    public function run()
    {
        // === USERS ===
        $users = [
            [
                'name'       => 'Pak Kantin',
                'email'      => 'penjual@kantin.com',
                'password'   => password_hash('password', PASSWORD_DEFAULT),
                'role'       => 'penjual',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name'       => 'Budi Siswa',
                'email'      => 'budi@siswa.com',
                'password'   => password_hash('password', PASSWORD_DEFAULT),
                'role'       => 'siswa',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name'       => 'Siti Siswa',
                'email'      => 'siti@siswa.com',
                'password'   => password_hash('password', PASSWORD_DEFAULT),
                'role'       => 'siswa',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];
        $this->db->table('users')->insertBatch($users);

        // === PRODUCTS ===
        $products = [
            [
                'user_id'     => 1,
                'nama_produk' => 'Nasi Goreng Spesial',
                'harga'       => 15000,
                'stok'        => 50,
                'deskripsi'   => 'Nasi goreng dengan telur, ayam, dan sayuran segar. Porsi jumbo!',
                'gambar'      => null,
                'kategori'    => 'makanan',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'user_id'     => 1,
                'nama_produk' => 'Mie Ayam Bakso',
                'harga'       => 12000,
                'stok'        => 30,
                'deskripsi'   => 'Mie ayam dengan bakso sapi kenyal dan kuah kaldu gurih.',
                'gambar'      => null,
                'kategori'    => 'makanan',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'user_id'     => 1,
                'nama_produk' => 'Es Teh Manis',
                'harga'       => 5000,
                'stok'        => 100,
                'deskripsi'   => 'Teh manis dingin segar, pas buat cuaca panas!',
                'gambar'      => null,
                'kategori'    => 'minuman',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'user_id'     => 1,
                'nama_produk' => 'Jus Alpukat',
                'harga'       => 10000,
                'stok'        => 25,
                'deskripsi'   => 'Jus alpukat creamy dengan susu coklat.',
                'gambar'      => null,
                'kategori'    => 'minuman',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'user_id'     => 1,
                'nama_produk' => 'Risol Mayo',
                'harga'       => 3000,
                'stok'        => 40,
                'deskripsi'   => 'Risol isi mayo, smoked beef, dan keju. Crispy!',
                'gambar'      => null,
                'kategori'    => 'snack',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'user_id'     => 1,
                'nama_produk' => 'Cireng Rujak',
                'harga'       => 5000,
                'stok'        => 60,
                'deskripsi'   => 'Cireng isi bumbu rujak pedas manis. 5 pcs per porsi.',
                'gambar'      => null,
                'kategori'    => 'snack',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ],
        ];
        $this->db->table('products')->insertBatch($products);
    }
}