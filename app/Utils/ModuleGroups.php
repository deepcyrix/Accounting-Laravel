<?php

namespace App\Utils;


class ModuleGroups
{
    public const TRANSACTIONAL = [
        // INFLOWS
        'Acknowledgment Receipt',
        'Sales Order',
        'Job Order',

        'Sales Invoice',
        'Service Invoice',
        'Progress Billing Invoice',
        'Other Inflow',
        'Debit Note',

        // OUTFLOWS
        'Payment Request',
        'Budget Allocation',

        'Cash Advance',
        'Project Cash Advance',        

        'Cash Voucher',
        'Check Voucher',
        'Petty Cash Voucher',
        'Telex Voucher',

        'Voucher',          // umbrella voucher module if used
        'Journal Entry',

        // BANKING
        'Bank Account',
        'Bank Transaction'
    ];

    public const MASTER_DATA = [
        'Customer',
        'Vendor',
        'Service Item',
        'Product Item',
        'Project',
        'Category',
        'Chart Of Account',
    ];

    public const SYSTEM = [
        'Approver',
        'Role',
        'Organization',
    ];

    public const REPORTS = [
        'Accounts Payable Aging Report',
        'Aging Report',
        'Arc Report',
        'Overpayment',
        'Cash Position',
        'Cash Flow Summary',
        'Rolling Cash Forecast',
        'Collection Summary',
        'Payment Listing',
        'Sales Recon',
        'Sales Detail',
        'Scenario Analysis',
        'Sales Summary',
        'Expense Summary',
        'Trial Balance',
        'General Ledger Summary',
        'Sales Journal',
        'Cash Receipts Journal',
        'Purchase Journal',
        'Cash Disbursements Journal',
        'Manual Journal',
    ];
}
