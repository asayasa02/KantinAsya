<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['name', 'email', 'password', 'role'];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    // Relasi: User memiliki banyak Product
    public function getProducts($userId)
    {
        $productModel = new ProductModel();
        return $productModel->where('user_id', $userId)->findAll();
    }

    // Relasi: User memiliki banyak Order
    public function getOrders($userId)
    {
        $orderModel = new OrderModel();
        return $orderModel->where('user_id', $userId)
                          ->orderBy('created_at', 'DESC')
                          ->findAll();
    }

    // Method: Verifikasi password
    public function verifyPassword($email, $password)
    {
        $user = $this->where('email', $email)->first();
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }
}