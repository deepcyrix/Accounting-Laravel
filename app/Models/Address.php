<?php

namespace App\Models;

use App\Models\Scopes\Searchable;
use CountryExample;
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
        return $this->line . ', ' . $this->city . ', ' . $this->region . ', ' . $this->zip . ' ' . $this->country;
    }

    public function getEntryAttribute()
    {
        return $this->line . '<br> ' . $this->city . ', ' . $this->region . ', ' . $this->zip . '<br>' . $this->country;
    }

    public function getFormAddressAttribute()
    {
        return '<div>' . $this->line . '</div><div>' .
            $this->city . ', ' . $this->region . ', ' . $this->zip . '</div><div>' .
            $this->country . '</div>';
    }
}
