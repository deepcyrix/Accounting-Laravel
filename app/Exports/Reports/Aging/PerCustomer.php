<?php

namespace App\Exports\Reports\Aging;

use Maatwebsite\Excel\Concerns\FromCollection;

class PerCustomer implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        //
    }
}
