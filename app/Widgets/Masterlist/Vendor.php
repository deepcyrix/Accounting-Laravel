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

        $countDuplicates = $this->countDuplicates();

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

        return view('widgets.masterlist.vendor', [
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
        $vendors = ModelVendor::organizationWide()->get([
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

        foreach ($vendors as $v) {
            if (!empty($v->email)) {
                $key = strtolower($v->email);
                $grouped['email'][$key][] = $v->id;
            }
            if (!empty($v->tin)) {
                $key = strtolower($v->tin);
                $grouped['tin'][$key][] = $v->id;
            }
            if (!empty($v->contact_num)) {
                $key = strtolower($v->contact_num);
                $grouped['contact_num'][$key][] = $v->id;
            }

            $entry = $v->company_name ?? trim("{$v->first_name} {$v->middle_name} {$v->last_name}");
            if (!empty($entry)) {
                $key = strtolower($entry);
                $grouped['name'][$key][] = $v->id;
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
