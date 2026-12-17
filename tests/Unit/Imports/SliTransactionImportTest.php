<?php

use App\Exports\Outflows\SliTransactionExport;
use App\Imports\SliTransactionImport;
use App\Models\Outflows\SliTransaction;
use Maatwebsite\Excel\Imports\HeadingRowFormatter;
use PhpOffice\PhpSpreadsheet\Shared\Date;

it('maps the exported column headings to a reconcilable SLI transaction', function () {
    $import = new SliTransactionImport(42, 7);
    $row = $import->prepareForValidation([
        'taxable_month' => '2026-11-15',
        'sequence' => 3,
        'import_entry_number' => 'IE-003',
        'assessment_release_date' => '2026-11-02',
        'registered_name' => 'Importer Example',
        'importation_date' => '2026-10-28',
        'country_of_origin' => 'Japan',
        'amount_of_total_landed_cost' => '1,250.00',
        'amount_of_dutiable_value' => '1,000.00',
        'amount_of_charges_before_release_from_customs' => '',
        'amount_of_taxable_imports' => '900.00',
        'amount_of_exempt_imports' => '100.00',
        'amount_of_vat' => '108.00',
        'or_number' => 'OR-003',
        'date_of_vat_payment' => '2026-11-03',
    ], 1);

    expect($row['taxable_month'])->toBe('2026-11-15')
        ->and($row['sequence_number'])->toBe(3)
        ->and($row['amount_total_landed_cost'])->toBe('1250.00')
        ->and($row['amount_charges_before_release_from_customs'])->toBeNull()
        ->and($row['vat_payment_date'])->toBe('2026-11-03')
        ->and($row['amount_vat'])->toBe('108.00');

    $transaction = new SliTransaction;
    $transaction->setRawAttributes(['amount_vat' => '108.00']);
    expect($transaction->getAmount())->toBe(108.0);
});

it('maps raw template headings when heading-row formatter is none', function () {
    HeadingRowFormatter::default('none');

    try {
        $import = new SliTransactionImport(42, 7);
        $row = $import->prepareForValidation([
            'Taxable Month' => '2026-11-15',
            'Sequence #' => 3,
            'Import Entry Number' => 'IE-003',
            'Assessment/Release Date' => '2026-11-02',
            'Registered Name' => 'Importer Example',
            'Importation Date' => '2026-10-28',
            'Country of Origin' => 'Japan',
            'Amount of Total Landed Cost' => '1,250.00',
            'Amount of Dutiable Value' => '1,000.00',
            'Amount of Charges Before Release from Customs' => '',
            'Amount of Taxable Imports' => '900.00',
            'Amount of Exempt Imports' => '100.00',
            'Amount of VAT' => '108.00',
            'OR Number' => 'OR-003',
            'Date of VAT Payment' => '2026-11-03',
        ], 1);

        expect($row['taxable_month'])->toBe('2026-11-15')
            ->and($row['sequence_number'])->toBe(3)
            ->and($row['assessment_release_date'])->toBe('2026-11-02')
            ->and($row['amount_total_landed_cost'])->toBe('1250.00')
            ->and($row['amount_charges_before_release_from_customs'])->toBeNull()
            ->and($row['vat_payment_date'])->toBe('2026-11-03')
            ->and($row['amount_vat'])->toBe('108.00');
    } finally {
        HeadingRowFormatter::reset();
    }
});

it('exports the requested SLI headings in the same import order', function () {
    $headings = (new SliTransactionExport(42))->headings();
    $templateHeadings = str_getcsv(file_get_contents(
        dirname(__DIR__, 3).'/public/doi/import-templates/Sample-Summary-List-of-Imports-Template.csv'
    ));
    $archive = new ZipArchive;
    $archive->open(dirname(__DIR__, 3).'/public/doi/import-templates/Sample-Summary-List-of-Imports.xlsx');
    $workbookXml = simplexml_load_string($archive->getFromName('xl/workbook.xml'));
    $workbookXml->registerXPathNamespace('main', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
    $sheetNames = array_map(
        fn ($sheet) => (string) $sheet['name'],
        $workbookXml->xpath('//main:sheets/main:sheet')
    );
    $sharedStringsXml = simplexml_load_string($archive->getFromName('xl/sharedStrings.xml'));
    $sharedStrings = [];
    foreach ($sharedStringsXml->children('http://schemas.openxmlformats.org/spreadsheetml/2006/main')->si as $string) {
        $sharedStrings[] = (string) $string->children('http://schemas.openxmlformats.org/spreadsheetml/2006/main')->t;
    }
    $worksheetXml = simplexml_load_string($archive->getFromName('xl/worksheets/sheet1.xml'));
    $worksheetXml->registerXPathNamespace('main', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
    $headingCells = $worksheetXml->xpath('//main:sheetData/main:row[@r="1"]/main:c');
    $taxableDateCell = $worksheetXml->xpath('//main:sheetData/main:row[@r="2"]/main:c[@r="A2"]/main:v')[0];
    $templateTaxableDate = Date::excelToDateTimeObject(
        (float) $taxableDateCell
    )->format('Y-m-d');
    $workbookHeadings = array_map(
        fn ($cell) => $sharedStrings[(int) $cell->v],
        $headingCells
    );
    $archive->close();

    HeadingRowFormatter::default('slug');
    $formattedHeadings = HeadingRowFormatter::format($headings);
    HeadingRowFormatter::reset();

    expect($headings)->toBe([
        'Taxable Month',
        'Sequence #',
        'Import Entry Number',
        'Assessment/Release Date',
        'Registered Name',
        'Importation Date',
        'Country of Origin',
        'Amount of Total Landed Cost',
        'Amount of Dutiable Value',
        'Amount of Charges Before Release from Customs',
        'Amount of Taxable Imports',
        'Amount of Exempt Imports',
        'Amount of VAT',
        'OR Number',
        'Date of VAT Payment',
    ])
        ->and($templateHeadings)->toBe($headings)
        ->and($sheetNames)->toBe(['Worksheet', 'Guideline'])
        ->and($workbookHeadings)->toBe($headings)
        ->and($templateTaxableDate)->toBe('2026-11-01')
        ->and(in_array(
            'Enter Taxable Month as YYYY-MM-DD or use an Excel date (for example, 2026-11-01).',
            $sharedStrings,
            true
        ))->toBeTrue()
        ->and(in_array('SUMMARY LIST OF IMPORTS - FIELD GUIDE', $sharedStrings, true))->toBeTrue()
        ->and(in_array('BANK TRANSACTION IMPORT - FIELD GUIDE', $sharedStrings, true))->toBeFalse()
        ->and($formattedHeadings[1])->toBe('sequence')
        ->and($formattedHeadings[14])->toBe('date_of_vat_payment');
});

it('imports only the worksheet tab from a multi-sheet template', function () {
    $import = new SliTransactionImport(42, 7);

    expect($import->sheets())->toBe([0 => $import]);
});

it('normalizes numeric string fields from excel cells', function () {
    $import = new SliTransactionImport(42, 7);
    $row = $import->prepareForValidation([
        'Taxable Month' => '2026-11-15',
        'Sequence #' => 3,
        'Import Entry Number' => 12345,
        'Assessment/Release Date' => '2026-11-02',
        'Registered Name' => 67890,
        'Importation Date' => '2026-10-28',
        'Country of Origin' => 'Japan',
        'Amount of Total Landed Cost' => '1250.00',
        'Amount of Dutiable Value' => '1000.00',
        'Amount of Charges Before Release from Customs' => '',
        'Amount of Taxable Imports' => '900.00',
        'Amount of Exempt Imports' => '100.00',
        'Amount of VAT' => '108.00',
        'OR Number' => 998877,
        'Date of VAT Payment' => '2026-11-03',
    ], 1);

    expect($row['import_entry_number'])->toBe('12345')
        ->and($row['registered_name'])->toBe('67890')
        ->and($row['or_number'])->toBe('998877')
        ->and($row['country_of_origin'])->toBe('Japan');
});
