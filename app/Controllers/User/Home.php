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

class Home extends BaseController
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



    public function index()
    {
        $listings = $this->listingModel->findAll();
        foreach ($listings as &$listing) {
            $cat = $this->categoryModel->find($listing['category_id']);
            $listing['category_name'] = $cat ? $cat['category_name'] : 'Uncategorized';
            
            if ($listing['listing_type'] == 'animal') {
                $detail = $this->animalModel->where('listing_id', $listing['listing_id'])->first();
                if ($detail) {
                    $img = $this->animalImageModel->where('animal_detail_id', $detail['animal_detail_id'])->first();
                    $listing['image_url'] = $img ? base_url('upload/user/listing/animal/' . $img['image_path']) : base_url('resource/assets/images/no-image.png');
                } else {
                    $listing['image_url'] = base_url('resource/assets/images/no-image.png');
                }
            } else {
                $img = $this->productImageModel->where('listing_id', $listing['listing_id'])->first();
                $listing['image_url'] = $img ? base_url('upload/user/listing/product/' . $img['image_path']) : base_url('resource/assets/images/no-image.png');
            }
        }
        
        return view('user/pages/home', ['listings' => $listings]);
    }

    public function detailListing($id)
    {
        $listing = $this->listingModel->find($id);
        if (!$listing) {
            return redirect()->to('/')->with('error', 'Listing tidak ditemukan');
        }

        $cat = $this->categoryModel->find($listing['category_id']);
        $listing['category_name'] = $cat ? $cat['category_name'] : 'Uncategorized';

        $data = ['listing' => $listing];

        if ($listing['listing_type'] == 'animal') {
            $data['detail'] = $this->animalModel->where('listing_id', $id)->first();
            $data['images'] = $this->animalImageModel->where('animal_detail_id', $data['detail']['animal_detail_id'])->findAll();
        } else {
            $data['detail'] = $this->productModel->where('listing_id', $id)->first();
            $data['images'] = $this->productImageModel->where('listing_id', $id)->findAll();
        }

        return view('user/pages/listings/detail_listing', $data);
    }
}
