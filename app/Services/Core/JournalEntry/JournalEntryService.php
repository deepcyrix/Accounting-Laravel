<?php

namespace App\Services\Core\JournalEntry;

use App\Models\Core\JournalEntry;
use App\Models\Core\JournalEntryLine;
use App\Models\StatusFlag;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class JournalEntryService
{
    /**
     * Resolve journable document (optional).
     */
    public function resolveDocument(
        int $organizationId,
        ?string $encryptedModel,
        ?string $encryptedCode
    ): ?object {

        if (! $encryptedModel || ! $encryptedCode) {
            return null;
        }

        $modelClass = decrypt($encryptedModel);
        $code = decrypt($encryptedCode);

        if (! class_exists($modelClass)) {
            throw ValidationException::withMessages([
                'model' => 'Module document does not exist.',
            ]);
        }

        return $modelClass::where('organization_id', $organizationId)
            ->where('code', $code)
            ->firstOrFail();
    }

    /**
     * Determine counterparty presence.
     */
    public function resolveCounterparties(object $model): array
    {
        return [
            'hasCustomer' => method_exists($model, 'customer') && $model->customer()->exists(),

            'hasVendor' => (method_exists($model, 'vendor') && $model->vendor()->exists()) ||
                (method_exists($model, 'payee') && $model->payee()->exists()),
        ];
    }

    public function store(
        $data,
        $document = null // optional for manual entry
    ): JournalEntry {
        $organization = auser()->organization;

        DB::beginTransaction();

        try {

            $entry = new JournalEntry;
            if ($document && method_exists($document, 'project') && $document->project) {
                $entry->project_id = $document->project->id;
            } elseif ($data['project_id'] ?? null) {
                $entry->project_id = $data['project_id'];
            } else {
                $entry->project_id = null;
            }

            $entry->organization_id = $organization->id;
            $entry->description = $data['description'] ?? null;
            $entry->journal_date = $data['journal_date'];
            $entry->debit_amount = $data['total_debit'];
            $entry->credit_amount = $data['total_credit'];
            $entry->ledger_amount = $data['total_debit'];
            $entry->creator_id = auser()->id;

            // optional fields inflow
            $entry->government_number = $data['government_number'] ?? null;

            // optional fields outflow
            $entry->vat_category = $data['vat_category'] ?? null;
            $entry->deductibility = $data['deductibility'] ?? null;
            $entry->receipt_date = $data['receipt_date'] ?? null;
            $entry->expense_type = $data['expense_type'] ?? null;
            $entry->si_or_number = $data['si_or_number'] ?? null;

            // optional fields here
            $entry->remarks = $data['remarks'] ?? null;
            $entry->tax_date = $data['tax_date'] ?? null;
            $entry->supporting_document = $data['supporting_document'] ?? null;
            $entry->vat_quarter_filled = $data['vat_quarter_filled'] ?? null;
            $entry->itr_quarter = $data['itr_quarter'] ?? null;
            $entry->ewt_quarter = $data['ewt_quarter'] ?? null;

            // Attach to document if exists, otherwise just save
            if ($document && method_exists($document, 'journalEntries')) {
                $document->journalEntries()->save($entry);
            } else {
                $entry->save();
            }

            $hasCustomer = $data['hasCustomer'] ?? false;
            $hasVendor = $data['hasVendor'] ?? false;

            foreach ($data['journal_lines'] as $item) {
                $line = new JournalEntryLine;
                $line->organization_id = $organization->id;
                $line->journal_entry_id = $entry->id;
                $line->chart_of_account_id = $item['account_id'];

                // handle relation columns dynamically
                if ($hasCustomer) {
                    $line->customer_id = $item['relate_id'] ?? null;
                }
                if ($hasVendor) {
                    $line->vendor_id = $item['relate_id'] ?? null;
                }
                if (! $hasCustomer && ! $hasVendor) {
                    $customerId = $item['customer_id'] ?? null;
                    $vendorId = $item['vendor_id'] ?? null;
                    $line->customer_id = ($customerId && $customerId !== 'na-selected') ? $customerId : null;
                    $line->vendor_id = ($vendorId && $vendorId !== 'na-selected') ? $vendorId : null;
                }

                $line->debit = $item['debit'] ?? 0;
                $line->credit = $item['credit'] ?? 0;
                $line->ledger_amount = $item['debit'] - $item['credit'];
                $line->save();
            }

            // optional: set flags (move logic from controller)
            if (method_exists($this, 'setFlags')) {
                $this->setFlags($entry, $data, 'created');
            }

            DB::commit();

            return $entry;

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error("Error Creating Journal Entry {$e->getMessage()}", [
                'stack' => $e->getTraceAsString(),
                'user_id' => auser()->id,
                'organization_id' => $organization->id,
            ]);

            report($e);

            throw new \Exception(
                'Journal entry could not be saved. No changes were made. '.
                'Please contact your system administrator if the issue continues.'
            );
        }
    }

    public function update(
        JournalEntry $journalEntry,
        array $data,
        $document = null // optional (manual journal)
    ): JournalEntry {
        $organization = auser()->organization;

        DB::beginTransaction();

        try {

            if ($document && method_exists($document, 'project') && $document->project) {
                $journalEntry->project_id = $document->project->id;
            } elseif ($data['project_id'] ?? null) {
                $journalEntry->project_id = $data['project_id'];
            } else {
                $journalEntry->project_id = null;
            }

            $journalEntry->organization_id = $organization->id;
            $journalEntry->description = $data['description'] ?? null;
            $journalEntry->journal_date = $data['journal_date'];

            // Only update amounts if they've actually changed
            if ((float) $journalEntry->debit_amount !== (float) $data['total_debit']) {
                $journalEntry->debit_amount = $data['total_debit'];
            }
            if ((float) $journalEntry->credit_amount !== (float) $data['total_credit']) {
                $journalEntry->credit_amount = $data['total_credit'];
            }
            if ((float) $journalEntry->ledger_amount !== (float) $data['total_debit']) {
                $journalEntry->ledger_amount = $data['total_debit'];
            }

            // optional fields inflow
            $journalEntry->government_number = $data['government_number'] ?? null;

            // optional fields outflow
            $journalEntry->vat_category = $data['vat_category'] ?? null;
            $journalEntry->deductibility = $data['deductibility'] ?? null;
            $journalEntry->receipt_date = $data['receipt_date'] ?? null;
            $journalEntry->expense_type = $data['expense_type'] ?? null;
            $journalEntry->si_or_number = $data['si_or_number'] ?? null;

            // optional fields here
            $journalEntry->remarks = $data['remarks'] ?? null;
            $journalEntry->tax_date = $data['tax_date'] ?? null;
            $journalEntry->supporting_document = $data['supporting_document'] ?? null;
            $journalEntry->vat_quarter_filled = $data['vat_quarter_filled'] ?? null;
            $journalEntry->itr_quarter = $data['itr_quarter'] ?? null;
            $journalEntry->ewt_quarter = $data['ewt_quarter'] ?? null;

            $journalEntry->save();

            $hasCustomer = $data['hasCustomer'] ?? false;
            $hasVendor = $data['hasVendor'] ?? false;

            $existingIds = [];

            foreach ($data['journal_lines'] ?? [] as $item) {
                $lineId = $item['particular_id'] ?? null;

                if ($lineId) {
                    // Line exists, check if values have actually changed
                    $line = JournalEntryLine::find($lineId);

                    $updateData = [];

                    if ($line->chart_of_account_id != $item['account_id']) {
                        $updateData['chart_of_account_id'] = $item['account_id'];
                    }

                    $newCustomerId = $hasCustomer ? ($item['relate_id'] ?? null) : null;
                    if (! $hasCustomer && ! $hasVendor) {
                        $raw = $item['customer_id'] ?? null;
                        $newCustomerId = ($raw && $raw !== 'na-selected') ? $raw : null;
                    }
                    if ($line->customer_id != $newCustomerId) {
                        $updateData['customer_id'] = $newCustomerId;
                    }

                    $newVendorId = $hasVendor ? ($item['relate_id'] ?? null) : null;
                    if (! $hasCustomer && ! $hasVendor) {
                        $raw = $item['vendor_id'] ?? null;
                        $newVendorId = ($raw && $raw !== 'na-selected') ? $raw : null;
                    }
                    if ($line->vendor_id != $newVendorId) {
                        $updateData['vendor_id'] = $newVendorId;
                    }

                    $newDebit = $item['debit'] ?? 0;
                    if ((float) $line->debit !== (float) $newDebit) {
                        $updateData['debit'] = $newDebit;
                    }

                    $newCredit = $item['credit'] ?? 0;
                    if ((float) $line->credit !== (float) $newCredit) {
                        $updateData['credit'] = $newCredit;
                    }

                    $newLedgerAmount = $newDebit - $newCredit;
                    if ((float) $line->ledger_amount !== (float) $newLedgerAmount) {
                        $updateData['ledger_amount'] = $newLedgerAmount;
                    }

                    // Only update if something actually changed
                    if (! empty($updateData)) {
                        $line->update($updateData);
                    }
                } else {
                    // Create new line
                    $customerId = $hasCustomer ? ($item['relate_id'] ?? null) : null;
                    $vendorId = $hasVendor ? ($item['relate_id'] ?? null) : null;
                    if (! $hasCustomer && ! $hasVendor) {
                        $rawCustomer = $item['customer_id'] ?? null;
                        $rawVendor = $item['vendor_id'] ?? null;
                        $customerId = ($rawCustomer && $rawCustomer !== 'na-selected') ? $rawCustomer : null;
                        $vendorId = ($rawVendor && $rawVendor !== 'na-selected') ? $rawVendor : null;
                    }

                    $line = JournalEntryLine::create([
                        'organization_id' => $organization->id,
                        'journal_entry_id' => $journalEntry->id,
                        'chart_of_account_id' => $item['account_id'],
                        'customer_id' => $customerId,
                        'vendor_id' => $vendorId,
                        'debit' => $item['debit'] ?? 0,
                        'credit' => $item['credit'] ?? 0,
                    ]);
                }

                $existingIds[] = $line->id;
            }

            // Remove deleted lines
            JournalEntryLine::where('journal_entry_id', $journalEntry->id)
                ->whereNotIn('id', $existingIds)
                ->delete();

            if (method_exists($this, 'setFlags')) {
                $this->setFlags($journalEntry, $data, 'updated');
            }

            DB::commit();

            return $journalEntry;

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error("Error Updating Journal Entry {$e->getMessage()}", [
                'stack' => $e->getTraceAsString(),
                'user_id' => auser()->id,
                'journal_entry_id' => $journalEntry->id,
                'organization_id' => $organization->id,
            ]);

            report($e);

            throw new \Exception(
                'Journal entry could not be updated. No changes were made. '.
                'Please contact your system administrator if the issue continues.'
            );
        }
    }

    /**
     * Update a single journal entry line (inline edit from Journal Entry Summary page).
     *
     * Delegates to JournalEntryLineService::updateLine(), which handles:
     *  - status gate (Posted is read-only)
     *  - balance validation (debit total must equal credit total)
     *  - transaction, totals re-sync on header
     *
     * @return array{debit:float, credit:float, ledger:float} fresh JE totals
     *
     * @throws ValidationException
     */
    public function updateLine(JournalEntry $journalEntry, JournalEntryLine $line, array $data): array
    {
        return app(JournalEntryLineService::class)->updateLine($journalEntry, $line, $data);
    }

    public function forReviewing(array $data, JournalEntry $journalEntry)
    {
        $this->setFlags($journalEntry, $data, '');
    }

    public function forPosting(array $data, JournalEntry $journalEntry)
    {
        if (! $journalEntry->allReviewersApproved()) {
            throw ValidationException::withMessages(['error' => 'All Reviewers of this document must approved']);
        }

        $this->setFlags($journalEntry, $data, '');
    }

    public function posting(array $data, JournalEntry $journalEntry)
    {
        $model = $journalEntry->journable;
        // Validate required tax fields defined by the model
        if ($model !== null) {
            if (method_exists($model, 'journalRequiredTaxFields')) {
                $requiredFields = $model->journalRequiredTaxFields();

                if (! empty($requiredFields)) {
                    $missingFields = [];
                    foreach ($requiredFields as $field) {
                        if ($journalEntry->{$field} === null) {
                            $missingFields[] = $field;
                        }
                    }

                    if (! empty($missingFields)) {
                        throw ValidationException::withMessages([
                            'error' => 'All tax fields must be filled out before posting.',
                        ]);
                    }
                }
            }
        }

        $this->setFlags($journalEntry, $data, '');
    }

    public function revertStatus(array $data, JournalEntry $journalEntry)
    {
        while ($journalEntry->latestStatus && $journalEntry->latestStatus->name !== 'For Review') {
            $journalEntry->latestStatus->delete();

            // Refresh the relation to get the next latest
            $journalEntry->unsetRelation('latestStatus');
            $journalEntry->load('latestStatus');
        }
        tracelog($journalEntry, 'Journal Entry has been unposted');
    }

    /**
     * Batch post multiple journal entries with validation.
     * Returns counts and validation information for the caller to format messages.
     */
    public function batchPost(string $bulkIds): array
    {
        $bulkids = explode(',', $bulkIds);
        $journalEntries = JournalEntry::find($bulkids);

        $postedCount = 0;
        $invalidStatusCount = 0;
        $invalidDataCount = 0;

        foreach ($journalEntries as $journalEntry) {
            // Check if document status is "For Posting"
            if ($journalEntry->latestStatus->name !== 'For Posting') {
                $invalidStatusCount++;

                continue;
            }

            $model = $journalEntry->journable;
            // Check if all required tax fields are filled using the model's definition
            if ($model !== null) {
                if (method_exists($model, 'journalRequiredTaxFields')) {
                    $requiredFields = $model->journalRequiredTaxFields();

                    if (! empty($requiredFields)) {
                        $allFieldsFilled = true;
                        foreach ($requiredFields as $field) {
                            if ($journalEntry->{$field} === null) {
                                $allFieldsFilled = false;
                                break;
                            }
                        }

                        if (! $allFieldsFilled) {
                            $invalidDataCount++;

                            continue;
                        }
                    }
                }
            }

            // Perform the posting
            $this->posting(['submit_status' => 'Posting'], $journalEntry);
            $postedCount++;
        }

        // Build skipped details
        $skippedDetails = [];
        if ($invalidStatusCount > 0) {
            $skippedDetails[] = "$invalidStatusCount (invalid status)";
        }
        if ($invalidDataCount > 0) {
            $skippedDetails[] = "$invalidDataCount (missing required data)";
        }

        return [
            'postedCount' => $postedCount,
            'invalidStatusCount' => $invalidStatusCount,
            'invalidDataCount' => $invalidDataCount,
            'skippedDetails' => $skippedDetails,
        ];
    }

    /**
     * Batch move entries to "For Posting" status with validation.
     * Returns counts and validation information for the caller to format messages.
     */
    public function batchForPosting(string $bulkIds): array
    {
        $bulkids = explode(',', $bulkIds);
        $journalEntries = JournalEntry::find($bulkids);

        $forPostingCount = 0;
        $invalidStatusCount = 0;
        $invalidReviewCount = 0;

        foreach ($journalEntries as $journalEntry) {
            // Check if document status is "For Review"
            if ($journalEntry->latestStatus->name !== 'For Review') {
                $invalidStatusCount++;

                continue;
            }

            // Check if all reviewers have approved the document
            if (! $journalEntry->allReviewersApproved()) {
                $invalidReviewCount++;

                continue;
            }

            $this->forPosting(['submit_status' => 'For Posting'], $journalEntry);
            $forPostingCount++;
        }

        // Build skipped details
        $skippedDetails = [];
        if ($invalidStatusCount > 0) {
            $skippedDetails[] = "$invalidStatusCount (invalid status)";
        }
        if ($invalidReviewCount > 0) {
            $skippedDetails[] = "$invalidReviewCount (not all reviewers approved)";
        }

        return [
            'forPostingCount' => $forPostingCount,
            'invalidStatusCount' => $invalidStatusCount,
            'invalidReviewCount' => $invalidReviewCount,
            'skippedDetails' => $skippedDetails,
        ];
    }

    /**
     * Batch unpost multiple journal entries with validation.
     * Returns counts and validation information for the caller to format messages.
     */
    public function batchUnpost(string $bulkIds): array
    {
        $bulkids = explode(',', $bulkIds);
        $journalEntries = JournalEntry::find($bulkids);

        $unPostedCount = 0;
        $invalidStatusCount = 0;

        foreach ($journalEntries as $journalEntry) {
            // Check if document status is "Draft" or "For Review"
            if ($journalEntry->latestStatus->name === 'Draft' || $journalEntry->latestStatus->name === 'For Review') {
                $invalidStatusCount++;

                continue;
            }

            $this->revertStatus([], $journalEntry);
            $unPostedCount++;
        }

        // Build skipped details
        $skippedDetails = [];
        if ($invalidStatusCount > 0) {
            $skippedDetails[] = "$invalidStatusCount (invalid status)";
        }

        return [
            'unPostedCount' => $unPostedCount,
            'invalidStatusCount' => $invalidStatusCount,
            'skippedDetails' => $skippedDetails,
        ];
    }

    protected function setFlags($module, $request, $action = '')
    {
        switch ($request['submit_status']) {
            case 'draft':
                if (! $module->statusFlags->contains(fn ($status) => $status->name === 'Draft')) {
                    $status = new StatusFlag([
                        'name' => 'Draft',
                        'remarks' => "Journal Entry draft {$action}",
                    ]);
                    $module->statusFlags()->save($status);
                }
                tracelog($module, "draft $action");
                break;
            case 'For Review':
                $status = new StatusFlag([
                    'name' => 'For Review',
                    'remarks' => "Journal Entry for review {$action}",
                ]);
                $module->statusFlags()->save($status);

                tracelog($module, "Journal Entry set as for review $action");
                break;
            case 'For Posting':
                $status = new StatusFlag([
                    'name' => 'For Posting',
                    'remarks' => "Journal Entry for posting {$action}",
                    'creator_id' => auser()->id,
                ]);
                $module->statusFlags()->save($status);

                tracelog($module, "Journal Entry set as for posting $action");
                break;
            case 'Posting':
                $status = new StatusFlag([
                    'name' => 'Posted',
                    'remarks' => "Journal Entry for review {$action}",
                    'creator_id' => auser()->id,
                ]);
                $module->statusFlags()->save($status);

                tracelog($module, "Journal Entry posted $action");
                break;
            default:
                throw ValidationException::withMessages(['submit_status' => 'Invalid Status']);
        }
    }

    public function destroy(JournalEntry $journalEntry): void
    {
        if ($journalEntry->latestStatus->name == 'Posted') {
            throw ValidationException::withMessages([
                'model' => 'Journal Entry cannot be archived if posted.',
            ]);
        }

        $journalEntry->delete();
    }

    public function batchDestroy(array $ids): string
    {
        $journalEntries = JournalEntry::find($ids);

        $deleteCount = 0;
        $invalidStatusCount = 0;

        foreach ($journalEntries as $journalEntry) {
            if ($journalEntry->latestStatus->name === 'Posted') {
                $invalidStatusCount++;

                continue;
            }

            $journalEntry->delete();

            $deleteCount++;
        }

        $message = "Journal entries deleted: $deleteCount";
        $skippedDetails = [];
        if ($invalidStatusCount > 0) {
            $skippedDetails[] = "$invalidStatusCount (invalid status)";
        }
        if (! empty($skippedDetails)) {
            $message .= ', skipped: '.implode(', ', $skippedDetails);
        }

        return $message;
    }
}
