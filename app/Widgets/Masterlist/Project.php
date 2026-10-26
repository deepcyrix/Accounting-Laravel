<?php

namespace App\Widgets\Masterlist;

use App\Models\Project as ModelProject;
use App\Models\Outflows\CashAdvance;
use App\Widgets\AbstractMinimalLayout;

class Project extends AbstractMinimalLayout
{
    /**
     * The configuration array.
     *
     * @var array
     */
    protected $config = [];

    /**
     * Treat this method as a controller action.
     * Return view() or other content to display.
     */
    public function run()
    {
        $countProjects = ModelProject::organizationWide()->count();

        $countActives = ModelProject::organizationWide()
            ->where('is_active', true)->count();

        $countInactives = ModelProject::organizationWide()
            ->where('is_active', false)->count();

        $countMissingContracts = ModelProject::organizationWide()
            ->where('is_active', true)
            ->where(function($query){
                $query->where('amount', '>', 0);
                $query->whereDoesntHave('files');
            }) //for missing contract files
            ->count();

        $countDuplicates = count(ModelProject::duplicateIds());

        $this->setLayout([
            [
                'icon' => 'ti-users',
                'iconbg' => 'bg-primary-lt',
                'header' => 'Projects',
                'content' => $countProjects,
                'url' => appendQueryParams(['status' => null]),
            ],
            [
                'icon' => 'ti-check',
                'iconbg' => 'bg-green-lt',
                'header' => 'active',
                'content' => $countActives,
                'url' => appendQueryParams(['status' => 'actives']),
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
                'content' => $countMissingContracts,
                'url' => appendQueryParams(['status' => 'missing_files']),
            ],
            [
                'icon' => 'ti-copy',
                'iconbg' => 'bg-red-lt',
                'header' => 'Duplicates',
                'content' => $countDuplicates,
                'url' => appendQueryParams(['data_quality' => 'duplicates']),
            ],
        ]);

        return view('widgets.masterlist.project', [
            'config' => $this->config,
            'layouts' => $this->getLayout(),
        ]);
    }
}
