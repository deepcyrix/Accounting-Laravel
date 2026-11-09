<?php

namespace App\Services\Core\ChartAccount;

use App\Models\Core\ChartAccount;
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

        return DB::transaction(function () use ($data, $parent) {
            $account = new ChartAccount;
            $account->organization_id = auser()->active_organization_id;
            $account->label_name = $data['name'];
            $account->slug_name = Str::slug($data['name'], '_');
            $account->description = $data['description'] ?? null;
            $account->appendToNode($parent);
            $account->save();

            return $account;
        });
    }

    /**
     * Rename an existing account/group and update its description.
     */
    public function update(ChartAccount $account, array $data, bool $isMasterList = true): ChartAccount
    {
        $this->assertEditable($account, $isMasterList);

        return DB::transaction(function () use ($account, $data) {
            $account->label_name = $data['name'];
            $account->slug_name = Str::slug($data['name'], '_');
            $account->description = $data['description'] ?? null;
            $account->save();

            return $account;
        });
    }

    /**
     * Archive an account/group. Descendants are soft-deleted by the nested-set
     * delete hook, which also blocks archiving posted journal-entry accounts.
     */
    public function delete(ChartAccount $account, bool $isMasterList = true): void
    {
        $this->assertEditable($account, $isMasterList);

        DB::transaction(function () use ($account) {
            $account->delete();
        });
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

        return DB::transaction(function () use ($nodes, $parent) {
            $moved = 0;

            foreach ($nodes as $node) {
                $node->appendToNode($parent)->save();
                $moved += $node->hasMoved() ? 1 : 0;
            }

            return $moved;
        });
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
}
