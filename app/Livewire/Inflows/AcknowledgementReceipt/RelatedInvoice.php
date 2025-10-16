<?php

namespace App\Livewire\Inflows\AcknowledgementReceipt;

use App\Models\Inflows\AcknowledgementReceipt;
use Livewire\Component;

class RelatedInvoice extends Component
{
    public AcknowledgementReceipt $receipt;

    public function mount(AcknowledgementReceipt $receipt)
    {
        $this->receipt = $receipt;
    }

    public function render()
    {
        // Load related histories with their invoices
        $this->receipt->load('histories.invoice');

        // Group invoices and sum allocations per invoice
        $invoices = collect();

        foreach ($this->receipt->histories as $history) {
            foreach ($history->invoice as $invoice) {
                $invoices->push([
                    'invoice' => $invoice,
                    'history' => $history,
                    'allocated_amount' => $history->pivot->amount,
                    'breakdown' => [
                        'history_code' => $history->code ?? null,
                        'amount' => $history->pivot->amount,
                    ],
                ]);
            }
        }

        // Group by invoice ID so we can aggregate allocations
        $invoices = $invoices
            ->groupBy(fn($item) => $item['invoice']->id)
            ->map(function ($group) {
                $invoice = $group->first()['invoice'];
                $totalAllocated = $group->sum('allocated_amount');
                $breakdown = $group->map(fn($g) => [
                    'reference' => $g['history']->reference ?? 'N/A',
                    'amount' => $g['breakdown']['amount'],
                ]);

                return compact('invoice', 'totalAllocated', 'breakdown');
            });

        return view('livewire.inflows.acknowledgement-receipt.related-invoice', [
            'invoices' => $invoices,
        ]);
    }
}
