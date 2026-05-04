<?php

namespace App\Widgets\Reports\JournalEntry;

use App\Models\Core\JournalEntry;
use App\Models\Inflows\Invoice;
use App\Models\Outflows\PaymentRequest;
use App\Services\Core\JournalEntry\PendingJournalEntryService;
use App\Widgets\AbstractBaseWidget;
use Arrilot\Widgets\AbstractWidget;
use Illuminate\Database\Eloquent\Model;

class PendingJournalEntryWidget extends AbstractBaseWidget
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

        $service = app(PendingJournalEntryService::class);

        $summary = $service->summary($start, $end);

        $layouts = [];

        /*
        |--------------------------------------------------------------------------
        | Missing JE Sources
        |--------------------------------------------------------------------------
        */
        foreach ($summary['rows'] as $row) {
            $layouts[] = [
                'icon' => $row['icon'],
                'iconbg' => $row['iconbg'],
                'header' => $row['header'],
                'content' => $this->formatNumber($row['amount']),
                'subheader' => "{$row['count']} entries ({$row['percent']}%)",
                'url' => isset($row['url']) ? $row['url'] : null,
            ];
        }

        $layouts[] = [
            'icon' => 'ti-alert-triangle',
            'iconbg' => 'bg-yellow-lt',
            'header' => 'Total Entries',
            'content' => $this->formatNumber($summary['total_amount']),
            'subheader' => "{$summary['total_count']} entries (100%)",
            // 'url' => appendQueryParams(['missing_je' => 'all']),
        ];

        $this->setLayout($layouts);

        return view('widgets.reports.journal_entry.pending_journal_entry_widget', [
            'config' => $this->config,
            'layouts' => $this->getLayout(),
        ]);
    }
}
