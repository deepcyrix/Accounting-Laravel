<?php

namespace App\Http\Controllers\Core;

class CustomerController extends MasterlistController
{
    public function __construct()
    {
        $this->setModuleName('customers');
    }
}
