<?php

namespace App\Rules;

use App\Models\Outflows\PaymentRequest;
use Illuminate\Contracts\Validation\Rule;
use Illuminate\Http\Request;

class TotalAmountExceedsBalance implements Rule
{
    protected $request;
    protected $balance;
    protected $voucherId;

    /**
     * Create a new rule instance.
     *
     * @param  mixed  $request
     */
    public function __construct(Request $request, $voucherId = null)
    {
        $this->request = $request; // Store the entire request
        $this->voucherId = $voucherId;
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        $prid = $this->request->input('prid');
        if ($prid) {
            $pr = PaymentRequest::with([
                'cashVouchers', 'checkVouchers', 'pettyCashVouchers', 'telexVouchers', 'disbursementVouchers'
            ])->find($prid);

            if ($pr) {
                $this->balance = $pr->total_amt;
                $voucher_code = $this->voucherId ? decrypt($this->voucherId) : null;

                if ($pr->relatedVoucher() !== null) {
                    $this->balance -= $pr
                        ->relatedVoucher()
                        ->filter(function ($voucher) use ($voucher_code) {
                            // if we have a code, skip that one, otherwise keep all
                            return $voucher_code ? $voucher->code !== $voucher_code : true;
                        })
                        ?->sum('pivot.amount');
                }

                return round($value,2) <= round($this->balance, 2);
            }
        }

        // If there is no payment request, no validation error
        return true;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return "Voucher's total amount exceeds the requested amount.";
    }
}
