<?php

namespace App\Rules;

use App\Models\Inflows\Invoice;
use App\Models\Project;
use Illuminate\Contracts\Validation\Rule;

class MatchingInvoiceQuantities implements Rule
{
    public function passes($attribute, $value)
    {
        $projectId = $value;
        $invoiceCount = Invoice::where('project_id', $projectId)->count();

        $projectTerm = Project::findOrFail($projectId)
            ->terms()
            ->skip($invoiceCount)
            ->first();

        if (!$projectTerm) {
            return false;
        }

        $expectedPercentage = $projectTerm->percentage;

        $invoiceItem = Invoice::where('project_id', $projectId)
            ->invoiceItems()
            ->skip($invoiceCount)
            ->first();

        $expectedQty = $invoiceItem?->qty ?? 0;

        return $expectedQty === $expectedPercentage;
    }

    public function message()
    {
        return 'The invoice item percentage does not match the expected percentage based on the number of invoices for the project.';
    }
}
