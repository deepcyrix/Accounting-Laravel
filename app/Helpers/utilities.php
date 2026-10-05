<?php

use App\Models\Banking\BankStatement;
use App\Models\Permission;
use App\Models\Signatory;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

function createMoneyable($model)
{
    $model->moneyable()->create([
        'currency_id' => auser()->organization?->currency_id ?? 111, //default to Peso
    ]);
}

/**
 * Create signatory records based on the request data and associate them with the given model.
 *
 * @param  \Illuminate\Database\Eloquent\Model  $model  The model to associate signatories with.
 * @param  \Illuminate\Http\Request  $request  The request containing signatory data.
 * @return void
 */
function createSignatories($model, $request)
{
    $model->signatories()->delete();
    if (is_array($request->signatories) && is_countable($request->signatories)) {
        foreach ($request->signatories as $i => $signatoryData) {
            $organizationId = auser()->active_organization_id;
            // Check if any of the required fields are null
            if (
                $signatoryData['sign_title'] !== null &&
                $signatoryData['sign_name'] !== null &&
                $signatoryData['sign_position'] !== null
            ) {
                $signatory = new Signatory([
                    'organization_id' => $organizationId,
                    'title' => $signatoryData['sign_title'],
                    'name' => $signatoryData['sign_name'],
                    'position' => $signatoryData['sign_position'],
                    'level' => $i + 1,
                ]);
                $model->signatories()->save($signatory);
            }
        }
    }
}

/**
 * Get the validation rules for signatories.
 *
 * @return array
 */
function getSignatoryRules()
{
    return [
        'signatories' => 'nullable|array|min:1',
        'signatories.*.sign_title' => 'nullable|string',
        'signatories.*.sign_name' => 'required_with:signatories.*.sign_title|nullable|string',
        'signatories.*.sign_position' => 'required_with:signatories.*.sign_title|nullable|string',
    ];
}

/**
 * Get the validation messages for signatories.
 *
 * @return array
 */
function getSignatoryMessages()
{
    return [
        'signatories.*.sign_name.required_with' => 'Signatory name is missing.',
        'signatories.*.sign_position.required_with' => 'Signatory position is missing.',
    ];
}

function generateModelCode($model, string $prefix, bool $hasSoftDelete = false, $extraField = null, $extraFieldValue = null, $organization_id = null)
{
    $baseCode = $prefix.date('ymd');

    $organization = $organization_id ?? auser()->organization->id;
    $query = $model::whereYear('created_at', '=', date('Y'))->where('organization_id', $organization)->lockForUpdate();

    if ($hasSoftDelete) {
        $query = $query->withTrashed();
    }

    if ($extraField && $extraFieldValue) {
        $query = $query->where($extraField, $extraFieldValue);
    }

    $maxIdEntry = $query->count();

    // Calculate the next number for the code
    $num = ($maxIdEntry !== null ? $maxIdEntry : 0) + 1;
    $code = $baseCode.generateShortUUID().str_pad($num, 5, '0', STR_PAD_LEFT);
    return $code;
}

function generateModelShortCode($model, string $prefix, bool $hasSoftDelete = false, $extraField = null, $extraFieldValue = null, $organization_id = null)
{
    $baseCode = $prefix;

    $organization = $organization_id ?? auser()->organization->id;
    $query = $model::whereYear('created_at', '=', date('Y'))->where('organization_id', $organization)->lockForUpdate();

    if ($hasSoftDelete) {
        $query = $query->withTrashed();
    }

    if ($extraField && $extraFieldValue) {
        $query = $query->where($extraField, $extraFieldValue);
    }

    $maxIdEntry = $query->count();

    // Calculate the next number for the code
    $num = ($maxIdEntry !== null ? $maxIdEntry : 0) + 1;
    $code = $baseCode.generateShortUUID(3).str_pad($num, 3, '0', STR_PAD_LEFT);
    return $code;
}

function generateChartAccountCode($model, $root_label = null, $organization_id = null)
{
    $ymd = date('ymd');
    $short = strtoupper(substr(generateShortUUID(), 0, 3));

    $rootUniform = $model->getRootCategoryCode($root_label);

    $organization = $organization_id ?? auser()?->organization->id;

    $count = $model::where('organization_id', $organization)
        ->whereHas('ancestors', function ($q) use ($rootUniform) {
            // match root category through ancestor
            $q->whereRaw("
                CASE LOWER(label_name)
                    WHEN 'asset' THEN 1000
                    WHEN 'liability' THEN 2000
                    WHEN 'equity' THEN 3000
                    WHEN 'sales' THEN 4000
                    WHEN 'revenue' THEN 4000
                    WHEN 'expenses' THEN 5000
                END = ?
            ", [$rootUniform]);
        })
        ->count() + 1;

    return   $rootUniform . $short . str_pad($count, 3, '0', STR_PAD_LEFT);
}

function normalizeName($string)
{
    // Convert accented chars → ASCII (ñ → n, é → e, etc.)
    $string = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $string);

    // Remove non-letter characters
    return preg_replace('/[^A-Za-z]/', '', $string);
}


/**
 * @param  string  $date
 * @return bool
 */
function hasBankStatement($date)
{
    return BankStatement::where('date', $date)->exists();
}

/**
 * @param  string  $str
 * @return int|null
 */
function getPermissionId($str)
{
    $permission = Permission::where('name', $str)->first();
    $id = $permission->id ?? null;

    return $id;
}

/**
 * @param  string  $string
 * @return string
 */
function inputTaxType($string)
{
    switch ($string) {
        case 'cgne': return 'Capital Goods not exceeding 1M';
            break;
        case 'cge': return 'Capital Goods exceeding 1M';
            break;
        case 'dpg': return 'Domestic Purchases of Goods';
            break;
        case 'ig': return 'Importation of Goods';
            break;
        case 'dps': return 'Domestic Purchase of Services';
            break;
        case 'srn': return 'Services Rendered by Non-Residents';
            break;
        case 'oth': return 'Others';
            break;
        default: return '';
            break;
    }
}

/**
 * @param  string  $model
 * @param  string|mixed|Model  $entry
 * @return string[]
 */
function listStatuses($model, $entry)
{
    switch ($model) {
        case 'sales-orders':
            $statuses = [
                'Draft' => 'Draft',
                'Sent to client' => 'Sent to client',
                'Approved by client' => 'Approved by client',
                'With sales invoice' => 'With sales invoice',
                'Fullfilled' => 'Fullfilled',
            ];
            break;
        case 'job-orders':
            $statuses = [
                'Draft' => 'Draft',
                'Sent to client' => 'Sent to client',
                'Approved by client' => 'Approved by client',
                'With service invoice' => 'With service billing',
                'Served' => 'Served',
            ];
            break;
        case 'prf':
            $statuses = [
                'Draft' => 'Draft',
                'For Review' => 'For Review',
                'For Approval' => 'For Approval',
                'Approved' => 'Approved',
                // 'Uploaded PDF' => 'Uploaded PDF',
                'Closed' => 'Closed',
            ];
            if ($entry?->mop == 'wt') {
                array_splice($statuses, 3, 0, 'WT File Uploaded');
            }
            if (Auth::check()){
                if (auser()->type == 'deepend') {
                    array_push($statuses, 'Document Reviewed');
                    if ($entry?->tax_code_id) {
                        array_push($statuses, 'EWT File Uploaded');
                    }
                }
            }

            break;
        case 'acknowledgement-receipts':
            $statuses = [
                'Draft' => 'Draft',
                'Pending' => 'Pending',
                'Received' => 'Received',
                // 'With File' => 'With File',
            ];
            break;
        case 'other-inflows':
            $statuses = [
                'Draft' => 'Draft',
                'Active' => 'Active',
                'Received' => 'Completed',
            ];
            break;
        case 'cash-advances':
        case 'project-cash-advances':
            $statuses = [
                'draft' => 'Draft',
                'review' => 'For Review',
                'submitted' => 'For Approval',
                'uploaded' => 'Pending Liquidation',
                'post-liquidated' => 'Post Liquidation',
                'liquidated' => 'Liquidated',
                'approved' => 'Closed',
            ];

            if ($entry) {
                if (! method_exists($entry, 'isApprovalPolicyEnabled') || ! $entry->isApprovalPolicyEnabled()) {
                    unset($statuses['review']);
                }
            }
            break;
        case 'cash-vouchers':
        case 'check-vouchers':
        case 'petty-cash-vouchers':
        case 'telex-vouchers':
        case 'vouchers':

            $statuses = [
                'draft'     => 'Draft',
                'review'    => 'For Review',
                'submitted' => 'For Approval',
                'uploaded'  => 'Approved',
                'approved'  => 'Closed',
            ];
            if ($entry) {
                if (! method_exists($entry, 'isApprovalPolicyEnabled') || ! $entry->isApprovalPolicyEnabled()) {
                    unset($statuses['review']);
                }
            }

            break;
        case 'budget-allocations':
            $statuses = [
                'Draft' => 'Draft',
                'Active' => 'Ongoing',
                'Processed' => 'Completed',
                'Payment Request Initiated' => 'Payment Request Initiated',
            ];
            break;
        case 'bank-accounts':
            $statuses = [
                'active' => 'Active',
                'inactive' => 'Inactive',
                'closed' => 'Closed',
            ];
            break;
        case 'fund-accounts':
            $statuses = [
                'petty-cash' => 'Petty Cash Fund',
                'revolving' => 'Revolving Fund',
            ];
            break;
        default:
            $statuses = [
                'Draft' => 'Draft',
                'For Review' => 'For Review',
                'For Approval' => 'For Approval',
                'Approved' => 'Approved',
                'Sent to client' => 'Sent to client',
                'Partially collected' => 'Partially collected',
                // 'Fully collected',
            ];

            if ($entry->tax_code_id) {
                $statuses['Fully collected'] = 'Tax certificate receivable';
                $statuses['Tax certificate on-hand'] = 'Tax certificate on-hand';
            } else {
                $statuses['Fully collected'] = 'Fully collected';
            }
            break;
    }

    return $statuses;
}

function listModuleStatuses($model)
{
    switch ($model) {
        case 'sales-orders':
            $statuses = [
                'Draft',
                'Sent to client',
                'Approved by client',
                'With sales invoice',
                'Fulfilled',
            ];
            break;
        case 'job-orders':
            $statuses = [
                'Draft',
                'Sent to client',
                'Approved by client',
                'With service invoice',
                'Served',
            ];
            break;
        case 'prf':
            $statuses = [
                'Draft',
                'For Printing',
                'Approved/Uploaded PDF',
                'Closed',
                'WT File Uploaded',
                'Document Reviewed',
                'EWT File Uploaded',
            ];
            break;

        default:
            $statuses = [
                'Draft',
                'For Review',
                'For Approval',
                'Approved',
                'Sent to client',
                'Partially collected',
                'Fully collected',
                'Tax certificate on-hand',
            ];
            break;
    }

    return $statuses;
}

function filterUsersByPermission(array $permissions)
{
    return User::query()
        ->whereHas('organizations', function ($q) {
            $q->where('organizations.id', '=', auser()->active_organization_id);
        })
        ->with(['roles', 'permissions'])
        ->get()
        ->filter(function ($user) use ($permissions) {
            return $user->hasAnyPermission([$permissions]);
        });
}

/**
 * Get the title of the current url and parse it into documentation route.
 *
 * @return array<int, string>
 */
function docRoute()
{
    $latestDocVersion = config('larecipe.versions.default');

    $defaultReturn = request()->getUriForPath("/docs/{$latestDocVersion}/welcome");

    // If the url is from the inflows, outflows, banking
    $url = request()->getPathInfo();

    $arrayUrl = explode('/', $url);

    $moduleArray = ['inflows', 'outflows', 'banking', 'funds', 'reports', 'master-lists'];
    $organizationArray = ['organization'];

    if (isset($arrayUrl[3]) && in_array($arrayUrl[2], $moduleArray)) {
        switch ($arrayUrl[3]) {
            case 'custodians':
            case 'fund-accounts':
            case 'fund-transactions':
                $fileName = 'funds';
                break;
            default:
                $fileName = $arrayUrl[3];
        }

        switch ($arrayUrl[2]) {
            case 'master-lists':
                $categoryName = 'masterlists';
                break;
            default:
                $categoryName = $arrayUrl[2];
        }

        return request()->getUriForPath("/docs/{$latestDocVersion}/{$categoryName}/{$fileName}");
    }

    if (in_array($arrayUrl[2], $organizationArray)) {
        $categoryName = 'manage-org';

        switch ($arrayUrl[3] ?? null) {
            case null:
                $fileName = 'billing-invoice';
                break;
            case 'bank-settings':
                $fileName = 'currency-settings';
                break;
            case 'document-settings':
                $fileName = 'signatories-settings';
                break;
            case 'activity-log':
                $fileName = 'overview';
                $categoryName = 'activity-logs';
                break;
            case 'users' :
                $fileName = 'users';
                break;
            default:
                return $defaultReturn;
        }

        return request()->getUriForPath("/docs/{$latestDocVersion}/{$categoryName}/{$fileName}");
    }

    if (in_array($arrayUrl[1], ['account'])) {
        $categoryName = 'acc-settings';
        switch (true) {
            case (($arrayUrl[2] ?? '') === 'settings') && (($arrayUrl[3] ?? '') === 'profile'):
                $fileName = 'account-profile';
                break;
            case (($arrayUrl[2] ?? '') === 'settings') && (($arrayUrl[3] ?? '') === 'activity-logs'):
                $fileName = 'overview';
                $categoryName = 'activity-logs';
                break;
            case (($arrayUrl[2] ?? '') === 'devices') && (($arrayUrl[3] ?? '') === 'logged-in-devices'):
                $fileName = 'security';
            case (($arrayUrl[2] ?? '') === 'feedback') && (($arrayUrl[3] ?? null) === null):
                $categoryName = 'give-feedback';
                $fileName = '';
                break;
            default:
                return $defaultReturn;
        }

        return request()->getUriForPath("/docs/{$latestDocVersion}/{$categoryName}/{$fileName}");
    }

    return $defaultReturn;
}

if (! function_exists('generateMaskedId')) {
    function generateMaskedId($name, $id)
    {
        // Get organization initials
        $initials = preg_replace("/\b(\w)\w*\s?/i", '$1', strtoupper($name));

        // Generate a timestamp
        $timestamp = now()->format('YmdHis');

        // Concatenate initials, timestamp, and ID
        $maskedId = $initials.$timestamp + $id;

        return $maskedId;
    }
}

if (! function_exists('extractIdFromMaskedId')) {
    function extractIdFromMaskedId($maskedId)
    {
        // Find the position of the first digit in the masked ID
        $firstDigitPosition = strcspn($maskedId, '0123456789');

        // Extract the Timestamp & ID part from the masked ID
        $numbers = substr($maskedId, $firstDigitPosition);

        // Extract ID portion from masked ID
        // 14 is the length of the timestamp
        $id = substr($numbers, 14); // Extract everything after initials and timestamp

        // Convert the extracted ID to integer
        $originalId = (int) $id;

        return $originalId;
    }
}

if (! function_exists('obfuscate')) {
    function obfuscate($code)
    {
        $cipher = base64_encode($code);

        return $cipher;
    }
}

if (! function_exists('deobfuscate')) {
    function deobfuscate($cipher)
    {
        $code = base64_decode($cipher);

        return $code;
    }
}

if (! function_exists('attachVendorToProject')) {
    /**
     * Attach a vendor to a project if not already attached.
     *
     * @param  \App\Models\Project  $project
     * @param  int|string  $vendorId
     * @return void
     */
    function attachVendorToProject($project, $vendorId): void
    {
        // Avoid duplicates
        if (! $project->vendors()->where('vendor_id', $vendorId)->exists()) {
            $project->vendors()->attach($vendorId);
        }
    }
}

if (! function_exists('attachCustomerToProject')) {
    /**
     * Attach a customer to a project if not already attached.
     *
     * @param  \App\Models\Project  $project
     * @param  int|string  $customerId
     * @param  bool  $isProgressBilling
     * @return void
     */
    function attachCustomerToProject($project, $customerId, bool $isProgressBilling = false): void
    {
        // Avoid duplicates
        if (! $project->customers()->where('customer_id', $customerId)->exists()) {
            $project->customers()->attach($customerId, ['is_progress_billing' => $isProgressBilling]);
        }
    }
}

if (! function_exists('hasReachedStatus')) {
    /**
     * Determine whether the model has reached or passed a given status
     * based on the module's status order.
     *
     * @param  string  $targetStatus
     * @param  mixed   $modelInstance  (Invoice, PaymentRequest, etc.)
     * @param  array  $statuses_array      (same param you pass to listStatuses)
     * @return bool
     */
    function hasReachedStatus(string $targetStatus, $modelInstance, array $statuses_array): bool
    {
        // Load the full ordered status list for this module
        $statuses = $statuses_array;

        // Convert to ordered keys
        $statusKeys = array_keys($statuses);

        // Determine indexes
        $targetIndex = array_search($targetStatus, $statusKeys);
        $currentIndex = array_search($modelInstance->latestStatus->name, $statusKeys);

        // Validate indexes exist
        if ($targetIndex === false || $currentIndex === false) {
            return false;
        }

        // Allow JE only if current >= target
        return $currentIndex >= $targetIndex;
    }
}

if (! function_exists('getPdfRequestOptions')) {
    /**
     * Get PDF generation options from the request.
     *
     * The per-document stamp switch is the "stamp" query parameter and is owned
     * by the surface that renders the control. It always starts on, so an absent
     * parameter means 1; only an explicit off turns it off. The individual stamp
     * columns ("stamp_preparer", "stamp_reviewer", "stamp_approver",
     * "stamp_receiver") are overrides layered onto the organization's PDF
     * settings template, which pre-fills but never switches the stamp on.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Illuminate\Database\Eloquent\Model|null  $document
     * @return array{stamp: bool, stampConfig: array, stampFingerprint: string}
     */
    function getPdfRequestOptions(Request $request, ?Model $document = null): array
    {
        $documentType = $document?->document_type;
        $organizationId = $document?->organization_id;

        $stamp = filter_var(
            $request->query(
                'stamp',
                // Absent means the settings card's global toggle decides. It is
                // a default, not a gate: an explicit stamp=1 still wins.
                $documentType
                    ? (documentStampPreselected($documentType, $organizationId) ? '1' : '0')
                    : '1'
            ),
            FILTER_VALIDATE_BOOLEAN,
            FILTER_NULL_ON_FAILURE
        ) !== false;

        $overrides = [];

        foreach (stampConfigKeys() as $key) {
            if ($request->query("stamp_{$key}") !== null) {
                $overrides[$key] = filter_var(
                    $request->query("stamp_{$key}"),
                    FILTER_VALIDATE_BOOLEAN,
                    FILTER_NULL_ON_FAILURE
                ) !== false;
            }
        }

        $stampConfig = $documentType
            ? resolveStampConfig($documentType, $organizationId, $overrides, $stamp)
            : mergeStampConfig(
                array_fill_keys(stampConfigKeys(), true),
                $overrides,
                $stamp
            );

        return [
            'stamp' => $stamp,
            'stampConfig' => $stampConfig,
            'stampFingerprint' => stampConfigFingerprint($stampConfig),
        ];
    }
}


