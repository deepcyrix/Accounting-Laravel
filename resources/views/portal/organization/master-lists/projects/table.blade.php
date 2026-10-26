@push('styles')
  <style>
    .table-responsive {
      background-color: white;
      box-shadow: 0px 2px 5px rgba(17, 17, 26, 0.1);
    }

    .wrap-requestor {
      white-space: normal !important;
      word-break: break-word;
      min-width: 280px;
    }

    .dupe-icon {
      color: #e67700;
      cursor: help;
      vertical-align: middle;
      margin-left: 4px;
    }
  </style>
@endpush
<div class="card">
  <div class="table-responsive table-scroll">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="dtheader"><input class="form-check-input align-middle checkAll me-3 my-0" type="checkbox" aria-label="Select all records">@sortablelink('code')</th>
          <th class="dtheader">@sortablelink('name', 'Project Name')</th>
          <th class="dtheader text-end">@sortablelink('amount', 'Contract Price')</th>
          <th class="dtheader">Has Progress Billing</th>
          <th class="dtheader">@sortablelink('status')</th>
          <th class="dtheader">@sortablelink('remarks')</th>
          <th class="dtheader">Active Status</th>
          <th class="dtheader">@sortablelink('created_at', 'Created At')</th>
          <th class="dtheader text-end">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($projects as $record)
        <tr>
          <td>
            <input class="form-check-input align-middle me-3 my-0" type="checkbox" aria-label="Select row" value="{{ $record->id }}">
            <a href="{{ route('portal.projects.show', encrypt($record->code)) }}">
              {{ $record->code }}
            </a>
            @if(!empty($dupDetails[$record->id]))
              @php
                $tips = [];
                foreach ($dupDetails[$record->id] as $dup) {
                  $fieldLabel = match($dup['field']) {
                    'name' => 'Name',
                    default => $dup['field'],
                  };
                  $others = implode(', ', $dup['others']);
                  $tips[] = "{$fieldLabel}: \"{$dup['value']}\" (also in: {$others})";
                }
                $tooltipText = "Duplicate detected!\n" . implode("\n", $tips);
              @endphp
              <i class="ti ti-alert-triangle dupe-icon" data-bs-toggle="tooltip" data-bs-placement="top" title="{{ $tooltipText }}"></i>
            @endif
          </td>
          <td class="wrap-requestor">
            @php
              $pbBilledTotal = $record->invoices->where('category', 'progress-billing')->sum('total');
              $completionPercent = $record->amount > 0
                  ? ($pbBilledTotal / $record->amount) * 100
                  : 0;
              $completionLabel = numReport($completionPercent);
              $signals = [];
              if ($completionLabel !== '') {
                  $signals[] = $completionLabel.'%';
              }
              if ($record->files->isNotEmpty()) {
                  $signals[] = 'Has contract file';
              }
              if ($record->invoices->where('category', 'progress-billing')->isNotEmpty()) {
                  $signals[] = 'Progress billing';
              }
            @endphp
            {{ $record->name }}
            @if ($record->has_progress_billing && $record->customer)
              <div class="text-muted">{{ $record->customer->entry }}</div>
            @endif
            @if ($signals)
              <div class="text-muted">{{ implode(' · ', $signals) }}</div>
            @endif
          </td>
          <td class="text-end">{{ decimy($record->amount) }}</td>
          <!-- Has Progress Billing -->
          <td>
            <div class="text-center">
              <span class="badge badge-outline text-nowrap text-{{ $record->has_progress_billing? 'green':'muted' }} text-capitalize fw-normal fs-6">
                {{ $record->has_progress_billing? 'Yes':'No' }}
              </span>
            </div>
          </td>
          <td>
            @php
              $knownStatuses = ['not-started', 'in-progress', 'on-hold', 'completed', 'cancelled'];
              $badgeColor = in_array($record->status, $knownStatuses, true) ? projectBadge($record->status) : 'muted';
            @endphp
            <span class="badge badge-outline text-{{ $badgeColor }} text-capitalize fw-normal fs-6">{{ kebabToWords($record->status) }}</span>
          </td>
          <td>{{ $record->remarks }}</td>
          <td>
            <div class="text-center">
              <span class="badge badge-outline text-nowrap text-{{ $record->is_active? 'green':'muted' }} text-capitalize fw-normal fs-6">
                {{ $record->is_active? 'Active':'Deactivated' }}
              </span>
            </div>
          </td>
          <td>{{ date('M j, Y h:i A', strtotime($record->created_at)) }}</td>
          <td class="text-end">
            @if(!$record->deleted_at)
            <!-- Start of Index Actions -->
            <span class="text-nowrap">
              @can('update projects')
                <a class="me-1 project-edit text-decoration-none cursor-pointer" id="project-edit" data-id="{{ $record->id }}" data-cipher="{{ encrypt($record->code) }}" data-bs-toggle="modal" data-bs-target="#project-create-modal"><i class="ti ti-edit"></i>
                </a>
              @endcan
              @cannot('update projects')
                <a class="me-1 project-edit disabled-tbl-action cursor-not-allowed"><i class="ti ti-edit"></i>
                </a>
              @endcannot
              @can('delete projects')
              @if(
                    ($record->salesOrders && $record->salesOrders->isNotEmpty()) ||
                    ($record->invoices && $record->invoices->isNotEmpty()) ||
                    ($record->projects && $record->projects->isNotEmpty()) ||
                    ($record->vendors && $record->vendors->isNotEmpty()) ||
                    ($record->serviceItems && $record->serviceItems->isNotEmpty()) ||
                    ($record->terms && $record->terms->isNotEmpty()) ||
                    ($record->files && $record->files->isNotEmpty()) ||
                    ($record->paymentRequests && $record->paymentRequests->isNotEmpty()) ||
                    ($record->otherInflows && $record->otherInflows->isNotEmpty()) ||
                    ($record->budgetAllocations && $record->budgetAllocations->isNotEmpty()) ||
                    $record->arc !== null ||
                    $record->hasFormFile()
                )
                  @if($record->is_active)
                    <span data-bs-toggle="tooltip" data-bs-placement="top" title="Deactivate this record.">
                      <a class="text-decoration-none text-hover cursor-pointer text-danger"
                          data-bs-toggle="modal"
                          data-bs-target="#entity-deactivate"
                          data-url="{{ route('portal.projects.deactivate', encrypt($record->id)) }}"
                          >
                          <i class="ti ti-plug-off"></i>
                      </a>
                    </span>
                  @else
                  <span data-bs-toggle="tooltip" data-bs-placement="top" title="Activate this record.">
                    <a class="text-decoration-none text-hover cursor-pointer text-success"
                        data-bs-toggle="modal"
                        data-bs-target="#entity-activate"
                        data-url="{{ route('portal.projects.activate', encrypt($record->id)) }}"
                        >
                        <i class="ti ti-plug"></i>
                    </a>
                  </span>
                  @endif
                @else
                  <a class="text-decoration-none text-hover cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('portal.projects.destroy', $record->id) }}"><i class="ti ti-trash"></i>
                  </a>
                @endif
              @endcan
              @cannot('delete projects')
                <a class="disabled-tbl-action cursor-not-allowed"><i class="ti ti-trash"></i>
                </a>
              @endcannot
            </span>
            <!-- End of Index Actions -->
            @else
              <!-- Start of Archive Actions -->
              <span class="text-nowrap">
                @can('permanent-delete projects')
                  <a class="me-1 delete-record text-hover text-decoration-none cursor-pointer"
                    data-url="{{ route('portal.projects.forceDelete', encrypt($record->id)) }}"
                    data-bs-toggle="modal" data-bs-target="#entity-delete"
                    data-bs-toggle="tooltip" data-bs-placement="top" title="Permanent Delete">
                    <i class="ti ti-trash"></i>
                  </a>
                @endcan
                @cannot('permanent-delete projects')
                  <a class="me-1 delete-record disabled-tbl-action"><i class="ti ti-trash"></i></a>
                @endcannot
                @can('restore projects')
                  <a class="me-1 restore-record text-decoration-none cursor-pointer"
                    data-url="{{ route('portal.projects.restore', encrypt($record->id)) }}"
                    data-bs-toggle="modal" data-bs-target="#entity-restore"
                    data-bs-toggle="tooltip" data-bs-placement="top" title="Restore Record">
                    <i class="ti ti-repeat"></i>
                  </a>
                @endcan
              </span>
              <!-- End of Archive Actions -->
            @endif
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="11" class="text-center">
            @include('_partials.empty-with-add')
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
    </div>
    <div class="px-3">
      {!! $projects->render() !!}
    </div>
</div>

