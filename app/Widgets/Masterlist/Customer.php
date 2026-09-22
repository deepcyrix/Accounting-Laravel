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

        $countDuplicates = $this->countDuplicates();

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
                'url' => appendQueryParams(['data_quality' => 'missing_files']),
            ],
            [
                'icon' => 'ti-copy',
                'iconbg' => 'bg-red-lt',
                'header' => 'Duplicates',
                'content' => $countDuplicates,
                'url' => appendQueryParams(['data_quality' => 'duplicates']),
            ],
        ]);

        return view('widgets.masterlist.customer', [
            'config' => $this->config,
            'layouts' => $this->getLayout(),
        ]);
    }

    private function countDuplicates(): int
    {
        return count($this->getDuplicateIds());
    }

    private function getDuplicateIds(): array
    {
        $customers = ModelCustomer::organizationWide()->get([
            'id', 'email', 'tin', 'contact_num',
            'company_name', 'first_name', 'middle_name', 'last_name',
        ]);

        $dupIds = [];

        $grouped = [
            'email' => [],
            'tin' => [],
            'contact_num' => [],
            'name' => [],
        ];

        foreach ($customers as $c) {
            if (!empty($c->email)) {
                $key = strtolower($c->email);
                $grouped['email'][$key][] = $c->id;
            }
            if (!empty($c->tin)) {
                $key = strtolower($c->tin);
                $grouped['tin'][$key][] = $c->id;
            }
            if (!empty($c->contact_num)) {
                $key = strtolower($c->contact_num);
                $grouped['contact_num'][$key][] = $c->id;
            }

            $entry = $c->company_name ?? trim("{$c->first_name} {$c->middle_name} {$c->last_name}");
            if (!empty($entry)) {
                $key = strtolower($entry);
                $grouped['name'][$key][] = $c->id;
            }
        }

        foreach ($grouped as $field) {
            foreach ($field as $ids) {
                if (count($ids) > 1) {
                    $dupIds = array_merge($dupIds, $ids);
                }
            }
        }

        return array_unique($dupIds);
    }
}
