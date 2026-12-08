<?php

use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Reader\Html;

function breakdownJournalStub(array $docs, array $links): object
{
    return (object) [
        'code' => 'JE-001',
        'journal_date' => Carbon::parse('2026-01-15'),
        'project' => (object) ['name' => 'Project A'],
        'description' => 'Test entry',
        'lines' => collect([
            (object) [
                'chartOfAccount' => null,
                'customer' => null,
                'vendor' => null,
                'debit' => 100,
                'credit' => 0,
            ],
        ]),
        'latestStatus' => null,
        'document_type' => 'Invoice',
        'journable' => (object) ['route_link' => 'https://maxima.test/invoices/1'],
        'vat_category' => null,
        'deductibility' => null,
        'tax_date' => null,
        'vat_quarter_filed' => null,
        'itr_quarter' => null,
        'ewt_quarter' => null,
        'bank_recons' => collect(),
        'categoryColumns' => [],
        'supporting_document_docs' => $docs,
        'supporting_document_links' => $links,
    ];
}

function renderBreakdownExport(array $docs, array $links): string
{
    return view('exports.reports.journal-entry-summary-list.journal-entry-summary-breakdown', [
        'journals' => collect([breakdownJournalStub($docs, $links)]),
        'maxCategoryDepth' => 0,
        'parentColumns' => [],
    ])->render();
}

it('renders both supporting document columns with every URL on its own line', function () {
    $docs = [
        'https://maxima.test/portal/media-files/first/attachment',
        'https://maxima.test/portal/media-files/second/attachment',
    ];
    $links = [
        'https://drive.example.com/one',
        'https://drive.example.com/two',
    ];

    $html = renderBreakdownExport($docs, $links);

    expect($html)
        ->toContain('<th>Supporting Documents [docs]</th>')
        ->toContain('<th>Supporting Documents [links]</th>')
        ->toContain($docs[0].'<br>'.$docs[1])
        ->toContain($links[0].'<br>'.$links[1])
        ->not->toContain('<a ');
});

it('renders dashes when the source transaction has no supporting documents or links', function () {
    expect(renderBreakdownExport([], []))
        ->toContain('<th>Supporting Documents [docs]</th>')
        ->toContain('<th>Supporting Documents [links]</th>')
        ->not->toContain('<a ');
});

it('stacks multiple URLs on separate lines in the spreadsheet cell', function () {
    $docs = [
        'https://maxima.test/portal/media-files/first/attachment',
        'https://maxima.test/portal/media-files/second/attachment',
    ];

    $path = tempnam(sys_get_temp_dir(), 'jesl');
    file_put_contents($path, renderBreakdownExport($docs, []));

    try {
        $sheet = (new Html)->load($path)->getActiveSheet();

        $docsColumn = null;
        foreach (range('A', 'Z') as $column) {
            if ($sheet->getCell($column.'1')->getValue() === 'Supporting Documents [docs]') {
                $docsColumn = $column;
                break;
            }
        }

        expect($docsColumn)->not->toBeNull()
            ->and($sheet->getCell($docsColumn.'2')->getValue())->toBe($docs[0]."\n".$docs[1]);
    } finally {
        unlink($path);
    }
});
