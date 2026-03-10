<?php

namespace App\Widgets\Masterlist;

use App\Models\Vendor as ModelVendor;
use App\Widgets\AbstractMinimalLayout;

class Vendor extends AbstractMinimalLayout
{
    protected $config = [];
    
    public function run()
    {
        $countVendors = ModelVendor::organizationWide()->count();

        $countActives = ModelVendor::organizationWide()
            ->where('is_active', true)->count();

        $countInactives = ModelVendor::organizationWide()
            ->where('is_active', false)->count();

        $countMissingFiles = ModelVendor::organizationWide()
            ->where('is_active', true)
            ->where(function($query){
                $query->whereDoesntHave('vendorFiles');
            })
            ->count();

        $this->setLayout([
            [
                'icon' => 'ti-building-store',
                'iconbg' => 'bg-primary-lt',
                'header' => 'Vendors',
                'content' => $countVendors,
                'url' => appendQueryParams(['status' => null]),
            ],
            [
                'icon' => 'ti-check',
                'iconbg' => 'bg-green-lt',
                'header' => 'Active',
                'content' => $countActives,
                'url' => appendQueryParams(['status' => 'active']),
            ],
            [
                'icon' => 'ti-plug-off',
                'iconbg' => 'bg-pink-lt',
                'header' => 'Inactive',
                'content' => $countInactives,
                'url' => appendQueryParams(['status' => 'deactivated']),
            ],
            [
                'icon' => 'ti-alert-triangle',
                'iconbg' => 'bg-warning-lt',
                'header' => 'Missing Contract Files',
                'content' => $countMissingFiles,
                'url' => appendQueryParams(['status' => 'missing_files']),
            ],
        ]);

        return view('widgets.masterlist.vendor', [
            'config' => $this->config,
            'layouts' => $this->getLayout(),
        ]);
    }
}
