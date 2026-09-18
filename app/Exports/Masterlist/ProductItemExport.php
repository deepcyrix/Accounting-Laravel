<?php

namespace App\Exports\Masterlist;

use App\Models\Inflows\ProductItem;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class ProductItemExport implements FromView, ShouldAutoSize
{
    use Exportable;

    public $organization_id;

    public function __construct($organization_id)
    {
        $this->organization_id = $organization_id;
    }

    public function view(): View
    {
        $rows = collect();
        $query = ProductItem::query()
            ->where('organization_id', $this->organization_id);

        $query->chunk(1000, function ($results) use ($rows) {
            foreach ($results as $row) {
                $rows->push($row);
            }
        });

        return view('exports.masterlist.product-items', ['rows' => $rows]);
    }
}
