<?php

namespace Database\Seeders\SampleData\Concerns;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\MorphOne;

trait GeneratesDates
{
    protected function sampleCode(string $prefix, int|string $index): string
    {
        return sprintf('SAMPLE-%s-%d-%04d', $prefix, $this->organizationId, (int) $index);
    }

    protected function sampleSequenceStart(string $prefix, string $modelClass, string $field = 'code_optional', ?string $likePattern = null): int
    {
        if (method_exists($this->config, 'isReplace') && $this->config->isReplace()) {
            return 1;
        }

        $pattern = $likePattern ?? "SAMPLE-{$prefix}-{$this->organizationId}-%";
        $query = $modelClass::query()->where('organization_id', $this->organizationId);

        $query->where($field, 'like', $pattern);

        $max = 0;
        foreach ($query->pluck($field) as $code) {
            if (preg_match('/-(\d+)$/', (string) $code, $matches)) {
                $max = max($max, (int) $matches[1]);
            }
        }

        return $max + 1;
    }

    protected function amountFor(string $seeder): float
    {
        $range = method_exists($this->config, 'amountRangeFor')
            ? $this->config->amountRangeFor($seeder)
            : ($this->config->amountRanges[$seeder] ?? throw new \RuntimeException("Missing amount range for [{$seeder}]."));
        $min = (float) ($range[0] ?? 0);
        $max = (float) ($range[1] ?? $min);

        if ($min < 0 || $max < $min) {
            throw new \RuntimeException("Invalid amount range for [{$seeder}].");
        }

        $minCents = (int) round($min * 100);
        $maxCents = (int) round($max * 100);

        return mt_rand($minCents, $maxCents) / 100;
    }

    protected function reconcileSampleOptionalParentCount(string $modelClass, string $prefix, int $target): void
    {
        if (method_exists($this->config, 'isAppend') && $this->config->isAppend()) {
            return;
        }

        $pattern = "SAMPLE-{$prefix}-{$this->organizationId}-%";
        $models = $modelClass::query()
            ->where('organization_id', $this->organizationId)
            ->where(function ($query) use ($pattern) {
                $query->where('code_optional', 'like', $pattern)
                    ->orWhere(function ($legacy) use ($pattern) {
                        $legacy->whereNull('code_optional')->where('code', 'like', $pattern);
                    });
            })
            ->orderByDesc('code_optional')
            ->orderByDesc('code')
            ->get();

        $models->each(function ($model) {
            if ($model->code_optional === null && str_starts_with((string) $model->code, 'SAMPLE-')) {
                $model->forceFill(['code_optional' => $model->code])->saveQuietly();
            }
        });

        $models->slice(max(0, $target))
            ->each(fn ($model) => method_exists($model, 'forceDelete') ? $model->forceDelete() : $model->delete());
    }

    protected function reconcileSampleBusinessFieldCount(string $modelClass, string $field, string $pattern, int $target): void
    {
        if (method_exists($this->config, 'isAppend') && $this->config->isAppend()) {
            return;
        }

        $models = $modelClass::query()
            ->where('organization_id', $this->organizationId)
            ->where(function ($query) use ($field, $pattern) {
                $query->where($field, 'like', $pattern)
                    ->orWhere(function ($legacy) use ($field, $pattern) {
                        $legacy->whereNull($field)->where('code', 'like', $pattern);
                    });
            })
            ->orderByDesc($field)
            ->orderByDesc('code')
            ->get();

        $models->each(function ($model) use ($field) {
            if ($model->getAttribute($field) === null && str_starts_with((string) $model->code, 'SAMPLE-')) {
                $model->forceFill([$field => $model->code])->saveQuietly();
            }
        });

        $models->slice(max(0, $target))
            ->each(fn ($model) => method_exists($model, 'forceDelete') ? $model->forceDelete() : $model->delete());
    }

    protected function projectLifecycleDates(): array
    {
        $contract = $this->randomDate();
        $start = $this->randomDate($contract);
        $completion = $this->randomDate($start);

        return [$contract, $start, $completion];
    }

    protected function configuredRange(): array
    {
        $from = Carbon::parse($this->config->from);
        $to = Carbon::parse($this->config->to);

        if ($to->lt($from)) {
            return [$to->copy()->startOfDay(), $from->copy()->endOfDay()];
        }

        return [$from->startOfDay(), $to->endOfDay()];
    }

    protected function rangeStart(?string $minStart = null): Carbon
    {
        [$start, $end] = $this->configuredRange();

        if ($minStart) {
            $min = Carbon::parse($minStart);
            if ($min->gt($start)) {
                $start = $min;
            }
        }

        return $start->gt($end) ? $end : $start;
    }

    protected function rangeEnd(?string $maxEnd = null): Carbon
    {
        [$start, $end] = $this->configuredRange();

        if ($maxEnd) {
            $max = Carbon::parse($maxEnd);
            if ($max->lt($end)) {
                $end = $max;
            }
        }

        return $end->lt($start) ? $start : $end;
    }

    protected function randomTimestampBetween(int $min, int $max): int
    {
        return mt_rand($min, $max);
    }

    protected function randomDate(?string $minStart = null, ?string $maxEnd = null): string
    {
        return $this->randomDateTime($minStart, $maxEnd)->toDateString();
    }

    protected function randomDateTime(?string $minStart = null, ?string $maxEnd = null): Carbon
    {
        $start = $this->rangeStart($minStart);
        $end = $this->rangeEnd($maxEnd);

        if ($end->lt($start)) {
            $end = $start->copy();
        }

        $ts = $start->timestamp === $end->timestamp
            ? $start->timestamp
            : $this->randomTimestampBetween($start->timestamp, $end->timestamp);

        return Carbon::createFromTimestamp($ts)->startOfSecond();
    }

    protected function chainDates(int $n, ?string $minStart = null, ?string $maxEnd = null): array
    {
        if ($n <= 0) {
            return [];
        }

        $start = $this->rangeStart($minStart);
        $end = $this->rangeEnd($maxEnd);

        if ($end->lt($start)) {
            $end = $start->copy();
        }

        $stamps = [];
        for ($i = 0; $i < $n; $i++) {
            $stamps[] = $start->timestamp === $end->timestamp
                ? $start->timestamp
                : $this->randomTimestampBetween($start->timestamp, $end->timestamp);
        }

        sort($stamps);

        return array_map(
            fn ($ts) => Carbon::createFromTimestamp($ts)->startOfSecond(),
            $stamps
        );
    }

    protected function backdateModel($model, Carbon $at): void
    {
        $model->timestamps = false;
        $model->created_at = $at;
        $model->updated_at = $at;
        $model->saveQuietly();
        $model->timestamps = true;

        if (method_exists($model, 'moneyable')) {
            $moneyable = $model->moneyable();

            if ($moneyable instanceof MorphOne) {
                $money = $moneyable->first();

                if ($money) {
                    $this->backdateModel($money, $at);
                }
            }
        }
    }
}
