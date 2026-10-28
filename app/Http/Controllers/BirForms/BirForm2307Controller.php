<?php

namespace App\Http\Controllers\BirForms;

use App\Http\Controllers\Controller;
use App\Models\Outflows\CashVoucher;
use App\Models\Outflows\CheckVoucher;
use App\Models\Outflows\PettyCashVoucher;
use App\Models\Outflows\TelexVoucher;
use App\Models\Outflows\Voucher;
use App\Policies\BirForm2307Policy;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BirForm2307Controller extends Controller
{
    private const VOUCHER_TYPES = [
        'Cash Voucher' => CashVoucher::class,
        'Check Voucher' => CheckVoucher::class,
        'Petty Cash Voucher' => PettyCashVoucher::class,
        'Telex Voucher' => TelexVoucher::class,
        'Disbursement Voucher' => Voucher::class,
    ];

    private const ELIGIBLE_STATUSES = ['uploaded', 'approved'];

    public function index(Request $request)
    {
        $this->authorize('view-any', BirForm2307Policy::class);
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'BIR Forms'],
            ['name' => 'Form 2307'],
        ];

        $vouchers = $this->eligibleVouchers($request);
        $atcOptions = $this->getAtcOptions($request);
        $vendorOptions = $this->getVendorOptions($request);
        $movedVouchers = $this->movedVoucherPage($request);

        return view('bir-forms.form-2307', compact('breadcrumbs', 'vouchers', 'atcOptions', 'vendorOptions', 'movedVouchers'));
    }

    public function moveVouchers(Request $request)
    {
        $this->authorize('view-any', BirForm2307Policy::class);
        $voucherIds = $request->input('voucher_ids', []);
        $moved = session()->get('bir2307_moved_vouchers', []);

        foreach ($voucherIds as $id) {
            if (!in_array($id, $moved)) {
                $moved[] = $id;
            }
        }

        session()->put('bir2307_moved_vouchers', $moved);

        return response()->json(['success' => true, 'moved' => $moved]);
    }

public function moveBackVouchers(Request $request)
    {
        $this->authorize('view-any', BirForm2307Policy::class);
        $voucherIds = $request->input('voucher_ids', []);
        $moved = session()->get('bir2307_moved_vouchers', []);

        $moved = array_values(array_diff($moved, $voucherIds));
        session()->put('bir2307_moved_vouchers', $moved);

        return response()->json(['success' => true, 'moved' => $moved]);
    }

    public function consolidatedTable(Request $request)
    {
        $this->authorize('view-any', BirForm2307Policy::class);
        $vouchers = $this->eligibleVouchers($request);

        $rows = view('bir-forms._partials.form-2307-rows', [
            'items' => $vouchers,
            'moved' => false,
        ])->render();
        $pagination = view('bir-forms._partials.form-2307-pagination', [
            'paginator' => $vouchers,
        ])->render();

        return response()->json([
            'rows' => $rows,
            'pagination' => $pagination,
            'page' => $vouchers->currentPage(),
            'total' => $vouchers->total(),
        ]);
    }

    public function generatedTable(Request $request)
    {
        $this->authorize('view-any', BirForm2307Policy::class);
        $vouchers = $this->movedVoucherPage($request);

        $rows = view('bir-forms._partials.form-2307-rows', [
            'items' => $vouchers,
            'moved' => true,
        ])->render();
        $pagination = view('bir-forms._partials.form-2307-pagination', [
            'paginator' => $vouchers,
        ])->render();

        return response()->json([
            'rows' => $rows,
            'pagination' => $pagination,
            'page' => $vouchers->currentPage(),
            'total' => $vouchers->total(),
        ]);
    }

    public function generatePreview(Request $request)
    {
        $this->authorize('view-any', BirForm2307Policy::class);
        $mode = $request->query('mode') === 'individual' ? 'individual' : 'grouped';
        $forms = $this->buildBatchForms([], $mode);

        // Same blank checks the single-voucher generate modal runs, so both
        // flows warn on identical fields.
        $blankChecks = [
            'Payee TIN' => fn (array $form) => $form['data']['tin'] ?? '',
            'Payee Name' => fn (array $form) => $form['data']['supplier_name'] ?? '',
            'Payee Address' => fn (array $form) => $form['data']['address'] ?? '',
        ];
        $isBlank = fn ($value) => trim((string) $value) === '';

        // A vendor can span several forms (multiple quarters); aggregate the
        // global summary per unique vendor, not per form.
        $vendorMissing = [];

        $mapped = collect($forms)->map(function (array $form) use ($blankChecks, $isBlank, &$vendorMissing) {
            $missing = collect($blankChecks)
                ->filter(fn ($check) => $isBlank($check($form)))
                ->keys()
                ->values();

            if ($missing->isNotEmpty()) {
                $vendorId = $form['vendor_id'] ?? $form['vendor'];
                $vendorMissing[$vendorId] = array_unique(array_merge(
                    $vendorMissing[$vendorId] ?? [],
                    $missing->all()
                ));
            }

            return [
                'vendor' => $form['vendor'],
                'vendor_id' => $form['vendor_id'],
                'quarter' => $form['quarter_label'],
                'voucher_count' => $form['voucher_count'],
                'atcs' => $form['atc_lines'],
                'total_amount' => $form['total_amount'],
                'total_tax' => $form['total_tax'],
                'missing_fields' => $missing,
            ];
        })->values();

        $fieldTotals = [];
        foreach ($vendorMissing as $fields) {
            foreach ($fields as $field) {
                $fieldTotals[$field] = ($fieldTotals[$field] ?? 0) + 1;
            }
        }

        return response()->json([
            'mode' => $mode,
            'forms' => $mapped,
            'missing_summary' => [
                'vendors_affected' => count($vendorMissing),
                'total_vendors' => collect($forms)
                    ->map(fn (array $form) => $form['vendor_id'] ?? $form['vendor'])
                    ->unique()
                    ->count(),
                'fields' => $fieldTotals,
            ],
        ]);
    }

    public function generate(Request $request)
    {
        $this->authorize('export', BirForm2307Policy::class);
        $user = auser();

        $validated = $request->validate([
            'mode' => 'nullable|string|in:grouped,individual',
            'signatories' => 'required|array|min:1',
            'signatories.*.payee_representative' => 'required|string|max:100',
            'signatories.*.payee_title' => 'nullable|string|max:100',
            'signatories.*.payor_representative' => 'required|string|max:100',
            'signatories.*.payor_title' => 'nullable|string|max:100',
        ]);

        $forms = $this->buildBatchForms($validated['signatories'], $validated['mode'] ?? 'grouped');

        if (empty($forms)) {
            return redirect()
                ->route('portal.bir-forms.form-2307')
                ->withDanger('There are no vouchers in the To Be Generated table.');
        }

        try {
            Storage::disk('local_public')->makeDirectory('prints/pdf');

            $zipFilename = 'BIR_2307_batch_' . date('Ymd_His') . '.zip';
            $zipPath = storage_path("app/public/prints/pdf/{$zipFilename}");

            $zip = new \ZipArchive();
            if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
                throw new \RuntimeException('Unable to create ZIP archive.');
            }

            $pdfPaths = [];
            foreach ($forms as $index => $form) {
                $pdfFilename = sprintf(
                    'BIR_2307_%s_%s_form%d.pdf',
                    trim(preg_replace('/[^A-Za-z0-9]+/', '-', $form['vendor']), '-') ?: 'vendor',
                    str_replace(' ', '', $form['quarter_label']),
                    $index + 1
                );
                $pdfPath = storage_path("app/public/prints/pdf/{$pdfFilename}");

                \App\Helpers\BIR2307Helper::generate($form['data'], $pdfPath);

                $zip->addFile($pdfPath, $pdfFilename);
                $pdfPaths[] = $pdfPath;
            }

            $zip->close();

            foreach ($forms as $form) {
                $this->logForm2307Generation($form['vouchers']);

                $voucherCodes = $form['vouchers']->pluck('code')->values()->all();
                $isGrouped = count($voucherCodes) > 1;
                Log::channel('bir_file_generation')->info(
                    'BIR Form 2307 generated (' . ($isGrouped ? 'Grouped' : 'Single') . ')',
                    [
                        'user_id' => $user?->id,
                        'user_email' => $user?->email,
                        'generation_type' => $isGrouped ? 'grouped' : 'single',
                        'voucher_code' => $isGrouped ? null : ($voucherCodes[0] ?? null),
                        'voucher_codes' => $voucherCodes,
                        'vendor' => $form['vendor'],
                        'quarter' => $form['quarter_label'],
                    ]
                );
            }

            foreach ($pdfPaths as $pdfPath) {
                @unlink($pdfPath);
            }

            return response()->download($zipPath, $zipFilename)->deleteFileAfterSend(true);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error("Batch BIR Form 2307 generation failed: {$e->getMessage()}", [
                'trace' => $e->getTraceAsString(),
            ]);

            return redirect()
                ->route('portal.bir-forms.form-2307')
                ->withDanger('Failed to generate BIR Form 2307. Please try again.');
        }
    }

    /**
     * Groups all moved vouchers into form batches:
     * one form per vendor + quarter.
     *
     * 'grouped' mode aggregates the group per ATC into sheets of max 5 ATC
     * lines (default, backwards compatible); 'individual' mode gives every
     * voucher its own row into sheets of max 10 rows.
     *
     * $signatories may be keyed by form index (0-based) so each generated
     * form can have its own payee/payor representatives. Falls back to the
     * first entry (or a flat array) for any missing index.
     */
    private function buildBatchForms(array $signatories = [], string $mode = 'grouped'): array
    {
        $vouchers = $this->movedVoucherModels();

        if ($vouchers->isEmpty()) {
            return [];
        }

        $groups = $vouchers->groupBy(function ($voucher) {
            $date = Carbon::parse($voucher->invoice_date ?? $voucher->date);

            return $voucher->payee_id . '|' . $date->year . '-Q' . $date->quarter;
        });

        $formatAmount = fn ($value) => ($value === null || $value == 0) ? '' : number_format((float) $value, 2);
        $formatDate = fn ($d) => Carbon::parse($d)->format('mdY');

        $forms = [];
        $formIndex = 0;

        foreach ($groups as $group) {
            $first = $group->first();
            $date = Carbon::parse($first->invoice_date ?? $first->date);
            $payee = $first->payee;
            $payeeAddress = $payee?->activeAddress() ?? $payee?->primaryAddress() ?? $payee?->addresses()->first();
            $organization = $first->organization;
            $payorAddress = $organization?->primary;

            $quarterLabel = 'Q' . $date->quarter . ' ' . $date->year;

            // Grouped: aggregate the group per ATC into sheets of max 10 ATC
            // lines. Individual: every voucher is its own row, into sheets
            // of max 10 rows.
            $sheetSize = 10;

            if ($mode === 'individual') {
                $entries = $group->map(fn ($voucher) => collect([$voucher]))->values();
            } else {
                $entries = $group->groupBy(fn ($voucher) => (int) $voucher->tax_code_id)->values();
            }

            foreach ($entries->chunk($sheetSize) as $chunkIndex => $atcChunk) {
                $formSignatories = $signatories[$formIndex] ?? $signatories[0] ?? [];
                $formVouchers = $atcChunk->flatten()->values();

                $data = [
                    'period_from' => $formatDate($date->copy()->startOfQuarter()),
                    'period_to' => $formatDate($date->copy()->endOfQuarter()),

                    'supplier_name' => $payee?->entry ?? '',
                    'payee_company_name' => $payee?->company_name ?? '',
                    'payee_first_name' => $payee?->first_name ?? '',
                    'payee_middle_name' => $payee?->middle_name ?? '',
                    'payee_last_name' => $payee?->last_name ?? '',
                    'tin' => $payee?->tin ?? '',
                    'address' => $payeeAddress?->entry_display_for_form ?? '',
                    'zip_code' => $payeeAddress?->zip ?? '',
                    'foreign_address' => '',

                    'payor_name' => $organization?->name ?? '',
                    'payor_tin' => $organization?->profile?->tin ?? '',
                    'payor_branch_code' => $first->resolvedOrganizationBranch()?->branch_code ?? '00000',
                    'payor_address' => $payorAddress?->entry_display_for_form ?? '',
                    'payor_zip_code' => $payorAddress?->zip ?? '',

                    'payor_tax_acc_no' => '',
                    'payor_signatory_name' => $formSignatories['payor_representative'] ?? '',
                    'payor_signatory_designation' => $formSignatories['payor_title'] ?? '',
                    'payor_doi' => '',
                    'payor_doe' => '',

                    'payee_tax_acc_no' => '',
                    'payee_signatory_name' => $formSignatories['payee_representative'] ?? '',
                    'payee_signatory_designation' => $formSignatories['payee_title'] ?? '',
                    'payee_doi' => '',
                    'payee_doe' => '',
                ];

                $totals = ['1st' => 0.0, '2nd' => 0.0, '3rd' => 0.0, 'amount' => 0.0, 'tax' => 0.0];
                $atcLines = [];
                $voucherCount = 0;
                $line = 0;

                foreach ($atcChunk as $atcVouchers) {
                    $line++;
                    $suffix = $line === 1 ? '' : "_{$line}";
                    $taxCode = $atcVouchers->first()->taxCode;

                    $m1 = $m2 = $m3 = $amount = $tax = 0.0;

                    foreach ($atcVouchers as $voucher) {
                        $voucherDate = Carbon::parse($voucher->invoice_date ?? $voucher->date);
                        $monthInQuarter = (($voucherDate->month - 1) % 3) + 1;
                        // Income payments are reported net of VAT (Subtotal
                        // Sales) — the base the EWT is computed on. Fall back
                        // to the gross total when no VAT breakdown exists.
                        $voucherAmount = (float) ($voucher->total_vat_ex > 0 ? $voucher->total_vat_ex : $voucher->total_amt);

                        if ($monthInQuarter === 1) {
                            $m1 += $voucherAmount;
                        } elseif ($monthInQuarter === 2) {
                            $m2 += $voucherAmount;
                        } else {
                            $m3 += $voucherAmount;
                        }

                        $amount += $voucherAmount;
                        $tax += (float) $voucher->ewt;
                        $voucherCount++;
                    }

                    $data['nature_of_payment' . $line] = $taxCode?->description ?? '';
                    $data['atc' . $line] = $taxCode?->code ?? '';
                    $data['1stQtr' . $suffix] = $formatAmount($m1);
                    $data['2ndQtr' . $suffix] = $formatAmount($m2);
                    $data['3rdQtr' . $suffix] = $formatAmount($m3);
                    $data['amount' . $suffix] = $formatAmount($amount);
                    $data['tax_withheld' . $suffix] = $formatAmount($tax);

                    $totals['1st'] += $m1;
                    $totals['2nd'] += $m2;
                    $totals['3rd'] += $m3;
                    $totals['amount'] += $amount;
                    $totals['tax'] += $tax;

                    $atcLines[] = [
                        'code' => $taxCode?->code ?? 'N/A',
                        'description' => $taxCode?->description ?? '',
                        'amount' => $amount,
                        'tax' => $tax,
                        'voucher_code' => $mode === 'individual' ? (string) ($atcVouchers->first()->code ?? '') : null,
                    ];
                }

                $data['total1st'] = $formatAmount($totals['1st']);
                $data['total2nd'] = $formatAmount($totals['2nd']);
                $data['total3rd'] = $formatAmount($totals['3rd']);
                $data['totalAmount'] = $formatAmount($totals['amount']);
                $data['total_tax_withheld'] = $formatAmount($totals['tax']);

                $forms[] = [
                    'vendor' => $payee?->entry ?? 'Unassigned',
                    'vendor_id' => $payee?->id,
                    'quarter_label' => $quarterLabel,
                    'voucher_count' => $voucherCount,
                    'atc_lines' => $atcLines,
                    'total_amount' => $totals['amount'],
                    'total_tax' => $totals['tax'],
                    'vouchers' => $formVouchers,
                    'data' => $data,
                ];

                $formIndex++;
            }
        }

        return $forms;
    }

    /**
     * Writes one activity row per voucher on the generated form:
     * "Bulk" when the form consolidated 2+ vouchers (with the sibling
     * voucher codes in related_vouchers), "Single" when it holds one.
     */
    private function logForm2307Generation($vouchers): void
    {
        $relatedCodes = $vouchers->pluck('code')->values()->all();
        $isBulk = count($relatedCodes) > 1;

        foreach ($vouchers as $voucher) {
            tracelog(
                $voucher,
                $isBulk ? 'used in generating Grouped 2307 form' : 'used in generating Single 2307 form',
                0,
                null,
                $isBulk ? ['related_vouchers' => $relatedCodes] : []
            );
        }
    }

    private function movedVoucherModels()
    {
        $movedIds = session()->get('bir2307_moved_vouchers', []);

        if (empty($movedIds)) {
            return collect();
        }

        $organizationId = auser()->active_organization_id;
        $all = collect();

        foreach (self::VOUCHER_TYPES as $typeLabel => $class) {
            $model = new $class;

            $ids = collect($movedIds)
                ->filter(fn ($id) => str_starts_with($id, $this->typeKey($typeLabel) . ':'))
                ->map(fn ($id) => (int) Str::after($id, ':'))
                ->all();

            if (empty($ids)) {
                continue;
            }

            $all = $all->merge($class::query()
                ->where('organization_id', $organizationId)
                ->where('ewt', '>', 0)
                ->whereHas('statusFlags', function ($q) use ($model) {
                    $q->whereIn('name', self::ELIGIBLE_STATUSES)
                        ->where('id', function ($sub) use ($model) {
                            $sub->selectRaw('MAX(id)')
                                ->from('status_flags')
                                ->whereColumn('flaggable_id', $model->getTable().'.'.$model->getKeyName())
                                ->where('status_flags.flaggable_type', $model->getMorphClass());
                        });
                })
                ->whereIn('id', $ids)
                ->with(['payee.addresses', 'taxCode', 'organization.profile', 'organization.addresses'])
                ->get());
        }

        return $all;
    }

    private function getMovedVouchers(Request $request): array
    {
        $movedIds = session()->get('bir2307_moved_vouchers', []);

        if (empty($movedIds)) {
            return [];
        }

        $organizationId = auser()->active_organization_id;
        $all = collect();

        foreach (self::VOUCHER_TYPES as $typeLabel => $class) {
            $model = new $class;

            $query = $class::query()
                ->where('organization_id', $organizationId)
                ->where('ewt', '>', 0)
                ->whereHas('statusFlags', function ($q) use ($model) {
                    $q->whereIn('name', self::ELIGIBLE_STATUSES)
                        ->where('id', function ($sub) use ($model) {
                            $sub->selectRaw('MAX(id)')
                                ->from('status_flags')
                                ->whereColumn('flaggable_id', $model->getTable().'.'.$model->getKeyName())
                                ->where('status_flags.flaggable_type', $model->getMorphClass());
                        });
                })
                ->whereIn('id', collect($movedIds)->filter(fn ($id) => str_starts_with($id, $this->typeKey($typeLabel) . ':'))->map(fn ($id) => (int) Str::after($id, ':'))->all())
                ->with(['payee', 'taxCode'])
                ->get();

            foreach ($query as $voucher) {
                $all->push([
                    'id' => $voucher->id,
                    'code' => $voucher->code,
                    'type' => $typeLabel,
                    'type_key' => $this->typeKey($typeLabel),
                    'total_amt' => $voucher->total_amt,
                    'date' => Carbon::parse($voucher->date)->format('Y-m-d'),
                    'invoice_date' => $voucher->invoice_date?->format('Y-m-d'),
                    'payee' => $voucher->payee?->entry ?? 'Unassigned',
                    'atc' => $voucher->taxCode?->code ?? 'N/A',
                    'status' => $voucher->latestStatus?->name ?? 'unknown',
                ]);
            }
        }

        return $all->sortBy('date')->values()->all();
    }

    /**
     * Paginated To Be Generated items (page param "gpage" so it does not
     * clash with the consolidated table's "page").
     */
    private function movedVoucherPage(Request $request): LengthAwarePaginator
    {
        $items = collect($this->getMovedVouchers($request));
        $perPage = 20;
        $totalPages = max(1, (int) ceil($items->count() / $perPage));
        $page = min(max(1, (int) $request->query('gpage', 1)), $totalPages);

        return new LengthAwarePaginator(
            $items->forPage($page, $perPage)->values(),
            $items->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'pageName' => 'gpage', 'query' => $request->query()]
        );
    }

    private function getAtcOptions(Request $request): array
    {
        $atcCodes = \App\Models\TaxCode::query()
            ->whereNotNull('code')
            ->orderBy('code')
            ->get(['code'])
            ->mapWithKeys(fn ($tc) => [
                $tc->code => [
                    'id' => $tc->code,
                    'text' => $tc->code,
                ],
            ])->all();

        return $atcCodes;
    }

    private function getVendorOptions(Request $request): array
    {
        $organizationId = auser()->active_organization_id;

        $vendorIds = collect();

        foreach (self::VOUCHER_TYPES as $typeLabel => $class) {
            $model = new $class;

            $ids = $class::query()
                ->where('organization_id', $organizationId)
                ->where('ewt', '>', 0)
                ->whereHas('statusFlags', function ($q) use ($model) {
                    $q->whereIn('name', self::ELIGIBLE_STATUSES)
                        ->where('id', function ($sub) use ($model) {
                            $sub->selectRaw('MAX(id)')
                                ->from('status_flags')
                                ->whereColumn('flaggable_id', $model->getTable().'.'.$model->getKeyName())
                                ->where('status_flags.flaggable_type', $model->getMorphClass());
                        });
                })
                ->whereHas('payee')
                ->pluck('payee_id')
                ->all();

            $vendorIds = $vendorIds->merge($ids);
        }

        return \App\Models\Vendor::whereIn('id', $vendorIds->unique()->all())
            ->orderBy('company_name')
            ->get(['id', 'company_name', 'first_name', 'middle_name', 'last_name'])
            ->mapWithKeys(fn ($v) => [
                $v->id => [
                    'id' => $v->id,
                    'text' => $v->entry ?? "Vendor #{$v->id}",
                ],
            ])->all();
    }

    public function filteredIds(Request $request)
    {
        $this->authorize('view-any', BirForm2307Policy::class);
        $items = $this->filteredVoucherItems($request);

        return response()->json([
            'ids' => $items->map(fn (array $item) => $item['type_key'] . ':' . $item['id'])->values(),
            'total' => $items->count(),
        ]);
    }

    /**
     * Every voucher currently in the To Be Generated table (all pages),
     * so its select-all checkbox can resolve the full set.
     */
    public function generatedIds(Request $request)
    {
        $this->authorize('view-any', BirForm2307Policy::class);
        $items = collect($this->getMovedVouchers($request));

        return response()->json([
            'ids' => $items->map(fn (array $item) => $item['type_key'] . ':' . $item['id'])->values(),
            'total' => $items->count(),
        ]);
    }

    private function eligibleVouchers(Request $request): LengthAwarePaginator
    {
        $sorted = $this->filteredVoucherItems($request);
        $perPage = 15;
        $totalPages = max(1, (int) ceil($sorted->count() / $perPage));
        // Cast + clamp: an empty or out-of-range "page" (e.g. "page=")
        // would otherwise blow up in forPage() with a string subtraction.
        $page = min(max(1, (int) $request->query('page', 1)), $totalPages);

        return new LengthAwarePaginator(
            $sorted->forPage($page, $perPage)->values(),
            $sorted->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );
    }

    /**
     * All vouchers matching the current filters (across every page),
     * sorted by date, excluding session-moved ones.
     */
    private function filteredVoucherItems(Request $request): \Illuminate\Support\Collection
    {
        $organizationId = auser()->active_organization_id;
        $search = $request->query('search', '');
        $typeFilter = $request->query('type', '');
        $atcFilter = $request->query('atc', '');
        $vendorFilter = $request->query('vendor', '');
        $dateStart = $request->query('date_range_start', '');
        $dateEnd = $request->query('date_range_end', '');

        // Get moved voucher IDs from session to exclude from results
        $movedVoucherIds = session()->get('bir2307_moved_vouchers', []);

        // Resolve tax_code_ids for ATC filters (TaxCode is on mysql2 connection)
        $atcTaxCodeIds = [];
        if ($atcFilter) {
            $atcTaxCodeIds = \App\Models\TaxCode::where('code', $atcFilter)->pluck('id')->all();
        }
        $searchTaxCodeIds = [];
        if ($search) {
            $searchTaxCodeIds = \App\Models\TaxCode::where('code', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%")
                ->pluck('id')->all();
        }

        // Resolve vendor ids for search. Vendor::entry is company_name, or the
        // concatenated first/middle/last name when company_name is empty.
        $searchVendorIds = [];
        if ($search) {
            $searchVendorIds = \App\Models\Vendor::where('company_name', 'like', "%{$search}%")
                ->orWhere('first_name', 'like', "%{$search}%")
                ->orWhere('middle_name', 'like', "%{$search}%")
                ->orWhere('last_name', 'like', "%{$search}%")
                ->pluck('id')->all();
        }

        $all = collect();

        foreach (self::VOUCHER_TYPES as $typeLabel => $class) {
            if ($typeFilter && $typeLabel !== $typeFilter) {
                continue;
            }

            $model = new $class;

            // Build exclusion list for this voucher type
            $excludedIds = collect($movedVoucherIds)
                ->filter(fn ($id) => str_starts_with($id, $this->typeKey($typeLabel) . ':'))
                ->map(fn ($id) => (int) Str::after($id, ':'))
                ->all();

            $query = $class::query()
                ->where('organization_id', $organizationId)
                ->where('ewt', '>', 0)
                ->whereHas('statusFlags', function ($q) use ($model) {
                    $q->whereIn('name', self::ELIGIBLE_STATUSES)
                        ->where('id', function ($sub) use ($model) {
                            $sub->selectRaw('MAX(id)')
                                ->from('status_flags')
                                ->whereColumn('flaggable_id', $model->getTable().'.'.$model->getKeyName())
                                ->where('status_flags.flaggable_type', $model->getMorphClass());
                        });
                });

            if (!empty($excludedIds)) {
                $query->whereNotIn('id', $excludedIds);
            }

            if ($atcFilter && $atcTaxCodeIds) {
                $query->whereIn('tax_code_id', $atcTaxCodeIds);
            }

            if ($dateStart && $dateEnd) {
                $query->where(function ($q) use ($dateStart, $dateEnd) {
                    $q->whereBetween('invoice_date', [$dateStart, $dateEnd])
                      ->orWhere(function ($q2) use ($dateStart, $dateEnd) {
                          $q2->whereNull('invoice_date')
                             ->whereBetween('date', [$dateStart, $dateEnd]);
                      });
                });
            }

            if ($vendorFilter) {
                $query->where('payee_id', $vendorFilter);
            }

            // The type label comes from the model class, so a match there
            // means every voucher of that type qualifies.
            $typeMatchesSearch = $search
                && str_contains(mb_strtolower($typeLabel), mb_strtolower($search));

            if ($search && ! $typeMatchesSearch) {
                $query->where(function ($q) use ($search, $searchTaxCodeIds, $searchVendorIds) {
                    $q->where('code', 'like', "%{$search}%");
                    if ($searchTaxCodeIds) {
                        $q->orWhereIn('tax_code_id', $searchTaxCodeIds);
                    }
                    if ($searchVendorIds) {
                        $q->orWhereIn('payee_id', $searchVendorIds);
                    }
                });
            }

            $vouchers = $query->with(['payee', 'taxCode'])->get();

            // Match payee display value in PHP so the rendered Vendor column
            // always agrees with the row that was returned.
            if ($search) {
                $needle = mb_strtolower($search);
                $vouchers = $vouchers->filter(function ($voucher) use ($needle, $typeMatchesSearch, $searchVendorIds) {
                    if ($typeMatchesSearch) {
                        return true;
                    }
                    // Already matched by code or ATC at DB level? Keep it.
                    if (str_contains(mb_strtolower((string) $voucher->code), $needle)) {
                        return true;
                    }
                    if ($voucher->taxCode && str_contains(mb_strtolower((string) $voucher->taxCode->code), $needle)) {
                        return true;
                    }
                    if ($searchVendorIds && in_array($voucher->payee_id, $searchVendorIds)) {
                        return true;
                    }
                    // Match payee display value (whatever attribute holds the name)
                    $payee = $voucher->payee;
                    if (!$payee) {
                        return false;
                    }
                    $payeeName = $payee->entry
                        ?? $payee->name
                        ?? $payee->payee_name
                        ?? $payee->code
                        ?? '';
                    return str_contains(mb_strtolower((string) $payeeName), $needle);
                })->values();
            }

            foreach ($vouchers as $voucher) {
                $all->push([
                    'id' => $voucher->id,
                    'code' => $voucher->code,
                    'type' => $typeLabel,
                    'type_key' => $this->typeKey($typeLabel),
                    'total_amt' => $voucher->total_amt,
                    'date' => Carbon::parse($voucher->date)->format('Y-m-d'),
                    'payee' => $voucher->payee?->entry ?? 'Unassigned',
                    'atc' => $voucher->taxCode?->code ?? 'N/A',
                    'status' => $voucher->latestStatus?->name ?? 'unknown',
                ]);
            }
        }

        $sorted = $all->sortBy('date')->values();

        return $sorted;
    }

    private function typeKey(string $typeLabel): string
    {
        return match ($typeLabel) {
            'Cash Voucher' => 'cash-vouchers',
            'Check Voucher' => 'check-vouchers',
            'Petty Cash Voucher' => 'petty-cash-vouchers',
            'Telex Voucher' => 'telex-vouchers',
            'Disbursement Voucher' => 'vouchers',
        };
    }
}
