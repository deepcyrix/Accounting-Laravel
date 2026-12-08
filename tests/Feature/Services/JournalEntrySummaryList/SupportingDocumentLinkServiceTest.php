<?php

use App\Models\Inflows\Invoice;
use App\Models\MediaFile;
use App\Models\Outflows\BudgetAllocationPeriod;
use App\Models\Outflows\PaymentRequest;
use App\Services\Reports\JournalEntrySummaryList\SupportingDocumentLinkService;

function supportingMedia(array $attributes = []): MediaFile
{
    return new MediaFile(array_merge([
        'name' => 'receipt.pdf',
        'type' => 'sf',
        'uuid' => null,
        'attachment' => null,
        'document_link' => null,
        'remarks' => null,
    ], $attributes));
}

function sourceModelClass(string $transactionType): string
{
    return $transactionType === 'invoice' ? Invoice::class : PaymentRequest::class;
}

function sourceTransactionWith(string $modelClass, array $attachments)
{
    $transaction = new $modelClass;
    $transaction->setRelation('attachments', collect($attachments));

    return $transaction;
}

it('lists every uploaded document of the source transaction', function (string $transactionType) {
    $transaction = sourceTransactionWith(sourceModelClass($transactionType), [
        supportingMedia(['type' => 'ff', 'uuid' => 'form-uuid', 'attachment' => 'Invoices/form.pdf']),
        supportingMedia(['uuid' => 'receipt-uuid', 'attachment' => 'Invoices/receipt.pdf']),
    ]);

    $docs = (new SupportingDocumentLinkService)->resolveDocs($transaction);

    expect($docs)->toBe([
        route('portal.media-files.retrieve', 'form-uuid'),
        route('portal.media-files.retrieve', 'receipt-uuid'),
    ]);
})->with(['payment request', 'invoice']);

it('lists every external document link of the source transaction', function (string $transactionType) {
    $transaction = sourceTransactionWith(sourceModelClass($transactionType), [
        supportingMedia(['document_link' => 'https://drive.example.com/one']),
        supportingMedia(['document_link' => 'https://drive.example.com/two']),
    ]);

    $links = (new SupportingDocumentLinkService)->resolveLinks($transaction);

    expect($links)->toBe([
        'https://drive.example.com/one',
        'https://drive.example.com/two',
    ]);
})->with(['payment request', 'invoice']);

it('keeps uploaded documents and external links in separate lists', function (string $transactionType) {
    $transaction = sourceTransactionWith(sourceModelClass($transactionType), [
        supportingMedia(['uuid' => 'upload-uuid', 'attachment' => 'Invoices/receipt.pdf']),
        supportingMedia(['document_link' => 'https://drive.example.com/one']),
    ]);

    $service = new SupportingDocumentLinkService;

    expect($service->resolveDocs($transaction))->toBe([route('portal.media-files.retrieve', 'upload-uuid')])
        ->and($service->resolveLinks($transaction))->toBe(['https://drive.example.com/one']);
})->with(['payment request', 'invoice']);

it('excludes tax certificate files from both lists', function (string $transactionType) {
    $transaction = sourceTransactionWith(sourceModelClass($transactionType), [
        supportingMedia(['uuid' => 'tax-uuid', 'attachment' => 'Invoices/tax.pdf', 'remarks' => 'Tax certificate 2026']),
        supportingMedia(['document_link' => 'https://drive.example.com/tax', 'remarks' => 'Tax certificate 2026']),
        supportingMedia(['uuid' => 'receipt-uuid', 'attachment' => 'Invoices/receipt.pdf']),
        supportingMedia(['document_link' => 'https://drive.example.com/receipt']),
    ]);

    $service = new SupportingDocumentLinkService;

    expect($service->resolveDocs($transaction))->toBe([route('portal.media-files.retrieve', 'receipt-uuid')])
        ->and($service->resolveLinks($transaction))->toBe(['https://drive.example.com/receipt']);
})->with(['payment request', 'invoice']);

it('returns empty lists when the source transaction has no attachments', function (string $transactionType) {
    $transaction = sourceTransactionWith(sourceModelClass($transactionType), []);

    $service = new SupportingDocumentLinkService;

    expect($service->resolveDocs($transaction))->toBe([])
        ->and($service->resolveLinks($transaction))->toBe([]);
})->with(['payment request', 'invoice']);

it('returns empty lists for a manual journal without a source transaction', function () {
    $service = new SupportingDocumentLinkService;

    expect($service->resolveDocs(null))->toBe([])
        ->and($service->resolveLinks(null))->toBe([]);
});

it('returns empty lists when the source transaction has no attachments relation', function () {
    $service = new SupportingDocumentLinkService;
    $transaction = new BudgetAllocationPeriod;

    expect($service->resolveDocs($transaction))->toBe([])
        ->and($service->resolveLinks($transaction))->toBe([]);
});
