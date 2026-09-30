<?php

namespace Database\Seeders\SampleData\Concerns;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;

trait GeneratesStatuses
{
    protected int $statusCycle = 0;

    protected function ladder(string $family): array
    {
        $ladders = [
            'invoice' => [
                ['key' => 'Draft', 'display' => 'Draft'],
                ['key' => 'For Review', 'display' => 'For Review'],
                ['key' => 'For Approval', 'display' => 'For Approval'],
                ['key' => 'Approved', 'display' => 'Approved'],
                ['key' => 'Sent to client', 'display' => 'Sent to client'],
                ['key' => 'Partially collected', 'display' => 'Partially collected'],
                ['key' => 'Fully collected', 'display' => 'Fully collected'],
            ],
            'acknowledgement-receipt' => [
                ['key' => 'Draft', 'display' => 'Draft'],
                ['key' => 'Pending', 'display' => 'Pending'],
                ['key' => 'Received', 'display' => 'Received'],
            ],
            'other-inflow' => [
                ['key' => 'Draft', 'display' => 'Draft'],
                ['key' => 'Active', 'display' => 'Active'],
                ['key' => 'Received', 'display' => 'Completed'],
            ],
            'payment-request' => [
                ['key' => 'Draft', 'display' => 'Draft'],
                ['key' => 'For Review', 'display' => 'For Review'],
                ['key' => 'For Approval', 'display' => 'For Approval'],
                ['key' => 'Approved', 'display' => 'Approved'],
                ['key' => 'Closed', 'display' => 'Closed'],
            ],
            'cash-advance' => $this->outflowLifecycleLadder([
                ['draft', 'Draft'],
                ['review', 'For Review'],
                ['submitted', 'For Approval'],
                ['uploaded', 'Pending Liquidation'],
                ['post-liquidated', 'Post Liquidation'],
                ['liquidated', 'Liquidated'],
                ['approved', 'Closed'],
            ]),
            'project-cash-advance' => $this->outflowLifecycleLadder([
                ['draft', 'Draft'],
                ['review', 'For Review'],
                ['submitted', 'For Approval'],
                ['uploaded', 'Pending Liquidation'],
                ['post-liquidated', 'Post Liquidation'],
                ['liquidated', 'Liquidated'],
                ['approved', 'Closed'],
            ]),
            'voucher' => $this->outflowLifecycleLadder([
                ['draft', 'Draft'],
                ['review', 'For Review'],
                ['submitted', 'For Approval'],
                ['uploaded', 'Approved'],
                ['approved', 'Closed'],
            ]),
            'budget-allocation' => [
                ['key' => 'Draft', 'display' => 'Draft'],
                ['key' => 'Active', 'display' => 'Ongoing'],
                ['key' => 'Processed', 'display' => 'Completed'],
                ['key' => 'Payment Request Initiated', 'display' => 'Payment Request Initiated'],
            ],
        ];

        if (! isset($ladders[$family])) {
            throw new InvalidArgumentException("Unknown status ladder [{$family}].");
        }

        return $ladders[$family];
    }

    protected function outflowLifecycleLadder(array $pairs): array
    {
        return array_map(
            fn ($pair) => ['key' => $pair[0], 'display' => $pair[1]],
            $pairs
        );
    }

    protected function randomStatusTargets(string $family): array
    {
        return match ($family) {
            'invoice' => [
                'Closed' => 'Fully collected',
                'Approved' => 'Approved',
                'For Approval' => 'For Approval',
                'Draft' => 'Draft',
            ],
            'acknowledgement-receipt' => [
                'Closed' => 'Received',
                'Approved' => 'Received',
                'For Approval' => 'Pending',
                'Draft' => 'Draft',
            ],
            'other-inflow' => [
                'Closed' => 'Completed',
                'Approved' => 'Completed',
                'For Approval' => 'Active',
                'Draft' => 'Draft',
            ],
            'budget-allocation' => [
                'Closed' => 'Payment Request Initiated',
                'Approved' => 'Completed',
                'For Approval' => 'Ongoing',
                'Draft' => 'Draft',
            ],
            default => [
                'Closed' => 'Closed',
                'Approved' => 'Approved',
                'For Approval' => 'For Approval',
                'Draft' => 'Draft',
            ],
        };
    }

    protected function statusTargetIndex(array $steps, string $target): int
    {
        $target = strtolower(trim($target));

        foreach ($steps as $i => $step) {
            if (strtolower($step['display']) === $target) {
                return $i;
            }
        }

        foreach ($steps as $i => $step) {
            if (strtolower($step['key']) === $target) {
                return $i;
            }
        }

        throw new InvalidArgumentException("Unknown status target [{$target}].");
    }

    protected function randomStatusIndex(): int
    {
        return mt_rand(1, 100);
    }

    protected function targetIndex(string $family): int
    {
        $steps = $this->ladder($family);
        $n = count($steps);
        $mode = strtolower(trim($this->config->statusMode));

        if ($n === 1) {
            return 0;
        }

        if ($mode === 'random') {
            $roll = $this->randomStatusIndex();
            $target = match (true) {
                $roll <= 10 => 'Draft',
                $roll <= 30 => 'Approved',
                $roll <= 50 => 'For Approval',
                default => 'Closed',
            };
            $targets = $this->randomStatusTargets($family);

            return $this->statusTargetIndex($steps, $targets[$target]);
        }

        if ($mode === 'mixed') {
            $idx = $this->statusCycle % $n;
            $this->statusCycle++;

            return $idx;
        }

        foreach ($steps as $i => $step) {
            if (strtolower($step['key']) === $mode) {
                return $i;
            }
        }

        foreach ($steps as $i => $step) {
            if (strtolower($step['display']) === $mode) {
                return $i;
            }
        }

        $aliases = [
            'draft' => ['draft'],
            'submitted' => ['review', 'for review', 'pending', 'active', 'for approval'],
            'approved' => ['approved', 'uploaded'],
            'liquidated' => ['liquidated', 'post-liquidated'],
            'posted' => null,
        ];

        if (array_key_exists($mode, $aliases)) {
            if ($aliases[$mode] === null) {
                return $n - 1;
            }
            foreach ($aliases[$mode] as $alias) {
                foreach ($steps as $i => $step) {
                    if (strtolower($step['key']) === $alias || strtolower($step['display']) === $alias) {
                        return $i;
                    }
                }
            }

            return $mode === 'draft' ? 0 : $n - 1;
        }

        throw new InvalidArgumentException(
            "statusMode '{$this->config->statusMode}' does not match any status of [{$family}]. "
            .'Use one of its keys/displays, or draft/submitted/approved/liquidated/posted/mixed/random.'
        );
    }

    protected function statusActivityActor(array $step): ?User
    {
        $config = $this->config ?? null;

        if (! is_object($config) || ! method_exists($config, 'actorsFor')) {
            return null;
        }

        $display = strtolower((string) ($step['display'] ?? ''));
        $key = strtolower((string) ($step['key'] ?? ''));

        $role = match (true) {
            str_contains($display, 'review'), $key === 'review' => 'reviewer',
            str_contains($display, 'approval'),
            in_array($display, ['approved', 'closed', 'received', 'completed', 'fully collected'], true) => 'approver',
            default => null,
        };

        if ($role === null) {
            return null;
        }

        return $config->actorsFor($this->organizationId)[$role] ?? null;
    }

    protected function applyStatusChain(Model $model, string $family, ?Carbon $minStart = null): array
    {
        if (! method_exists($model, 'statusFlags')) {
            throw new \LogicException('The status chain model must define a statusFlags relationship.');
        }

        $steps = $this->ladder($family);
        $idx = $this->targetIndex($family);
        $slice = array_slice($steps, 0, $idx + 1);
        $dates = $this->chainDates(
            count($slice),
            $minStart?->toDateTimeString(),
            $this->config->to
        );

        foreach ($slice as $i => $step) {
            $at = $dates[$i];
            $flag = $model->statusFlags()->firstOrCreate(
                ['name' => $step['key']],
                [
                    'remarks' => "Sample data: {$step['display']}",
                    'date' => $at->toDateString(),
                    'creator_id' => $this->config->creatorId,
                    'created_at' => $at,
                    'updated_at' => $at,
                ]
            );
            $this->backdateModel($flag, $at);

            if ($i > 0 && $this->config->withAudit && method_exists($this, 'logSample')) {
                $this->logSample(
                    $model,
                    "status changed to {$step['display']}",
                    $this->transitionEvent($step, $i === count($slice) - 1),
                    $at,
                    [
                        'column' => 'status',
                        'old' => $slice[$i - 1]['display'],
                        'new' => $step['display'],
                    ],
                    $this->statusActivityActor($step)
                );
            }
        }

        $final = $slice[count($slice) - 1];
        $model->statusFlags()
            ->where('remarks', 'like', 'Sample data:%')
            ->whereNotIn('name', array_column($slice, 'key'))
            ->delete();

        return [
            'index' => $idx,
            'dates' => $dates,
            'steps' => $slice,
            'final' => $final,
            'reachedApproved' => $this->isApprovedStep($final),
        ];
    }

    protected function isApprovedStep(array $step): bool
    {
        return in_array(strtolower($step['display']), ['approved', 'closed', 'received', 'completed', 'fully collected'], true);
    }

    protected function transitionEvent(array $step, bool $isLast): string
    {
        $display = strtolower($step['display']);
        $approvedish = ['approved', 'closed', 'received', 'completed', 'fully collected', 'processed'];

        if ($isLast && in_array($display, $approvedish, true)) {
            return 'approved';
        }

        if (str_contains($display, 'review') || str_contains($display, 'approval') || $display === 'pending' || $display === 'active') {
            return 'submitted';
        }

        return 'updated';
    }
}
