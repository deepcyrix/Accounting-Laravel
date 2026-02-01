<?php

namespace App\Widgets\Dashboard;

use App\Models\Approvable;
use Arrilot\Widgets\AbstractWidget;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

class LastApprovedEntriesWidget extends AbstractWidget
{
    /**
     * The configuration array.
     *
     * @var array
     */
    protected $config = [];

    protected $moduleSlug; // e.g. sales-invoices
    public $moduleTitlePlural; // e.g. Sales Invoices

    public $moduleTitleSingular; // e.g. Sales Invoice

    protected function setModuleName($moduleBasename)
    {
        $this->moduleSlug = Str::kebab(Str::plural($moduleBasename));; // e.g. sales-invoices
        $this->moduleTitlePlural =ucwords(kebabToWords($this->moduleSlug)); // e.g. Sales Invoices
        $this->moduleTitleSingular = singularize($this->moduleTitlePlural); // e.g. Sales Invoice
    }

    /**
     * Treat this method as a controller action.
     * Return view() or other content to display.
     */
    public function run()
    {
        $approvables = Approvable::where('creator_id', auser()->id)
            ->where('type', 'approver')
            ->orderBy('date_approved', 'desc')
            ->take(5)
            ->get()
            ->filter(function($query){
                $approvable = $query->approvable;
                if ($approvable instanceof \App\Models\Inflows\DebitNote) {
                    $invoice = $approvable->invoice;
                    if ($invoice == null) {
                        return false;
                    }
                }
                return $query->approvable && $query->approvable->organization_id == auser()->organization->id;
            })
            ->map(function($record){
                $this->setModuleName(class_basename($record->approvable_type));
                $amountField = collect(['total_amt', 'total_amount', 'amount', 'budget_amt'])->first(
                    fn($field) => isset($record->approvable->$field)
                );
                return (object) [
                    'module' => $this->moduleTitleSingular,
                    'code' => $record->approvable->code ?? 'N/A',
                    'amount' => format2Dec($record->approvable->$amountField),
                    'approved_date' => date('M d Y', strtotime($record->date_approved)),
                    'url' => $this->getShowUrl($record) ?? '#',
                ];
            });

        return view('widgets.dashboard.last_approved_entries_widget', [
            'config' => $this->config,
            'approvables' => $approvables
        ]);
    }


    private function getShowUrl($record)
    {
        $approvable = $record->approvable;

        $this->setModuleName(class_basename($record->approvable_type));

        // Default parameter is just the code
        $parameters = [encrypt($approvable->code)];

        // Special case for DebitNote
        if ($approvable instanceof \App\Models\Inflows\DebitNote) {
            // Assuming DebitNote has a relation to Invoice
            $invoice = $approvable->invoice;
            if ($invoice) {
                $parameters = [
                    encrypt($invoice->code),
                    encrypt($approvable->code),
                ];
            }
            else {
                return false;
            }
        }

        return $this->getReturnPath('show', parameters: $parameters);
    }


    private function getReturnPath($redirect, $isView = false, array $parameters = [], array $query = [])
    {
        $userside = userside();
        $moduleGroup = $this->moduleSlug;
        $routeName = "$userside.$moduleGroup.$redirect";
    
        if (Route::has($routeName)) {
            $path = route($routeName, $parameters, false); // relative path only
        } else {
            // Fallback if route doesn't exist
            return '#';
        }
    
        if (!empty($query)) {
            $queryString = http_build_query($query);
            return $path . '?' . $queryString;
        }
    
        return $path;
    }
}
