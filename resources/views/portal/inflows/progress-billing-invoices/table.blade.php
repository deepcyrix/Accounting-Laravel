<div class="card">
  <div class="table-responsive table-scroll">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="dtheader"><input class="form-check-input align-middle checkAll my-0 me-3" type="checkbox" aria-label="Select all records">@sortablelink('code','INVID')</th>
          <th class="dtheader text-start">Status</th>
          <th class="dtheader">@sortablelink('project_id','Project')</th>
          <th class="dtheader text-start">Contract Term</th>
          <th class="dtheader text-center">Percentage</th>
          <th class="dtheader">@sortablelink('customer_id','Customer')</th>
          <th class="dtheader text-end">@sortablelink('total','Amount')</th>
          <th class="dtheader text-end">@sortablelink('balance','Balance')</th>
          <th class="dtheader text-center">@sortablelink('due_date','Invoice Date')</th>
          <th class="dtheader text-center">@sortablelink('due_date','Due Date')</th>
          <th class="dtheader">@sortablelink('created_at', 'Created At')</th>
          <th class="dtheader">Created By</th>
          <th class="dtheader text-end">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($invoices as $item)
        <tr>
          <td class="text-primary">
            <div class="d-flex align-items-start">
              <div>
                <input class="form-check-input align-middle me-3 my-0" type="checkbox" aria-label="Select row" value="{{ $item->id }}">
              </div>
              <div class="flex-grow-1">
                @if($item->deleted_at)
                  <div>
                    {{ $item->code }}
                    @if ($item->code_optional)
                      <div class="mt-1">
                        <i class="fs-6 wrap-requestor">Reference Code: {{ $item->code_optional }}</i>
                      </div>
                    @endif
                  </div>
                @else
                  <div>
                    <a class="show-record" href="{{ route('portal.progress-billing-invoices.show',encrypt($item->code)) }}">{{ $item->code }}</a>
                    @if ($item->code_optional)
                      <div class="mt-1">
                        <i class="fs-6 wrap-requestor">Reference Code: {{ $item->code_optional }}</i>
                      </div>
                    @endif
                  </div>
                @endif
              </div>
            </div>
          </td>
          <td class="text-start">
            @switch($item->userFacingStatus()?->name)
              @case('Draft')
                <span class="badge badge-outline text-secondary text-capitalize fw-normal fs-6">Draft</span>
                @break
              @case('For Review')
                <span class="badge badge-outline text-primary text-capitalize fw-normal fs-6">For Review</span>
                @break
              @case('For Approval')
                <span class="badge badge-outline text-warning text-capitalize fw-normal fs-6">For Approval</span>
                @break
              @case('Approved')
                <span class="badge badge-outline text-primary text-capitalize fw-normal fs-6">Approved</span>
                @break
              @case('Sent to client')
                <span class="badge badge-outline text-cyan text-capitalize fw-normal fs-6">Sent to client</span>
                @break
              @case('Partially collected')
                <span class="badge badge-outline text-yellow text-capitalize fw-normal fs-6">Partially collected</span>
                @if ($item->hasEwtFile())
                  <span class="badge badge-outline text-azure text-capitalize fw-normal fs-6">EWT on file</span>
                @endif
                @break
              @case('Fully collected')
                @if ($item->tax_code_id || $item->ewt > 0)
                  <span class="badge badge-outline text-warning text-capitalize fw-normal fs-6">Tax certificate receivable</span>
                @else
                  <span class="badge badge-outline text-green text-capitalize fw-normal fs-6">Fully collected</span>
                @endif
                @break
              @case('Tax certificate on-hand')
                <span class="badge badge-outline text-azure text-capitalize fw-normal fs-6">Tax cert on-hand</span>
                @break
              @default
                <span class="badge badge-outline text-info text-capitalize fw-normal fs-6">None</span>
            @endswitch
          </td>
          <td class="wrap-requestor">
            {{ ucwords($item?->project?->name) ?? '-' }}
          </td>
          <td class="text-start">
            {{  $item->term?->term }}
          </td>
          <td class="text-center">
            {{  $item->invoiceItems()->withTrashed()->sum('qty') }}%
          </td>
          <td class="wrap-requestor">
            {{ $item->customer?->entry ? ucwords($item->customer?->entry) : '-' }}
          </td>
          <td style="max-width: 300px;" class="text-end">
            {{ accting_format($item->total) }}
          </td>
          <td style="max-width: 300px;" class="text-end">
            {{ accting_format($item->balance) }}
          </td>
          <td class="text-center">
            {{ date('M d, Y', strtotime($item->inv_date)) }}
          </td>
          <td class="text-center">
            {{ date('M d, Y', strtotime($item->due_date)) }}
          </td>
          <td>{{ date('M j, Y h:i A', strtotime($item->created_at)) }}</td>
          <td>{{ $item->creator?->full_name }}</td>
          <td class="text-end">
            @if(!$item->deleted_at)
            <!-- Start of Index Actions -->
            <span class="text-nowrap">
              @if($item->currentStatus()->name == 'Draft')
                @can('update progress-billing-invoices')
                <a class="me-1 update-record text-decoration-none cursor-pointer" data-id="{{ $item->id }}"
                  href="
                  {{ route('portal.progress-billing-invoices.edit',encrypt($item->code)) }}
                  "
                  role="button" aria-controls="offcanvasEnd"><i class="ti ti-edit"></i>
                </a>
                @endcan
                @cannot('update progress-billing-invoices')
                <a class="me-1 update-record disabled-tbl-action cursor-not-allowed"><i class="ti ti-edit"></i>
                </a>
                @endcannot
              @else
                @can('update progress-billing-invoices')
                  <a class="me-1 update-record disabled-tbl-action cursor-not-allowed"><i class="ti ti-edit"></i>
                  </a>
                @endcan
                @cannot('update progress-billing-invoices')
                  <a class="me-1 update-record disabled-tbl-action cursor-not-allowed"><i class="ti ti-edit"></i>
                  </a>
                @endcannot
              @endif
              @can('delete progress-billing-invoices')
                <a class="me-1 text-hover delete-record text-decoration-none cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('portal.progress-billing-invoices.destroy', $item->id) }}"><i class="ti ti-trash"></i>
                </a>
              @endcan
              @cannot('delete progress-billing-invoices')
              <a class="me-1 delete-record disabled-tbl-action cursor-not-allowed"><i class="ti ti-trash"></i>
              </a>
              @endcannot
            </span>
            @can('view progress-billing-invoices')
            <a class="px-0 py-2 text-decoration-none cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false" data-trigger="hover">
              <i class="ti ti-dots-vertical"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li>
                <a class="dropdown-item text-decoration-none" href="{{ route('portal.progress-billing-invoices.show',encrypt($item->code)) }}">
                  <i class="ti ti-eye me-1"></i>View Details
                </a>
              </li>
              <li>
                @include('_partials.copy-row')
              </li>
            </ul>
            @endcan
            @cannot('view progress-billing-invoices')
            <a class="px-0 py-2 disabled-tbl-action cursor-not-allowed">
              <i class="ti ti-dots-vertical"></i>
            </a>
            @endcannot
            <!-- End of Index Actions -->
            @else
              <!--Start of Archive Actions -->
              <span class="text-nowrap">
                @can('permanent-delete progress-billing-invoices')
                <a class="me-1 delete-record text-hover text-decoration-none cursor-pointer"
                  data-url="{{ route('portal.progress-billing-invoices.forceDelete', $item->id) }}"
                  data-bs-toggle="modal" data-bs-target="#entity-delete"
                  data-bs-toggle="tooltip" data-bs-placement="top" title="Permanent Delete">
                  <i class="ti ti-trash"></i>
                </a>
                @endcan
                @cannot('permanent-delete progress-billing-invoices')
                <a class="me-1 delete-record disabled-tbl-action cursor-not-allowed">
                  <i class="ti ti-trash"></i>
                </a>
                @endcannot
                @can('restore progress-billing-invoices')
                <a class="me-1 restore-record text-decoration-none" href="javascript:void(0);"
                  data-url="{{ route('portal.progress-billing-invoices.restore', $item->id) }}"
                  data-bs-toggle="modal" data-bs-target="#entity-restore"
                  data-bs-toggle="tooltip" data-bs-placement="top" title="Restore Record">
                  <i class="ti ti-repeat"></i>
                </a>
                @endcan
                @cannot('restore progress-billing-invoices')
                <a class="me-1 restore-record disabled-tbl-action cursor-not-allowed">
                  <i class="ti ti-repeat"></i>
                </a>
                @endcannot
              </span>
              <!--End of Archive Actions -->
            @endif
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="13" class="text-center">
            @include('_partials.empty-with-add')
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
    </div>
    <div class="px-3">
      {!! $invoices->render() !!}
    </div>
</div>
