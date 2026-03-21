<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;
use App\Models\UserProfile;
use CodeIgniter\HTTP\ResponseInterface;

class ProfileUser extends BaseController
{

    protected $profileModel;

    public function __construct()
    {
        $this->profileModel = new UserProfile();
    }

    public function dashboard()
    {
        $data['user'] = $this->profileModel->where('user_id', user_id())->first();
        return view('user/pages/dashboard', $data);
    }

    public function accountDetails()
    {
        $data['user'] = $this->profileModel->where('user_id', user_id())->first();
        return view('user/pages/profile/account_details', $data);
    }

    public function updateAccount()
    {
        // Validasi sesuai input di Gambar 2 (First Name, Last Name, Email, Password)
        $rules = [
            'first_name' => 'required',
            'last_name'  => 'required',
            'email'      => 'required|valid_email',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $profileData = [
            'first_name' => $this->request->getPost('first_name'),
            'last_name'  => $this->request->getPost('last_name'),
            'email'      => $this->request->getPost('email'),
        ];

        $this->profileModel->where('user_id', user_id())->set($profileData)->update();

        // Logika tambahan jika user mengganti password (opsional)
        if ($this->request->getPost('new_password')) {
            // Update password di tabel 'users'
        }

        return redirect()->to(url_to('user.account'))->with('success', 'Profil diperbarui.');
    }

    // --- MENU: ADDRESSES (Alamat) ---
    // public function address()
    // {
    //     $data['address'] = $this->profileModel->where('user_id', user_id())->first();
    //     return view('user/pages/profile/account', $data);
    // }

    public function updateProfile()
    {
        $userId = user_id();

        // Validasi gabungan profil (first_name, last_name) dan alamat (street, city, dll)
        $rules = [
            'first_name'  => 'required|min_length[2]',
            'last_name'   => 'required',
            'date_of_birth' => 'required',
            'phone_number' => 'required',
            'state' => 'required',
            'street'      => 'required',
            'city'        => 'required',
            'postal_code' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Menyiapkan data untuk satu tabel user_profiles
        $data = [
            'user_id'      => $userId, // Memastikan foreign key tetap terjaga
            'first_name'   => $this->request->getPost('first_name'),
            'last_name'    => $this->request->getPost('last_name'),
            'date_of_birth' => $this->request->getPost('date_of_birth'),
            'phone_number' => $this->request->getPost('phone_number'),
            'street'       => $this->request->getPost('street'),
            'city'         => $this->request->getPost('city'),
            'province'     => $this->request->getPost('province'),
            'state'        => $this->request->getPost('state'),
            'postal_code'  => $this->request->getPost('postal_code'),
            'updated_at'   => date('Y-m-d H:i:s'),
        ];

        // Cek apakah user sudah punya profil atau belum
        $profile = $this->profileModel->where('user_id', $userId)->first();

        if ($profile) {
            // Jika sudah ada, lakukan update berdasarkan user_id
            $this->profileModel->update($profile['profile_id'], $data);
        } else {
            // Jika belum ada, lakukan insert data baru termasuk user_id
            $this->profileModel->insert($data);
        }

        return redirect()->to('/user/dashboard')->with('message', 'Data profil dan alamat berhasil disimpan.');
    }
}
