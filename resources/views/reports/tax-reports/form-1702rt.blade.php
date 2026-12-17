@extends('_layouts.portal')

@section('title', '1702-RT')

@section('page-styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/date-range-picker.css') }}" />
@include('reports.aging-report.ar-layout')
<style>
    .tax-table th,
    .tax-table td {
        vertical-align: middle;
        padding: 4px 6px;
        font-size: 0.8rem;
        border-top: 1px solid #dee2e6;
        border-bottom: 1px solid #dee2e6;
        border-left: 0;
        border-right: 0;
    }
    .card-header {
        padding: 0.45rem 0.75rem;
        min-height: 0;
    }
    .card-header .card-title {
        font-size: 0.85rem;
        margin-bottom: 0;
    }
    .card-body.p-0 + .card-body {
        padding: 0.5rem;
    }
    .tax-table thead th {
        font-weight: 700;
        text-align: center;
        white-space: nowrap;
    }
    .tax-table thead th.label-col {
        text-align: center;
        width: 45%;
    }
    .tax-table td.label-cell {
        width: 45%;
    }
    .tax-table td.value-cell {
        min-width: 140px;
        text-align: right;
        white-space: nowrap;
    }
    .tax-table .computed-value {
        display: block;
        text-align: right;
        font-variant-numeric: tabular-nums;
    }
    .tax-table tr.lvl3 td.label-cell {
        font-weight: 600;
    }
    .tax-table tr.penalty-head td {
        font-weight: 700;
    }
    /* Indentation helpers */
    .tax-table td.penalty-item,
    .tax-table td.deduction-item,
    .tax-table td.credit-item,
    .tax-table td.other-credit-item,
    .tax-table td.schedule-item {
        padding-left: 2.25rem !important;
    }
</style>
@endsection

@section('header-actions')
<div class="col-auto ms-auto">
    <div class="btn-list">
        @php
            $hasFilters = request()->filled('year') || request()->filled('as_of_date') || request()->filled('posting_status');
        @endphp
        <div class="dropdown">
            <button class="btn btn-outline-primary dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
                <i class="ti ti-file-export me-2 icon"></i> Export as
            </button>
            <div class="dropdown-menu dropdown-menu-end">
                <a class="dropdown-item" href="{{ route('portal.tax-reports.form-1702rt.generatePdf', request()->all()) }}" target="_blank">
                    <i class="ti ti-file-type-pdf icon me-2"></i> PDF
                </a>
            </div>
        </div>
        <a class="btn {{ $hasFilters ? 'btn-primary' : 'btn-outline-primary' }}"
            data-bs-toggle="offcanvas"
            href="#filtercanvas"
            role="button"
            aria-controls="filtercanvas">
            <i class="ti ti-filter icon mx-0"></i>
        </a>
    </div>
</div>
@endsection

@section('content')
<div class="container-fluid">
    <div class="alert-container d-flex justify-content-end p-0" id="alert-con">
        @include('_partials.error-alert')
        @include('_partials.warning-alert')
        @include('_partials.danger-alert')
        @include('_partials.info-alert')
    </div>

    <div class="row">
        <div class="col-lg-3 col-xl-2 mb-2">
            @include('reports.tax-reports._partials.sidenav', ['activeReport' => 'form-1702rt'])
        </div>
        <div class="col-lg-9 col-xl-10">
            @php
                $periods = $periods ?? [];
                $prefilled = $prefilled ?? [];
                $fmt = function ($n) {
                    $n = (float) ($n ?? 0);
                    $formatted = number_format(abs($n), 2, '.', ',');

                    return $n < 0 ? '<span class="text-danger">(' . $formatted . ')</span>' : $formatted;
                };
                $p4 = data_get($prefilled, 'part4', []);

                $taxDue = (float) data_get($p4, 'item_43', 0);
                $totalCredits = collect([44, 45, 46, 47, 48, 49, 50, 51, 52, 53, 54])->sum(fn ($n) => (float) data_get($p4, "item_{$n}", 0));
                $netTaxPayable = $taxDue - $totalCredits;
                $surcharge = 0.0;
                $interest = 0.0;
                $compromise = 0.0;
                $totalPenalties = $surcharge + $interest + $compromise;
                $totalAmountPayable = $netTaxPayable + $totalPenalties;
            @endphp

            {{-- ==================== FORM 1702-RT (ONE TABLE) ==================== --}}
            <div class="row mb-2">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">BIR Form 1702-RT</h3>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive table-scroll">
                                <table class="table card-table table-vcenter text-nowrap datatable mb-0 tax-table">
                                    <thead>
                                        <tr>
                                            <th class="dtheader label-col">Field</th>
                                            @foreach ($periods as $period)
                                                <th class="dtheader text-center">{{ $period['label'] }}</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td colspan="{{ 1 + count($periods) }}" class="fw-bold">Part II – Total Tax Payable</td>
                                        </tr>
                                        <tr class="lvl3">
                                            <td class="label-cell">14. Tax Due (From Part IV Item 43)</td>
                                            @foreach ($periods as $pi => $period)
                                                <td class="value-cell"><span class="computed-value fw-bold">{!! $fmt($taxDue) !!}</span></td>
                                            @endforeach
                                        </tr>
                                        <tr>
                                            <td class="label-cell">15. Less: Total Tax Credits/Payments (From Part IV Item 55)</td>
                                            @foreach ($periods as $pi => $period)
                                                <td class="value-cell"><span class="computed-value">{!! $fmt($totalCredits) !!}</span></td>
                                            @endforeach
                                        </tr>
                                        <tr class="lvl3">
                                            <td class="label-cell">16. Net Tax Payable / (Overpayment) (Item 14 Less Item 15) (From Part IV Item 56)</td>
                                            @foreach ($periods as $pi => $period)
                                                <td class="value-cell"><span class="computed-value fw-bold">{!! $fmt($netTaxPayable) !!}</span></td>
                                            @endforeach
                                        </tr>
                                        <tr class="penalty-head">
                                            <td colspan="{{ 1 + count($periods) }}" class="ps-4">Add: Penalties</td>
                                        </tr>
                                        <tr>
                                            <td class="label-cell penalty-item">17. Surcharge</td>
                                            @foreach ($periods as $pi => $period)
                                                <td class="value-cell"><span class="computed-value">{!! $fmt($surcharge) !!}</span></td>
                                            @endforeach
                                        </tr>
                                        <tr>
                                            <td class="label-cell penalty-item">18. Interest</td>
                                            @foreach ($periods as $pi => $period)
                                                <td class="value-cell"><span class="computed-value">{!! $fmt($interest) !!}</span></td>
                                            @endforeach
                                        </tr>
                                        <tr>
                                            <td class="label-cell penalty-item">19. Compromise</td>
                                            @foreach ($periods as $pi => $period)
                                                <td class="value-cell"><span class="computed-value">{!! $fmt($compromise) !!}</span></td>
                                            @endforeach
                                        </tr>
                                        <tr>
                                            <td class="label-cell penalty-item">20. Total Penalties (Sum of Items 17 to 19)</td>
                                            @foreach ($periods as $pi => $period)
                                                <td class="value-cell"><span class="computed-value">{!! $fmt($totalPenalties) !!}</span></td>
                                            @endforeach
                                        </tr>
                                        <tr class="lvl3">
                                            <td class="label-cell">21. TOTAL AMOUNT PAYABLE / (Overpayment) (Sum of Items 16 and 20)</td>
                                            @foreach ($periods as $pi => $period)
                                                <td class="value-cell"><span class="computed-value fw-bold">{!! $fmt($totalAmountPayable) !!}</span></td>
                                            @endforeach
                                        </tr>

                                        <tr>
                                            <td colspan="{{ 1 + count($periods) }}" class="fw-bold">Part IV – Computation of Tax</td>
                                        </tr>
                                        @foreach ([
                                            ['27. Sales/Receipts/Revenues/Fees', 'item_27', false],
                                            ['28. Less: Sales Returns, Allowances and Discounts', 'item_28', false],
                                            ['29. Net Sales/Receipts/Revenues/Fees (Item 27 Less Item 28)', 'item_29', true],
                                            ['30. Less: Cost of Sales/Services', 'item_30', false],
                                            ['31. Gross Income from Operation (Item 29 Less Item 30)', 'item_31', true],
                                            ['32. Add: Other Taxable Income Not Subjected to Final Tax', 'item_32', false],
                                            ['33. Total Taxable Income (Sum of Items 31 and 32)', 'item_33', true],
                                        ] as $row)
                                            <tr class="{{ $row[2] ? 'lvl3' : '' }}">
                                                <td class="label-cell">{{ $row[0] }}</td>
                                                @foreach ($periods as $pi => $period)
                                                    <td class="value-cell"><span class="computed-value {{ $row[2] ? 'fw-bold' : '' }}">{!! $fmt(data_get($p4, $row[1], 0)) !!}</span></td>
                                                @endforeach
                                            </tr>
                                        @endforeach

                                        <tr class="penalty-head">
                                            <td colspan="{{ 1 + count($periods) }}" class="ps-4">Less: Deductions Allowable under Existing Law</td>
                                        </tr>
                                        @foreach ([
                                            ['34. Ordinary Allowable Itemized Deductions (From Part VI Schedule I Item 18)', 'item_34', false],
                                            ['35. Special Allowable Itemized Deductions (From Part VI Schedule II Item 5)', 'item_35', false],
                                            ['36. NOLCO [Only for those taxable under Sec. 27(A to C); Sec. 28(A)(1)(A)(6)(b) of the Tax Code, as amended] (From Part VI Schedule III Item 8)', 'item_36', false],
                                            ['37. Total Deductions (Sum of Items 34 to 36)', 'item_37', true],
                                        ] as $row)
                                            <tr class="{{ $row[2] ? 'lvl3' : '' }}">
                                                <td class="label-cell deduction-item">{{ $row[0] }}</td>
                                                @foreach ($periods as $pi => $period)
                                                    <td class="value-cell"><span class="computed-value {{ $row[2] ? 'fw-bold' : '' }}">{!! $fmt(data_get($p4, $row[1], 0)) !!}</span></td>
                                                @endforeach
                                            </tr>
                                        @endforeach

                                        <tr class="penalty-head">
                                            <td colspan="{{ 1 + count($periods) }}" class="ps-4">OR [in case taxable under Sec 27(A) &amp; 28(A)(1)]</td>
                                        </tr>
                                        <tr>
                                            <td class="label-cell deduction-item">38. Optional Standard Deduction (OSD) (40% of Item 33)</td>
                                            @foreach ($periods as $pi => $period)
                                                <td class="value-cell"><span class="computed-value">{!! $fmt(data_get($p4, 'item_38', 0)) !!}</span></td>
                                            @endforeach
                                        </tr>
                                        <tr class="lvl3">
                                            <td class="label-cell">39. Net Taxable Income/(Loss) (If Itemized: Item 33 Less Item 37; If OSD: Item 33 Less Item 38)</td>
                                            @foreach ($periods as $pi => $period)
                                                <td class="value-cell"><span class="computed-value fw-bold">{!! $fmt(data_get($p4, 'item_39', 0)) !!}</span></td>
                                            @endforeach
                                        </tr>
                                        <tr>
                                            <td class="label-cell">40. Applicable Income Tax Rate</td>
                                            @foreach ($periods as $pi => $period)
                                                <td class="value-cell"><span class="computed-value">{{ number_format((float) data_get($p4, 'item_40', 0), 0) }}%</span></td>
                                            @endforeach
                                        </tr>
                                        <tr class="lvl3">
                                            <td class="label-cell">41. Income Tax Due other than Minimum Corporate Income Tax (MCIT) (Item 39 x Item 40)</td>
                                            @foreach ($periods as $pi => $period)
                                                <td class="value-cell"><span class="computed-value fw-bold">{!! $fmt(data_get($p4, 'item_41', 0)) !!}</span></td>
                                            @endforeach
                                        </tr>
                                        <tr>
                                            <td class="label-cell">42. MCIT Due (2% of Item 33)</td>
                                            @foreach ($periods as $pi => $period)
                                                <td class="value-cell"><span class="computed-value">{!! $fmt(data_get($p4, 'item_42', 0)) !!}</span></td>
                                            @endforeach
                                        </tr>
                                        <tr class="lvl3">
                                            <td class="label-cell">43. Tax Due (Normal Income Tax Due in Item 41 OR the MCIT Due in Item 42, whichever is higher) (To Part II Item 14)</td>
                                            @foreach ($periods as $pi => $period)
                                                <td class="value-cell"><span class="computed-value fw-bold">{!! $fmt(data_get($p4, 'item_43', 0)) !!}</span></td>
                                            @endforeach
                                        </tr>

                                        <tr class="penalty-head">
                                            <td colspan="{{ 1 + count($periods) }}" class="ps-4">Less: Tax Credits/Payments (attach proof)</td>
                                        </tr>
                                        @foreach ([
                                            ['44. Prior Year\'s Excess Credits other than MCIT', 'item_44', false],
                                            ['45. Income Tax Payment under MCIT from Previous Quarter/s', 'item_45', false],
                                            ['46. Income Tax Payment under Regular/Normal Rate from Previous Quarter/s', 'item_46', false],
                                            ['47. Excess MCIT Applied this Current Taxable Year (From Part VI Schedule IV Item 4)', 'item_47', false],
                                            ['48. Creditable Tax Withheld from Previous Quarter/s per BIR Form No. 2307', 'item_48', false],
                                            ['49. Creditable Tax Withheld per BIR Form No. 2307 for the 4th Quarter', 'item_49', false],
                                            ['50. Foreign Tax Credits, if applicable', 'item_50', false],
                                            ['51. Tax Paid in Return Previously Filed, if this is an Amended Return', 'item_51', false],
                                            ['52. Special Tax Credits (To Part V Item 58)', 'item_52', false],
                                        ] as $row)
                                            <tr>
                                                <td class="label-cell credit-item">{{ $row[0] }}</td>
                                                @foreach ($periods as $pi => $period)
                                                    <td class="value-cell"><span class="computed-value">{!! $fmt(data_get($p4, $row[1], 0)) !!}</span></td>
                                                @endforeach
                                            </tr>
                                        @endforeach

                                        <tr class="penalty-head">
                                            <td colspan="{{ 1 + count($periods) }}" class="ps-4">Other Tax Credits/Payments (specify)</td>
                                        </tr>
                                        <tr>
                                            <td class="label-cell other-credit-item">53.</td>
                                            @foreach ($periods as $pi => $period)
                                                <td class="value-cell"><span class="computed-value">{!! $fmt(data_get($p4, 'item_53', 0)) !!}</span></td>
                                            @endforeach
                                        </tr>
                                        <tr>
                                            <td class="label-cell other-credit-item">54.</td>
                                            @foreach ($periods as $pi => $period)
                                                <td class="value-cell"><span class="computed-value">{!! $fmt(data_get($p4, 'item_54', 0)) !!}</span></td>
                                            @endforeach
                                        </tr>
                                        <tr class="lvl3">
                                            <td class="label-cell">55. Total Tax Credits/Payments (Sum of Items 44 to 54) (To Part II Item 15)</td>
                                            @foreach ($periods as $pi => $period)
                                                <td class="value-cell"><span class="computed-value fw-bold">{!! $fmt($totalCredits) !!}</span></td>
                                            @endforeach
                                        </tr>
                                        <tr class="lvl3">
                                            <td class="label-cell">56. Net Tax Payable / (Overpayment) (Item 43 Less Item 55) (To Part II Item 16)</td>
                                            @foreach ($periods as $pi => $period)
                                                <td class="value-cell"><span class="computed-value fw-bold">{!! $fmt($netTaxPayable) !!}</span></td>
                                            @endforeach
                                        </tr>

                                        <tr>
                                            <td colspan="{{ 1 + count($periods) }}" class="fw-bold">Part V – Tax Relief Availment</td>
                                        </tr>
                                        <tr>
                                            <td class="label-cell">57. Special Allowable Itemized Deductions (Item 35 of Part IV x Applicable Income Tax Rate)</td>
                                            @foreach ($periods as $pi => $period)
                                                <td class="value-cell"><span class="computed-value">{!! $fmt(0) !!}</span></td>
                                            @endforeach
                                        </tr>
                                        <tr>
                                            <td class="label-cell">58. Add: Special Tax Credits (From Part IV Item 52)</td>
                                            @foreach ($periods as $pi => $period)
                                                <td class="value-cell"><span class="computed-value">{!! $fmt(data_get($p4, 'item_52', 0)) !!}</span></td>
                                            @endforeach
                                        </tr>
                                        <tr class="lvl3">
                                            <td class="label-cell">59. Total Tax Relief Availment (Sum of Items 57 and 58)</td>
                                            @foreach ($periods as $pi => $period)
                                                <td class="value-cell"><span class="computed-value fw-bold">{!! $fmt(data_get($p4, 'item_52', 0)) !!}</span></td>
                                            @endforeach
                                        </tr>

                                        <tr>
                                            <td colspan="{{ 1 + count($periods) }}" class="fw-bold">Part VI – Schedules</td>
                                        </tr>
                                        <tr>
                                            <td colspan="{{ 1 + count($periods) }}" class="fw-bold ps-4">Schedule I – Ordinary Allowable Itemized Deductions (attach additional sheet/s, if necessary)</td>
                                        </tr>
                                        @foreach ([
                                            '1. Amortizations',
                                            '2. Bad Debts',
                                            '3. Charitable and Other Contributions',
                                            '4. Depletion',
                                            '5. Depreciation',
                                            '6. Entertainment, Amusement and Recreation',
                                            '7. Fringe Benefits',
                                            '8. Interest',
                                            '9. Losses',
                                            '10. Pension Trusts',
                                            '11. Rental',
                                            '12. Research and Development',
                                            '13. Salaries, Wages and Allowances',
                                            '14. SSS, GSIS, Philhealth, HDMF and Other Contributions',
                                            '15. Taxes and Licenses',
                                            '16. Transportation and Travel',
                                        ] as $label)
                                            <tr>
                                                <td class="label-cell">{{ $label }}</td>
                                                @foreach ($periods as $pi => $period)
                                                    <td class="value-cell"><span class="computed-value">{!! $fmt(0) !!}</span></td>
                                                @endforeach
                                            </tr>
                                        @endforeach
                                        <tr class="penalty-head">
                                            <td colspan="{{ 1 + count($periods) }}" class="ps-4">17. Others (Deductions Subject to Withholding Tax and Other Expenses) [Specify below; Add additional sheet(s), if necessary]</td>
                                        </tr>
                                        @foreach (['a. Janitorial and Messengerial Services','b. Professional Fees','c. Security Services','d.','e.','f.','g.','h.','i.'] as $label)
                                            <tr>
                                                <td class="label-cell schedule-item">{{ $label }}</td>
                                                @foreach ($periods as $pi => $period)
                                                    <td class="value-cell"><span class="computed-value">{!! $fmt(0) !!}</span></td>
                                                @endforeach
                                            </tr>
                                        @endforeach
                                        <tr class="lvl3">
                                            <td class="label-cell">18. Total Ordinary Allowable Itemized Deductions (Sum of Items 1 to 17i) (To Part IV Item 34)</td>
                                            @foreach ($periods as $pi => $period)
                                                <td class="value-cell"><span class="computed-value fw-bold">{!! $fmt(data_get($p4, 'item_34', 0)) !!}</span></td>
                                            @endforeach
                                        </tr>

                                        <tr>
                                            <td colspan="{{ 1 + count($periods) }}" class="fw-bold ps-4">Schedule II – Special Allowable Itemized Deductions (attach additional sheet/s, if necessary)</td>
                                        </tr>
                                        @foreach (['1.','2.','3.','4.'] as $label)
                                            <tr>
                                                <td class="label-cell">{{ $label }}</td>
                                                @foreach ($periods as $pi => $period)
                                                    <td class="value-cell"><span class="computed-value">{!! $fmt(0) !!}</span></td>
                                                @endforeach
                                            </tr>
                                        @endforeach
                                        <tr class="lvl3">
                                            <td class="label-cell">5. Total Special Allowable Itemized Deductions (Sum of Items 1 to 4) (To Part IV Item 35)</td>
                                            @foreach ($periods as $pi => $period)
                                                <td class="value-cell"><span class="computed-value fw-bold">{!! $fmt(data_get($p4, 'item_35', 0)) !!}</span></td>
                                            @endforeach
                                        </tr>

                                        <tr>
                                            <td colspan="{{ 1 + count($periods) }}" class="fw-bold ps-4">Schedule III – Computation of Net Operating Loss Carry Over (NOLCO)</td>
                                        </tr>
                                        <tr>
                                            <td class="label-cell">1. Gross Income (From Part IV Item 33)</td>
                                            @foreach ($periods as $pi => $period)
                                                <td class="value-cell"><span class="computed-value">{!! $fmt(data_get($p4, 'item_33', 0)) !!}</span></td>
                                            @endforeach
                                        </tr>
                                        <tr>
                                            <td class="label-cell">2. Less: Ordinary Allowable Itemized Deductions (From Part VI Schedule I Item 18)</td>
                                            @foreach ($periods as $pi => $period)
                                                <td class="value-cell"><span class="computed-value">{!! $fmt(data_get($p4, 'item_34', 0)) !!}</span></td>
                                            @endforeach
                                        </tr>
                                        <tr class="lvl3">
                                            <td class="label-cell">3. Net Operating Loss (Item 1 Less Item 2) (To Schedule IIIA, Item 7A)</td>
                                            @foreach ($periods as $pi => $period)
                                                <td class="value-cell"><span class="computed-value fw-bold">{!! $fmt((float) data_get($p4, 'item_33', 0) - (float) data_get($p4, 'item_34', 0)) !!}</span></td>
                                            @endforeach
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="px-2 py-1 fw-bold border-top">Schedule IIIA – Computation of Available Net Operating Loss Carry Over (NOLCO)</div>
                            <div class="table-responsive table-scroll">
                                <table class="table card-table table-vcenter text-nowrap datatable mb-0 tax-table">
                                    <thead>
                                        <tr>
                                            <th class="dtheader">Year Incurred</th>
                                            <th class="dtheader">A) Amount</th>
                                            <th class="dtheader">B) NOLCO Applied Previous Year/s</th>
                                            <th class="dtheader">C) NOLCO Expired</th>
                                            <th class="dtheader">D) NOLCO Applied Current Year</th>
                                            <th class="dtheader">E) Net Operating Loss (Unapplied) [E = A Less (B+C+D)]</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ([4,5,6,7] as $n)
                                            <tr>
                                                <td>{{ $n }}</td>
                                                <td class="value-cell"><span class="computed-value">{!! $fmt(0) !!}</span></td>
                                                <td class="value-cell"><span class="computed-value">{!! $fmt(0) !!}</span></td>
                                                <td class="value-cell"><span class="computed-value">{!! $fmt(0) !!}</span></td>
                                                <td class="value-cell"><span class="computed-value">{!! $fmt(0) !!}</span></td>
                                                <td class="value-cell"><span class="computed-value">{!! $fmt(0) !!}</span></td>
                                            </tr>
                                        @endforeach
                                        <tr class="lvl3">
                                            <td class="label-cell">8. Total NOLCO (Sum of Items 4D to 7D) (To Part IV, Item 36)</td>
                                            <td></td><td></td><td></td>
                                            <td class="value-cell"><span class="computed-value fw-bold">{!! $fmt(data_get($p4, 'item_36', 0)) !!}</span></td>
                                            <td></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="px-2 py-1 fw-bold border-top">Schedule IV – Computation of Minimum Corporate Income Tax (MCIT)</div>
                            <div class="table-responsive table-scroll">
                                <table class="table card-table table-vcenter text-nowrap datatable mb-0 tax-table">
                                    <thead>
                                        <tr>
                                            <th class="dtheader">Year</th>
                                            <th class="dtheader">A) Normal Income Tax as Adjusted</th>
                                            <th class="dtheader">B) MCIT</th>
                                            <th class="dtheader">C) Excess MCIT over Normal Income Tax</th>
                                            <th class="dtheader">D) Excess MCIT Applied/Used in Previous Years</th>
                                            <th class="dtheader">E) Expired Portion of Excess MCIT</th>
                                            <th class="dtheader">F) Excess MCIT Applied this Current Taxable Year</th>
                                            <th class="dtheader">G) Balance of Excess MCIT Allowable as Tax Credit for Succeeding Year/s</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ([1,2,3] as $n)
                                            <tr>
                                                <td>{{ $n }}</td>
                                                <td class="value-cell"><span class="computed-value">{!! $fmt(0) !!}</span></td>
                                                <td class="value-cell"><span class="computed-value">{!! $fmt(0) !!}</span></td>
                                                <td class="value-cell"><span class="computed-value">{!! $fmt(0) !!}</span></td>
                                                <td class="value-cell"><span class="computed-value">{!! $fmt(0) !!}</span></td>
                                                <td class="value-cell"><span class="computed-value">{!! $fmt(0) !!}</span></td>
                                                <td class="value-cell"><span class="computed-value">{!! $fmt(0) !!}</span></td>
                                                <td class="value-cell"><span class="computed-value">{!! $fmt(0) !!}</span></td>
                                            </tr>
                                        @endforeach
                                        <tr class="lvl3">
                                            <td class="label-cell">4. Total Excess MCIT Applied (Sum of Items 1F to 3F) (To Part IV Item 47)</td>
                                            <td></td><td></td><td></td><td></td><td></td>
                                            <td class="value-cell"><span class="computed-value fw-bold">{!! $fmt(data_get($p4, 'item_47', 0)) !!}</span></td>
                                            <td></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="px-2 py-1 fw-bold border-top">Schedule V – Reconciliation of Net Income per Books Against Taxable Income (attach additional sheet/s, if necessary)</div>
                            <div class="table-responsive table-scroll">
                                <table class="table card-table table-vcenter text-nowrap datatable mb-0 tax-table">
                                    <tbody>
                                        <tr>
                                            <td class="label-cell">1. Net Income/(Loss) per Books</td>
                                            @foreach ($periods as $pi => $period)
                                                <td class="value-cell"><span class="computed-value">{!! $fmt(0) !!}</span></td>
                                            @endforeach
                                        </tr>
                                        <tr class="penalty-head"><td colspan="{{ 1 + count($periods) }}">Add: Non-Deductible Expenses/Taxable Other Income</td></tr>
                                        <tr><td class="label-cell ps-4">2.</td>@foreach ($periods as $pi => $period)<td class="value-cell"><span class="computed-value">{!! $fmt(0) !!}</span></td>@endforeach</tr>
                                        <tr><td class="label-cell ps-4">3.</td>@foreach ($periods as $pi => $period)<td class="value-cell"><span class="computed-value">{!! $fmt(0) !!}</span></td>@endforeach</tr>
                                        <tr class="lvl3"><td class="label-cell">4. Total (Sum of Items 1 to 3)</td>@foreach ($periods as $pi => $period)<td class="value-cell"><span class="computed-value fw-bold">{!! $fmt(0) !!}</span></td>@endforeach</tr>
                                        <tr class="penalty-head"><td colspan="{{ 1 + count($periods) }}">Less: A) Non-Taxable Income and Income Subjected to Final Tax</td></tr>
                                        <tr><td class="label-cell ps-4">5.</td>@foreach ($periods as $pi => $period)<td class="value-cell"><span class="computed-value">{!! $fmt(0) !!}</span></td>@endforeach</tr>
                                        <tr><td class="label-cell ps-4">6.</td>@foreach ($periods as $pi => $period)<td class="value-cell"><span class="computed-value">{!! $fmt(0) !!}</span></td>@endforeach</tr>
                                        <tr class="penalty-head"><td colspan="{{ 1 + count($periods) }}">B) Special Deductions</td></tr>
                                        <tr><td class="label-cell ps-4">7.</td>@foreach ($periods as $pi => $period)<td class="value-cell"><span class="computed-value">{!! $fmt(0) !!}</span></td>@endforeach</tr>
                                        <tr><td class="label-cell ps-4">8.</td>@foreach ($periods as $pi => $period)<td class="value-cell"><span class="computed-value">{!! $fmt(0) !!}</span></td>@endforeach</tr>
                                        <tr class="lvl3"><td class="label-cell">9. Total (Sum of Items 5 to 8)</td>@foreach ($periods as $pi => $period)<td class="value-cell"><span class="computed-value fw-bold">{!! $fmt(0) !!}</span></td>@endforeach</tr>
                                        <tr class="lvl3"><td class="label-cell">10. Net Taxable Income/(Loss) (Item 4 Less Item 9)</td>@foreach ($periods as $pi => $period)<td class="value-cell"><span class="computed-value fw-bold">{!! $fmt(0) !!}</span></td>@endforeach</tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('offcanvas')
<div class="offcanvas offcanvas-end" id="filtercanvas" tabindex="-1" aria-labelledby="filtercanvasLabel">
    <div class="offcanvas-header">
        <h2 class="offcanvas-title" id="filtercanvasLabel">Filter</h2>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        @include('components.side-filter', [
            'route' => route('portal.tax-reports.form-1702rt'),
            'hideListedStatus' => true,
            'hideDateRange' => true,
            'hasYearSelect' => true,
            'yearSelectName' => 'year',
            'yearSelectLabel' => 'Select Year',
            'yearSelectValue' => $selectedYear ?? request('year', now()->year),
            'hasPostingStatusFilter' => true,
        ])

        <form method="GET" action="{{ route('portal.tax-reports.form-1702rt') }}" class="mt-3">
            <input type="hidden" name="year" value="{{ $selectedYear ?? request('year', now()->year) }}">
            <input type="hidden" name="posting_status" value="{{ $postingStatus ?? 'Posted' }}">
            {{-- <div class="mb-2">
                <label class="form-label">Deduction Method</label>
                <select class="form-select" name="deduction_method" onchange="this.form.submit()">
                    <option value="itemized" {{ ($deductionMethod ?? 'itemized') === 'itemized' ? 'selected' : '' }}>Itemized Deduction</option>
                    <option value="osd" {{ ($deductionMethod ?? 'itemized') === 'osd' ? 'selected' : '' }}>Optional Standard Deduction (OSD)</option>
                </select>
            </div> --}}
        </form>

        <small class="text-muted d-block mt-2">
            Year {{ $selectedYear ?? now()->year }} —
            {{ data_get($prefilled ?? [], 'meta.entry_count', 0) }}
            {{ ($postingStatus ?? 'Posted') === 'For Posting' ? 'For Posting' : 'Posted' }}
            Journal Entries.
        </small>
    </div>
</div>
@endsection
