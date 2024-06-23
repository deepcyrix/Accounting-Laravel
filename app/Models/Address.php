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

    // public function getCityxAttribute()
    // {
    //     $city = City::find(intval($this->city));
    //     return $city?->name;
    // }

    // public function getRegionxAttribute()
    // {
    //     $region = Region::find(intval($this->region));
    //     return $region?->name;
    // }

    // public function getCountryxAttribute()
    // {
    //     $country = Country::find(intval($this->country));
    //     return $country?->name;
    // }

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
}
