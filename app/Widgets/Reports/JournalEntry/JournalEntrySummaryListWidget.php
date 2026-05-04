<?php

namespace App\Widgets\Reports\JournalEntry;

use App\Models\Core\JournalEntry;
use App\Widgets\AbstractBaseWidget;
use Illuminate\Database\Eloquent\Model;

class JournalEntrySummaryListWidget extends AbstractBaseWidget
{
    /**
     * The configuration array.
     *
     * @var array
     */
    protected $config = [
        'start' => null,
        'end' => null,
        'search' => null,
        'status' => null,
    ];

    protected Model $model;

    /**
     * Treat this method as a controller action.
     * Return view() or other content to display.
     */
    public function run()
    {
        $this->model = new JournalEntry();

        // ==========================================================
        // Filter Request
        // ==========================================================
        $start = $this->config['start'] ?? now()->startOfMonth();
        $end = $this->config['end'] ?? now()->endOfMonth();
        $search = $this->config['search'] ?? null;
        $status = $this->config['status'] ?? null;

        $totalEntriesCount = $this->model
            ->organizationWide()
            ->where('journal_date', '>=', $start)
            ->where('journal_date', '<=', $end)
            ->count();

        $totalEntriesAmount = $this->model
            ->organizationWide()
            ->where('journal_date', '>=', $start)
            ->where('journal_date', '<=', $end)
            ->sum('debit_amount');

        $forReviewCount = $this->model
            ->organizationWide()
            ->where('journal_date', '>=', $start)
            ->where('journal_date', '<=', $end)
            ->whereHas('latestStatus', function ($query) {
                $query->whereIn('name', ['For Review']);
            })
            ->count();
    
        $forReviewAmount = $this->model
            ->organizationWide()
            ->where('journal_date', '>=', $start)
            ->where('journal_date', '<=', $end)
            ->whereHas('latestStatus', function ($query) {
                $query->whereIn('name', ['For Review']);
            })
            ->sum('debit_amount');

        $pendingCount = $this->model
            ->organizationWide()
            ->where('journal_date', '>=', $start)
            ->where('journal_date', '<=', $end)
            ->whereHas('latestStatus', function ($query) {
                $query->whereIn('name', ['For Posting']);
            })
            ->count();
    
        $pendingAmount = $this->model
            ->organizationWide()
            ->where('journal_date', '>=', $start)
            ->where('journal_date', '<=', $end)
            ->whereHas('latestStatus', function ($query) {
                $query->whereIn('name', ['For Posting']);
            })
            ->sum('debit_amount');

        $postedCount = $this->model
            ->organizationWide()
            ->where('journal_date', '>=', $start)
            ->where('journal_date', '<=', $end)
            ->whereHas('latestStatus', function ($query) {
                $query->where('name', 'Posted');
            })
            ->count();

        $postedAmount = $this->model
            ->organizationWide()
            ->where('journal_date', '>=', $start)
            ->where('journal_date', '<=', $end)
            ->whereHas('latestStatus', function ($query) {
                $query->where('name', 'Posted');
            })
            ->sum('debit_amount');

        $draftCount = $this->model
            ->organizationWide()
            ->where('journal_date', '>=', $start)
            ->where('journal_date', '<=', $end)
            ->whereHas('latestStatus', function ($query) {
                $query->where('name', 'Draft');
            })
            ->count();

        $draftAmount = $this->model
            ->organizationWide()
            ->where('journal_date', '>=', $start)
            ->where('journal_date', '<=', $end)
            ->whereHas('latestStatus', function ($query) {
                $query->where('name', 'Draft');
            })
            ->sum('debit_amount');

        $this->setLayout([
            [
                'icon'      => 'ti-file-description',
                'iconbg'    => 'bg-blue-lt',
                'header'    => 'Total Entries',
                'content'   => $this->formatNumber($totalEntriesAmount),
                'subheader' => "{$totalEntriesCount} entries ({$this->percent($totalEntriesCount, $totalEntriesCount)}%)",
                // 'url'       => appendQueryParams(['status' => null]),
            ],

            [
                'icon'      => 'ti-pencil',
                'iconbg'    => 'bg-secondary-lt',
                'header'    => 'Draft',
                'content'   => $this->formatNumber($draftAmount),
                'subheader' => "{$draftCount} entries ({$this->percent($draftCount, $totalEntriesCount)}%)",
                // 'url'       => appendQueryParams(['status' => 'For Posting']),
            ],

            [
                'icon'      => 'ti-message-2',
                'iconbg'    => 'bg-primary-lt',
                'header'    => 'For Review',
                'content'   => $this->formatNumber($forReviewAmount),
                'subheader' => "{$forReviewCount} entries ({$this->percent($forReviewCount, $totalEntriesCount)}%)",
                // 'url'       => appendQueryParams(['status' => 'For Posting']),
            ],

            [
                'icon'      => 'ti-clock-hour-4',
                'iconbg'    => 'bg-yellow-lt',
                'header'    => 'Pending Posting',
                'content'   => $this->formatNumber($pendingAmount),
                'subheader' => "{$pendingCount} entries ({$this->percent($pendingCount, $totalEntriesCount)}%)",
                // 'url'       => appendQueryParams(['status' => 'For Posting']),
            ],

            [
                'icon'      => 'ti-check',
                'iconbg'    => 'bg-green-lt',
                'header'    => 'Posted Amount',
                'content'   => $this->formatNumber($postedAmount),
                'subheader' => "{$pendingCount} entries ({$this->percent($pendingCount, $totalEntriesCount)}%)",
                // 'url'       => appendQueryParams(['status' => 'Posted']),
            ],
        ]);

        return view('widgets.reports.journal_entry.journal_entry_summary_list_widget', [
            'config' => $this->config,
            'layouts' => $this->getLayout(),
        ]);
    }

    private function percent($value, $total, $decimals = 1)
    {
        if ($total <= 0) {
            return 0;
        }

        return round(($value / $total) * 100, $decimals);
    }
}
