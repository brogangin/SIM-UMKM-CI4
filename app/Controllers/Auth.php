<?php

namespace App\Controllers;

use App\Models\User;

class Auth extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new User();
        helper(['form', 'url']);
    }

    public function login()
    {
        // If user is already logged in, redirect to appropriate dashboard
        if (session()->get('isLoggedIn')) {
            return $this->redirectToDashboard(session()->get('role'));
        }

        $data = [
            'title' => 'Login - SIM UMKM',
            'validation' => \Config\Services::validation()
        ];

        return view('auth/login', $data);
    }

    public function authenticate()
    {
        try {
            $validation = \Config\Services::validation();
            
            $validation->setRules([
                'username' => 'required',
                'password' => 'required'
            ]);

            if (!$validation->withRequest($this->request)->run()) {
                return redirect()->back()->withInput()->with('errors', $validation->getErrors());
            }

            $username = $this->request->getPost('username');
            $password = $this->request->getPost('password');

            // Debug: Check if we can connect to database
            if (!$this->userModel->db->tableExists('users')) {
                return redirect()->back()->withInput()->with('error', 'Database connection error: users table not found');
            }

            // Get user from database
            $user = $this->userModel->where('username', $username)->first();

            if (!$user) {
                return redirect()->back()->withInput()->with('error', 'Username tidak ditemukan');
            }

            // Check if password field exists and verify
            if (!isset($user['password'])) {
                return redirect()->back()->withInput()->with('error', 'User data incomplete');
            }

            // For development: allow plain text passwords if they match
            $passwordMatch = false;
            if (password_verify($password, $user['password'])) {
                $passwordMatch = true;
            } elseif ($password === $user['password']) {
                // For development only - plain text password
                $passwordMatch = true;
            }

            if ($passwordMatch) {
                // Login successful
                $sessionData = [
                    'user_id' => $user['user_id'],
                    'username' => $user['username'],
                    'nama' => $user['nama'],
                    'role' => $user['role'],
                    'isLoggedIn' => true
                ];

                session()->set($sessionData);

                // Redirect based on role
                return $this->redirectToDashboard($user['role']);
            } else {
                // Login failed
                return redirect()->back()->withInput()->with('error', 'Password salah');
            }
        } catch (\Exception $e) {
            // Log the error for debugging
            log_message('error', 'Auth error: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'System error: ' . $e->getMessage());
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/')->with('success', 'Anda telah berhasil logout');
    }

    private function redirectToDashboard($role)
    {
        switch ($role) {
            case 'admin':
                return redirect()->to('/admin/dashboard');
            case 'dosen':
                return redirect()->to('/dosen/dashboard');
            case 'umkm':
                return redirect()->to('/umkm/dashboard');
            default:
                return redirect()->to('/');
        }
    }

    public function register()
    {
        // Only for testing purposes - remove in production
        if (ENVIRONMENT !== 'development') {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Page not found');
        }

        $data = [
            'title' => 'Register - SIM UMKM',
            'validation' => \Config\Services::validation()
        ];

        return view('auth/register', $data);
    }

    public function createAccount()
    {
        // Only for testing purposes - remove in production
        if (ENVIRONMENT !== 'development') {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Page not found');
        }

        $validation = \Config\Services::validation();
        
        $validation->setRules([
            'username' => 'required|is_unique[users.username]',
            'password' => 'required|min_length[6]',
            'nama' => 'required',
            'email' => 'permit_empty|valid_email|is_unique[users.email]',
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
            return redirect()->to('/')->with('success', 'Akun berhasil dibuat. Silakan login.');
        } else {
            return redirect()->back()->withInput()->with('error', 'Gagal membuat akun');
        }
    }
}