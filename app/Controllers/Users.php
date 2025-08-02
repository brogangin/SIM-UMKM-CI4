<?php

namespace App\Controllers;

use App\Models\User;

class Users extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function index()
    {
        // Check if user is admin
        $authCheck = $this->requireRole('admin');
        if ($authCheck) return $authCheck;

        $users = $this->userModel->findAll();
        
        $data = [
            "header" => "Data Users",
            "active" => "data-users",
            "users" => $users
        ];

        return view("admin/users/index", $data);
    }

    public function create()
    {
        $authCheck = $this->requireRole('admin');
        if ($authCheck) return $authCheck;
        
        $data = [
            "header" => "Tambah User",
            "active" => "data-users"
        ];

        return view("admin/users/create", $data);
    }

    public function store()
    {
        $authCheck = $this->requireRole('admin');
        if ($authCheck) return $authCheck;
        
        $validation = \Config\Services::validation();
        
        $validation->setRules([
            'username' => 'required|is_unique[users.username]',
            'password' => 'required|min_length[6]',
            'nama' => 'required',
            'email' => 'permit_empty|valid_email|is_unique[users.email]',
            'no_telepon' => 'permit_empty',
            'role' => 'required|in_list[admin,dosen,umkm]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $userData = [
            'username' => $this->request->getPost('username'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'nama' => $this->request->getPost('nama'),
            'email' => $this->request->getPost('email'),
            'no_telepon' => $this->request->getPost('no_telepon'),
            'role' => $this->request->getPost('role'),
            'created_at' => date('Y-m-d H:i:s')
        ];

        if ($this->userModel->insert($userData)) {
            return redirect()->to('admin/users')->with('success', 'User berhasil ditambahkan');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan user');
        }
    }

    public function edit($id)
    {
        $authCheck = $this->requireRole('admin');
        if ($authCheck) return $authCheck;
        
        // Prevent admin from editing themselves
        if ($id == session()->get('user_id')) {
            return redirect()->to('admin/users')->with('error', 'Anda tidak dapat mengedit akun Anda sendiri');
        }
        
        $user = $this->userModel->find($id);
        
        if (!$user) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('User tidak ditemukan');
        }

        $data = [
            "header" => "Edit User",
            "active" => "data-users",
            "user" => $user
        ];

        return view("admin/users/edit", $data);
    }

    public function update($id)
    {
        $authCheck = $this->requireRole('admin');
        if ($authCheck) return $authCheck;
        
        // Prevent admin from updating themselves
        if ($id == session()->get('user_id')) {
            return redirect()->to('admin/users')->with('error', 'Anda tidak dapat mengupdate akun Anda sendiri');
        }
        
        $user = $this->userModel->find($id);
        
        if (!$user) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('User tidak ditemukan');
        }

        $validation = \Config\Services::validation();
        
        $validation->setRules([
            'username' => "required|is_unique[users.username,user_id,{$id}]",
            'nama' => 'required',
            'email' => "permit_empty|valid_email|is_unique[users.email,user_id,{$id}]",
            'no_telepon' => 'permit_empty',
            'role' => 'required|in_list[admin,dosen,umkm]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $userData = [
            'username' => $this->request->getPost('username'),
            'nama' => $this->request->getPost('nama'),
            'email' => $this->request->getPost('email'),
            'no_telepon' => $this->request->getPost('no_telepon'),
            'role' => $this->request->getPost('role')
        ];

        // Update password if provided
        if ($this->request->getPost('password')) {
            $userData['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
        }

        if ($this->userModel->update($id, $userData)) {
            return redirect()->to('admin/users')->with('success', 'User berhasil diupdate');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal mengupdate user');
        }
    }

    public function delete($id)
    {
        $authCheck = $this->requireRole('admin');
        if ($authCheck) return $authCheck;
        
        // Prevent admin from deleting themselves
        if ($id == session()->get('user_id')) {
            return redirect()->to('admin/users')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri');
        }
        
        $user = $this->userModel->find($id);
        
        if (!$user) {
            return redirect()->to('admin/users')->with('error', 'User tidak ditemukan');
        }

        if ($this->userModel->delete($id)) {
            return redirect()->to('admin/users')->with('success', 'User berhasil dihapus');
        } else {
            return redirect()->to('admin/users')->with('error', 'Gagal menghapus user');
        }
    }
}
