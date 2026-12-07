<?php

namespace App\Models;

use App\Models\Scopes\OrganizationTrait;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrgProfile extends Model
{
    use HasFactory;
    use OrganizationTrait;

    protected $connection = 'mysql2';

    protected $fillable = [
        'organization_id',
        'tin',
        'website',
        'email',
        'telephone',
        'fiscal_year_start',
    ];

    protected $observables = ['updateColumns'];

    public function parent()
    {
        return $this->belongsTo(Organization::class, 'organization_id');
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    /**Start Custom Events here */
    public function updateColumns()
    {
        $this->fireModelEvent('updateColumns');
    }
    /**End Custom Events here */

    public function fiscalYearStartDate(?Carbon $referenceDate = null): ?Carbon
    {
        $dates = $this->fiscalYearDates($referenceDate);

        return $dates['fiscal_year_start'] ?? null;
    }

    public function fiscalYearDates(?Carbon $referenceDate = null): ?array
    {
        if (! $this->fiscal_year_start) {
            return null;
        }

        $startValue = strlen($this->fiscal_year_start) >= 10
            ? substr($this->fiscal_year_start, 5, 5)
            : $this->fiscal_year_start;

        if (! preg_match('/^(?<month>\d{2})-(?<day>\d{2})$/', $startValue, $matches)) {
            return null;
        }

        $referenceDate = ($referenceDate ?: now())->copy()->startOfDay();
        $month = (int) $matches['month'];
        $day = (int) $matches['day'];
        $startDate = $this->fiscalYearOccurrence($referenceDate->year, $month, $day);

        if ($startDate->greaterThan($referenceDate)) {
            $startDate = $this->fiscalYearOccurrence($referenceDate->year - 1, $month, $day);
        }

        return [
            'fiscal_year_start' => $startDate,
            'fiscal_year_end' => $startDate->copy()->addYear()->subDay(),
        ];
    }

    protected function fiscalYearOccurrence(int $year, int $month, int $day): Carbon
    {
        $candidate = Carbon::create($year, $month, 1)->startOfDay();

        return $candidate->day(min($day, $candidate->daysInMonth));
    }
}
