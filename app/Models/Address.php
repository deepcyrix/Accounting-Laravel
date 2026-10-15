<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    use HasFactory;
    use Searchable;

    protected $connection = 'mysql';

    protected $searchableFields = ['*'];

    protected $fillable = [
        'addressable_type', 'addressable_id', 'type', 'line', 'line2', 'city', 'region', 'country', 'zip', 'is_active',
    ];

    public function addressable()
    {
        return $this->morphTo();
    }

    public function scopeTypeWide($query, $type)
    {
        return $query->where('type', $type);
    }

    public function getEntryDisplayAttribute()
    {
        $addressParts = array_filter([
            $this->line,
            $this->city,
            $this->region,
            $this->zip,
            $this->country
        ]);

        return implode(', ', $addressParts);
    }

    /**
     * Same as entry_display but without the zip code or country. Use for
     * form fields that print the zip separately (e.g. BIR Form 2307 renders
     * it as boxed digits in a dedicated column) and have no country line,
     * so neither must be duplicated inline.
     */
    public function getEntryDisplayForFormAttribute()
    {
        $addressParts = array_filter([
            $this->line,
            $this->city,
            $this->region,
        ]);

        return implode(', ', $addressParts);
    }

    public function getEntryAttribute()
    {
        $addressParts = array_filter([
            $this->line,
            $this->city ? $this->city.', '.$this->region.', '.$this->zip : null,
            $this->country
        ]);

        return implode('<br>', $addressParts);
    }

    public function getFormAddressAttribute()
    {
        $addressParts = array_filter([
            $this->line ? '<div>'.$this->line.'</div>' : null,
            $this->city || $this->region || $this->zip ? '<div>'.$this->city.', '.$this->region.', '.$this->zip.'</div>' : null,
            $this->country ? '<div>'.$this->country.'</div>' : null
        ]);

        return implode('', $addressParts);
    }

    /**
     * Custom Activity Log for each Columns
     * 
     * @param array $original
     * @param int $organization
     */ 
    public function updateColumns($original, $organization)
    {
        $changes = collect($this->getChanges())
            ->except([
                'is_active',
                'created_at',
                'updated_at',
                // Add Columns not to be recorded
            ]);

        if ($changes->isNotEmpty()) {
            foreach ($changes as $key => $value) {
                $description = $value === null ? "cleared" : "updated";
                $oldValue = $original[$key] ?? null;

                activity()
                    ->performedOn($this)
                    ->useLog($this->getTable())
                    ->causedBy(auser())
                    ->withProperties([
                        'organization_id' => $this->organization,
                        'column' => $key,
                        'old' => $oldValue,
                        'new' => $value,
                    ])
                    ->event('updated')
                    ->log($description);
            }
        }
    }
}
