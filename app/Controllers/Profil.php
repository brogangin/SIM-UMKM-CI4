<?php

namespace App\Controllers;

use App\Models\User;

class Profil extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function index()
    {
        // Check if user is logged in
        $authCheck = $this->requireAuth();
        if ($authCheck) return $authCheck;

        // Get current user data
        $userId = session()->get('user_id');
        $user = $this->userModel->find($userId);

        if (!$user) {
            return redirect()->to('/login')->with('error', 'User tidak ditemukan');
        }

        $data = [
            "header" => "Profil User",
            "active" => "profil-akun",
            "user" => $user,
            "validation" => \Config\Services::validation()
        ];

        return view("akun/profil", $data);
    }

    public function update()
    {
        // Check if user is logged in
        $authCheck = $this->requireAuth();
        if ($authCheck) return $authCheck;

        $userId = session()->get('user_id');
        $user = $this->userModel->find($userId);

        if (!$user) {
            return redirect()->to('/login')->with('error', 'User tidak ditemukan');
        }

        $validation = \Config\Services::validation();
        
        $validation->setRules([
            'username' => "required|is_unique[users.username,user_id,{$userId}]",
            'nama' => 'required',
            'email' => "permit_empty|valid_email|is_unique[users.email,user_id,{$userId}]",
            'no_telepon' => 'permit_empty',
            'password' => 'permit_empty|min_length[6]',
            'password_confirm' => 'permit_empty|matches[password]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $userData = [
            'username' => $this->request->getPost('username'),
            'nama' => $this->request->getPost('nama'),
            'email' => $this->request->getPost('email'),
            'no_telepon' => $this->request->getPost('no_telepon')
        ];

        // Update password if provided
        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $userData['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        if ($this->userModel->update($userId, $userData)) {
            // Update session data
            session()->set([
                'nama' => $userData['nama'],
                'username' => $userData['username']
            ]);
            
            return redirect()->to('akun/profil')->with('success', 'Profil berhasil diupdate');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal mengupdate profil');
        }
    }
}
