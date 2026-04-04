<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;
use App\Models\Admin\Listing;
use App\Models\UserProfile;
use App\Models\AnimalDetailModel;
use App\Models\AnimalImageModel;
use App\Models\ProductDetailModel;
use App\Models\ProductImageModel;
use App\Models\CategoryModel;
use CodeIgniter\HTTP\ResponseInterface;

class ProfileUser extends BaseController
{

    protected $profileModel;
    protected $listingModel;
    protected $animalModel;
    protected $animalImageModel;
    protected $productModel;
    protected $productImageModel;
    protected $categoryModel;
    protected $db;

    public function __construct()
    {
        $this->profileModel = new UserProfile();
        $this->listingModel = new Listing();
        $this->animalModel = new AnimalDetailModel();
        $this->animalImageModel = new AnimalImageModel();
        $this->productModel = new ProductDetailModel();
        $this->productImageModel = new ProductImageModel();
        $this->categoryModel = new CategoryModel();
        $this->db =  \Config\Database::connect();
    }

    public function dashboard()
    {
        $userId = user_id();
        $userData = $this->profileModel->where('user_id', $userId)->first();

        if (!$userData) {
            $userData = [
                'first_name' => 'User',
                'last_name' => '',
                'date_of_birth' => '',
                'street' => '',
                'city' => '',
                'state' => '',
                'postal_code' => '',
                'phone_number' => '',
                'profile_picture' => 'default.jpg'
            ];
        }


        // Sesuaikan nama tabel: animals_details & animals_images
        $sql = "
        SELECT l.*, ai.image_path 
        FROM listings l 
        LEFT JOIN animals_details ad ON l.listing_id = ad.listing_id 
        LEFT JOIN animals_images ai ON ad.animal_detail_id = ai.animal_detail_id AND ai.cover_image = true
        WHERE l.user_id = ? AND l.listing_type = 'animal'
        
        UNION ALL
        
        SELECT l.*, pi.image_path 
        FROM listings l 
        LEFT JOIN product_details pd ON l.listing_id = pd.listing_id 
        LEFT JOIN product_images pi ON l.listing_id = pi.listing_id 
        WHERE l.user_id = ? AND l.listing_type = 'product'
        
        ORDER BY created_at DESC
    ";

        try {
            $listings = $this->db->query($sql, [$userId, $userId])->getResultArray();
        } catch (\Exception $e) {
            // Jika masih error, gunakan array kosong agar halaman tidak mati
            $listings = [];
            // Log error jika perlu: log_message('error', $e->getMessage());
        }

        return view('user/pages/dashboard', [
            'user'     => $userData,
            'listings' => $listings
        ]);
    }
    public function accountDetails()
    {
        $data['user'] = $this->profileModel->where('user_id', user_id())->first();
        return view('user/pages/profile/account_details', $data);
    }

    public function updateAccount()
    {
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

    public function updateProfile()
    {
        $userId = user_id();

        $rules = [
            'first_name'  => 'required|min_length[2]',
            'last_name'   => 'required',
            'date_of_birth' => 'required',
            'phone_number' => 'required',
            'state' => 'required',
            'street'      => 'required',
            'city'        => 'required',
            'postal_code' => 'required',
            'profile_picture' => 'is_image[profile_picture]|mime_in[profile_picture,image/jpg,image/jpeg,image/png]|max_size[profile_picture,2048]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $profile = $this->profileModel->where('user_id', $userId)->first();

        $fileGambar = $this->request->getFile('profile_picture');
        $namaGambar = $profile['profile_picture'] ?? null;

        if ($fileGambar && $fileGambar->isValid() && !$fileGambar->hasMoved()) {
            if ($namaGambar && $namaGambar != 'default.jpg' && file_exists('img/user/profile_picture' . $namaGambar)) {
                unlink('img/user/profile' . $namaGambar);
            }
            $namaGambar = $fileGambar->getRandomName();
            $fileGambar->move('img/user/profile/', $namaGambar);
            // $fileGambar->move_uploaded_file('img/user/profile', $namaGambar);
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
            'profile_picture' => $namaGambar,
            'updated_at'   => date('Y-m-d H:i:s'),
        ];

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
