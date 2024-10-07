<?php

namespace App\Http\Controllers\Portal\Organization;

use App\Http\Requests\BulkActionsRequest;
use App\Models\Activity;
use App\Models\Vendor;
use Illuminate\Http\Request;

class VendorController extends MasterListController
{
    public function __construct()
    {
        $this->setModuleName('vendors');
    }


}
