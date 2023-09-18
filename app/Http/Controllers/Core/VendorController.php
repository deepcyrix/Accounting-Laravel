<?php

namespace App\Http\Controllers\Core;

class VendorController extends MasterlistController
{
    public function __construct()
    {
        $this->setModuleName('vendors');
    }
}
