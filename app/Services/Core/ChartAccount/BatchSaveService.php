<?php

namespace App\Services\Core\ChartAccount;

use App\Models\Core\ChartAccount;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class BatchSaveService
{
    public function __construct(
        private AccountService $accountService,
    ) {}

    /**
     * Save all staged account changes atomically.
     *
     * @param  array{
     *     creates: array<int, array{id: string, parent_id: string, name: string, description?: ?string, account_type?: ?string}>,
     *     updates: array<int, array{id: string, name: string, description?: ?string, account_type?: ?string}>,
     *     moves: array<int, array{ids: array<int, string>, parent_id: string}>,
     *     archives: array<int, array{id: string}>
     * }  $changes
     */
    public function save(array $changes, bool $isMasterList): void
    {
        DB::transaction(function () use ($changes, $isMasterList) {
            $createdAccounts = [];
            $pendingCreates = $changes['creates'];

            while ($pendingCreates !== []) {
                $remainingCreates = [];
                $createdInPass = false;

                foreach ($pendingCreates as $create) {
                    $parentId = $create['parent_id'];
                    if (isset($createdAccounts[$parentId])) {
                        $parent = $createdAccounts[$parentId];
                    } elseif (ctype_digit($parentId)) {
                        $parent = ChartAccount::organizationWide()->findOrFail((int) $parentId);
                    } else {
                        $remainingCreates[] = $create;

                        continue;
                    }

                    Gate::authorize('create', ChartAccount::class);
                    $createdAccounts[$create['id']] = $this->accountService->create(
                        $create,
                        $parent,
                        $isMasterList,
                    );
                    $createdInPass = true;
                }

                if (! $createdInPass) {
                    throw ValidationException::withMessages([
                        'creates' => 'A new account has an invalid or circular parent reference.',
                    ]);
                }

                $pendingCreates = $remainingCreates;
            }

            foreach ($changes['updates'] as $update) {
                $account = $this->resolve($update['id'], $createdAccounts);
                Gate::authorize('update', $account);
                $this->accountService->update($account, $update, $isMasterList);
            }

            foreach ($changes['moves'] as $move) {
                Gate::authorize('update', new ChartAccount);
                $parent = $this->resolve($move['parent_id'], $createdAccounts);
                $ids = array_map(
                    fn (string $id): int => $this->resolve($id, $createdAccounts)->getKey(),
                    $move['ids'],
                );
                $this->accountService->move($ids, $parent, $isMasterList);
            }

            $archiveAccounts = collect($changes['archives'])->map(function ($archive) use ($createdAccounts) {
                $account = $this->resolve($archive['id'], $createdAccounts);
                Gate::authorize('delete', $account);

                return $account;
            });

            $blockedAccounts = $archiveAccounts
                ->filter(fn (ChartAccount $account): bool => $account->hasPostedJournalEntries())
                ->pluck('label_name')
                ->unique()
                ->values();

            if ($blockedAccounts->isNotEmpty()) {
                throw ValidationException::withMessages([
                    'message' => "Archiving failed: this account/group is referenced in at least one Journal Entry that has already been posted.\n- "
                        .$blockedAccounts->implode("\n- "),
                ]);
            }

            foreach ($archiveAccounts as $account) {
                $this->accountService->delete($account, $isMasterList);
            }
        });
    }

    /**
     * Resolve either a persisted account ID or a temporary ID created in this batch.
     *
     * @param  array<string, ChartAccount>  $createdAccounts
     */
    private function resolve(string $id, array $createdAccounts): ChartAccount
    {
        if (isset($createdAccounts[$id])) {
            return $createdAccounts[$id];
        }

        if (! ctype_digit($id)) {
            throw ValidationException::withMessages([
                'changes' => 'An account referenced by these changes could not be found.',
            ]);
        }

        return ChartAccount::organizationWide()->findOrFail((int) $id);
    }
}
