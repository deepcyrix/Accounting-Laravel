<?php

namespace App\Support\BackofficeChecklist;

use App\Models\Activity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

/**
 * Shared engine for backoffice activity checklists.
 *
 * Every module has the same checklist shape — a status flow part and an
 * optional system descriptions part — only the flow steps and optional
 * descriptions differ per module. Each module's checklist class passes
 * its own data in; this engine does the activity matching.
 */
class BackofficeChecklist
{
    /**
     * @param  array<int, array{label: string, pattern: string, status?: string, requires_policy?: bool, description?: string}>  $flow
     * @param  array<string, string>  $optional
     */
    protected static function buildChecklist(Model $entity, ?string $status, array $flow, array $optional): array
    {
        $descriptions = self::activityDescriptions($entity);
        $rank = self::rankFor($status, $flow);
        $policyEnabled = method_exists($entity, 'isApprovalPolicyEnabled') ? $entity->isApprovalPolicyEnabled() : true;

        return [
            'activity_flow' => self::flowItems($descriptions, $flow, $rank, $policyEnabled),
            'activity_optional' => self::optionalItems($descriptions, $optional),
        ];
    }

    /**
     * Activity description options for the "New entry" dropdown.
     *
     * Derived from the same $flow / $optional arrays the checklist renders,
     * so a description that satisfies a checklist step is ALWAYS offered in
     * the dropdown, and every dropdown option maps back to a checklist row.
     * Modules can still append extras via $extra.
     *
     * @param  array<int, array{label: string, pattern: string, status?: string, requires_policy?: bool, description?: string}>  $flow
     * @param  array<string, string>  $optional
     * @param  array<int, string>  $extra
     * @return array<int, string>
     */
    protected static function descriptionOptions(array $flow, array $optional, array $extra = []): array
    {
        $options = [];

        foreach ($flow as $step) {
            // The pattern is a regex; the canonical description is the
            // human label lower-cased (matches the tracelog() calls in the
            // portal controllers). Prefer an explicit 'description' key
            // when the module needs something different from the label.
            $options[] = $step['description'] ?? strtolower($step['label']);
        }

        foreach ($optional as $label => $value) {
            $options[] = $value;
        }

        foreach ($extra as $value) {
            $options[] = $value;
        }

        return array_values(array_unique($options));
    }

    private static function rankFor(?string $status, array $flow): int
    {
        $normalized = self::normalize($status);

        if ($normalized === '' || $normalized === null) {
            return 1;
        }

        foreach ($flow as $index => $step) {
            if (isset($step['status']) && self::normalize($step['status']) === $normalized) {
                return $index + 1;
            }
        }

        return 1;
    }

    private static function flowItems(Collection $descriptions, array $flow, int $rank, bool $policyEnabled): array
    {
        $items = [];

        foreach ($flow as $index => $step) {
            if (! empty($step['requires_policy']) && ! $policyEnabled) {
                continue;
            }

            $minRank = $index + 1;

            $items[] = [
                'label' => $step['label'],
                'checked' => $rank >= $minRank || $descriptions->contains(
                    fn ($description) => (bool) preg_match($step['pattern'], $description)
                ),
                'min_rank' => $minRank,
            ];
        }

        return $items;
    }

    private static function optionalItems(Collection $descriptions, array $optional): array
    {
        $items = [];

        foreach ($optional as $label => $value) {
            $items[] = [
                'label' => $label,
                'checked' => $descriptions->contains($value),
            ];
        }

        return $items;
    }

    private static function activityDescriptions(Model $entity): Collection
    {
        return Activity::where('subject_type', get_class($entity))
            ->where('subject_id', $entity->id)
            ->pluck('description')
            ->filter()
            ->map(fn ($description) => self::normalize($description))
            ->values();
    }

    private static function normalize(?string $value): string
    {
        return strtolower(trim(preg_replace('/\s+/', ' ', $value ?? '')));
    }
}