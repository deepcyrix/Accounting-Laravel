<?php

namespace App\Models\Inflows;

use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceItem extends Model
{
    use HasFactory;
    use Searchable;

    protected $connection = 'mysql';
    protected $fillable = ['client_id', 'name', 'amount', 'vat_type', 'description'];

    protected $searchableFields = ['*'];

    protected $table = 'service_items';

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function invoiceItems()
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function scopeOrganizationWide($query)
    {
        return $query->where('organization_id', auser()->active_organization_id);
    }

    public function scopeVatable($query)
    {
        return $query->where('vat_type', 'VATable');
    }

    public function scopeVatx($query)
    {
        return $query->where('vat_type', 'VAT Exempt');
    }

    public function scopeVatz($query)
    {
        return $query->where('vat_type', 'VAT Zero_Rated');
    }

    public function scopeExVat($query)
    {
        return $query->where('kind', 'exvat');
    }

    public function scopeIncVat($query)
    {
        return $query->where('kind', 'incvat');
    }
}
