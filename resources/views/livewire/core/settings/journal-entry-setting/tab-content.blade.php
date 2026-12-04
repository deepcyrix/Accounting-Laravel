<div>
    @if (session('success'))
        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
    @endif

    <form action="{{ route('portal.organization.journal-entry-settings.saved') }}" method="POST">
        @csrf
        <input type="hidden" name="documentType" value="{{ $documentType }}">

        <div class="card mb-3">
            <div class="card-header">
                <h4 class="mb-0">Default Chart of Accounts</h4>
            </div>
            <div class="card-body">
                <p class="text-muted">Select the chart of accounts to preselect when creating a new journal entry for this module.</p>

                <div class="form-group mb-3">
                    <label class="form-label" for="default_debit_chart_of_account_id_{{ $documentType }}">Default Debit Account</label>
                    <select
                        class="form-select je-setting-coa-select"
                        id="default_debit_chart_of_account_id_{{ $documentType }}"
                        name="default_debit_chart_of_account_id"
                        data-placeholder="Select default debit chart of account">
                        <option value="">-- No Default --</option>
                        @foreach ($chartAccounts as $account)
                            @php
                                $path = $account->ancestors->pluck('label_name')->map(fn ($name) => \Illuminate\Support\Str::limit($name, 50))->implode(' > ');
                                $label = $account->display_code . ' - ' . \Illuminate\Support\Str::limit($account->label_name, 50) . ($path ? ' (' . $path . ')' : '');
                            @endphp
                            <option
                                value="{{ $account->id }}"
                                {{ (string) old('default_debit_chart_of_account_id', $defaultDebitChartOfAccountId) === (string) $account->id ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('default_debit_chart_of_account_id')
                        <div class="text-danger small mt-2">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="default_credit_chart_of_account_id_{{ $documentType }}">Default Credit Account</label>
                    <select
                        class="form-select je-setting-coa-select"
                        id="default_credit_chart_of_account_id_{{ $documentType }}"
                        name="default_credit_chart_of_account_id"
                        data-placeholder="Select default credit chart of account">
                        <option value="">-- No Default --</option>
                        @foreach ($chartAccounts as $account)
                            @php
                                $path = $account->ancestors->pluck('label_name')->map(fn ($name) => \Illuminate\Support\Str::limit($name, 50))->implode(' > ');
                                $label = $account->display_code . ' - ' . \Illuminate\Support\Str::limit($account->label_name, 50) . ($path ? ' (' . $path . ')' : '');
                            @endphp
                            <option
                                value="{{ $account->id }}"
                                {{ (string) old('default_credit_chart_of_account_id', $defaultCreditChartOfAccountId) === (string) $account->id ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('default_credit_chart_of_account_id')
                        <div class="text-danger small mt-2">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="border-top pt-3 mt-4 d-flex justify-content-end">
            <button type="submit" class="btn btn-primary">Save Changes</button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        ['default_debit_chart_of_account_id_{{ $documentType }}', 'default_credit_chart_of_account_id_{{ $documentType }}'].forEach(function (id) {
            var el = document.getElementById(id);
            if (el && window.jQuery && $.fn.select2) {
                $(el).select2({
                    dropdownAutoWidth: true,
                    width: '100%',
                    placeholder: $(el).data('placeholder'),
                    allowClear: true,
                });
            }
        });
    });
</script>
@endpush
