<?php

namespace App\Controllers\User;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class ManageListing extends BaseController
{
    public function new()
    {
        return view('user/pages/listings/add_listing');
    }
}
