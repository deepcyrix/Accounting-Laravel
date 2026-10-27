<?php

namespace App\Concerns;

use Illuminate\Database\Eloquent\Builder;

trait PaymentRequestRequirementsTrait
{
    public function scopeRequirementsSatisfied(Builder $query): Builder
    {
        return $query->whereHas('paymentRequest', function (Builder $query) {
            $query->requirementsSatisfied();
        });
    }

    public function scopeRequirementsNotSatisfied(Builder $query): Builder
    {
        return $query->whereHas('paymentRequest', function (Builder $query) {
            $query->requirementsNotSatisfied();
        });
    }
}
