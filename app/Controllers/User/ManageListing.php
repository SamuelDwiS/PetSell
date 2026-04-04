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
use PSpell\Config;

class ManageListing extends BaseController
{

    protected $listingModel;
    protected $animalModel;
    protected $animalImageModel;
    protected $productModel;
    protected $productImageModel;
    protected $categoryModel;
    protected $db;

    public function __construct()
    {
        $this->listingModel = new Listing();
        $this->animalModel = new AnimalDetailModel();
        $this->animalImageModel = new AnimalImageModel();
        $this->productModel = new ProductDetailModel();
        $this->productImageModel = new ProductImageModel();
        $this->categoryModel = new CategoryModel();
        $this->db =  \Config\Database::connect();
    }

    public function addListing()
    {
        $dataCategories = $this->categoryModel->findAll();
        return view('user/pages/listings/add_listing', compact('dataCategories'));
    }

    // New separate methods for animal and product listings
    public function addAnimalListing()
    {
        $dataCategories = $this->categoryModel->where('category_name', 'Animal')->findAll();
        return view('user/pages/listings/add_animal_listing', compact('dataCategories'));
    }

    public function addProductListing()
    {
        $dataCategories = $this->categoryModel->where('category_name', 'Product')->findAll();
        return view('user/pages/listings/add_product_listing', compact('dataCategories'));
    }

    public function storeListing()
    {
        $userId = user_id(); // Pastikan helper auth sudah aktif
        $listingType = $this->request->getPost('listing_type');

        // Validate that listing_type is provided
        if (!$listingType || !in_array($listingType, ['animal', 'product'])) {
            return redirect()->back()->withInput()->with('error', 'Silakan pilih kategori listing (Animal atau Product).');
        }


        // 1. Validasi Input
        $rules = [
            'title'         => 'required|min_length[5]',
            'description'   => 'required',
            'price'         => 'required|numeric',
            'category_id'   => 'required|numeric',
            'city_location' => 'required',
            'listing_type'  => 'required|in_list[animal,product]',
        ];

        // Tambahkan validasi berdasarkan tipe listing
        if ($listingType === 'animal') {
            $rules['breed'] = 'required';
            $rules['age'] = 'required';
            $rules['gender'] = 'required|in_list[Male,Female]';
            $rules['vaccination_status'] = 'required|in_list[Vaccinated,Not Vaccinated]';
        } elseif ($listingType === 'product') {
            $rules['brand'] = 'required';
            $rules['condition'] = 'required|in_list[New,Used]';
            $rules['stock'] = 'required|numeric|greater_than[0]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Manual file validation
        $file = $this->request->getFile('image');
        log_message('info', 'File debug: ' . json_encode([
            'file_exists' => $file ? 'yes' : 'no',
            'isValid' => $file ? $file->isValid() : 'null',
            'hasMoved' => $file ? $file->hasMoved() : 'null',
            'error' => $file ? $file->getError() : 'null',
            'name' => $file ? $file->getName() : 'null',
            'size' => $file ? $file->getSize() : 'null'
        ]));

        if (!$file || !$file->isValid() || $file->hasMoved()) {
            log_message('error', 'File validation failed: isValid=' . ($file ? $file->isValid() : 'null') . ', hasMoved=' . ($file ? $file->hasMoved() : 'null') . ', error=' . ($file ? $file->getError() : 'null'));
            return redirect()->back()->withInput()->with('error', 'Silakan pilih file gambar yang valid.');
        }

        // Check file type and size
        $mime = $file->getMimeType();
        $size = $file->getSize();
        if (!in_array($mime, ['image/jpg', 'image/jpeg', 'image/png', 'image/webp'])) {
            return redirect()->back()->withInput()->with('error', 'Format file tidak didukung (harus JPG/PNG/WebP).');
        }
        if ($size > 4096 * 1024) { // 4MB
            return redirect()->back()->withInput()->with('error', 'Ukuran file terlalu besar (maksimal 4MB).');
        }

        $db = \Config\Database::connect();
        $db->transStart();


        $listingData = [
            'user_id'       => $userId,
            'category_id'   => $this->request->getPost('category_id'),
            'title'         => $this->request->getPost('title'),
            'description'   => $this->request->getPost('description'),
            'price'         => $this->request->getPost('price'),
            'city_location' => $this->request->getPost('city_location'),
            'listing_type'  => $listingType,
            'listing_status' => 'available',
            'created_at'    => date('Y-m-d H:i:s'),
        ];

        if (!$this->listingModel->insert($listingData)) {
            log_message('error', 'Insert listing failed: ' . json_encode($this->listingModel->errors()));
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan listing. ' . implode(', ', $this->listingModel->errors()));
        }

        $listingId = $this->listingModel->insertID();
        if (!$listingId || $listingId <= 0) {
            log_message('error', 'Failed to get listing insertID: ' . $listingId);
            $db->transRollback();
            return redirect()->back()->withInput()->with('error', 'Gagal mendapatkan ID listing.');
        }

        log_message('info', "Listing inserted with ID: {$listingId}");


        $targetDir = ($listingType === 'animal') ? 'upload/user/listing/animal/' : 'upload/user/listing/product/';

        if (!is_dir(FCPATH . $targetDir)) {
            if (!mkdir(FCPATH . $targetDir, 0777, true)) {
                return redirect()->back()->withInput()->with('error', 'Gagal membuat folder upload.');
            }
        }

        $file = $this->request->getFile('image');
        if (!$file->isValid() || $file->hasMoved()) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('error', 'File gambar tidak valid.');
        }

        $newName = $file->getRandomName();
        if (!$file->move(FCPATH . $targetDir, $newName)) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('error', 'Gagal upload file: ' . $file->getErrorString());
        }

        log_message('info', "File uploaded successfully: {$newName}");

        if ($listingType === 'animal') {
            if (!$this->animalModel->insert([
                'listing_id'         => $listingId,
                'breed'              => $this->request->getPost('breed'),
                'age'                => $this->request->getPost('age'),
                'gender'             => $this->request->getPost('gender'),
                'color'              => $this->request->getPost('color'),
                'weight'             => $this->request->getPost('weight_animal'),
                'vaccination_status' => $this->request->getPost('vaccination_status'),
                'created_at'         => date('Y-m-d H:i:s'),
            ])) {
                log_message('error', 'Insert animal detail failed: ' . json_encode($this->animalModel->errors()));
                $db->transRollback();
                return redirect()->back()->withInput()->with('error', 'Gagal menyimpan detail hewan.');
            }

            $animalDetailId = $this->animalModel->insertID();
            if (!$animalDetailId || $animalDetailId <= 0) {
                log_message('error', 'Failed to get animal detail insertID: ' . $animalDetailId);
                $db->transRollback();
                return redirect()->back()->withInput()->with('error', 'Gagal mendapatkan ID detail hewan.');
            }

            log_message('info', "Animal detail inserted with ID: {$animalDetailId}");

            // B. Insert Image ke public.animals_images (FK: animal_detail_id)
            $result = $this->animalImageModel->insert([
                'animal_detail_id' => $animalDetailId,
                'image_path'       => $newName,
                'cover_image'      => true, // Single image is always cover
                'created_at'       => date('Y-m-d H:i:s'),
            ]);
            if (!$result) {
                log_message('error', "Animal image insert failed: " . json_encode($this->animalImageModel->errors()));
                $db->transRollback();
                return redirect()->back()->withInput()->with('error', 'Gagal menyimpan gambar hewan.');
            }
        } else {
            // A. Insert ke public.product_details
            $productData = [
                'listing_id'       => $listingId,
                'brand'            => $this->request->getPost('brand'),
                'price'            => $this->request->getPost('price'),
                'condition'        => $this->request->getPost('condition'),
                'stock'            => $this->request->getPost('stock'),
                'weight'           => $this->request->getPost('weight_product') ?? '',
                'dimensions'       => $this->request->getPost('dimensions') ?? '',
                'color'            => $this->request->getPost('color') ?? '',
                'material'         => $this->request->getPost('material') ?? '',
                'created_at'       => date('Y-m-d H:i:s'),
            ];

            log_message('info', 'Product data to insert: ' . json_encode($productData));

            if (!$this->productModel->insert($productData)) {
                $modelErrors = $this->productModel->errors();
                $dbError = $db->error();
                $lastQuery = $db->getLastQuery();

                $errorMsg = '';
                if (!empty($modelErrors)) {
                    $errorMsg .= 'Model errors: ' . json_encode($modelErrors) . '; ';
                }
                if (!empty($dbError)) {
                    $errorMsg .= 'DB error code: ' . ($dbError['code'] ?? 'unknown') . ', message: ' . ($dbError['message'] ?? 'unknown') . '; ';
                }
                if (!empty($lastQuery)) {
                    $errorMsg .= 'Last query: ' . $lastQuery;
                }

                log_message('error', 'Insert product detail failed. ' . $errorMsg);
                $db->transRollback();

                $userErrorMsg = 'Gagal menyimpan detail produk.';
                if (!empty($dbError['message'])) {
                    $userErrorMsg .= ' [' . $dbError['message'] . ']';
                }

                return redirect()->back()->withInput()->with('error', $userErrorMsg);
            }

            log_message('info', "Product detail inserted for listing: {$listingId}");

            // B. Insert Image ke public.product_images (FK: listing_id)
            $result = $this->productImageModel->insert([
                'listing_id' => $listingId,
                'image_path' => $newName,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
            if (!$result) {
                log_message('error', "Product image insert failed: " . json_encode($this->productImageModel->errors()));
                $db->transRollback();
                return redirect()->back()->withInput()->with('error', 'Gagal menyimpan gambar produk.');
            }
        }

        $db->transComplete();

        // 5. Rollback Fisik jika Transaksi Database Gagal
        if ($db->transStatus() === false) {
            // Log error detail
            $error = $db->error();
            log_message('error', 'Database transaction failed. Code: ' . $error['code'] . ' Message: ' . $error['message']);

            $filePath = FCPATH . $targetDir . $newName;
            if (file_exists($filePath)) {
                unlink($filePath);
            }
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data ke database. Error: ' . $error['message']);
        }
        return redirect()->to('user/add_listing')->with('message', 'Iklan Anda berhasil dipublikasikan!');
    }

    public function storeAnimalListing()
    {
        $userId = user_id();

        // Validation rules for animal listing
        $rules = [
            'title'         => 'required|min_length[5]',
            'description'   => 'required',
            'price'         => 'required|numeric',
            'category_id'   => 'required|numeric',
            'city_location' => 'required',
            'breed'         => 'required',
            'age'           => 'required',
            'gender'        => 'required|in_list[Male,Female]',
            'vaccination_status' => 'required|in_list[Vaccinated,Not Vaccinated]',
            'image'         => 'uploaded[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/webp]|max_size[image,4096]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->db->transStart();

        // Insert main listing
        $listingData = [
            'user_id'       => $userId,
            'category_id'   => $this->request->getPost('category_id'),
            'title'         => $this->request->getPost('title'),
            'description'   => $this->request->getPost('description'),
            'price'         => $this->request->getPost('price'),
            'city_location' => $this->request->getPost('city_location'),
            'listing_type'  => 'animal',
            'listing_status' => 'available',
            'created_at'    => date('Y-m-d H:i:s'),
        ];

        if (!$this->listingModel->insert($listingData)) {
            log_message('error', 'Insert listing failed: ' . json_encode($this->listingModel->errors()));
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan listing.');
        }

        $listingId = $this->listingModel->insertID();

        // Upload and save image
        $targetDir = 'upload/user/listing/animal/';
        if (!is_dir(FCPATH . $targetDir)) {
            mkdir(FCPATH . $targetDir, 0777, true);
        }

        $file = $this->request->getFile('image');
        $newName = $file->getRandomName();
        if (!$file->move(FCPATH . $targetDir, $newName)) {
            $this->db->transRollback();
            return redirect()->back()->withInput()->with('error', 'Gagal upload gambar.');
        }

        // Insert animal details
        if (!$this->animalModel->insert([
            'listing_id'         => $listingId,
            'breed'              => $this->request->getPost('breed'),
            'age'                => $this->request->getPost('age'),
            'gender'             => $this->request->getPost('gender'),
            'color'              => $this->request->getPost('color'),
            'weight'             => $this->request->getPost('weight'),
            'vaccination_status' => $this->request->getPost('vaccination_status'),
            'created_at'         => date('Y-m-d H:i:s'),
        ])) {
            $this->db->transRollback();
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan detail hewan.');
        }

        $animalDetailId = $this->animalModel->insertID();

        // Insert animal image
        if (!$this->animalImageModel->insert([
            'animal_detail_id' => $animalDetailId,
            'image_path'       => $newName,
            'cover_image'      => true,
            'created_at'       => date('Y-m-d H:i:s'),
        ])) {
            $this->db->transRollback();
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan gambar hewan.');
        }

        $this->db->transComplete();

        if ($this->db->transStatus() === false) {
            $error = $this->db->error();
            unlink(FCPATH . $targetDir . $newName);
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data: ' . $error['message']);
        }

        return redirect()->to('user/add_listing')->with('message', 'Iklan hewan berhasil dipublikasikan!');
    }

    public function storeProductListing()
    {
        $userId = user_id();

        // Validation rules for product listing
        $rules = [
            'title'         => 'required|min_length[5]',
            'description'   => 'required',
            'price'         => 'required|numeric',
            'category_id'   => 'required|numeric',
            'city_location' => 'required',
            'brand'         => 'required',
            'condition'     => 'required|in_list[New,Used]',
            'stock'         => 'required|numeric|greater_than[0]',
            'image'         => 'uploaded[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/webp]|max_size[image,4096]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->db->transStart();

        // Insert main listing
        $listingData = [
            'user_id'       => $userId,
            'category_id'   => $this->request->getPost('category_id'),
            'title'         => $this->request->getPost('title'),
            'description'   => $this->request->getPost('description'),
            'price'         => $this->request->getPost('price'),
            'city_location' => $this->request->getPost('city_location'),
            'listing_type'  => 'product',
            'listing_status' => 'available',
            'created_at'    => date('Y-m-d H:i:s'),
        ];

        if (!$this->listingModel->insert($listingData)) {
            log_message('error', 'Insert listing failed: ' . json_encode($this->listingModel->errors()));
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan listing.');
        }

        $listingId = $this->listingModel->insertID();

        // Upload and save image
        $targetDir = 'upload/user/listing/product/';
        if (!is_dir(FCPATH . $targetDir)) {
            mkdir(FCPATH . $targetDir, 0777, true);
        }

        $file = $this->request->getFile('image');
        $newName = $file->getRandomName();
        if (!$file->move(FCPATH . $targetDir, $newName)) {
            $this->db->transRollback();
            return redirect()->back()->withInput()->with('error', 'Gagal upload gambar.');
        }

        // Insert product details
        $productData = [
            'listing_id' => $listingId,
            'brand'      => $this->request->getPost('brand'),
            'price'      => $this->request->getPost('price'),
            'condition'  => $this->request->getPost('condition'),
            'stock'      => $this->request->getPost('stock'),
            'weight'     => $this->request->getPost('weight') ?? '',
            'dimensions' => $this->request->getPost('dimensions') ?? '',
            'color'      => $this->request->getPost('color') ?? '',
            'material'   => $this->request->getPost('material') ?? '',
            'created_at' => date('Y-m-d H:i:s'),
        ];

        if (!$this->productModel->insert($productData)) {
            $this->db->transRollback();
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan detail produk.');
        }

        // Insert product image
        if (!$this->productImageModel->insert([
            'listing_id' => $listingId,
            'image_path' => $newName,
            'created_at' => date('Y-m-d H:i:s'),
        ])) {
            $this->db->transRollback();
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan gambar produk.');
        }

        $this->db->transComplete();

        if ($this->db->transStatus() === false) {
            $error = $this->db->error();
            unlink(FCPATH . $targetDir . $newName);
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data: ' . $error['message']);
        }

        return redirect()->to('user/add_listing')->with('message', 'Iklan produk berhasil dipublikasikan!');
    }

    public function editListing($id)
    {
        $listing = $this->listingModel->find($id);

        if (!$listing || $listing['user_id'] != user_id()) {
            return redirect()->to('user/add_listing')->with('error', 'Listing tidak ditemukan atau Anda tidak memiliki akses.');
        }

        $data = [
            'listing'        => $listing,
            'dataCategories' => $this->categoryModel->findAll(),
        ];

        if ($listing['listing_type'] === 'animal') {
            $data['animalDetail'] = $this->animalModel->where('listing_id', $id)->first();
            // Ambil gambar cover
            $data['image'] = $this->animalImageModel->where('animal_detail_id', $data['animalDetail']['animal_detail_id'])->first();
            return view('user/pages/listings/edit_animal_listing', $data);
        } else {
            $data['productDetail'] = $this->productModel->where('listing_id', $id)->first();
            // Ambil gambar produk
            $data['image'] = $this->productImageModel->where('listing_id', $id)->first();
            return view('user/pages/listings/edit_product_listing', $data);
        }
    }

    public function updateListing($id)
    {
        $listing = $this->listingModel->find($id);
        if (!$listing || $listing['user_id'] != user_id()) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $listingType = $listing['listing_type'];

        // 1. Validasi Dasar
        $rules = [
            'title'       => 'required|min_length[5]',
            'description' => 'required',
            'price'       => 'required|numeric',
            'category_id' => 'required|numeric',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->db->transStart();

        // 2. Update Tabel Utama (Listings)
        $this->listingModel->update($id, [
            'category_id'   => $this->request->getPost('category_id'),
            'title'         => $this->request->getPost('title'),
            'description'   => $this->request->getPost('description'),
            'price'         => $this->request->getPost('price'),
            'city_location' => $this->request->getPost('city_location'),
            'updated_at'    => date('Y-m-d H:i:s'),
        ]);

        // 3. Kelola File Gambar Baru (Jika Ada)
        $file = $this->request->getFile('image');
        $newName = null;
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $targetDir = ($listingType === 'animal') ? 'upload/user/listing/animal/' : 'upload/user/listing/product/';
            $newName = $file->getRandomName();
            $file->move(FCPATH . $targetDir, $newName);
        }

        // 4. Update Detail Berdasarkan Tipe
        if ($listingType === 'animal') {
            $animalDetail = $this->animalModel->where('listing_id', $id)->first();

            $this->animalModel->update($animalDetail['animal_detail_id'], [
                'breed'              => $this->request->getPost('breed'),
                'age'                => $this->request->getPost('age'),
                'gender'             => $this->request->getPost('gender'),
                'vaccination_status' => $this->request->getPost('vaccination_status'),
                'weight'             => $this->request->getPost('weight_animal'),
                'color'              => $this->request->getPost('color'),
            ]);

            if ($newName) {
                // Hapus gambar lama secara fisik
                $oldImage = $this->animalImageModel->where('animal_detail_id', $animalDetail['animal_detail_id'])->first();
                if ($oldImage && file_exists(FCPATH . 'upload/user/listing/animal/' . $oldImage['image_path'])) {
                    unlink(FCPATH . 'upload/user/listing/animal/' . $oldImage['image_path']);
                }
                // Update path di database
                $this->animalImageModel->where('animal_detail_id', $animalDetail['animal_detail_id'])->set(['image_path' => $newName])->update();
            }
        } else {
            $this->productModel->where('listing_id', $id)->set([
                'brand'      => $this->request->getPost('brand'),
                'condition'  => $this->request->getPost('condition'),
                'stock'      => $this->request->getPost('stock'),
                'weight'     => $this->request->getPost('weight') ?? '',
                'dimensions' => $this->request->getPost('dimensions') ?? '',
                'color'      => $this->request->getPost('color') ?? '',
                'material'   => $this->request->getPost('material') ?? '',
            ])->update();

            if ($newName) {
                $oldImage = $this->productImageModel->where('listing_id', $id)->first();
                if ($oldImage && file_exists(FCPATH . 'upload/user/listing/product/' . $oldImage['image_path'])) {
                    unlink(FCPATH . 'upload/user/listing/product/' . $oldImage['image_path']);
                }
                $this->productImageModel->where('listing_id', $id)->set(['image_path' => $newName])->update();
            }
        }

        $this->db->transComplete();

        if ($this->db->transStatus() === false) {
            return redirect()->back()->with('error', 'Gagal memperbarui data.');
        }

        return redirect()->to('user/add_listing')->with('message', 'Listing berhasil diperbarui!');
    }

    public function deleteListing($id)
    {
        $listing = $this->listingModel->find($id);
        if (!$listing || $listing['user_id'] != user_id()) {
            return redirect()->back()->with('error', 'Listing tidak ditemukan.');
        }

        $listingType = $listing['listing_type'];

        // Ambil info gambar untuk dihapus dari folder
        if ($listingType === 'animal') {
            $detail = $this->animalModel->where('listing_id', $id)->first();
            $images = $this->animalImageModel->where('animal_detail_id', $detail['animal_detail_id'])->findAll();
            $path = 'upload/user/listing/animal/';
        } else {
            $images = $this->productImageModel->where('listing_id', $id)->findAll();
            $path = 'upload/user/listing/product/';
        }

        // Hapus file fisik
        foreach ($images as $img) {
            if (file_exists(FCPATH . $path . $img['image_path'])) {
                unlink(FCPATH . $path . $img['image_path']);
            }
        }

        // Hapus data dari database (Listing akan menghapus detail jika Anda pakai ON DELETE CASCADE di DB)
        // Jika tidak pakai CASCADE, hapus manual detailnya dulu:
        if ($listingType === 'animal') {
            $this->animalImageModel->where('animal_detail_id', $detail['animal_detail_id'])->delete();
            $this->animalModel->where('listing_id', $id)->delete();
        } else {
            $this->productImageModel->where('listing_id', $id)->delete();
            $this->productModel->where('listing_id', $id)->delete();
        }

        $this->listingModel->delete($id);

        return redirect()->back()->with('message', 'Listing berhasil dihapus.');
    }
}
