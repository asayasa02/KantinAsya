<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/');
        }
        return view('auth/login');
    }

    public function loginProcess()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[6]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $this->userModel->verifyPassword($email, $password);

        if ($user) {
            session()->set([
                'user_id'    => $user['id'],
                'user_name'  => $user['name'],
                'user_email' => $user['email'],
                'user_role'  => $user['role'],
                'isLoggedIn' => true,
            ]);

            if ($user['role'] === 'penjual') {
                return redirect()->to('/seller')->with('success', 'Halo ' . $user['name'] . '! 👋');
            }
            return redirect()->to('/')->with('success', 'Halo ' . $user['name'] . '! 👋');
        }

        return redirect()->back()->withInput()
            ->with('error', 'Email atau password salah! 😕');
    }

    public function register()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/');
        }
        return view('auth/register');
    }

    public function registerProcess()
    {
        $rules = [
            'name'     => 'required|min_length[3]|max_length[100]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
            'confirm'  => 'required|matches[password]',
            'role'     => 'required|in_list[siswa,penjual]',
        ];

        $messages = [
            'email' => [
                'is_unique' => 'Email sudah terdaftar!'
            ],
            'confirm' => [
                'matches' => 'Konfirmasi password tidak cocok!'
            ],
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $this->userModel->save([
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => $this->request->getPost('role'),
        ]);

        return redirect()->to('/login')
            ->with('success', 'Registrasi berhasil! Silakan login 🎉');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')
            ->with('success', 'Berhasil logout! Sampai jumpa 👋');
    }
}