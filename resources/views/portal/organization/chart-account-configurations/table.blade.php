<div class="card-body p-0">
    <div class="table-responsive">
        <table class="table card-table table-responsive table-hover table-vcenter text-nowrap">
            <thead class="table-light">
                <tr>
                    <th class="dtheader" style="width: 2rem;">
                        <input type="checkbox" class="form-check-input checkAll" id="archive-select-all"
                            title="Select all archived account groups"
                            aria-label="Select all archived account groups">
                    </th>
                    <th class="dtheader">Account Group</th>
                    <th class="dtheader">Code</th>
                    <th class="dtheader">Account Type</th>

                    @for($i = 1; $i <= $maxLevels; $i++)
                        <th class="dtheader">Group Level {{ $i }}</th>
                    @endfor

                    <th class="dtheader">Description</th>
                    <th class="dtheader text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($chart_accounts as $acc)
                    <tr>
                        <!-- Select checkbox (archived rows only) -->
                        <td>
                            @if ($acc->deleted_at)
                                <input type="checkbox" class="form-check-input archive-select"
                                    value="{{ encrypt($acc->id) }}"
                                    name="archive_ids[]">
                            @endif
                        </td>
                        <!-- Account Name -->
                        <td>
                            <div class="fw-semibold" title="{{ $acc->label_name }}">{{ \Illuminate\Support\Str::limit($acc->label_name, 50) }}</div>
                        </td>
                        <!-- Code -->
                        <td>{{ $acc->display_code }}</td>
                        @php($accountType = $acc->account_type ?: $acc->ancestors->reverse()->first(fn ($ancestor) => filled($ancestor->account_type))?->account_type)
                        <td>{{ $accountType ?? '-' }}</td>
                        <!-- Account Levels -->
                        @for($i = 0; $i < $maxLevels; $i++)
                            <td title="{{ $acc->level_columns[$i] ?? '' }}">
                                {{ \Illuminate\Support\Str::limit($acc->level_columns[$i] ?? '', 50) }}
                            </td>
                        @endfor
                        <!-- Description -->
                        <td>{{ $acc->description }}</td>
                        <!-- Action -->
                        <td class="text-center">

                            @if ($acc->parent_id != null)

                                @if (!$acc->deleted_at)
                                    @canany(['update chart-of-accounts', 'delete chart-of-accounts'])
                                        <a href="{{ route('portal.chart-accounts.modify', ['account' => encrypt($acc->id)]) }}"
                                            class="btn btn-sm btn-outline-primary">
                                            <i class="ti ti-adjustments me-1"></i> Modify
                                        </a>
                                    @endcanany
                                @else
                                    <div class="dropdown ms-2">
                                        <a href="#" class="text-muted" data-bs-toggle="dropdown">
                                            <i class="ti ti-dots-vertical icon"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-end">
                                            <a
                                                class="dropdown-item text-decoration-none restore-record"
                                                data-bs-toggle="modal"
                                                data-bs-target="#entity-restore"
                                                data-url="{{ route('portal.organization.chart-accounts.restore', encrypt($acc->id)) }}">
                                                <i class="ti ti-repeat me-1"></i>Restore
                                            </a>
                                        </div>
                                    </div>
                                @endif

                            @endif

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ 6 + $maxLevels }}">
                            @include('_partials.empty-state')
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-3">
        {!! $chart_accounts->appends(request()->input())->render() !!}
    </div>
</div>
