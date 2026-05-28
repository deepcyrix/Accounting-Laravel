<?php

namespace App\Services\Reports\GeneralLedgerDetail;

use App\Helpers\CollectionHelper;
use App\Models\Core\Category;
use App\Models\Core\ChartAccount;
use App\Models\Core\JournalEntryLine;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class QueryService
{
    /**
     * Prepare summary data for all general ledger accounts
     */
    public function prepareShowData(
        int $organization_id, 
        $isPaginated = false,
        $allCategoryIds = [],
        $isExcluded = false,
    )
    {
        return [];
    }
}
