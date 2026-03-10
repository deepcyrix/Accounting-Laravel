<?php

namespace App\Widgets\Masterlist;

use App\Models\Customer as ModelCustomer;
use App\Widgets\AbstractMinimalLayout;

class Customer extends AbstractMinimalLayout
{
    protected $config = [];

    public function run()
    {
        $countCustomers = ModelCustomer::organizationWide()->count();

        $countActives = ModelCustomer::organizationWide()
            ->where('is_active', true)->count();

        $countInactives = ModelCustomer::organizationWide()
            ->where('is_active', false)->count();

        $countMissingFiles = ModelCustomer::organizationWide()
            ->where('is_active', true)
            ->where(function($query){
                $query->whereDoesntHave('customerFiles');
            })
            ->count();

        $this->setLayout([
            [
                'icon' => 'ti-users',
                'iconbg' => 'bg-primary-lt',
                'header' => 'Customers',
                'content' => $countCustomers,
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

        return view('widgets.masterlist.customer', [
            'config' => $this->config,
            'layouts' => $this->getLayout(),
        ]);
    }
}
