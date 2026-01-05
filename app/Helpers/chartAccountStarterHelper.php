<?php

namespace App\Helpers;

class chartAccountStarterHelper
{
    /**
     * Minimal Pack
     */
    public static function minimal(): array
    {
        return [
            'Asset' => [
                'description' => 'Resources owned by the organization.',
                'children' => [
                    'Current Assets' => 'Assets expected to be realized within 12 months.',
                    'Non-current Assets' => 'Assets held for long term use.',
                ],
            ],

            'Liability' => [
                'description' => 'Obligations or debts owed to outsiders.',
                'children' => [
                    'Current Liabilities' => 'Obligations due within 12 months.',
                    'Non-current Liabilities' => 'Obligations due beyond 12 months.',
                ],
            ],

            'Equity' => [
                'description' => 'Owner’s residual interest in the organization.',
                'children' => [
                    'Owners Equity' => 'Capital contributed by owners and retained earnings.',
                ],
            ],

            'Sales' => [
                'description' => 'Revenue earned from business operations.',
                'children' => [
                    'Operating Revenue' => 'Revenue from main business activities.',
                ],
            ],

            'Expenses' => [
                'description' => 'Costs incurred in earning revenue.',
                'children' => [
                    'Operating Expenses' => 'Expenses directly related to business operations.',
                ],
            ],
        ];
    }

    /**
     * Medium Pack
     */
    public static function medium(): array
    {
        return [
            'Asset' => [
                'description' => 'Resources owned by the organization.',
                'children' => [
                    'Cash and Cash Equivalents' => 'Cash on hand and short-term investments.',
                    'Receivables' => 'Amounts collectible from customers.',
                    'Inventory' => 'Goods held for sale.',
                    'Property, Plant & Equipment' => 'Tangible operating assets.',
                ],
            ],

            'Liability' => [
                'description' => 'Obligations owed to external parties.',
                'children' => [
                    'Accounts Payable' => 'Amounts owed to suppliers.',
                    'Accrued Liabilities' => 'Expenses incurred but unpaid.',
                    'Loans Payable' => 'Short-term and long-term borrowings.',
                ],
            ],

            'Equity' => [
                'description' => 'Owner’s residual interest.',
                'children' => [
                    'Owner’s Capital' => 'Investment from owners.',
                    'Retained Earnings' => 'Accumulated net income.',
                ],
            ],

            'Sales' => [
                'description' => 'Primary revenue accounts.',
                'children' => [
                    'Product Sales' => 'Sales from goods.',
                    'Service Revenue' => 'Sales from services.',
                ],
            ],

            'Expenses' => [
                'description' => 'Costs incurred to generate revenues.',
                'children' => [
                    'Cost of Goods Sold' => 'Direct cost of inventory sold.',
                    'Administrative Expenses' => 'General expenses of the business.',
                    'Marketing Expenses' => 'Advertising and promotion costs.',
                ],
            ],
        ];
    }

    public static function ifrs_three_levels(): array
    {
        return [

            // ============================
            // ASSETS (Level 1)
            // ============================
            'Asset' => [
                'description' => 'Resources controlled by the entity.',
                'children' => [

                    // Level 2
                    'Current Assets' => [
                        'description' => 'Assets expected to be realized within 12 months.',
                        'children' => [
                            // Level 3
                            'Cash and Cash Equivalents' => 'Cash on hand and bank balances.',
                            'Trade and Other Receivables' => 'Amounts collectible from customers.',
                            'Inventories' => 'Goods held for sale or use.',
                            'Prepayments' => 'Expenses paid in advance.',
                        ],
                    ],

                    'Non-current Assets' => [
                        'description' => 'Assets held for long-term use.',
                        'children' => [
                            'Property, Plant and Equipment' => 'Tangible operating assets.',
                            'Intangible Assets' => 'Non-physical assets.',
                            'Investment Property' => 'Property held for rental or appreciation.',
                        ],
                    ],
                ],
            ],

            // ============================
            // LIABILITIES (Level 1)
            // ============================
            'Liability' => [
                'description' => 'Present obligations from past events.',
                'children' => [

                    'Current Liabilities' => [
                        'description' => 'Obligations due within 12 months.',
                        'children' => [
                            'Accounts Payable' => 'Obligations to suppliers.',
                            'Accrued Expenses' => 'Expenses incurred but unpaid.',
                            'Short-term Loans' => 'Borrowings due within one year.',
                        ],
                    ],

                    'Non-current Liabilities' => [
                        'description' => 'Obligations due after 12 months.',
                        'children' => [
                            'Long-term Loans Payable' => 'Borrowings repayable beyond one year.',
                            'Lease Liabilities' => 'Obligations from lease contracts.',
                        ],
                    ],
                ],
            ],

            // ============================
            // EQUITY (Level 1)
            // ============================
            'Equity' => [
                'description' => 'Residual interest after liabilities.',
                'children' => [
                    'Capital Stock' => 'Owner-contributed capital.',
                    'Additional Paid-in Capital' => 'Excess over par value.',
                    'Retained Earnings' => 'Accumulated net income.',
                ],
            ],

            // ============================
            // SALES (Level 1)
            // ============================
            'Sales' => [
                'description' => 'Revenue from ordinary activities.',
                'children' => [
                    'Operating Revenue' => 'Revenue from core business.',
                    'Other Revenue' => 'Incidental or non-operating revenue.',
                ],
            ],

            // ============================
            // EXPENSES (Level 1)
            // ============================
            'Expenses' => [
                'description' => 'Outflows related to generating revenue.',
                'children' => [
                    'Cost of Goods Sold' => 'Direct costs of sales.',
                    'Operating Expenses' => 'General operating costs.',
                    'Administrative Expenses' => 'Head-office and admin costs.',
                    'Finance Costs' => 'Interest and related expenses.',
                ],
            ],
        ];
    }

    public static function ifrs_four_levels(): array
    {
        return [

            // ============================
            // ASSETS
            // ============================
            'Asset' => [
                'description' => 'Resources controlled by the company.',
                'children' => [

                    'Current Assets' => [
                        'description' => 'Expected to be realized within 12 months.',
                        'children' => [

                            // Level 3
                            'Cash and Cash Equivalents' => [
                                'description' => 'Liquid funds.',
                                'children' => [
                                    // Level 4
                                    'Cash on Hand' => 'Physical cash.',
                                    'Cash in Bank' => 'Demand and savings deposits.',
                                    'Short-term Placements' => 'Deposits maturing within 3 months.',
                                ],
                            ],

                            'Trade and Other Receivables' => [
                                'description' => 'Customer and other receivables.',
                                'children' => [
                                    'Accounts Receivable' => 'Customer balances.',
                                    'Allowance for Doubtful Accounts' => 'ECL allowance.',
                                    'Employee Advances' => 'Receivable from employees.',
                                ],
                            ],

                            'Inventories' => [
                                'description' => 'Goods available for sale or use.',
                                'children' => [
                                    'Raw Materials' => 'Direct materials for production.',
                                    'Finished Goods' => 'Completed products.',
                                    'Merchandise Inventory' => 'Purchased goods for resale.',
                                ],
                            ],
                        ],
                    ],

                    'Non-current Assets' => [
                        'description' => 'Long-term use assets.',
                        'children' => [

                            'Property, Plant and Equipment' => [
                                'description' => 'Tangible operating assets.',
                                'children' => [
                                    'Land' => 'Real property.',
                                    'Building' => 'Office or factory structures.',
                                    'Equipment' => 'Machinery & equipment.',
                                ],
                            ],

                            'Intangible Assets' => [
                                'description' => 'Non-physical assets.',
                                'children' => [
                                    'Software' => 'Computer software.',
                                    'Patents' => 'Legal rights over inventions.',
                                ],
                            ],
                        ],
                    ],
                ],
            ],


            // ============================
            // LIABILITIES
            // ============================
            'Liability' => [
                'description' => 'Present obligations of entity.',
                'children' => [

                    'Current Liabilities' => [
                        'description' => 'Due within 12 months.',
                        'children' => [

                            'Trade Payables' => [
                                'description' => 'Supplier obligations.',
                                'children' => [
                                    'Accounts Payable - Local' => 'Local vendor balances.',
                                    'Accounts Payable - Foreign' => 'Foreign vendor balances.',
                                ],
                            ],

                            'Accrued Expenses' => [
                                'description' => 'Incurred but unpaid.',
                                'children' => [
                                    'Accrued Salaries' => 'Payroll-related accruals.',
                                    'Accrued Utilities' => 'Utilities incurred.',
                                ],
                            ],
                        ],
                    ],

                    'Non-current Liabilities' => [
                        'description' => 'Due beyond 12 months.',
                        'children' => [
                            'Long-term Loans Payable' => [
                                'description' => 'Non-current borrowings.',
                                'children' => [
                                    'Bank Loan' => 'Long-term bank facility.',
                                ],
                            ],
                        ],
                    ],
                ],
            ],


            // ============================
            // EQUITY
            // ============================
            'Equity' => [
                'description' => 'Residual interest.',
                'children' => [
                    'Capital Stock' => [
                        'description' => 'Owner-contributed capital.',
                        'children' => [
                            'Common Shares' => [
                                'description' => 'Common stock.',
                                'children' => [
                                    'Issued Common Shares' => 'Shares already issued.',
                                    'Issued Preferred Shares' => 'Preferred issued shares.',
                                ],
                            ],
                        ],
                    ],
                    'Retained Earnings' => [
                        'description' => 'Accumulated profit.',
                        'children' => [
                            'Retained Earnings' => [
                                'description' => 'Accumulated profits and reserves.',
                                'children' => [
                                    'Retained Earnings' => 'Accumulated profits and reserves.',
                                ],
                            ],
                        ],
                    ],
                ],
            ],


            // ============================
            // SALES
            // ============================
            'Sales' => [
                'description' => 'Revenue accounts.',
                'children' => [
                    'Operating Revenue' => [
                        'description' => 'Earned from operations.',
                        'children' => [
                            'Product Sales' => [
                                'description' => 'Sales of goods.',
                                'children' => [
                                    'Retail Sales' => 'Sales to retail customers.',
                                    'Wholesale Sales' => 'Bulk sales.',
                                ],
                            ],
                            'Service Revenue' => [
                                'description' => 'Income from services.',
                                'children' => [
                                    'Consulting Income' => 'Professional services.',
                                    'Service Contracts' => 'Recurring service revenue.',
                                ],
                            ],
                        ],
                    ],
                    'Other Revenue' => [
                        'description' => 'Non-operating revenue.',
                        'children' => [
                            'Interest Income' => [
                                'description' => 'Income from deposits/investments.',
                                'children' => [
                                    'Bank Interest' => 'Interest from bank deposits.',
                                    'Investment Interest' => 'Interest from securities.',
                                ],
                            ],
                        ],
                    ],
                ],
            ],


            // ============================
            // EXPENSES
            // ============================
            'Expenses' => [
                'description' => 'Outflows in generating revenue.',
                'children' => [

                    'Cost of Goods Sold' => [
                        'description' => 'Direct costs.',
                        'children' => [
                            'Raw Materials Used' => [
                                'description' => 'Material cost.',
                                'children' => [
                                    'Basic Components' => 'Primary raw materials.',
                                    'Purchased Inputs' => 'Purchased materials.',
                                ],
                            ],
                            'Direct Labor' => [
                                'description' => 'Production payroll.',
                                'children' => [
                                    'Machine Operators' => 'Operators wages.',
                                    'Assembly Labor' => 'Assembly line labor.',
                                ],
                            ],
                        ],
                    ],

                    'Operating Expenses' => [
                        'description' => 'Operating costs.',
                        'children' => [
                            'Salaries' => [
                                'description' => 'Employee compensation.',
                                'children' => [
                                    'Admin Salaries' => 'Back-office salaries.',
                                    'Sales Salaries' => 'Sales team salaries.',
                                ],
                            ],
                            'Utilities' => 'Electricity, water, etc.',
                        ],
                    ],
                    'Administrative Expenses' => [
                        'description' => 'General and administrative costs.',
                        'children' => [
                            'Office Supplies' => [
                                'description' => 'Paper, ink, tools.',
                                'children' => [
                                    'Stationery' => 'Pens, paper.',
                                    'Printing Supplies' => 'Ink and toner.',
                                ],
                            ],
                        ],
                    ],
                    'Finance Costs' => [
                        'description' => 'Interest expense and related costs.',
                        'children' => [
                            'Interest Expense' => [
                                'description' => 'Interest for borrowings.',
                                'children' => [
                                    'Bank Loan Interest' => 'ST interest.',
                                    'Long-term Loan Interest' => 'LT interest.',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ];
    }



    /**
     * IFRS Deep Pack (3–5 levels)
     */
    public static function ifrs_five_levels_deep(): array
    {
        return [

            // ============================
            // ASSETS
            // ============================
            'Asset' => [
                'description' => 'Resources controlled as a result of past events.',
                'children' => [

                    // Level 2
                    'Current Assets' => [
                        'description' => 'Assets expected to be realized within 12 months.',
                        'children' => [

                            // Level 3
                            'Cash and Cash Equivalents' => [
                                'description' => 'Cash on hand and demand deposits.',
                                'children' => [
                                    // Level 4
                                    'Petty Cash' => 'Small cash fund for minor expenses.',
                                    'Cash on Hand' => 'Cash physically held by the company.',
                                    'Cash in Bank' => [
                                        'description' => 'Company-owned bank deposits.',
                                        'children' => [
                                            // Level 5
                                            'Checking Accounts' => 'Transactional bank accounts.',
                                            'Savings Accounts' => 'Interest-bearing accounts.',
                                        ],
                                    ],
                                ],
                            ],

                            'Trade and Other Receivables' => [
                                'description' => 'Amounts collectible from customers and others.',
                                'children' => [
                                    'Accounts Receivable' => 'Amounts due from customers.',
                                    'Allowance for Doubtful Accounts' => 'Provision for uncollectible receivables.',
                                    'Advances to Employees' => 'Receivable balances owed by employees.',
                                ],
                            ],

                            'Inventories' => [
                                'description' => 'Assets held for sale in the ordinary course.',
                                'children' => [
                                    'Raw Materials' => 'Materials for the production process.',
                                    'Work in Process' => 'Partially completed goods.',
                                    'Finished Goods' => 'Products available for sale.',
                                    'Merchandise Inventory' => 'Goods purchased for resale.',
                                ],
                            ],

                            'Prepayments and Other Current Assets' => [
                                'description' => 'Expenses paid in advance.',
                                'children' => [
                                    'Prepaid Rent' => 'Rent paid before the period of use.',
                                    'Prepaid Insurance' => 'Insurance premiums paid ahead of time.',
                                    'Input VAT' => 'Value Added Tax paid on purchases.',
                                ],
                            ],
                        ],
                    ],

                    // Level 2 — Non-current Assets
                    'Non-current Assets' => [
                        'description' => 'Assets held for long-term use.',
                        'children' => [

                            'Property, Plant and Equipment' => [
                                'description' => 'Tangible operating assets.',
                                'children' => [
                                    'Land' => 'Real property owned.',
                                    'Building' => 'Structures used for operations.',
                                    'Machinery and Equipment' => 'Production equipment.',
                                    'Accumulated Depreciation' => 'Recorded depreciation of PPE.',
                                ],
                            ],

                            'Intangible Assets' => [
                                'description' => 'Non-physical assets.',
                                'children' => [
                                    'Software' => 'Purchased or developed software.',
                                    'Patents' => 'Exclusive rights granted by law.',
                                    'Goodwill' => 'Excess of purchase price over fair value.',
                                ],
                            ],

                            'Investment Property' => 'Property held to earn rentals or capital appreciation.',
                        ],
                    ],
                ],
            ],

            // ============================
            // LIABILITIES
            // ============================
            'Liability' => [
                'description' => 'Present obligations arising from past events.',
                'children' => [

                    // LEVEL 2
                    'Current Liabilities' => [
                        'description' => 'Obligations due within 12 months.',
                        'children' => [

                            // LEVEL 3
                            'Trade Payables' => [
                                'description' => 'Obligations to suppliers.',
                                'children' => [

                                    // LEVEL 4
                                    'Accounts Payable - Local' => [
                                        'description' => 'Payables to local suppliers.',
                                        'children' => [
                                            // LEVEL 5
                                            'AP - Trade Supplies' => 'Trade-related bills.',
                                            'AP - Inventory Purchases' => 'Inventory purchases on credit.',
                                        ],
                                    ],

                                    'Accounts Payable - Foreign' => [
                                        'description' => 'Payables to foreign suppliers.',
                                        'children' => [
                                            'AP - USD' => 'US Dollar-denominated payables.',
                                            'AP - EUR' => 'EURO-denominated payables.',
                                        ],
                                    ],
                                ],
                            ],

                            'Accrued Liabilities' => [
                                'description' => 'Expenses incurred but unpaid.',
                                'children' => [
                                    'Accrued Salaries' => [
                                        'description' => 'Employee wages incurred.',
                                        'children' => [
                                            '13th Month Accrued' => 'Accrued bonuses.',
                                            'Unpaid Overtime' => 'Accrued overtime.',
                                        ],
                                    ],
                                    'Accrued Utilities' => [
                                        'description' => 'Utilities incurred but not billed.',
                                        'children' => [
                                            'Accrued Electricity' => 'Power consumption accrued.',
                                            'Accrued Water' => 'Water consumption accrued.',
                                        ],
                                    ],
                                ],
                            ],

                            'Short-term Loans' => [
                                'description' => 'Borrowings payable within 12 months.',
                                'children' => [
                                    'Bank Loan ST' => [
                                        'description' => 'Short-term bank loan.',
                                        'children' => [
                                            'Loan Interest Payable' => 'Accrued interest.',
                                            'Loan Principal Due' => 'Short-term principal.',
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],

                    // LEVEL 2
                    'Non-current Liabilities' => [
                        'description' => 'Obligations due beyond 12 months.',
                        'children' => [

                            // LEVEL 3
                            'Long-term Loans Payable' => [
                                'description' => 'Long-term borrowings.',
                                'children' => [
                                    'Bank Loan LT' => [
                                        'description' => 'Long-term bank financing.',
                                        'children' => [

                                        ],
                                    ],
                                ],
                            ],

                            'Lease Liabilities' => [
                                'description' => 'IFRS 16 long-term obligations.',
                                'children' => [
                                    'Building Lease' => [
                                        'description' => 'Lease of office building.',
                                        'children' => [
                                            'Lease Interest' => 'Interest portion of lease.',
                                            'Lease Principal' => 'Principal portion of lease.',
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],


            // ============================
            // EQUITY
            // ============================
            'Equity' => [
                'description' => 'Residual interest after liabilities.',
                'children' => [

                    // LEVEL 2
                    'Capital Stock' => [
                        'description' => 'Owner-issued capital.',
                        'children' => [

                            // LEVEL 3
                            'Common Shares' => [
                                'description' => 'Common voting shares.',
                                'children' => [

                                    // LEVEL 4
                                    'Issued Common Shares' => [
                                        'description' => 'Shares already issued.',
                                        'children' => [
                                            // LEVEL 5
                                            'Fully Paid Shares' => 'Subscribed and fully paid.',
                                            'Subscribed Shares' => 'Subscribed but not fully paid.',
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],

                    'Additional Paid-in Capital' => [
                        'description' => 'Excess over par value.',
                        'children' => [
                            'Share Premium' => [
                                'description' => 'Premium over par.',
                                'children' => [
                                    'APIC - Common' => 'Premium for common shares.',
                                    'APIC - Preferred' => 'Premium for preferred shares.',
                                ],
                            ],
                        ],
                    ],

                    'Retained Earnings' => [
                        'description' => 'Accumulated profits.',
                        'children' => [
                            'Retained Earnings' => [
                                'description' => 'Accumulated profits and reserves.',
                                'children' => [
                                    'Retained Earnings' => [
                                        'description' => 'Accumulated profits and reserves.',
                                        'children' => [
                                            'Retained Earnings' => 'Accumulated profits and reserves.',
                                        ]
                                    ],
                                ],
                            ],
                        ],
                    ],
                ],
            ],


            // ============================
            // SALES / REVENUE
            // ============================
            'Sales' => [
                'description' => 'Revenue from contracts with customers.',
                'children' => [

                    // LEVEL 2
                    'Operating Revenue' => [
                        'description' => 'Revenue from normal operations.',
                        'children' => [

                            // LEVEL 3
                            'Product Sales' => [
                                'description' => 'Sales of goods.',
                                'children' => [
                                    // LEVEL 4
                                    'Retail Sales' => 'Sales to retail customers.',
                                    'Wholesale Sales' => 'Bulk sales.',
                                ],
                            ],

                            'Service Income' => [
                                'description' => 'Revenue from services.',
                                'children' => [
                                    'Consulting Income' => 'Professional consulting services.',
                                    'Service Contracts' => 'Recurring service revenue.',
                                ],
                            ],
                        ],
                    ],

                    'Other Revenue' => [
                        'description' => 'Non-operating revenue.',
                        'children' => [
                            'Interest Income' => [
                                'description' => 'Income from deposits/investments.',
                                'children' => [
                                    'Bank Interest' => 'Interest from bank deposits.',
                                    'Investment Interest' => 'Interest from securities.',
                                ],
                            ],
                        ],
                    ],
                ],
            ],


            // ============================
            // EXPENSES
            // ============================
            'Expenses' => [
                'description' => 'Outflows related to generating revenue.',
                'children' => [

                    'Cost of Goods Sold' => [
                        'description' => 'Direct costs.',
                        'children' => [
                            'Raw Materials Used' => [
                                'description' => 'Material cost.',
                                'children' => [
                                    'Basic Components' => 'Primary raw materials.',
                                    'Purchased Inputs' => 'Purchased materials.',
                                ],
                            ],
                            'Direct Labor' => [
                                'description' => 'Production payroll.',
                                'children' => [
                                    'Machine Operators' => 'Operators wages.',
                                    'Assembly Labor' => 'Assembly line labor.',
                                ],
                            ],
                        ],
                    ],

                    'Operating Expenses' => [
                        'description' => 'Operating costs.',
                        'children' => [
                            'Salaries' => [
                                'description' => 'Employee compensation.',
                                'children' => [
                                    'Admin Salaries' => 'Back-office salaries.',
                                    'Sales Salaries' => 'Sales team salaries.',
                                ],
                            ],
                            'Utilities' => 'Electricity, water, etc.',
                        ],
                    ],
                    'Administrative Expenses' => [
                        'description' => 'General and administrative costs.',
                        'children' => [
                            'Office Supplies' => [
                                'description' => 'Paper, ink, tools.',
                                'children' => [
                                    'Stationery' => 'Pens, paper.',
                                    'Printing Supplies' => 'Ink and toner.',
                                ],
                            ],
                        ],
                    ],
                    'Finance Costs' => [
                        'description' => 'Interest expense and related costs.',
                        'children' => [
                            'Interest Expense' => [
                                'description' => 'Interest for borrowings.',
                                'children' => [
                                    'Bank Loan Interest' => 'ST interest.',
                                    'Long-term Loan Interest' => 'LT interest.',
                                ],
                            ],
                        ],
                    ],
                ],
            ],

        ];
    }

    /**
     * Select starter pack by key
     */
    public static function get(string $pack): array
    {
        return match ($pack) {
            'minimal'   => self::minimal(),
            'medium'    => self::medium(),
            'ifrs_deep'      => self::ifrs_five_levels_deep(),
            'ifrs_three'     => self::ifrs_three_levels(),
            'ifrs_four'      => self::ifrs_four_levels(),
            default     => self::minimal(),
        };
    }
}
