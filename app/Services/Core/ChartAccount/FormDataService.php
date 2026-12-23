<?php

namespace App\Services\Core\ChartAccount;

use App\Models\Core\ChartAccount;
use Illuminate\Support\Collection;

class FormDataService
{
    /**
     * Nested tree used by the Blade recursion.
     */
    public function accountTree(): Collection
    {
        return ChartAccount::defaultOrder()
            ->organizationWide()
            ->with('ancestors')
            ->get()
            ->toTree();
    }

    /**
     * Flat, depth-first ordered collection used by the Alpine component.
     * Returns plain arrays (no Eloquent) so it can be safely `@js`-serialized.
     */
    public function accountTreeFlat(): Collection
    {
        return ChartAccount::defaultOrder()
            ->organizationWide()
            ->get()
            ->map(fn (ChartAccount $n) => [
                'id' => (string) $n->id,
                'name' => $n->label_name,
                'description' => $n->description ?? '',
                'code' => (string) $n->code,
                'accountCode' => $n->account_code !== null ? (string) $n->account_code : '',
                'accountType' => $n->account_type ?? '',
                'displayCode' => (string) $n->display_code,
                'parentId' => $n->parent_id !== null ? (string) $n->parent_id : '',
                'isRoot' => $n->parent_id === null,
            ])
            ->values();
    }

    /**
     * View payload shared by the "Modify Accounts" screen of both controllers.
     */
    public function modifyData(
        bool $isMasterList,
        array $breadcrumbs,
        ?ChartAccount $selectedAccount,
        string $saveRoute,
        string $indexRoute,
        bool $canCreate,
        bool $canUpdate,
        bool $canDelete,
    ): array {
        return [
            'isMasterList' => $isMasterList,
            'breadcrumbs' => $breadcrumbs,
            'accountTree' => $this->accountTree(),          // nested — Blade
            'accountTreeFlat' => $this->accountTreeFlat(),   // flat — Alpine
            'selectedAccountId' => $selectedAccount?->id,
            'saveRoute' => $saveRoute,
            'indexRoute' => $indexRoute,
            'canCreate' => $canCreate,
            'canUpdate' => $canUpdate,
            'canDelete' => $canDelete,
        ];
    }
}
