<?php

// @formatter:off
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * App\Models\Activity
 *
 * @property int $id
 * @property string|null $log_name
 * @property string $description
 * @property string|null $subject_type
 * @property string|null $event
 * @property int|null $subject_id
 * @property string|null $causer_type
 * @property int|null $causer_id
 * @property \Illuminate\Support\Collection|null $properties
 * @property string|null $batch_uuid
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent $causer
 * @property-read \Illuminate\Support\Collection $changes
 * @property-read mixed $group
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent $subject
 * @method static \Illuminate\Database\Eloquent\Builder|Activity causedBy(\Illuminate\Database\Eloquent\Model $causer)
 * @method static \Illuminate\Database\Eloquent\Builder|Activity forBatch(string $batchUuid)
 * @method static \Illuminate\Database\Eloquent\Builder|Activity forEvent(string $event)
 * @method static \Illuminate\Database\Eloquent\Builder|Activity forSubject(\Illuminate\Database\Eloquent\Model $subject)
 * @method static \Illuminate\Database\Eloquent\Builder|Activity hasBatch()
 * @method static \Illuminate\Database\Eloquent\Builder|Activity inLog(...$logNames)
 * @method static \Illuminate\Database\Eloquent\Builder|Activity newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Activity newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Activity organizationWide()
 * @method static \Illuminate\Database\Eloquent\Builder|Activity query()
 * @method static \Illuminate\Database\Eloquent\Builder|Activity whereBatchUuid($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Activity whereCauserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Activity whereCauserType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Activity whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Activity whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Activity whereEvent($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Activity whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Activity whereLogName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Activity whereProperties($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Activity whereSubjectId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Activity whereSubjectType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Activity whereUpdatedAt($value)
 */
	class Activity extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Address
 *
 * @property int $id
 * @property string|null $addressable_type
 * @property int|null $addressable_id
 * @property string $type
 * @property string $line
 * @property string|null $line2
 * @property string $city
 * @property string $region
 * @property string $country
 * @property int|null $zip
 * @property int $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent $addressable
 * @property-read mixed $entry
 * @method static \Illuminate\Database\Eloquent\Builder|Address newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Address newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Address query()
 * @method static \Illuminate\Database\Eloquent\Builder|Address search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|Address searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|Address whereAddressableId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Address whereAddressableType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Address whereCity($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Address whereCountry($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Address whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Address whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Address whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Address whereLine($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Address whereLine2($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Address whereRegion($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Address whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Address whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Address whereZip($value)
 */
	class Address extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\ApiLog
 *
 * @property int $id
 * @property int $request_id
 * @property string|null $request_body
 * @property string|null $request_header
 * @property string|null $response
 * @property string $remote_address
 * @property string $request_port
 * @property string $request_method
 * @property string|null $redirect_url
 * @property string $http_user_agent
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|ApiLog newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ApiLog newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ApiLog query()
 * @method static \Illuminate\Database\Eloquent\Builder|ApiLog whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApiLog whereHttpUserAgent($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApiLog whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApiLog whereRedirectUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApiLog whereRemoteAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApiLog whereRequestBody($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApiLog whereRequestHeader($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApiLog whereRequestId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApiLog whereRequestMethod($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApiLog whereRequestPort($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApiLog whereResponse($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ApiLog whereUpdatedAt($value)
 */
	class ApiLog extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Bank
 *
 * @property int $id
 * @property string $name
 * @property string|null $alias
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|Bank newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Bank newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Bank query()
 * @method static \Illuminate\Database\Eloquent\Builder|Bank search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|Bank searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|Bank whereAlias($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Bank whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Bank whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Bank whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Bank whereUpdatedAt($value)
 */
	class Bank extends \Eloquent {}
}

namespace App\Models\Banking{
/**
 * App\Models\Banking\AccountType
 *
 * @property int $id
 * @property string $name
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|AccountType newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AccountType newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AccountType query()
 * @method static \Illuminate\Database\Eloquent\Builder|AccountType whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AccountType whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AccountType whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AccountType whereUpdatedAt($value)
 */
	class AccountType extends \Eloquent {}
}

namespace App\Models\Banking{
/**
 * App\Models\Banking\BankAccount
 *
 * @property int $id
 * @property int $organization_id
 * @property int $bank_id
 * @property string $account_number
 * @property string|null $routing_number
 * @property int $account_type_id
 * @property int $currency_id
 * @property string|null $label
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property int $is_active
 * @property-read \App\Models\Banking\AccountType|null $accountType
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Banking\BankBalance> $balances
 * @property-read int|null $balances_count
 * @property-read \App\Models\Bank|null $bank
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Banking\BankStatement> $bankStatements
 * @property-read int|null $bank_statements_count
 * @property-read \App\Models\Currency|null $currency
 * @property-read mixed $account_code
 * @property-read mixed $bank_filter
 * @property-read mixed $beginning_entry
 * @property-read mixed $current_balance
 * @property-read mixed $latest_entry
 * @property-read \App\Models\Organization|null $organization
 * @method static \Illuminate\Database\Eloquent\Builder|BankAccount active()
 * @method static \Illuminate\Database\Eloquent\Builder|BankAccount dateBalance($date)
 * @method static \Database\Factories\Banking\BankAccountFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|BankAccount inactive()
 * @method static \Illuminate\Database\Eloquent\Builder|BankAccount newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BankAccount newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BankAccount organizationWide()
 * @method static \Illuminate\Database\Eloquent\Builder|BankAccount query()
 * @method static \Illuminate\Database\Eloquent\Builder|BankAccount search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|BankAccount searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|BankAccount sortable($defaultParameters = null)
 * @method static \Illuminate\Database\Eloquent\Builder|BankAccount whereAccountNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankAccount whereAccountTypeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankAccount whereBankId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankAccount whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankAccount whereCurrencyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankAccount whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankAccount whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankAccount whereLabel($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankAccount whereOrganizationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankAccount whereRoutingNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankAccount whereUpdatedAt($value)
 */
	class BankAccount extends \Eloquent {}
}

namespace App\Models\Banking{
/**
 * App\Models\Banking\BankBalance
 *
 * @property int $id
 * @property int $organization_id
 * @property string $code
 * @property int $bank_account_id
 * @property string $date
 * @property string $balance
 * @property string $status
 * @property string|null $remarks
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Banking\BankAccount $bankAccount
 * @method static \Illuminate\Database\Eloquent\Builder|BankBalance accountWide($accountId)
 * @method static \Illuminate\Database\Eloquent\Builder|BankBalance beginning()
 * @method static \Illuminate\Database\Eloquent\Builder|BankBalance confirmed()
 * @method static \Illuminate\Database\Eloquent\Builder|BankBalance confirmedToday()
 * @method static \Illuminate\Database\Eloquent\Builder|BankBalance dateWide($date)
 * @method static \Illuminate\Database\Eloquent\Builder|BankBalance newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BankBalance newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BankBalance organizationWide()
 * @method static \Illuminate\Database\Eloquent\Builder|BankBalance query()
 * @method static \Illuminate\Database\Eloquent\Builder|BankBalance running()
 * @method static \Illuminate\Database\Eloquent\Builder|BankBalance search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|BankBalance searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|BankBalance todate()
 * @method static \Illuminate\Database\Eloquent\Builder|BankBalance whereBalance($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankBalance whereBankAccountId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankBalance whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankBalance whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankBalance whereDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankBalance whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankBalance whereOrganizationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankBalance whereRemarks($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankBalance whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankBalance whereUpdatedAt($value)
 */
	class BankBalance extends \Eloquent {}
}

namespace App\Models\Banking{
/**
 * App\Models\Banking\BankStatement
 *
 * @property int $id
 * @property string $date
 * @property string|null $ref
 * @property string|null $description
 * @property string|null $remarks
 * @property int $bank_account_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\MediaFile> $attachments
 * @property-read int|null $attachments_count
 * @property-read \App\Models\Banking\BankAccount $bankAccount
 * @method static \Illuminate\Database\Eloquent\Builder|BankStatement accountWide($acctId)
 * @method static \Illuminate\Database\Eloquent\Builder|BankStatement dateWide($date)
 * @method static \Illuminate\Database\Eloquent\Builder|BankStatement newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BankStatement newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BankStatement query()
 * @method static \Illuminate\Database\Eloquent\Builder|BankStatement todate()
 * @method static \Illuminate\Database\Eloquent\Builder|BankStatement whereBankAccountId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankStatement whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankStatement whereDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankStatement whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankStatement whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankStatement whereRef($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankStatement whereRemarks($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankStatement whereUpdatedAt($value)
 */
	class BankStatement extends \Eloquent {}
}

namespace App\Models\Banking{
/**
 * App\Models\Banking\BankTransaction
 *
 * @property int $id
 * @property int $organization_id
 * @property int|null $invoice_id
 * @property int|null $payment_request_id
 * @property string $code
 * @property \Illuminate\Support\Carbon $date
 * @property string $desc
 * @property string|null $withdrawal
 * @property string|null $deposit
 * @property string|null $vat_input
 * @property string|null $vat_output
 * @property string $balance
 * @property string|null $reference
 * @property string|null $remarks
 * @property string|null $source_doc
 * @property int $bank_account_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\MediaFile> $attachments
 * @property-read int|null $attachments_count
 * @property-read \App\Models\Banking\BankAccount $bankAccount
 * @property-read mixed $formatted_date
 * @property-read mixed $uuid
 * @property-read mixed $vault_in_code
 * @property-read \App\Models\Organization|null $organization
 * @property-read \App\Models\Banking\TransactionStatus|null $transactionStatus
 * @method static \Illuminate\Database\Eloquent\Builder|BankTransaction accountWide($acctId)
 * @method static \Illuminate\Database\Eloquent\Builder|BankTransaction dateWide($date)
 * @method static \Database\Factories\Banking\BankTransactionFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|BankTransaction newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BankTransaction newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BankTransaction organizationWide()
 * @method static \Illuminate\Database\Eloquent\Builder|BankTransaction query()
 * @method static \Illuminate\Database\Eloquent\Builder|BankTransaction search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|BankTransaction searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|BankTransaction sortable($defaultParameters = null)
 * @method static \Illuminate\Database\Eloquent\Builder|BankTransaction todate($date)
 * @method static \Illuminate\Database\Eloquent\Builder|BankTransaction whereBalance($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankTransaction whereBankAccountId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankTransaction whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankTransaction whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankTransaction whereDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankTransaction whereDeposit($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankTransaction whereDesc($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankTransaction whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankTransaction whereInvoiceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankTransaction whereOrganizationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankTransaction wherePaymentRequestId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankTransaction whereReference($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankTransaction whereRemarks($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankTransaction whereSourceDoc($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankTransaction whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankTransaction whereVatInput($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankTransaction whereVatOutput($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BankTransaction whereWithdrawal($value)
 */
	class BankTransaction extends \Eloquent {}
}

namespace App\Models\Banking{
/**
 * App\Models\Banking\TransactionStatus
 *
 * @property int $id
 * @property string $name
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Banking\BankTransaction> $transactions
 * @property-read int|null $transactions_count
 * @method static \Illuminate\Database\Eloquent\Builder|TransactionStatus newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TransactionStatus newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TransactionStatus query()
 * @method static \Illuminate\Database\Eloquent\Builder|TransactionStatus search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|TransactionStatus searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|TransactionStatus whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TransactionStatus whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TransactionStatus whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TransactionStatus whereUpdatedAt($value)
 */
	class TransactionStatus extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Category
 *
 * @property int $id
 * @property string $slug
 * @property array $name
 * @property array|null $description
 * @property int $_lft
 * @property int $_rgt
 * @property int|null $parent_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Kalnoy\Nestedset\Collection<int, Category> $children
 * @property-read int|null $children_count
 * @property-read Category|null $parent
 * @method static \Kalnoy\Nestedset\Collection<int, static> all($columns = ['*'])
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category ancestorsAndSelf($id, array $columns = [])
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category ancestorsOf($id, array $columns = [])
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category applyNestedSetScope(?string $table = null)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category countErrors()
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category d()
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category defaultOrder(string $dir = 'asc')
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category descendantsAndSelf($id, array $columns = [])
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category descendantsOf($id, array $columns = [], $andSelf = false)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category fixSubtree($root)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category fixTree($root = null)
 * @method static \Kalnoy\Nestedset\Collection<int, static> get($columns = ['*'])
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category getNodeData($id, $required = false)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category getPlainNodeData($id, $required = false)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category getTotalErrors()
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category hasChildren()
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category hasParent()
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category isBroken()
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category leaves(array $columns = [])
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category makeGap(int $cut, int $height)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category moveNode($key, $position)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category newModelQuery()
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Category onlyTrashed()
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category orWhereAncestorOf(bool $id, bool $andSelf = false)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category orWhereDescendantOf($id)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category orWhereNodeBetween($values)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category orWhereNotDescendantOf($id)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category query()
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category rebuildSubtree($root, array $data, $delete = false)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category rebuildTree(array $data, $delete = false, $root = null)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category reversed()
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category root(array $columns = [])
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category search($search)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category whereAncestorOf($id, $andSelf = false, $boolean = 'and')
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category whereAncestorOrSelf($id)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category whereCreatedAt($value)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category whereDeletedAt($value)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category whereDescendantOf($id, $boolean = 'and', $not = false, $andSelf = false)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category whereDescendantOrSelf(string $id, string $boolean = 'and', string $not = false)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category whereDescription($value)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category whereId($value)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category whereIsAfter($id, $boolean = 'and')
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category whereIsBefore($id, $boolean = 'and')
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category whereIsLeaf()
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category whereIsRoot()
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category whereLft($value)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category whereLocale(string $column, string $locale)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category whereLocales(string $column, array $locales)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category whereName($value)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category whereNodeBetween($values, $boolean = 'and', $not = false)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category whereNotDescendantOf($id)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category whereParentId($value)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category whereRgt($value)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category whereSlug($value)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category whereUpdatedAt($value)
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category withDepth(string $as = 'depth')
 * @method static \Illuminate\Database\Eloquent\Builder|Category withTrashed()
 * @method static \Kalnoy\Nestedset\QueryBuilder|Category withoutRoot()
 * @method static \Illuminate\Database\Eloquent\Builder|Category withoutTrashed()
 */
	class Category extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Currency
 *
 * @property int $id
 * @property int $priority
 * @property string $iso_code
 * @property string $name
 * @property string $symbol
 * @property string $subunit
 * @property int $subunit_to_unit
 * @property bool $symbol_first
 * @property string $html_entity
 * @property string $decimal_mark
 * @property string $thousands_separator
 * @property int $iso_numeric
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $country_symbol
 * @method static \Illuminate\Database\Eloquent\Builder|Currency newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Currency newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Currency query()
 * @method static \Illuminate\Database\Eloquent\Builder|Currency search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|Currency searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|Currency whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Currency whereDecimalMark($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Currency whereHtmlEntity($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Currency whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Currency whereIsoCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Currency whereIsoNumeric($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Currency whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Currency wherePriority($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Currency whereSubunit($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Currency whereSubunitToUnit($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Currency whereSymbol($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Currency whereSymbolFirst($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Currency whereThousandsSeparator($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Currency whereUpdatedAt($value)
 */
	class Currency extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Customer
 *
 * @property int $id
 * @property int $organization_id
 * @property int|null $address_id
 * @property string $code
 * @property string|null $company_name
 * @property string|null $first_name
 * @property string|null $middle_name
 * @property string|null $last_name
 * @property string|null $email
 * @property string|null $tin
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Address> $addresses
 * @property-read int|null $addresses_count
 * @property-read mixed $entry
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Inflows\Invoice> $invoices
 * @property-read int|null $invoices_count
 * @property-read \App\Models\Organization|null $organization
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Inflows\SalesOrder> $salesOrders
 * @property-read int|null $sales_orders_count
 * @method static \Database\Factories\CustomerFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|Customer newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Customer newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Customer onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|Customer organizationWide()
 * @method static \Illuminate\Database\Eloquent\Builder|Customer query()
 * @method static \Illuminate\Database\Eloquent\Builder|Customer search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|Customer searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|Customer whereAddressId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Customer whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Customer whereCompanyName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Customer whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Customer whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Customer whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Customer whereFirstName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Customer whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Customer whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Customer whereLastName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Customer whereMiddleName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Customer whereOrganizationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Customer whereTin($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Customer whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Customer withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|Customer withoutTrashed()
 */
	class Customer extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Device
 *
 * @property int $id
 * @property int $user_id
 * @property string $session_id
 * @property string $name
 * @property string $os
 * @property string $ip_address
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $device_info
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder|Device newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Device newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Device query()
 * @method static \Illuminate\Database\Eloquent\Builder|Device whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Device whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Device whereIpAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Device whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Device whereOs($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Device whereSessionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Device whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Device whereUserId($value)
 */
	class Device extends \Eloquent {}
}

namespace App\Models\Funds{
/**
 * App\Models\Funds\Custodian
 *
 * @property int $id
 * @property int $organization_id
 * @property string $code
 * @property string $name
 * @property string|null $position
 * @property string|null $email
 * @property string|null $contact_num
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Organization|null $organization
 * @method static \Illuminate\Database\Eloquent\Builder|Custodian newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Custodian newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Custodian organizationWide()
 * @method static \Illuminate\Database\Eloquent\Builder|Custodian query()
 * @method static \Illuminate\Database\Eloquent\Builder|Custodian search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|Custodian searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|Custodian sortable($defaultParameters = null)
 * @method static \Illuminate\Database\Eloquent\Builder|Custodian whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Custodian whereContactNum($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Custodian whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Custodian whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Custodian whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Custodian whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Custodian whereOrganizationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Custodian wherePosition($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Custodian whereUpdatedAt($value)
 */
	class Custodian extends \Eloquent {}
}

namespace App\Models\Funds{
/**
 * App\Models\Funds\FundAccount
 *
 * @property int $id
 * @property int $organization_id
 * @property string $code
 * @property int $custodian_id
 * @property int $currency_id
 * @property string $category
 * @property string $purpose
 * @property string|null $label
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Funds\FundBalance> $balances
 * @property-read int|null $balances_count
 * @property-read \App\Models\Currency|null $currency
 * @property-read \App\Models\Funds\Custodian|null $custodian
 * @property-read mixed $beginning_entry
 * @property-read mixed $current_balance
 * @property-read mixed $latest_entry
 * @property-read \App\Models\Organization|null $organization
 * @method static \Illuminate\Database\Eloquent\Builder|FundAccount dateBalance($date)
 * @method static \Database\Factories\Funds\FundAccountFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|FundAccount newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|FundAccount newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|FundAccount organizationWide()
 * @method static \Illuminate\Database\Eloquent\Builder|FundAccount query()
 * @method static \Illuminate\Database\Eloquent\Builder|FundAccount search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|FundAccount searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|FundAccount sortable($defaultParameters = null)
 * @method static \Illuminate\Database\Eloquent\Builder|FundAccount whereCategory($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FundAccount whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FundAccount whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FundAccount whereCurrencyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FundAccount whereCustodianId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FundAccount whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FundAccount whereLabel($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FundAccount whereOrganizationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FundAccount wherePurpose($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FundAccount whereUpdatedAt($value)
 */
	class FundAccount extends \Eloquent {}
}

namespace App\Models\Funds{
/**
 * App\Models\Funds\FundBalance
 *
 * @property int $id
 * @property int $organization_id
 * @property string $code
 * @property int $fund_account_id
 * @property string $date
 * @property string $balance
 * @property string $status
 * @property string|null $remarks
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Funds\FundAccount $fundAccount
 * @method static \Illuminate\Database\Eloquent\Builder|FundBalance accountWide($accountId)
 * @method static \Illuminate\Database\Eloquent\Builder|FundBalance beginning()
 * @method static \Illuminate\Database\Eloquent\Builder|FundBalance confirmed()
 * @method static \Illuminate\Database\Eloquent\Builder|FundBalance confirmedToday()
 * @method static \Illuminate\Database\Eloquent\Builder|FundBalance dateWide($date)
 * @method static \Illuminate\Database\Eloquent\Builder|FundBalance newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|FundBalance newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|FundBalance organizationWide()
 * @method static \Illuminate\Database\Eloquent\Builder|FundBalance query()
 * @method static \Illuminate\Database\Eloquent\Builder|FundBalance running()
 * @method static \Illuminate\Database\Eloquent\Builder|FundBalance search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|FundBalance searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|FundBalance sortable($defaultParameters = null)
 * @method static \Illuminate\Database\Eloquent\Builder|FundBalance todate()
 * @method static \Illuminate\Database\Eloquent\Builder|FundBalance whereBalance($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FundBalance whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FundBalance whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FundBalance whereDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FundBalance whereFundAccountId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FundBalance whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FundBalance whereOrganizationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FundBalance whereRemarks($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FundBalance whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FundBalance whereUpdatedAt($value)
 */
	class FundBalance extends \Eloquent {}
}

namespace App\Models\Funds{
/**
 * App\Models\Funds\FundStatement
 *
 * @property int $id
 * @property string $date
 * @property string|null $ref
 * @property string|null $description
 * @property string|null $remarks
 * @property int $fund_account_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\MediaFile> $attachments
 * @property-read int|null $attachments_count
 * @property-read \App\Models\Funds\FundAccount $fundAccount
 * @method static \Illuminate\Database\Eloquent\Builder|FundStatement accountWide($acctId)
 * @method static \Illuminate\Database\Eloquent\Builder|FundStatement dateWide($date)
 * @method static \Illuminate\Database\Eloquent\Builder|FundStatement newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|FundStatement newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|FundStatement query()
 * @method static \Illuminate\Database\Eloquent\Builder|FundStatement todate()
 * @method static \Illuminate\Database\Eloquent\Builder|FundStatement whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FundStatement whereDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FundStatement whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FundStatement whereFundAccountId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FundStatement whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FundStatement whereRef($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FundStatement whereRemarks($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FundStatement whereUpdatedAt($value)
 */
	class FundStatement extends \Eloquent {}
}

namespace App\Models\Funds{
/**
 * App\Models\Funds\FundTransaction
 *
 * @property int $id
 * @property int $organization_id
 * @property string $code
 * @property \Illuminate\Support\Carbon $date
 * @property string $desc
 * @property string|null $withdrawal
 * @property string|null $deposit
 * @property string|null $vat_input
 * @property string|null $vat_output
 * @property string $balance
 * @property string|null $reference
 * @property string|null $remarks
 * @property string|null $source_doc
 * @property int $fund_account_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\MediaFile> $attachments
 * @property-read int|null $attachments_count
 * @property-read \App\Models\Funds\FundAccount $fundAccount
 * @property-read mixed $formatted_date
 * @property-read mixed $uuid
 * @property-read \App\Models\Organization|null $organization
 * @method static \Illuminate\Database\Eloquent\Builder|FundTransaction accountWide($acctId)
 * @method static \Database\Factories\Funds\FundTransactionFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|FundTransaction fund($accountId)
 * @method static \Illuminate\Database\Eloquent\Builder|FundTransaction newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|FundTransaction newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|FundTransaction organizationWide()
 * @method static \Illuminate\Database\Eloquent\Builder|FundTransaction query()
 * @method static \Illuminate\Database\Eloquent\Builder|FundTransaction search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|FundTransaction searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|FundTransaction sortable($defaultParameters = null)
 * @method static \Illuminate\Database\Eloquent\Builder|FundTransaction todate($date)
 * @method static \Illuminate\Database\Eloquent\Builder|FundTransaction whereBalance($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FundTransaction whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FundTransaction whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FundTransaction whereDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FundTransaction whereDeposit($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FundTransaction whereDesc($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FundTransaction whereFundAccountId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FundTransaction whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FundTransaction whereOrganizationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FundTransaction whereReference($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FundTransaction whereRemarks($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FundTransaction whereSourceDoc($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FundTransaction whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FundTransaction whereVatInput($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FundTransaction whereVatOutput($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FundTransaction whereWithdrawal($value)
 */
	class FundTransaction extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Industry
 *
 * @property int $id
 * @property int|null $parent_id
 * @property string $name
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, Industry> $children
 * @property-read int|null $children_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Organization> $organizations
 * @property-read int|null $organizations_count
 * @property-read Industry|null $parent
 * @method static \Illuminate\Database\Eloquent\Builder|Industry newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Industry newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Industry query()
 * @method static \Illuminate\Database\Eloquent\Builder|Industry search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|Industry searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|Industry whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Industry whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Industry whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Industry whereParentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Industry whereUpdatedAt($value)
 */
	class Industry extends \Eloquent {}
}

namespace App\Models\Inflows{
/**
 * App\Models\Inflows\AcknowledgementReceipt
 *
 * @property int $id
 * @property string $code
 * @property int $organization_id
 * @property string $received_from
 * @property string $amount
 * @property int|null $bank_id
 * @property string|null $branch
 * @property string|null $reference
 * @property string|null $terms
 * @property string $purpose
 * @property string $receiver
 * @property string|null $receiver_position
 * @property \Illuminate\Support\Carbon $received_date
 * @property \Illuminate\Support\Carbon|null $uploaded_date
 * @property string|null $uuid
 * @property string|null $attachment
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\MediaFile> $attachments
 * @property-read int|null $attachments_count
 * @property-read \App\Models\Bank|null $bank
 * @property-read \App\Models\Organization|null $organization
 * @method static \Database\Factories\Inflows\AcknowledgementReceiptFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|AcknowledgementReceipt newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AcknowledgementReceipt newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AcknowledgementReceipt onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|AcknowledgementReceipt organizationWide()
 * @method static \Illuminate\Database\Eloquent\Builder|AcknowledgementReceipt query()
 * @method static \Illuminate\Database\Eloquent\Builder|AcknowledgementReceipt search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|AcknowledgementReceipt searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|AcknowledgementReceipt sortable($defaultParameters = null)
 * @method static \Illuminate\Database\Eloquent\Builder|AcknowledgementReceipt whereAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AcknowledgementReceipt whereAttachment($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AcknowledgementReceipt whereBankId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AcknowledgementReceipt whereBranch($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AcknowledgementReceipt whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AcknowledgementReceipt whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AcknowledgementReceipt whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AcknowledgementReceipt whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AcknowledgementReceipt whereOrganizationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AcknowledgementReceipt wherePurpose($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AcknowledgementReceipt whereReceivedDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AcknowledgementReceipt whereReceivedFrom($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AcknowledgementReceipt whereReceiver($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AcknowledgementReceipt whereReceiverPosition($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AcknowledgementReceipt whereReference($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AcknowledgementReceipt whereTerms($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AcknowledgementReceipt whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AcknowledgementReceipt whereUploadedDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AcknowledgementReceipt whereUuid($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AcknowledgementReceipt withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|AcknowledgementReceipt withoutTrashed()
 */
	class AcknowledgementReceipt extends \Eloquent {}
}

namespace App\Models\Inflows{
/**
 * App\Models\Inflows\CollectionHistory
 *
 * @property int $id
 * @property int $invoice_id
 * @property string $date
 * @property string $amount
 * @property string $reference
 * @property string|null $remarks
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\MediaFile> $attachments
 * @property-read int|null $attachments_count
 * @property-read \App\Models\Inflows\Invoice $invoice
 * @method static \Illuminate\Database\Eloquent\Builder|CollectionHistory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CollectionHistory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CollectionHistory query()
 * @method static \Illuminate\Database\Eloquent\Builder|CollectionHistory whereAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CollectionHistory whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CollectionHistory whereDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CollectionHistory whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CollectionHistory whereInvoiceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CollectionHistory whereReference($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CollectionHistory whereRemarks($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CollectionHistory whereUpdatedAt($value)
 */
	class CollectionHistory extends \Eloquent {}
}

namespace App\Models\Inflows{
/**
 * App\Models\Inflows\Downpayment
 *
 * @property int $id
 * @property int $invoice_id
 * @property string $description
 * @property string $amount
 * @property string $amt_percentage
 * @property string|null $wth
 * @property string|null $wth_rate
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Inflows\Invoice $invoice
 * @method static \Illuminate\Database\Eloquent\Builder|Downpayment newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Downpayment newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Downpayment query()
 * @method static \Illuminate\Database\Eloquent\Builder|Downpayment whereAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Downpayment whereAmtPercentage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Downpayment whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Downpayment whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Downpayment whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Downpayment whereInvoiceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Downpayment whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Downpayment whereWth($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Downpayment whereWthRate($value)
 */
	class Downpayment extends \Eloquent {}
}

namespace App\Models\Inflows{
/**
 * App\Models\Inflows\Invoice
 *
 * @property int $id
 * @property string $code
 * @property int $organization_id
 * @property int $customer_id
 * @property int|null $sales_order_id
 * @property int|null $project_id
 * @property int|null $tax_code_id
 * @property int $creator_id
 * @property \Illuminate\Support\Carbon $inv_date
 * @property string $due_date
 * @property string|null $reference
 * @property string $exvat
 * @property string $vatable
 * @property string $vatz
 * @property string $vatx
 * @property string $ptd
 * @property string $balance
 * @property string $subtotal
 * @property string $vat
 * @property string $total
 * @property string $ewt
 * @property string $subtotal_sales
 * @property string $total_lewt
 * @property string $category
 * @property string $collection_status
 * @property string|null $public_notes
 * @property string|null $private_notes
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\TaxCode|null $TaxCode
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\MediaFile> $attachments
 * @property-read int|null $attachments_count
 * @property-read \App\Models\Customer|null $customer
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Inflows\Downpayment> $downpayments
 * @property-read int|null $downpayments_count
 * @property-read mixed $ewt_uuid
 * @property-read mixed $uuid
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Inflows\CollectionHistory> $histories
 * @property-read int|null $histories_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Inflows\InvoiceItem> $invoiceItems
 * @property-read int|null $invoice_items_count
 * @property-read \App\Models\Organization|null $organization
 * @property-read \App\Models\Project|null $project
 * @property-read \App\Models\Inflows\SalesOrder|null $salesOrder
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\StatusFlag> $statusFlags
 * @property-read int|null $status_flags_count
 * @method static \Database\Factories\Inflows\InvoiceFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|Invoice newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Invoice newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Invoice onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|Invoice organizationWide()
 * @method static \Illuminate\Database\Eloquent\Builder|Invoice query()
 * @method static \Illuminate\Database\Eloquent\Builder|Invoice search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|Invoice searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|Invoice sortable($defaultParameters = null)
 * @method static \Illuminate\Database\Eloquent\Builder|Invoice whereBalance($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Invoice whereCategory($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Invoice whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Invoice whereCollectionStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Invoice whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Invoice whereCreatorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Invoice whereCustomerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Invoice whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Invoice whereDueDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Invoice whereEwt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Invoice whereExvat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Invoice whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Invoice whereInvDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Invoice whereOrganizationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Invoice wherePrivateNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Invoice whereProjectId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Invoice wherePtd($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Invoice wherePublicNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Invoice whereReference($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Invoice whereSalesOrderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Invoice whereSubtotal($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Invoice whereSubtotalSales($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Invoice whereTaxCodeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Invoice whereTotal($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Invoice whereTotalLewt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Invoice whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Invoice whereVat($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Invoice whereVatable($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Invoice whereVatx($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Invoice whereVatz($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Invoice withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|Invoice withoutTrashed()
 */
	class Invoice extends \Eloquent {}
}

namespace App\Models\Inflows{
/**
 * App\Models\Inflows\InvoiceItem
 *
 * @property int $id
 * @property int $invoice_id
 * @property string|null $item
 * @property string|null $description
 * @property string|null $unit_cost
 * @property int|null $service_item_id
 * @property int|null $invoice_period_id
 * @property string $vat_type
 * @property string|null $notes
 * @property string $qty
 * @property string|null $subtotal
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\Inflows\Invoice $invoice
 * @property-read \App\Models\Inflows\InvoicePeriod|null $invoicePeriod
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Inflows\ItemBreakdown> $itemBreakdowns
 * @property-read int|null $item_breakdowns_count
 * @property-read \App\Models\Inflows\ServiceItem|null $serviceItem
 * @method static \Illuminate\Database\Eloquent\Builder|InvoiceItem newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|InvoiceItem newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|InvoiceItem onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|InvoiceItem query()
 * @method static \Illuminate\Database\Eloquent\Builder|InvoiceItem search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|InvoiceItem searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|InvoiceItem whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InvoiceItem whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InvoiceItem whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InvoiceItem whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InvoiceItem whereInvoiceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InvoiceItem whereInvoicePeriodId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InvoiceItem whereItem($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InvoiceItem whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InvoiceItem whereQty($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InvoiceItem whereServiceItemId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InvoiceItem whereSubtotal($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InvoiceItem whereUnitCost($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InvoiceItem whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InvoiceItem whereVatType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InvoiceItem withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|InvoiceItem withoutTrashed()
 */
	class InvoiceItem extends \Eloquent {}
}

namespace App\Models\Inflows{
/**
 * App\Models\Inflows\InvoicePeriod
 *
 * @property int $id
 * @property string $name
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Inflows\InvoiceItem> $invoiceItems
 * @property-read int|null $invoice_items_count
 * @method static \Illuminate\Database\Eloquent\Builder|InvoicePeriod newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|InvoicePeriod newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|InvoicePeriod query()
 * @method static \Illuminate\Database\Eloquent\Builder|InvoicePeriod search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|InvoicePeriod searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|InvoicePeriod whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InvoicePeriod whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InvoicePeriod whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|InvoicePeriod whereUpdatedAt($value)
 */
	class InvoicePeriod extends \Eloquent {}
}

namespace App\Models\Inflows{
/**
 * App\Models\Inflows\ItemBreakdown
 *
 * @property int $id
 * @property int $invoice_item_id
 * @property string $description
 * @property string $qty
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Inflows\InvoiceItem $invoiceItem
 * @method static \Illuminate\Database\Eloquent\Builder|ItemBreakdown newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ItemBreakdown newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ItemBreakdown query()
 * @method static \Illuminate\Database\Eloquent\Builder|ItemBreakdown search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|ItemBreakdown searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|ItemBreakdown whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ItemBreakdown whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ItemBreakdown whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ItemBreakdown whereInvoiceItemId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ItemBreakdown whereQty($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ItemBreakdown whereUpdatedAt($value)
 */
	class ItemBreakdown extends \Eloquent {}
}

namespace App\Models\Inflows{
/**
 * App\Models\Inflows\OtherInflow
 *
 * @property int $id
 * @property int $organization_id
 * @property int $customer_id
 * @property string $code
 * @property string $description
 * @property string $total_expected_amt
 * @property string $status
 * @property string|null $expected_date
 * @property string|null $start_date
 * @property string|null $end_date
 * @property string $frequency
 * @property \Illuminate\Support\Carbon|null $received_date
 * @property string|null $notes
 * @property int $project_id
 * @property int $creator_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\User|null $creator
 * @property-read \App\Models\Customer $customer
 * @property-read mixed $formatted_exp_date
 * @property-read mixed $formatted_rec_date
 * @property-read mixed $formatted_rng_date
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Inflows\OtherInflowItem> $items
 * @property-read int|null $items_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\MediaFile> $mediaFiles
 * @property-read int|null $media_files_count
 * @property-read \App\Models\Organization|null $organization
 * @property-read \App\Models\Project|null $project
 * @method static \Database\Factories\Inflows\OtherInflowFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|OtherInflow newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|OtherInflow newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|OtherInflow onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|OtherInflow organizationWide()
 * @method static \Illuminate\Database\Eloquent\Builder|OtherInflow query()
 * @method static \Illuminate\Database\Eloquent\Builder|OtherInflow search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|OtherInflow searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|OtherInflow sortable($defaultParameters = null)
 * @method static \Illuminate\Database\Eloquent\Builder|OtherInflow whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OtherInflow whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OtherInflow whereCreatorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OtherInflow whereCustomerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OtherInflow whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OtherInflow whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OtherInflow whereEndDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OtherInflow whereExpectedDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OtherInflow whereFrequency($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OtherInflow whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OtherInflow whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OtherInflow whereOrganizationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OtherInflow whereProjectId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OtherInflow whereReceivedDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OtherInflow whereStartDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OtherInflow whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OtherInflow whereTotalExpectedAmt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OtherInflow whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OtherInflow withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|OtherInflow withoutTrashed()
 */
	class OtherInflow extends \Eloquent {}
}

namespace App\Models\Inflows{
/**
 * App\Models\Inflows\OtherInflowItem
 *
 * @property int $id
 * @property int $organization_id
 * @property int $other_inflow_id
 * @property string $code
 * @property string|null $ref_no
 * @property string $inflow_item
 * @property string $expected_amt
 * @property string|null $notes
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\Inflows\OtherInflow|null $inflow
 * @property-read \App\Models\Organization|null $organization
 * @method static \Illuminate\Database\Eloquent\Builder|OtherInflowItem newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|OtherInflowItem newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|OtherInflowItem onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|OtherInflowItem organizationWide()
 * @method static \Illuminate\Database\Eloquent\Builder|OtherInflowItem query()
 * @method static \Illuminate\Database\Eloquent\Builder|OtherInflowItem whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OtherInflowItem whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OtherInflowItem whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OtherInflowItem whereExpectedAmt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OtherInflowItem whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OtherInflowItem whereInflowItem($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OtherInflowItem whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OtherInflowItem whereOrganizationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OtherInflowItem whereOtherInflowId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OtherInflowItem whereRefNo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OtherInflowItem whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OtherInflowItem withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|OtherInflowItem withoutTrashed()
 */
	class OtherInflowItem extends \Eloquent {}
}

namespace App\Models\Inflows{
/**
 * App\Models\Inflows\SalesOrder
 *
 * @property int $id
 * @property int $organization_id
 * @property string $code
 * @property \Illuminate\Support\Carbon $date
 * @property string $amount
 * @property int $customer_id
 * @property \Illuminate\Support\Carbon|null $uploaded_date
 * @property string|null $uuid
 * @property string|null $attachment
 * @property string $category
 * @property int $creator_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\MediaFile> $attachments
 * @property-read int|null $attachments_count
 * @property-read \App\Models\Customer $customer
 * @property-read \App\Models\Inflows\Invoice|null $invoice
 * @property-read \App\Models\Organization|null $organization
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Inflows\SalesOrderItem> $salesOrderItems
 * @property-read int|null $sales_order_items_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\StatusFlag> $statusFlags
 * @property-read int|null $status_flags_count
 * @method static \Database\Factories\Inflows\SalesOrderFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|SalesOrder newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|SalesOrder newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|SalesOrder onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|SalesOrder organizationWide()
 * @method static \Illuminate\Database\Eloquent\Builder|SalesOrder query()
 * @method static \Illuminate\Database\Eloquent\Builder|SalesOrder search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|SalesOrder searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|SalesOrder sortable($defaultParameters = null)
 * @method static \Illuminate\Database\Eloquent\Builder|SalesOrder whereAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SalesOrder whereAttachment($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SalesOrder whereCategory($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SalesOrder whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SalesOrder whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SalesOrder whereCreatorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SalesOrder whereCustomerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SalesOrder whereDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SalesOrder whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SalesOrder whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SalesOrder whereOrganizationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SalesOrder whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SalesOrder whereUploadedDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SalesOrder whereUuid($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SalesOrder withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|SalesOrder withoutTrashed()
 */
	class SalesOrder extends \Eloquent {}
}

namespace App\Models\Inflows{
/**
 * App\Models\Inflows\SalesOrderItem
 *
 * @property int $id
 * @property int $sales_order_id
 * @property string $item
 * @property string|null $description
 * @property string $qty
 * @property string|null $unit_type
 * @property string|null $unit_cost
 * @property string|null $amount
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\Inflows\SalesOrder $salesOrder
 * @method static \Illuminate\Database\Eloquent\Builder|SalesOrderItem newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|SalesOrderItem newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|SalesOrderItem onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|SalesOrderItem query()
 * @method static \Illuminate\Database\Eloquent\Builder|SalesOrderItem search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|SalesOrderItem searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|SalesOrderItem whereAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SalesOrderItem whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SalesOrderItem whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SalesOrderItem whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SalesOrderItem whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SalesOrderItem whereItem($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SalesOrderItem whereQty($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SalesOrderItem whereSalesOrderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SalesOrderItem whereUnitCost($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SalesOrderItem whereUnitType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SalesOrderItem whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SalesOrderItem withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|SalesOrderItem withoutTrashed()
 */
	class SalesOrderItem extends \Eloquent {}
}

namespace App\Models\Inflows{
/**
 * App\Models\Inflows\ServiceItem
 *
 * @property int $id
 * @property int $organization_id
 * @property string $name
 * @property string $amount
 * @property string $kind
 * @property string $vat_type
 * @property string|null $description
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Inflows\InvoiceItem> $invoiceItems
 * @property-read int|null $invoice_items_count
 * @property-read \App\Models\Organization|null $organization
 * @method static \Illuminate\Database\Eloquent\Builder|ServiceItem exVat()
 * @method static \Database\Factories\Inflows\ServiceItemFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|ServiceItem incVat()
 * @method static \Illuminate\Database\Eloquent\Builder|ServiceItem newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ServiceItem newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ServiceItem organizationWide()
 * @method static \Illuminate\Database\Eloquent\Builder|ServiceItem query()
 * @method static \Illuminate\Database\Eloquent\Builder|ServiceItem search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|ServiceItem searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|ServiceItem vatable()
 * @method static \Illuminate\Database\Eloquent\Builder|ServiceItem vatx()
 * @method static \Illuminate\Database\Eloquent\Builder|ServiceItem vatz()
 * @method static \Illuminate\Database\Eloquent\Builder|ServiceItem whereAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ServiceItem whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ServiceItem whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ServiceItem whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ServiceItem whereKind($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ServiceItem whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ServiceItem whereOrganizationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ServiceItem whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ServiceItem whereVatType($value)
 */
	class ServiceItem extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Invitation
 *
 * @property int $id
 * @property string $first_name
 * @property string $last_name
 * @property string $email
 * @property string|null $position
 * @property string $token
 * @property string $roles
 * @property string $organizations
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Activitylog\Models\Activity> $activities
 * @property-read int|null $activities_count
 * @property-read mixed $full_name
 * @method static \Database\Factories\InvitationFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|Invitation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Invitation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Invitation organizationWide()
 * @method static \Illuminate\Database\Eloquent\Builder|Invitation query()
 * @method static \Illuminate\Database\Eloquent\Builder|Invitation search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|Invitation searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|Invitation whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Invitation whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Invitation whereFirstName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Invitation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Invitation whereLastName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Invitation whereOrganizations($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Invitation wherePosition($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Invitation whereRoles($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Invitation whereToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Invitation whereUpdatedAt($value)
 */
	class Invitation extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\MediaFile
 *
 * @property int $id
 * @property string $uuid
 * @property string $name
 * @property string|null $mediable_type
 * @property int|null $mediable_id
 * @property string|null $attachment
 * @property string|null $remarks
 * @property string|null $type
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent $mediable
 * @method static \Illuminate\Database\Eloquent\Builder|MediaFile newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MediaFile newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|MediaFile query()
 * @method static \Illuminate\Database\Eloquent\Builder|MediaFile search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|MediaFile searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|MediaFile whereAttachment($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MediaFile whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MediaFile whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MediaFile whereMediableId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MediaFile whereMediableType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MediaFile whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MediaFile whereRemarks($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MediaFile whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MediaFile whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|MediaFile whereUuid($value)
 */
	class MediaFile extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Module
 *
 * @property int $id
 * @property string $name
 * @property string|null $type
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Perspective> $perspectives
 * @property-read int|null $perspectives_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Verb> $verbs
 * @property-read int|null $verbs_count
 * @method static \Database\Factories\ModuleFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|Module newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Module newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Module query()
 * @method static \Illuminate\Database\Eloquent\Builder|Module search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|Module searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|Module whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Module whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Module whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Module whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Module whereUpdatedAt($value)
 */
	class Module extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\OrgProfile
 *
 * @property int $id
 * @property int $organization_id
 * @property string|null $tin
 * @property string|null $website
 * @property string|null $email
 * @property string|null $telephone
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Organization $parent
 * @method static \Illuminate\Database\Eloquent\Builder|OrgProfile newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|OrgProfile newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|OrgProfile query()
 * @method static \Illuminate\Database\Eloquent\Builder|OrgProfile whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OrgProfile whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OrgProfile whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OrgProfile whereOrganizationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OrgProfile whereTelephone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OrgProfile whereTin($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OrgProfile whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|OrgProfile whereWebsite($value)
 */
	class OrgProfile extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Organization
 *
 * @property int $id
 * @property int|null $industry_id
 * @property int|null $currency_id
 * @property int|null $other_currency_id
 * @property string $code
 * @property string $name
 * @property string|null $uuid
 * @property string|null $logo
 * @property string|null $icon_logo
 * @property int|null $parent_id
 * @property string $type
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Address> $addresses
 * @property-read int|null $addresses_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, Organization> $children
 * @property-read int|null $children_count
 * @property-read mixed $primary_address
 * @property-read mixed $primary
 * @property-read \App\Models\Industry|null $industry
 * @property-read Organization|null $parent
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Platform> $platforms
 * @property-read int|null $platforms_count
 * @property-read \App\Models\OrgProfile|null $profile
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $users
 * @property-read int|null $users_count
 * @method static \Database\Factories\OrganizationFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|Organization newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Organization newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Organization onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|Organization query()
 * @method static \Illuminate\Database\Eloquent\Builder|Organization search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|Organization searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|Organization whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Organization whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Organization whereCurrencyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Organization whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Organization whereIconLogo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Organization whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Organization whereIndustryId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Organization whereLogo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Organization whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Organization whereOtherCurrencyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Organization whereParentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Organization whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Organization whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Organization whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Organization whereUuid($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Organization withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|Organization withoutTrashed()
 */
	class Organization extends \Eloquent {}
}

namespace App\Models\Outflows{
/**
 * App\Models\Outflows\AllocationItem
 *
 * @property int $id
 * @property int $organization_id
 * @property int $budget_allocation_id
 * @property string $code
 * @property string|null $ref_no
 * @property string|null $allocation_item
 * @property string $approx_amt
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\Outflows\BudgetAllocation $budgetAllocation
 * @property-read \App\Models\Organization $organization
 * @method static \Illuminate\Database\Eloquent\Builder|AllocationItem newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AllocationItem newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|AllocationItem onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|AllocationItem organizationWide()
 * @method static \Illuminate\Database\Eloquent\Builder|AllocationItem query()
 * @method static \Illuminate\Database\Eloquent\Builder|AllocationItem whereAllocationItem($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AllocationItem whereApproxAmt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AllocationItem whereBudgetAllocationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AllocationItem whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AllocationItem whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AllocationItem whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AllocationItem whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AllocationItem whereOrganizationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AllocationItem whereRefNo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AllocationItem whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|AllocationItem withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|AllocationItem withoutTrashed()
 */
	class AllocationItem extends \Eloquent {}
}

namespace App\Models\Outflows{
/**
 * App\Models\Outflows\BudgetAllocation
 *
 * @property int $id
 * @property int $organization_id
 * @property int $creator_id
 * @property int|null $project_id
 * @property int $payee_id
 * @property string $code
 * @property string|null $requestor
 * @property string|null $purpose
 * @property string $request_date
 * @property string $total_amt
 * @property string $status
 * @property string|null $approx_date
 * @property string|null $start_date
 * @property string|null $end_date
 * @property string $frequency
 * @property string|null $processed_date
 * @property string|null $notes
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Outflows\AllocationItem> $allocationItems
 * @property-read int|null $allocation_items_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\MediaFile> $attachments
 * @property-read int|null $attachments_count
 * @property-read \App\Models\User|null $creator
 * @property-read mixed $uuid
 * @property-read \App\Models\Organization $organization
 * @property-read \App\Models\Vendor|null $payee
 * @property-read \App\Models\Project|null $project
 * @method static \Illuminate\Database\Eloquent\Builder|BudgetAllocation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BudgetAllocation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|BudgetAllocation onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|BudgetAllocation organizationWide()
 * @method static \Illuminate\Database\Eloquent\Builder|BudgetAllocation query()
 * @method static \Illuminate\Database\Eloquent\Builder|BudgetAllocation search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|BudgetAllocation searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|BudgetAllocation sortable($defaultParameters = null)
 * @method static \Illuminate\Database\Eloquent\Builder|BudgetAllocation whereApproxDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BudgetAllocation whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BudgetAllocation whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BudgetAllocation whereCreatorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BudgetAllocation whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BudgetAllocation whereEndDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BudgetAllocation whereFrequency($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BudgetAllocation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BudgetAllocation whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BudgetAllocation whereOrganizationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BudgetAllocation wherePayeeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BudgetAllocation whereProcessedDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BudgetAllocation whereProjectId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BudgetAllocation wherePurpose($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BudgetAllocation whereRequestDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BudgetAllocation whereRequestor($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BudgetAllocation whereStartDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BudgetAllocation whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BudgetAllocation whereTotalAmt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BudgetAllocation whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|BudgetAllocation withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|BudgetAllocation withoutTrashed()
 */
	class BudgetAllocation extends \Eloquent {}
}

namespace App\Models\Outflows{
/**
 * App\Models\Outflows\CashAdvance
 *
 * @property int $id
 * @property int $organization_id
 * @property int|null $payment_request_id
 * @property int $creator_id
 * @property string $status
 * @property int|null $project_id
 * @property string $budget_amt
 * @property string $actual_amt
 * @property string|null $purpose
 * @property string $code
 * @property string $requestor
 * @property string|null $request_date
 * @property \Illuminate\Support\Carbon|null $drafted_date
 * @property \Illuminate\Support\Carbon|null $submitted_date
 * @property \Illuminate\Support\Carbon|null $uploaded_date
 * @property \Illuminate\Support\Carbon|null $approved_date
 * @property string|null $variance
 * @property string|null $variance_value
 * @property string|null $approved_by
 * @property string|null $released_by
 * @property string|null $validated_by
 * @property string|null $liquidated_by
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\MediaFile> $attachments
 * @property-read int|null $attachments_count
 * @property-read \App\Models\Outflows\CashReturn|null $cashReturn
 * @property-read \App\Models\User|null $creator
 * @property-read mixed $cash_advance_entry
 * @property-read mixed $uuid
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Outflows\Liquidation> $liquidations
 * @property-read int|null $liquidations_count
 * @property-read \App\Models\Organization $organization
 * @property-read \App\Models\Outflows\PaymentRequest|null $paymentRequest
 * @property-read \App\Models\Outflows\Reimbursement|null $reimbursement
 * @method static \Illuminate\Database\Eloquent\Builder|CashAdvance newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CashAdvance newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CashAdvance onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|CashAdvance organizationWide()
 * @method static \Illuminate\Database\Eloquent\Builder|CashAdvance query()
 * @method static \Illuminate\Database\Eloquent\Builder|CashAdvance search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|CashAdvance searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|CashAdvance sortable($defaultParameters = null)
 * @method static \Illuminate\Database\Eloquent\Builder|CashAdvance whereActualAmt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashAdvance whereApprovedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashAdvance whereApprovedDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashAdvance whereBudgetAmt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashAdvance whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashAdvance whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashAdvance whereCreatorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashAdvance whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashAdvance whereDraftedDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashAdvance whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashAdvance whereLiquidatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashAdvance whereOrganizationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashAdvance wherePaymentRequestId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashAdvance whereProjectId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashAdvance wherePurpose($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashAdvance whereReleasedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashAdvance whereRequestDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashAdvance whereRequestor($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashAdvance whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashAdvance whereSubmittedDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashAdvance whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashAdvance whereUploadedDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashAdvance whereValidatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashAdvance whereVariance($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashAdvance whereVarianceValue($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashAdvance withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|CashAdvance withoutTrashed()
 */
	class CashAdvance extends \Eloquent {}
}

namespace App\Models\Outflows{
/**
 * App\Models\Outflows\CashItem
 *
 * @property int $id
 * @property int $organization_id
 * @property int $cash_voucher_id
 * @property string $name
 * @property string $amt
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property-read \App\Models\Outflows\CashVoucher|null $cashVoucher
 * @method static \Illuminate\Database\Eloquent\Builder|CashItem newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CashItem newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CashItem organizationWide()
 * @method static \Illuminate\Database\Eloquent\Builder|CashItem query()
 * @method static \Illuminate\Database\Eloquent\Builder|CashItem search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|CashItem searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|CashItem whereAmt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashItem whereCashVoucherId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashItem whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashItem whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashItem whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashItem whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashItem whereOrganizationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashItem whereUpdatedAt($value)
 */
	class CashItem extends \Eloquent {}
}

namespace App\Models\Outflows{
/**
 * App\Models\Outflows\CashReturn
 *
 * @property int $id
 * @property string $code
 * @property int $cash_advance_id
 * @property string $cash_returned
 * @property string $received_by
 * @property \Illuminate\Support\Carbon $returned_date
 * @property string|null $variance
 * @property string|null $variance_value
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Outflows\CashAdvance $cashAdvance
 * @method static \Illuminate\Database\Eloquent\Builder|CashReturn newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CashReturn newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CashReturn query()
 * @method static \Illuminate\Database\Eloquent\Builder|CashReturn search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|CashReturn searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|CashReturn whereCashAdvanceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashReturn whereCashReturned($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashReturn whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashReturn whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashReturn whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashReturn whereReceivedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashReturn whereReturnedDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashReturn whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashReturn whereVariance($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashReturn whereVarianceValue($value)
 */
	class CashReturn extends \Eloquent {}
}

namespace App\Models\Outflows{
/**
 * App\Models\Outflows\CashVoucher
 *
 * @property int $id
 * @property string $code
 * @property string $date
 * @property string $status
 * @property string|null $address
 * @property int|null $payment_request_id
 * @property int $organization_id
 * @property int $payee_id
 * @property string $total_amt
 * @property string|null $receiver
 * @property int $creator_id
 * @property \Illuminate\Support\Carbon|null $drafted_date
 * @property \Illuminate\Support\Carbon|null $submitted_date
 * @property \Illuminate\Support\Carbon|null $uploaded_date
 * @property \Illuminate\Support\Carbon|null $approved_date
 * @property string|null $review_notes
 * @property string|null $uuid
 * @property string|null $attachment
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\MediaFile> $attachments
 * @property-read int|null $attachments_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Outflows\CashItem> $cashItems
 * @property-read int|null $cash_items_count
 * @property-read \App\Models\User|null $creator
 * @property-read mixed $voucher_detail
 * @property-read mixed $voucher_entry
 * @property-read \App\Models\Organization $organization
 * @property-read \App\Models\Vendor|null $payee
 * @property-read \App\Models\Outflows\PaymentRequest|null $paymentRequest
 * @method static \Illuminate\Database\Eloquent\Builder|CashVoucher newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CashVoucher newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CashVoucher onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|CashVoucher organizationWide()
 * @method static \Illuminate\Database\Eloquent\Builder|CashVoucher query()
 * @method static \Illuminate\Database\Eloquent\Builder|CashVoucher search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|CashVoucher searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|CashVoucher whereAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashVoucher whereApprovedDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashVoucher whereAttachment($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashVoucher whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashVoucher whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashVoucher whereCreatorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashVoucher whereDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashVoucher whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashVoucher whereDraftedDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashVoucher whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashVoucher whereOrganizationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashVoucher wherePayeeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashVoucher wherePaymentRequestId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashVoucher whereReceiver($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashVoucher whereReviewNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashVoucher whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashVoucher whereSubmittedDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashVoucher whereTotalAmt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashVoucher whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashVoucher whereUploadedDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashVoucher whereUuid($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CashVoucher withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|CashVoucher withoutTrashed()
 */
	class CashVoucher extends \Eloquent {}
}

namespace App\Models\Outflows{
/**
 * App\Models\Outflows\CheckItem
 *
 * @property int $id
 * @property int $organization_id
 * @property int $check_voucher_id
 * @property string $name
 * @property string $amt
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property-read \App\Models\Outflows\CheckVoucher|null $checkVoucher
 * @method static \Illuminate\Database\Eloquent\Builder|CheckItem newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CheckItem newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CheckItem organizationWide()
 * @method static \Illuminate\Database\Eloquent\Builder|CheckItem query()
 * @method static \Illuminate\Database\Eloquent\Builder|CheckItem search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|CheckItem searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|CheckItem whereAmt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CheckItem whereCheckVoucherId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CheckItem whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CheckItem whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CheckItem whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CheckItem whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CheckItem whereOrganizationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CheckItem whereUpdatedAt($value)
 */
	class CheckItem extends \Eloquent {}
}

namespace App\Models\Outflows{
/**
 * App\Models\Outflows\CheckVoucher
 *
 * @property int $id
 * @property int|null $payment_request_id
 * @property int $organization_id
 * @property string $code
 * @property \Illuminate\Support\Carbon $date
 * @property int $payee_id
 * @property int $bank_id
 * @property string $check_num
 * @property \Illuminate\Support\Carbon|null $check_date
 * @property string $total_amt
 * @property string|null $total_debit
 * @property string|null $total_credit
 * @property string|null $receiver
 * @property string|null $prep
 * @property string|null $certifier
 * @property string $status
 * @property int $creator_id
 * @property \Illuminate\Support\Carbon|null $drafted_date
 * @property \Illuminate\Support\Carbon|null $submitted_date
 * @property \Illuminate\Support\Carbon|null $uploaded_date
 * @property \Illuminate\Support\Carbon|null $approved_date
 * @property string|null $review_notes
 * @property string|null $uuid
 * @property string|null $attachment
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\MediaFile> $attachments
 * @property-read int|null $attachments_count
 * @property-read \App\Models\Bank|null $bank
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Outflows\CheckItem> $checkItems
 * @property-read int|null $check_items_count
 * @property-read \App\Models\User|null $creator
 * @property-read mixed $voucher_detail
 * @property-read mixed $voucher_entry
 * @property-read \App\Models\Organization $organization
 * @property-read \App\Models\Vendor|null $payee
 * @property-read \App\Models\Outflows\PaymentRequest|null $paymentRequest
 * @method static \Illuminate\Database\Eloquent\Builder|CheckVoucher newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CheckVoucher newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|CheckVoucher onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|CheckVoucher organizationWide()
 * @method static \Illuminate\Database\Eloquent\Builder|CheckVoucher query()
 * @method static \Illuminate\Database\Eloquent\Builder|CheckVoucher search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|CheckVoucher searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|CheckVoucher whereApprovedDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CheckVoucher whereAttachment($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CheckVoucher whereBankId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CheckVoucher whereCertifier($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CheckVoucher whereCheckDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CheckVoucher whereCheckNum($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CheckVoucher whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CheckVoucher whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CheckVoucher whereCreatorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CheckVoucher whereDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CheckVoucher whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CheckVoucher whereDraftedDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CheckVoucher whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CheckVoucher whereOrganizationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CheckVoucher wherePayeeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CheckVoucher wherePaymentRequestId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CheckVoucher wherePrep($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CheckVoucher whereReceiver($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CheckVoucher whereReviewNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CheckVoucher whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CheckVoucher whereSubmittedDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CheckVoucher whereTotalAmt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CheckVoucher whereTotalCredit($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CheckVoucher whereTotalDebit($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CheckVoucher whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CheckVoucher whereUploadedDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CheckVoucher whereUuid($value)
 * @method static \Illuminate\Database\Eloquent\Builder|CheckVoucher withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|CheckVoucher withoutTrashed()
 */
	class CheckVoucher extends \Eloquent {}
}

namespace App\Models\Outflows{
/**
 * App\Models\Outflows\Liquidation
 *
 * @property int $id
 * @property int $organization_id
 * @property int $cash_advance_id
 * @property string $code
 * @property string|null $supplier
 * @property string|null $date
 * @property string $budget_amt
 * @property string|null $actual_amt
 * @property string|null $ref_no
 * @property string $budget_item
 * @property string|null $variance
 * @property string|null $variance_value
 * @property string|null $purpose
 * @property string|null $input_tax_type
 * @property string $input_tax
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\MediaFile> $attachments
 * @property-read int|null $attachments_count
 * @property-read \App\Models\Outflows\CashAdvance $cashAdvance
 * @method static \Illuminate\Database\Eloquent\Builder|Liquidation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Liquidation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Liquidation onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|Liquidation organizationWide()
 * @method static \Illuminate\Database\Eloquent\Builder|Liquidation query()
 * @method static \Illuminate\Database\Eloquent\Builder|Liquidation search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|Liquidation searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|Liquidation whereActualAmt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Liquidation whereBudgetAmt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Liquidation whereBudgetItem($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Liquidation whereCashAdvanceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Liquidation whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Liquidation whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Liquidation whereDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Liquidation whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Liquidation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Liquidation whereInputTax($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Liquidation whereInputTaxType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Liquidation whereOrganizationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Liquidation wherePurpose($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Liquidation whereRefNo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Liquidation whereSupplier($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Liquidation whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Liquidation whereVariance($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Liquidation whereVarianceValue($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Liquidation withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|Liquidation withoutTrashed()
 */
	class Liquidation extends \Eloquent {}
}

namespace App\Models\Outflows{
/**
 * App\Models\Outflows\PaymentBreakdown
 *
 * @property int $id
 * @property int $payment_request_id
 * @property string $cgne
 * @property string $cge
 * @property string $dpg
 * @property string $ig
 * @property string $dps
 * @property string $srn
 * @property string $oth
 * @property string $total_purchases
 * @property string $cgne_it
 * @property string $cge_it
 * @property string $dpg_it
 * @property string $ig_it
 * @property string $dps_it
 * @property string $srn_it
 * @property string $oth_it
 * @property string $total_taxes
 * @property string $grand_total
 * @property string $ewt_amt
 * @property string $ewt_status
 * @property string $total_lewt_amt
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Outflows\PaymentRequest $paymentRequest
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentBreakdown filterByEwtStatus($ewtStatus)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentBreakdown newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentBreakdown newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentBreakdown query()
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentBreakdown sumInputTax($taxType)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentBreakdown whereCge($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentBreakdown whereCgeIt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentBreakdown whereCgne($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentBreakdown whereCgneIt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentBreakdown whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentBreakdown whereDpg($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentBreakdown whereDpgIt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentBreakdown whereDps($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentBreakdown whereDpsIt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentBreakdown whereEwtAmt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentBreakdown whereEwtStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentBreakdown whereGrandTotal($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentBreakdown whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentBreakdown whereIg($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentBreakdown whereIgIt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentBreakdown whereOth($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentBreakdown whereOthIt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentBreakdown wherePaymentRequestId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentBreakdown whereSrn($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentBreakdown whereSrnIt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentBreakdown whereTotalLewtAmt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentBreakdown whereTotalPurchases($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentBreakdown whereTotalTaxes($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentBreakdown whereUpdatedAt($value)
 */
	class PaymentBreakdown extends \Eloquent {}
}

namespace App\Models\Outflows{
/**
 * App\Models\Outflows\PaymentRequest
 *
 * @property int $id
 * @property int $organization_id
 * @property int $payee_id
 * @property int|null $project_id
 * @property int|null $tax_code_id
 * @property int $creator_id
 * @property string $code
 * @property string|null $requestor
 * @property string $type
 * @property string $mop
 * @property string|null $purpose
 * @property \Illuminate\Support\Carbon $request_date
 * @property string|null $req_payment_date
 * @property string $total_amt
 * @property string|null $instructions
 * @property string|null $review_notes
 * @property string|null $approved_by
 * @property string|null $validated_by
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\MediaFile> $attachments
 * @property-read int|null $attachments_count
 * @property-read \App\Models\Outflows\CashAdvance|null $cashAdvance
 * @property-read \App\Models\Outflows\CashVoucher|null $cashVoucher
 * @property-read \App\Models\Outflows\CheckVoucher|null $checkVoucher
 * @property-read \App\Models\User|null $creator
 * @property-read mixed $ewt_uuid
 * @property-read mixed $ff_uuid
 * @property-read mixed $status
 * @property-read mixed $wt_uuid
 * @property-read \App\Models\Organization $organization
 * @property-read \App\Models\Vendor|null $payee
 * @property-read \App\Models\Outflows\PaymentBreakdown|null $paymentBreakdown
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Outflows\PaymentRequestItem> $paymentRequestItems
 * @property-read int|null $payment_request_items_count
 * @property-read \App\Models\Outflows\PettyCashVoucher|null $pettyCashVoucher
 * @property-read \App\Models\Project|null $project
 * @property-read \App\Models\Outflows\ProjectCashAdvance|null $projectCashAdvance
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\StatusFlag> $statusFlags
 * @property-read int|null $status_flags_count
 * @property-read \App\Models\TaxCode|null $taxCode
 * @property-read \App\Models\Outflows\TelexVoucher|null $telexVoucher
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentRequest newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentRequest newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentRequest onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentRequest organizationWide()
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentRequest query()
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentRequest search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentRequest searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentRequest sortable($defaultParameters = null)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentRequest whereApprovedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentRequest whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentRequest whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentRequest whereCreatorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentRequest whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentRequest whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentRequest whereInstructions($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentRequest whereMop($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentRequest whereOrganizationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentRequest wherePayeeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentRequest whereProjectId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentRequest wherePurpose($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentRequest whereReqPaymentDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentRequest whereRequestDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentRequest whereRequestor($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentRequest whereReviewNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentRequest whereTaxCodeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentRequest whereTotalAmt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentRequest whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentRequest whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentRequest whereValidatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentRequest withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentRequest withoutTrashed()
 */
	class PaymentRequest extends \Eloquent {}
}

namespace App\Models\Outflows{
/**
 * App\Models\Outflows\PaymentRequestItem
 *
 * @property int $id
 * @property int $organization_id
 * @property string|null $code
 * @property string $name
 * @property string $amt
 * @property string|null $purpose
 * @property string|null $input_tax_type
 * @property string $input_tax
 * @property int $payment_request_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\MediaFile> $attachments
 * @property-read int|null $attachments_count
 * @property-read mixed $type
 * @property-read \App\Models\Organization $organization
 * @property-read \App\Models\Outflows\PaymentRequest $paymentRequest
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentRequestItem newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentRequestItem newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentRequestItem organizationWide()
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentRequestItem query()
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentRequestItem search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentRequestItem searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentRequestItem whereAmt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentRequestItem whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentRequestItem whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentRequestItem whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentRequestItem whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentRequestItem whereInputTax($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentRequestItem whereInputTaxType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentRequestItem whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentRequestItem whereOrganizationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentRequestItem wherePaymentRequestId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentRequestItem wherePurpose($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PaymentRequestItem whereUpdatedAt($value)
 */
	class PaymentRequestItem extends \Eloquent {}
}

namespace App\Models\Outflows{
/**
 * App\Models\Outflows\PettyCashItem
 *
 * @property int $id
 * @property int $organization_id
 * @property int $petty_cash_voucher_id
 * @property string $code
 * @property string $name
 * @property string $amt
 * @property string|null $uuid
 * @property string|null $attachment
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\MediaFile> $attachments
 * @property-read int|null $attachments_count
 * @property-read \App\Models\Outflows\PettyCashVoucher|null $pettyCashVoucher
 * @method static \Illuminate\Database\Eloquent\Builder|PettyCashItem newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PettyCashItem newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PettyCashItem organizationWide()
 * @method static \Illuminate\Database\Eloquent\Builder|PettyCashItem query()
 * @method static \Illuminate\Database\Eloquent\Builder|PettyCashItem search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|PettyCashItem searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|PettyCashItem whereAmt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PettyCashItem whereAttachment($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PettyCashItem whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PettyCashItem whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PettyCashItem whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PettyCashItem whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PettyCashItem whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PettyCashItem whereOrganizationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PettyCashItem wherePettyCashVoucherId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PettyCashItem whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PettyCashItem whereUuid($value)
 */
	class PettyCashItem extends \Eloquent {}
}

namespace App\Models\Outflows{
/**
 * App\Models\Outflows\PettyCashVoucher
 *
 * @property int $id
 * @property string $code
 * @property \Illuminate\Support\Carbon|null $date
 * @property int $organization_id
 * @property string $total_amt
 * @property string $status
 * @property int $payee_id
 * @property string $payor
 * @property int|null $payment_request_id
 * @property int $creator_id
 * @property \Illuminate\Support\Carbon|null $drafted_date
 * @property \Illuminate\Support\Carbon|null $submitted_date
 * @property \Illuminate\Support\Carbon|null $uploaded_date
 * @property \Illuminate\Support\Carbon|null $approved_date
 * @property string|null $review_notes
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\MediaFile> $attachments
 * @property-read int|null $attachments_count
 * @property-read \App\Models\User|null $creator
 * @property-read mixed $uuid
 * @property-read mixed $voucher_detail
 * @property-read mixed $voucher_entry
 * @property-read \App\Models\Organization $organization
 * @property-read \App\Models\Vendor|null $payee
 * @property-read \App\Models\Outflows\PaymentRequest|null $paymentRequest
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Outflows\PettyCashItem> $pettyCashItems
 * @property-read int|null $petty_cash_items_count
 * @method static \Illuminate\Database\Eloquent\Builder|PettyCashVoucher newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PettyCashVoucher newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|PettyCashVoucher onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|PettyCashVoucher organizationWide()
 * @method static \Illuminate\Database\Eloquent\Builder|PettyCashVoucher query()
 * @method static \Illuminate\Database\Eloquent\Builder|PettyCashVoucher search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|PettyCashVoucher searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|PettyCashVoucher whereApprovedDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PettyCashVoucher whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PettyCashVoucher whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PettyCashVoucher whereCreatorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PettyCashVoucher whereDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PettyCashVoucher whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PettyCashVoucher whereDraftedDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PettyCashVoucher whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PettyCashVoucher whereOrganizationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PettyCashVoucher wherePayeeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PettyCashVoucher wherePaymentRequestId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PettyCashVoucher wherePayor($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PettyCashVoucher whereReviewNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PettyCashVoucher whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PettyCashVoucher whereSubmittedDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PettyCashVoucher whereTotalAmt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PettyCashVoucher whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PettyCashVoucher whereUploadedDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|PettyCashVoucher withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|PettyCashVoucher withoutTrashed()
 */
	class PettyCashVoucher extends \Eloquent {}
}

namespace App\Models\Outflows{
/**
 * App\Models\Outflows\ProjectCashAdvance
 *
 * @property int $id
 * @property int $organization_id
 * @property int|null $payment_request_id
 * @property string $status
 * @property int|null $project_id
 * @property string $budget_amt
 * @property string|null $actual_amt
 * @property string|null $purpose
 * @property string $code
 * @property int $creator_id
 * @property string $requestor
 * @property string|null $request_date
 * @property \Illuminate\Support\Carbon|null $drafted_date
 * @property \Illuminate\Support\Carbon|null $submitted_date
 * @property \Illuminate\Support\Carbon|null $uploaded_date
 * @property \Illuminate\Support\Carbon|null $approved_date
 * @property string|null $variance
 * @property string|null $variance_value
 * @property string|null $uuid
 * @property string|null $attachment
 * @property string|null $approved_by
 * @property string|null $released_by
 * @property string|null $validated_by
 * @property string|null $liquidated_by
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\MediaFile> $attachments
 * @property-read int|null $attachments_count
 * @property-read \App\Models\Outflows\ProjectCashReturn|null $cashReturn
 * @property-read \App\Models\User|null $creator
 * @property-read mixed $cash_advance_entry
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Outflows\ProjectLiquidation> $liquidations
 * @property-read int|null $liquidations_count
 * @property-read \App\Models\Organization $organization
 * @property-read \App\Models\Outflows\PaymentRequest|null $paymentRequest
 * @property-read \App\Models\Project|null $project
 * @property-read \App\Models\Outflows\ProjectReimbursement|null $reimbursement
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectCashAdvance newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectCashAdvance newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectCashAdvance onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectCashAdvance organizationWide()
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectCashAdvance query()
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectCashAdvance search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectCashAdvance searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectCashAdvance sortable($defaultParameters = null)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectCashAdvance whereActualAmt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectCashAdvance whereApprovedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectCashAdvance whereApprovedDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectCashAdvance whereAttachment($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectCashAdvance whereBudgetAmt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectCashAdvance whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectCashAdvance whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectCashAdvance whereCreatorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectCashAdvance whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectCashAdvance whereDraftedDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectCashAdvance whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectCashAdvance whereLiquidatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectCashAdvance whereOrganizationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectCashAdvance wherePaymentRequestId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectCashAdvance whereProjectId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectCashAdvance wherePurpose($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectCashAdvance whereReleasedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectCashAdvance whereRequestDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectCashAdvance whereRequestor($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectCashAdvance whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectCashAdvance whereSubmittedDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectCashAdvance whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectCashAdvance whereUploadedDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectCashAdvance whereUuid($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectCashAdvance whereValidatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectCashAdvance whereVariance($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectCashAdvance whereVarianceValue($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectCashAdvance withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectCashAdvance withoutTrashed()
 */
	class ProjectCashAdvance extends \Eloquent {}
}

namespace App\Models\Outflows{
/**
 * App\Models\Outflows\ProjectCashReturn
 *
 * @property int $id
 * @property string $code
 * @property int $project_cash_advance_id
 * @property string $cash_returned
 * @property string $received_by
 * @property \Illuminate\Support\Carbon $returned_date
 * @property string|null $variance
 * @property string $variance_value
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Outflows\ProjectCashAdvance $projectCashAdvance
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectCashReturn newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectCashReturn newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectCashReturn query()
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectCashReturn search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectCashReturn searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectCashReturn whereCashReturned($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectCashReturn whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectCashReturn whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectCashReturn whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectCashReturn whereProjectCashAdvanceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectCashReturn whereReceivedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectCashReturn whereReturnedDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectCashReturn whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectCashReturn whereVariance($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectCashReturn whereVarianceValue($value)
 */
	class ProjectCashReturn extends \Eloquent {}
}

namespace App\Models\Outflows{
/**
 * App\Models\Outflows\ProjectLiquidation
 *
 * @property int $id
 * @property int $organization_id
 * @property int $project_cash_advance_id
 * @property string $code
 * @property string|null $supplier
 * @property string|null $date
 * @property string $budget_amt
 * @property string|null $actual_amt
 * @property string|null $uuid
 * @property string|null $attachment
 * @property string|null $ref_no
 * @property string $budget_item
 * @property string|null $variance
 * @property string|null $variance_value
 * @property string|null $purpose
 * @property string|null $input_tax_type
 * @property string $input_tax
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\Outflows\ProjectCashAdvance $projectCashAdvance
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectLiquidation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectLiquidation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectLiquidation onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectLiquidation organizationWide()
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectLiquidation query()
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectLiquidation search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectLiquidation searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectLiquidation whereActualAmt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectLiquidation whereAttachment($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectLiquidation whereBudgetAmt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectLiquidation whereBudgetItem($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectLiquidation whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectLiquidation whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectLiquidation whereDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectLiquidation whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectLiquidation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectLiquidation whereInputTax($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectLiquidation whereInputTaxType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectLiquidation whereOrganizationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectLiquidation whereProjectCashAdvanceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectLiquidation wherePurpose($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectLiquidation whereRefNo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectLiquidation whereSupplier($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectLiquidation whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectLiquidation whereUuid($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectLiquidation whereVariance($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectLiquidation whereVarianceValue($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectLiquidation withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectLiquidation withoutTrashed()
 */
	class ProjectLiquidation extends \Eloquent {}
}

namespace App\Models\Outflows{
/**
 * App\Models\Outflows\ProjectReimbursement
 *
 * @property int $id
 * @property string $code
 * @property int $project_cash_advance_id
 * @property string $cash_reimbursed
 * @property string $reimbursed_by
 * @property \Illuminate\Support\Carbon $reimbursed_date
 * @property string|null $variance
 * @property string|null $variance_value
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Outflows\ProjectCashAdvance $projectCashAdvance
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectReimbursement newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectReimbursement newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectReimbursement query()
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectReimbursement search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectReimbursement searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectReimbursement whereCashReimbursed($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectReimbursement whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectReimbursement whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectReimbursement whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectReimbursement whereProjectCashAdvanceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectReimbursement whereReimbursedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectReimbursement whereReimbursedDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectReimbursement whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectReimbursement whereVariance($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ProjectReimbursement whereVarianceValue($value)
 */
	class ProjectReimbursement extends \Eloquent {}
}

namespace App\Models\Outflows{
/**
 * App\Models\Outflows\Reimbursement
 *
 * @property int $id
 * @property string $code
 * @property int $cash_advance_id
 * @property string $cash_reimbursed
 * @property string $reimbursed_by
 * @property \Illuminate\Support\Carbon $reimbursed_date
 * @property string|null $variance
 * @property string|null $variance_value
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Outflows\CashAdvance $cashAdvance
 * @method static \Illuminate\Database\Eloquent\Builder|Reimbursement newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Reimbursement newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Reimbursement query()
 * @method static \Illuminate\Database\Eloquent\Builder|Reimbursement search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|Reimbursement searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|Reimbursement whereCashAdvanceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Reimbursement whereCashReimbursed($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Reimbursement whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Reimbursement whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Reimbursement whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Reimbursement whereReimbursedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Reimbursement whereReimbursedDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Reimbursement whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Reimbursement whereVariance($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Reimbursement whereVarianceValue($value)
 */
	class Reimbursement extends \Eloquent {}
}

namespace App\Models\Outflows{
/**
 * App\Models\Outflows\TelexItem
 *
 * @property int $id
 * @property int $organization_id
 * @property int $telex_voucher_id
 * @property string $name
 * @property string $amt
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property-read \App\Models\Outflows\TelexVoucher|null $telexVoucher
 * @method static \Illuminate\Database\Eloquent\Builder|TelexItem newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TelexItem newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TelexItem organizationWide()
 * @method static \Illuminate\Database\Eloquent\Builder|TelexItem query()
 * @method static \Illuminate\Database\Eloquent\Builder|TelexItem search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|TelexItem searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|TelexItem whereAmt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelexItem whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelexItem whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelexItem whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelexItem whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelexItem whereOrganizationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelexItem whereTelexVoucherId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelexItem whereUpdatedAt($value)
 */
	class TelexItem extends \Eloquent {}
}

namespace App\Models\Outflows{
/**
 * App\Models\Outflows\TelexVoucher
 *
 * @property int $id
 * @property string $code
 * @property string $date
 * @property string $status
 * @property string|null $address
 * @property int|null $payment_request_id
 * @property int $organization_id
 * @property int $payee_id
 * @property string $total_amt
 * @property string|null $receiver
 * @property int $creator_id
 * @property \Illuminate\Support\Carbon|null $drafted_date
 * @property \Illuminate\Support\Carbon|null $submitted_date
 * @property \Illuminate\Support\Carbon|null $uploaded_date
 * @property \Illuminate\Support\Carbon|null $approved_date
 * @property string|null $review_notes
 * @property string|null $uuid
 * @property string|null $attachment
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\MediaFile> $attachments
 * @property-read int|null $attachments_count
 * @property-read \App\Models\User|null $creator
 * @property-read mixed $voucher_detail
 * @property-read mixed $voucher_entry
 * @property-read \App\Models\Organization $organization
 * @property-read \App\Models\Vendor|null $payee
 * @property-read \App\Models\Outflows\PaymentRequest|null $paymentRequest
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Outflows\TelexItem> $telexItems
 * @property-read int|null $telex_items_count
 * @method static \Illuminate\Database\Eloquent\Builder|TelexVoucher newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TelexVoucher newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TelexVoucher onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|TelexVoucher organizationWide()
 * @method static \Illuminate\Database\Eloquent\Builder|TelexVoucher query()
 * @method static \Illuminate\Database\Eloquent\Builder|TelexVoucher search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|TelexVoucher searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|TelexVoucher whereAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelexVoucher whereApprovedDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelexVoucher whereAttachment($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelexVoucher whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelexVoucher whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelexVoucher whereCreatorId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelexVoucher whereDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelexVoucher whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelexVoucher whereDraftedDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelexVoucher whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelexVoucher whereOrganizationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelexVoucher wherePayeeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelexVoucher wherePaymentRequestId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelexVoucher whereReceiver($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelexVoucher whereReviewNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelexVoucher whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelexVoucher whereSubmittedDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelexVoucher whereTotalAmt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelexVoucher whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelexVoucher whereUploadedDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelexVoucher whereUuid($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TelexVoucher withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|TelexVoucher withoutTrashed()
 */
	class TelexVoucher extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Permission
 *
 * @property int $id
 * @property string $name
 * @property string $guard_name
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, Permission> $permissions
 * @property-read int|null $permissions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Role> $roles
 * @property-read int|null $roles_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $users
 * @property-read int|null $users_count
 * @method static \Illuminate\Database\Eloquent\Builder|Permission newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Permission newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Permission permission($permissions)
 * @method static \Illuminate\Database\Eloquent\Builder|Permission query()
 * @method static \Illuminate\Database\Eloquent\Builder|Permission role($roles, $guard = null)
 * @method static \Illuminate\Database\Eloquent\Builder|Permission whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Permission whereGuardName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Permission whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Permission whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Permission whereUpdatedAt($value)
 */
	class Permission extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Perspective
 *
 * @property int $id
 * @property string $name
 * @property string|null $description
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Kalnoy\Nestedset\Collection<int, \App\Models\Category> $categories
 * @property-read int|null $categories_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Module> $modules
 * @property-read int|null $modules_count
 * @method static \Database\Factories\PerspectiveFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|Perspective newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Perspective newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Perspective query()
 * @method static \Illuminate\Database\Eloquent\Builder|Perspective search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|Perspective searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|Perspective whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Perspective whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Perspective whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Perspective whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Perspective whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Perspective withAllCategories($categories)
 * @method static \Illuminate\Database\Eloquent\Builder|Perspective withAnyCategories($categories)
 * @method static \Illuminate\Database\Eloquent\Builder|Perspective withCategories($categories)
 * @method static \Illuminate\Database\Eloquent\Builder|Perspective withoutAnyCategories()
 * @method static \Illuminate\Database\Eloquent\Builder|Perspective withoutCategories($categories)
 */
	class Perspective extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Platform
 *
 * @property int $id
 * @property string $alias
 * @property string $name
 * @property string|null $description
 * @property string $url
 * @property string|null $logo
 * @property string|null $uuid
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Organization> $organizations
 * @property-read int|null $organizations_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $users
 * @property-read int|null $users_count
 * @method static \Database\Factories\PlatformFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|Platform newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Platform newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Platform onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|Platform query()
 * @method static \Illuminate\Database\Eloquent\Builder|Platform search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|Platform searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|Platform whereAlias($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Platform whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Platform whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Platform whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Platform whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Platform whereLogo($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Platform whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Platform whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Platform whereUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Platform whereUuid($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Platform withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|Platform withoutTrashed()
 */
	class Platform extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Project
 *
 * @property int $id
 * @property string $code
 * @property string $name
 * @property \Illuminate\Support\Carbon|null $start
 * @property \Illuminate\Support\Carbon|null $due
 * @property int $organization_id
 * @property string|null $remarks
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read mixed $formatted_due
 * @property-read mixed $formatted_start
 * @property-read \App\Models\Organization $organization
 * @method static \Database\Factories\ProjectFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|Project newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Project newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Project onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|Project organizationWide()
 * @method static \Illuminate\Database\Eloquent\Builder|Project query()
 * @method static \Illuminate\Database\Eloquent\Builder|Project search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|Project searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|Project whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Project whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Project whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Project whereDue($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Project whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Project whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Project whereOrganizationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Project whereRemarks($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Project whereStart($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Project whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Project withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|Project withoutTrashed()
 */
	class Project extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Role
 *
 * @property int $id
 * @property int|null $active_organization_id
 * @property string $name
 * @property string $guard_name
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Permission> $permissions
 * @property-read int|null $permissions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $users
 * @property-read int|null $users_count
 * @method static \Illuminate\Database\Eloquent\Builder|Role newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Role newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Role permission($permissions)
 * @method static \Illuminate\Database\Eloquent\Builder|Role query()
 * @method static \Illuminate\Database\Eloquent\Builder|Role whereActiveOrganizationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Role whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Role whereGuardName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Role whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Role whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Role whereUpdatedAt($value)
 */
	class Role extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Signatory
 *
 * @method static \Illuminate\Database\Eloquent\Builder|Signatory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Signatory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Signatory query()
 */
	class Signatory extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\StatusFlag
 *
 * @property int $id
 * @property string $name
 * @property string|null $remarks
 * @property string|null $flaggable_type
 * @property int|null $flaggable_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent $flaggable
 * @method static \Illuminate\Database\Eloquent\Builder|StatusFlag newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|StatusFlag newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|StatusFlag query()
 * @method static \Illuminate\Database\Eloquent\Builder|StatusFlag whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StatusFlag whereFlaggableId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StatusFlag whereFlaggableType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StatusFlag whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StatusFlag whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StatusFlag whereRemarks($value)
 * @method static \Illuminate\Database\Eloquent\Builder|StatusFlag whereUpdatedAt($value)
 */
	class StatusFlag extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\TaxCode
 *
 * @property int $id
 * @property string $rate
 * @property string $code
 * @property string|null $description
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $atc_entry
 * @method static \Illuminate\Database\Eloquent\Builder|TaxCode newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TaxCode newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|TaxCode query()
 * @method static \Illuminate\Database\Eloquent\Builder|TaxCode search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|TaxCode searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|TaxCode whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TaxCode whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TaxCode whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TaxCode whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TaxCode whereRate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|TaxCode whereUpdatedAt($value)
 */
	class TaxCode extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Timezone
 *
 * @property int $id
 * @property string $country
 * @property string $city
 * @property string $timezone
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $client_time
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $users
 * @property-read int|null $users_count
 * @method static \Illuminate\Database\Eloquent\Builder|Timezone newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Timezone newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Timezone query()
 * @method static \Illuminate\Database\Eloquent\Builder|Timezone search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|Timezone searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|Timezone whereCity($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Timezone whereCountry($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Timezone whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Timezone whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Timezone whereTimezone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Timezone whereUpdatedAt($value)
 */
	class Timezone extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\User
 *
 * @property int $id
 * @property int|null $active_organization_id
 * @property string $first_name
 * @property string|null $middle_name
 * @property string $last_name
 * @property string|null $suffix
 * @property string $email
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string|null $last_email_update_at
 * @property int $email_updates_count
 * @property string $password
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property \Illuminate\Support\Carbon|null $password_changed_at
 * @property string|null $remember_token
 * @property string|null $avatar
 * @property string|null $uuid
 * @property string|null $phone
 * @property \Illuminate\Support\Carbon|null $birthday
 * @property string $status
 * @property string|null $bio
 * @property \Illuminate\Support\Carbon|null $last_seen
 * @property string $type
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Activitylog\Models\Activity> $activities
 * @property-read int|null $activities_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Address> $addresses
 * @property-read int|null $addresses_count
 * @property-read mixed $active_org_id
 * @property-read mixed $active_organization_name
 * @property-read mixed $full_name
 * @property-read mixed $role
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \App\Models\Organization|null $organization
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Organization> $organizations
 * @property-read int|null $organizations_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Infinitypaul\LaravelPasswordHistoryValidation\Models\PasswordHistory> $passwordHistory
 * @property-read int|null $password_history_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Permission> $permissions
 * @property-read int|null $permissions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Platform> $platforms
 * @property-read int|null $platforms_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Role> $roles
 * @property-read int|null $roles_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Timezone> $timezones
 * @property-read int|null $timezones_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Laravel\Sanctum\PersonalAccessToken> $tokens
 * @property-read int|null $tokens_count
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|User onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|User organizationWide()
 * @method static \Illuminate\Database\Eloquent\Builder|User permission($permissions)
 * @method static \Illuminate\Database\Eloquent\Builder|User query()
 * @method static \Illuminate\Database\Eloquent\Builder|User role($roles, $guard = null)
 * @method static \Illuminate\Database\Eloquent\Builder|User search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|User searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|User sortable($defaultParameters = null)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereActiveOrganizationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereAvatar($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereBio($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereBirthday($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereEmailUpdatesCount($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereFirstName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereLastEmailUpdateAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereLastName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereLastSeen($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereMiddleName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User wherePasswordChangedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereSuffix($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereTwoFactorRecoveryCodes($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereTwoFactorSecret($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereUuid($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|User withoutTrashed()
 */
	class User extends \Eloquent implements \Illuminate\Contracts\Auth\MustVerifyEmail {}
}

namespace App\Models{
/**
 * App\Models\Vendor
 *
 * @property int $id
 * @property int $organization_id
 * @property int|null $address_id
 * @property string $code
 * @property string|null $company_name
 * @property string|null $first_name
 * @property string|null $middle_name
 * @property string|null $last_name
 * @property string|null $email
 * @property string|null $tin
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Address> $addresses
 * @property-read int|null $addresses_count
 * @property-read mixed $entry
 * @property-read \App\Models\Organization $organization
 * @method static \Database\Factories\VendorFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|Vendor newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Vendor newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Vendor onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|Vendor organizationWide()
 * @method static \Illuminate\Database\Eloquent\Builder|Vendor query()
 * @method static \Illuminate\Database\Eloquent\Builder|Vendor search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|Vendor searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|Vendor whereAddressId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Vendor whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Vendor whereCompanyName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Vendor whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Vendor whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Vendor whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Vendor whereFirstName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Vendor whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Vendor whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Vendor whereLastName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Vendor whereMiddleName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Vendor whereOrganizationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Vendor whereTin($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Vendor whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Vendor withTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder|Vendor withoutTrashed()
 */
	class Vendor extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Verb
 *
 * @property int $id
 * @property string $name
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Module> $modules
 * @property-read int|null $modules_count
 * @method static \Database\Factories\VerbFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|Verb newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Verb newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Verb query()
 * @method static \Illuminate\Database\Eloquent\Builder|Verb search($search)
 * @method static \Illuminate\Database\Eloquent\Builder|Verb searchLatestPaginated(string $search, string $paginationQuantity = 10)
 * @method static \Illuminate\Database\Eloquent\Builder|Verb whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Verb whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Verb whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Verb whereUpdatedAt($value)
 */
	class Verb extends \Eloquent {}
}

