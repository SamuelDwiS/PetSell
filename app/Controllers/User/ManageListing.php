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

 public function storeAnimalListing()
{
    $userId = user_id();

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
        'image'         => 'uploaded[image]|is_image[image]|max_size[image,4096]',
    ];

    if (!$this->validate($rules)) {
        return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
    }

    $this->db->transStart();

    // 1. Insert listing
    $listingData = [
        'user_id'        => $userId,
        'category_id'    => $this->request->getPost('category_id'),
        'title'          => $this->request->getPost('title'),
        'description'    => $this->request->getPost('description'),
        'price'          => $this->request->getPost('price'),
        'city_location'  => $this->request->getPost('city_location'),
        'listing_type'   => 'animal',
        'listing_status' => 'available',
        'created_at'     => date('Y-m-d H:i:s'),
    ];

    $listingId = $this->listingModel->insert($listingData, true);

    if (!$listingId) {
        return redirect()->back()->withInput()->with('error', 'Gagal menyimpan listing');
    }

    // 2. Upload gambar
    $targetDir = FCPATH . 'upload/user/listing/animal/';
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $file = $this->request->getFile('image');
    $newName = $file->getRandomName();

    if (!$file->move($targetDir, $newName)) {
        $this->db->transRollback();
        return redirect()->back()->withInput()->with('error', 'Gagal upload gambar');
    }

    // 3. Insert animal detail
    $animalData = [
        'listing_id'         => $listingId,
        'breed'              => $this->request->getPost('breed'),
        'age'                => $this->request->getPost('age'),
        'gender'             => $this->request->getPost('gender'),
        'color'              => $this->request->getPost('color'),
       'weight' => substr($this->request->getPost('weight_animal'), 0, 5),
        'vaccination_status' => $this->request->getPost('vaccination_status'),
        'health_status' => $this->request->getPost('health_status'),
        'created_at'         => date('Y-m-d H:i:s'),
    ];

    $this->animalModel->insert($animalData);
$animalDetailId = $this->animalModel->getInsertID();

if (!$animalDetailId) {
    unlink(FCPATH . $targetDir . $newName);
    return redirect()->back()->withInput()->with('error', 'Gagal ambil ID animal');
}
    // 4. Insert animal image
    $imageData = [
        'animal_detail_id' => $animalDetailId,
        'image_path'       => $newName,
        'cover_image'      => true,
        'created_at'       => date('Y-m-d H:i:s'),
    ];

    $insertImage = $this->animalImageModel->insert($imageData);

   if (!$insertImage) {
    unlink($targetDir . $newName);

    $dbError = $this->db->error();
    dd($dbError);
}

    // 5. Commit
    $this->db->transComplete();

    if ($this->db->transStatus() === false) {
        unlink($targetDir . $newName);
        return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data');
    }

    return redirect()->to('user/add_listing')->with('message', 'Iklan hewan berhasil dipublikasikan');
}

    public function storeProductListing()
    {
        $userId = user_id();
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

        $listingId = $this->listingModel->insert($listingData);
        if (!$listingId) {
            log_message('error', 'Insert listing failed: ' . json_encode($this->listingModel->errors()));
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan listing.');
        }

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

        $productDetailId = $this->productModel->insert($productData);
        if ($productDetailId === false) {
            $this->db->transRollback();
            $dbError = $this->db->error() ?? [];
            $modelErrors = $this->productModel->errors() ?? [];
            $errorMsg = 'Gagal menyimpan detail produk. DB Error: ' . json_encode($dbError) . ' Model errors: ' . json_encode($modelErrors);
            return redirect()->back()->withInput()->with('error', $errorMsg);
        }

        $productImageId = $this->productImageModel->insert([
            'listing_id' => $listingId,
            'image_path' => $newName,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        if ($productImageId === false) {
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

            $data['image'] = $this->animalImageModel->where('animal_detail_id', $data['animalDetail']['animal_detail_id'])->first();
            return view('user/pages/listings/edit_animal_listing', $data);
        } else {
            $data['productDetail'] = $this->productModel->where('listing_id', $id)->first();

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

        $this->listingModel->update($id, [
            'category_id'   => $this->request->getPost('category_id'),
            'title'         => $this->request->getPost('title'),
            'description'   => $this->request->getPost('description'),
            'price'         => $this->request->getPost('price'),
            'city_location' => $this->request->getPost('city_location'),
            'updated_at'    => date('Y-m-d H:i:s'),
        ]);

        $file = $this->request->getFile('image');
        $newName = null;
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $targetDir = ($listingType === 'animal') ? 'upload/user/listing/animal/' : 'upload/user/listing/product/';
            $newName = $file->getRandomName();
            $file->move(FCPATH . $targetDir, $newName);
        }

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
                $oldImage = $this->animalImageModel->where('animal_detail_id', $animalDetail['animal_detail_id'])->first();
                if ($oldImage && file_exists(FCPATH . 'upload/user/listing/animal/' . $oldImage['image_path'])) {
                    unlink(FCPATH . 'upload/user/listing/animal/' . $oldImage['image_path']);
                }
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

        if ($listingType === 'animal') {
            $detail = $this->animalModel->where('listing_id', $id)->first();
            $images = $this->animalImageModel->where('animal_detail_id', $detail['animal_detail_id'])->findAll();
            $path = 'upload/user/listing/animal/';
        } else {
            $images = $this->productImageModel->where('listing_id', $id)->findAll();
            $path = 'upload/user/listing/product/';
        }
        foreach ($images as $img) {
            if (file_exists(FCPATH . $path . $img['image_path'])) {
                unlink(FCPATH . $path . $img['image_path']);
            }
        }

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
