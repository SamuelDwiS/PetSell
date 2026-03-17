<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Admin\User;
use CodeIgniter\HTTP\ResponseInterface;
use Faker\Provider\PhoneNumber;

class Users extends BaseController
{
    private $db;
    private $userModel;
    private $title;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        $this->userModel = new User();
        $this->title = 'Daftar Pengguna';
    }

    public function index()
    {
        $current = $this->request->getVar('page_user') ? $this->request->getVar('page_user  ') : 1;
        $cari = $this->request->getVar('cari');

        if ($cari) {
            $users = $this->userModel->findUser($cari);
        } else {
            $users = $this->userModel;
        }
        
        $data = [
            'users' => $users->paginate(2, 'users'),
            'title' => $this->title,
            'pager' => $this->userModel->pager,
            'current' => $current
        ];
        return view('admin/layouts/users/index', $data);
    }

    public function new()
    {
        $data = [
            'title' => 'Form Tambah Data User',
            'validation' => \Config\Services::validation()
        ];
        return view('admin/layouts/users/create', $data);
    }

    // public function create()
    // {

    //     $rules = [
    //         'username' => 'required|min_length[3]|max_length[255]',
    //         'password' => 'required|min_length[6]',
    //         'email' => 'required|valid_email|is_unique[users.email]',
    //         'phone_number' => 'required|min_length[11]'
    //     ];



    //     if (!$this->validate($rules)) {
    //         $data = [
    //             'title' => 'Form Tambah Data User',
    //             'validation' => $this->validator
    //         ];

    //         return view('admin/layouts/users/create', $data);
    //     } else {
    //         $db = $this->db;

    //         $users = $db->table('users');
    //         $profiles = $db->table('user_profiles');

    //         $db->transStart();

    //         $userData = [
    //             'username' => $this->request->getPost('username'),
    //             'password' => password_hash($this->request->getPost('password'), PASSWORD_BCRYPT),
    //             'email' => $this->request->getPost('email'),
    //             'phone_number' => $this->request->getPost('phone_number'),
    //             'role' => $this->request->getPost('role'),
    //         ];
    //         $this->userModel->insert($userData);

    //         $userId = $db->insertID();

    //         $profileData = [
    //             'user_id' => $userId,
    //             'first_name' => $this->request->getPost('first_name') ?? '',
    //             'last_name' => $this->request->getPost('last_name') ?? '',
    //             'date_of_birth' => $this->request->getPost('date_of_birth') ?? '',
    //             'state' => $this->request->getPost('state') ?? '',
    //             'province' => $this->request->getPost('province') ?? '',
    //             'street' => $this->request->getPost('street') ?? '',
    //             'city' => $this->request->getPost('city') ?? '',
    //             'postal_code' => $this->request->getPost('postal_code') ?? '',
    //             'phone_number' => $this->request->getPost('phone_number') ?? '',
    //             'profile_picture' => $this->request->getPost('profile_picture') ?? '',
    //             'address' => $this->request->getPost('address') ?? '',
    //         ];

    //         $profiles->insert($profileData);

    //         $db->transComplete();
    //         return redirect()->to(site_url('admin/users'))->with('success', 'User berhasil ditambahkan');
    //     }
    // }

    public function create()
    {
        $rules = [
            'username' => 'required|min_length[3]|max_length[255]',
            'password' => 'required|min_length[6]',
            'email' => 'required|valid_email|is_unique[users.email]',
            'phone_number' => 'required|min_length[11]'
        ];

        if (!$this->validate($rules)) {

            $data = [
                'title' => 'Form Tambah Data User',
                'validation' => $this->validator
            ];

            return view('admin/layouts/users/create', $data);
        }

        $userData = [
            'username' => $this->request->getPost('username'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_BCRYPT),
            'email' => $this->request->getPost('email'),
            'phone_number' => $this->request->getPost('phone_number'),
            'role' => 'user'
        ];

        $this->userModel->insert($userData);

        return redirect()->to(site_url('admin/users'))->with('success', 'User berhasil ditambahkan');
    }

    public function edit($id)
    {
        $user = $this->userModel->find($id);
        if (!$user) {
            return redirect()->to(site_url('admin/users'))->with('error', 'User tidak ditemukan');
        }
        $data = [
            'title' => 'Form Edit Data User',
            'user' => $user,
            'validation' => \Config\Services::validation()
        ];
        return view('admin/layouts/users/create', $data);
    }


    public function delete($id)
    {
        $user = $this->userModel->delete($id);
        if (!$user) {
            return redirect()->to(site_url('admin/users'))->with('error', 'User tidak ditemukan');
        }
        return redirect()->to(site_url('admin/users'))->with('success', 'User berhasil dihapus');
    }
}
