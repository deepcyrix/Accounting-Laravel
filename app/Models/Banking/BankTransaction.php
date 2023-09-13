<?php

namespace App\Models\Banking;

use App\Models\MediaFile;
use App\Models\Organization;
use App\Models\Scopes\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Kyslik\ColumnSortable\Sortable;

class BankTransaction extends Model
{
    use HasFactory;
    use Searchable;
    use Sortable;

    protected $fillable = [
        'organization_id',
        'code',
        'date',
        'desc',
        'withdrawal',
        'deposit',
        'vat_input',
        'vat_output',
        'remarks',
        'balance',
        'reference',
        'bank_account_id',
        'source_doc',
        'creator_id',
    ];

    protected $searchableFields = ['*'];
    protected $sortable = [
        'organization_id',
        'code',
        'date',
        'desc',
        'withdrawal',
        'deposit',
        'vat_input',
        'vat_output',
        'remarks',
        'balance',
        'reference',
        'bank_account_id',
        'source_doc',
    ];
    protected $table = 'bank_transactions';
    protected $casts = [
        'date' => 'date',
    ];

    protected $appends = ['formattedDate', 'vaultInCode', 'viewDate'];

    public function getFormattedDateAttribute()
    {
        return date('Y-m-d', strtotime($this->date));
    }

    public function getViewDateAttribute()
    {
        return date('d-M-Y', strtotime($this->date));
    }

    public function getVaultInCodeAttribute()
    {
        return vaultin($this->code);
    }

    public function hasBankStatement()
    {
        $bx = BankStatement::accountWide($this->bank_account_id)
            ->dateWide($this->date)->count();

        return $bx > 0 ? true : false;
    }

    public function confirmedBeb()
    {
        $bx = BankBalance::accountWide($this->bank_account_id)
            ->where('date', $this->date)
            ->orderBy('status', 'desc')
            ->latest()->first();

        return $bx ? ($bx->status == 'confirmed' ? true : false) : false;
    }

    public function hasBankStatementFile()
    {
        $bs = BankStatement::accountWide($this->bank_account_id)
            ->dateWide($this->date)->first();
        if ($bs && $bs->attachments()->exists()) {
            return $bs->attachments()->first();
        }

        return null;
    }

    public function hasSourceDoc()
    {
        return $this->attachments()->whereType('ff')->first() ? true : false;
    }

    public function getUuidAttribute()
    {
        return $this->attachments()->whereType('ff')->first()->uuid;
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function bankAccount()
    {
        return $this->belongsTo(BankAccount::class);
    }

    public function transactionStatus()
    {
        return $this->belongsTo(TransactionStatus::class);
    }

    public function attachments()
    {
        return $this->morphMany(MediaFile::class, 'mediable');
    }

    public function scopeTodate($query, $date)
    {
        return $query->where('date', $date);
    }

    public function scopeOrganizationWide($query)
    {
        return $query->where('organization_id', auser()->active_organization_id);
    }

    public function scopeDateWide($query, $date)
    {
        return $query->where('date', $date);
    }

    public function scopeAccountWide($query, $acctId)
    {
        return $query->where('bank_account_id', $acctId);
    }

    public function isWithdrawal()
    {
        return (bool) $this->withdrawal;
    }

    public function isDeposit()
    {
        return (bool) $this->deposit;
    }

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($model) {
            $model->attachments()->delete();
        });

        static::creating(function ($model) {
            $model->organization_id = auser()->active_organization_id ?? 1;
            $num = self::where('bank_account_id', $model->bank_account_id)->count() + 1;
            $model->code = optional($model->bankAccount->bank)->alias . substr(vaultout(optional($model->bankAccount)->account_number), -4) . optional($model->bankAccount->currency)->iso_code . str_pad($num, 7, '0', STR_PAD_LEFT);
        });
    }
}
