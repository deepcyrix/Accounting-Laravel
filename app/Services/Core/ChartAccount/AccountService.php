<?php

namespace App\Services\Core\ChartAccount;

use App\Models\Core\ChartAccount;
use App\Support\ChartAccountType;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AccountService
{
    /**
     * Create an account/group under the given parent.
     */
    public function create(array $data, ChartAccount $parent, bool $isMasterList = true): ChartAccount
    {
        $this->assertParentAllowed($parent, $isMasterList);

        $accountCode = $this->normalizeAccountCode($data['account_code'] ?? null);
        $this->assertAccountCodeUnique($accountCode);
        $accountType = $data['account_type'] ?? null;
        $this->assertAccountTypeAllowed($accountType, $parent);

        DB::beginTransaction();

        try {
            $account = new ChartAccount;
            $account->organization_id = auser()->active_organization_id;
            $account->label_name = $data['name'];
            $account->slug_name = Str::slug($data['name'], '_');
            $account->description = $data['description'] ?? null;
            $account->account_code = $accountCode;
            $account->account_type = $accountType;
            $account->appendToNode($parent);
            $account->save();

            DB::commit();

            return $account;
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);
            throw $e;
        }
    }

    /**
     * Rename an existing account/group and update its description.
     */
    public function update(ChartAccount $account, array $data, bool $isMasterList = true): ChartAccount
    {
        $this->assertEditable($account, $isMasterList);

        $accountCode = array_key_exists('account_code', $data)
            ? $this->normalizeAccountCode($data['account_code'])
            : $account->account_code;
        $this->assertAccountCodeUnique($accountCode, $account->id);
        $accountType = array_key_exists('account_type', $data)
            ? $data['account_type']
            : $account->account_type;
        $parent = $account->parent;
        $this->assertAccountTypeAllowed($accountType, $parent);

        DB::beginTransaction();

        try {
            $account->label_name = $data['name'];
            $account->slug_name = Str::slug($data['name'], '_');
            $account->description = $data['description'] ?? null;
            $account->account_code = $accountCode;
            $account->account_type = $accountType;
            $account->save();

            DB::commit();

            return $account;
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);
            throw $e;
        }
    }

    /**
     * Archive an account/group. Descendants are soft-deleted by the nested-set
     * delete hook, which also blocks archiving posted journal-entry accounts.
     */
    public function delete(ChartAccount $account, bool $isMasterList = true): void
    {
        $this->assertEditable($account, $isMasterList);

        DB::beginTransaction();

        try {
            $account->delete();
            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);
            throw $e;
        }
    }

    /**
     * Move one or more accounts (with their whole subtrees) under a parent.
     *
     * @param  array<int, int|string>  $ids
     * @return int Number of nodes that actually changed position.
     */
    public function move(array $ids, ChartAccount $parent, bool $isMasterList = true): int
    {
        $this->assertParentAllowed($parent, $isMasterList);

        $nodes = ChartAccount::organizationWide()->whereIn('id', $ids)->get();

        if ($nodes->count() !== count(array_unique($ids))) {
            throw ValidationException::withMessages([
                'ids' => 'One or more selected accounts could not be found.',
            ]);
        }

        // If both a parent and one of its descendants are selected, the
        // descendant travels with its ancestor; moving it separately would
        // detach it from the path the user asked to move.
        $nodes = $nodes->reject(function (ChartAccount $node) use ($nodes) {
            return $nodes->contains(function (ChartAccount $other) use ($node) {
                return $other->getKey() !== $node->getKey()
                    && $node->isDescendantOf($other);
            });
        })->values();

        foreach ($nodes as $node) {
            $this->assertMoveable($node, $isMasterList);

            if ($node->getKey() === $parent->getKey() || $parent->isDescendantOf($node)) {
                throw ValidationException::withMessages([
                    'parent_id' => 'An account cannot be moved under itself or one of its descendants.',
                ]);
            }
        }

        DB::beginTransaction();

        try {
            $moved = 0;
            $newRootPrefix = $this->rootPrefixFor($parent);

            foreach ($nodes as $node) {
                $oldRootPrefix = $this->rootPrefixFor($node);
                $node->appendToNode($parent)->save();

                if ($node->hasMoved()) {
                    $this->syncAccountCodePrefixes($node, $oldRootPrefix, $newRootPrefix);
                    $node->account_type = $parent->parent_id === null
                        && ChartAccountType::allows($node->account_type, $parent->label_name)
                        ? $node->account_type
                        : null;
                    $node->save();
                    $moved++;
                }
            }

            DB::commit();

            return $moved;
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);
            throw $e;
        }
    }

    /**
     * Account groups cannot live directly under a root group in organization mode.
     */
    private function assertParentAllowed(ChartAccount $parent, bool $isMasterList): void
    {
        if (! $isMasterList && $parent->parent_id === null) {
            throw ValidationException::withMessages([
                'parent_id' => 'Account groups cannot be placed directly under a root group.',
            ]);
        }
    }

    /**
     * Root groups are structural and cannot be renamed or archived in any mode.
     * (Creation of children under a root is still permitted via assertParentAllowed.)
     */
    private function assertEditable(ChartAccount $account, bool $isMasterList): void
    {
        if ($account->parent_id === null) {
            throw ValidationException::withMessages([
                'message' => 'Root groups cannot be renamed, moved, or archived.',
            ]);
        }

        if (! $isMasterList && $account->parent_id === null) {
            throw ValidationException::withMessages([
                'message' => 'Root account groups cannot be modified.',
            ]);
        }
    }

    /**
     * Root groups can never be moved, regardless of mode.
     */
    private function assertMoveable(ChartAccount $account, bool $isMasterList): void
    {
        if ($account->parent_id === null) {
            throw ValidationException::withMessages([
                'ids' => 'Root groups cannot be moved.',
            ]);
        }

        if (! $isMasterList && $account->parent_id === null) {
            throw ValidationException::withMessages([
                'ids' => 'Root account groups cannot be moved.',
            ]);
        }
    }

    private function normalizeAccountCode(?string $accountCode): ?string
    {
        $accountCode = trim((string) ($accountCode ?? ''));

        return $accountCode === '' ? null : $accountCode;
    }

    private function assertAccountTypeAllowed(?string $accountType, ?ChartAccount $parent): void
    {
        if ($accountType === null || $accountType === '') {
            return;
        }

        if (
            $parent === null
            || $parent->parent_id !== null
            || ! ChartAccountType::allows($accountType, $parent->label_name)
        ) {
            throw ValidationException::withMessages([
                'account_type' => 'Choose an account type that matches this Level 2 account category.',
            ]);
        }
    }

    private function assertAccountCodeUnique(?string $accountCode, ?int $ignoreId = null): void
    {
        if ($accountCode === null) {
            return;
        }

        $query = ChartAccount::withTrashed()
            ->where('organization_id', auser()->active_organization_id)
            ->where('account_code', $accountCode);

        if ($ignoreId !== null) {
            $query->whereKeyNot($ignoreId);
        }

        if ($query->exists()) {
            throw ValidationException::withMessages([
                'account_code' => 'This account code is already used in this organization.',
            ]);
        }
    }

    private function rootPrefixFor(ChartAccount $node): int
    {
        $root = $node->parent_id === null ? $node : $node->rootParent();

        return $node->getRootCategoryCode($root->label_name);
    }

    private function syncAccountCodePrefixes(ChartAccount $node, int $oldRootPrefix, int $newRootPrefix): void
    {
        if ($oldRootPrefix === $newRootPrefix) {
            return;
        }

        $subtreeIds = $node->descendants()->pluck('id')->push($node->id)->all();
        $subtreeNodes = ChartAccount::withTrashed()
            ->whereIn('id', $subtreeIds)
            ->get();

        $oldPrefix = (string) $oldRootPrefix;
        $newPrefix = (string) $newRootPrefix;
        $changes = [];

        foreach ($subtreeNodes as $subtreeNode) {
            $code = $this->normalizeAccountCode($subtreeNode->account_code);
            if ($code === null || ! str_starts_with($code, $oldPrefix)) {
                continue;
            }

            $nextCode = $newPrefix.substr($code, strlen($oldPrefix));
            if ($nextCode === $code) {
                continue;
            }

            $changes[] = [$subtreeNode, $nextCode];
        }

        if ($changes === []) {
            return;
        }

        $newCodes = collect($changes)->pluck(1);
        $duplicates = $newCodes->duplicates();
        if ($duplicates->isNotEmpty()) {
            throw ValidationException::withMessages([
                'account_code' => 'Moving this account would create duplicate account codes in this organization.',
            ]);
        }

        $conflicts = ChartAccount::withTrashed()
            ->where('organization_id', auser()->active_organization_id)
            ->whereNotIn('id', $subtreeIds)
            ->whereIn('account_code', $newCodes->all())
            ->pluck('account_code');

        if ($conflicts->isNotEmpty()) {
            throw ValidationException::withMessages([
                'account_code' => 'Moving this account would create duplicate account codes: '.$conflicts->implode(', '),
            ]);
        }

        foreach ($changes as [$subtreeNode, $nextCode]) {
            $subtreeNode->account_code = $nextCode;
            $subtreeNode->save();
        }
    }
}
