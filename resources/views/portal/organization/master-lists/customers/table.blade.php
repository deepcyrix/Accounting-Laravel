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
          <th class="dtheader"><input class="form-check-input align-middle checkAll me-3 my-0" type="checkbox" aria-label="Select all records">@sortablelink('code', 'ID')</th>
          <th class="dtheader">Type</th>
          <th class="dtheader">Entry</th>
          <th class="dtheader">Term</th>
          <th class="dtheader">@sortablelink('email')</th>
          <th class="dtheader">@sortablelink('tin')</th>
          <th class="dtheader">@sortablelink('contact_num', 'Contact Num')</th>
          <th class="dtheader">Address</th>
          <th class="dtheader">Status</th>
          <th class="dtheader">@sortablelink('created_at', 'Created At')</th>
          <th class="dtheader text-end">Actions</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($customers as $record)
        <tr>
          <td>
            <input class="form-check-input align-middle me-3 my-0" type="checkbox" aria-label="Select row" value="{{ $record->id }}">
            <a href="{{ route('portal.customers.show', encrypt($record->code)) }}">
              {{ $record->code }}
            </a>
            @if(!empty($dupDetails[$record->id]))
              @php
                $tips = [];
                foreach ($dupDetails[$record->id] as $dup) {
                  $fieldLabel = match($dup['field']) {
                    'email' => 'Email',
                    'tin' => 'TIN',
                    'contact_num' => 'Contact #',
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
          <td>{{ $record->company_name? 'Corporate': 'Individual' }}</td>
          <td class="wrap-requestor">
            @php
              $signals = [];
              if ($record->customerFiles->isNotEmpty()) {
                  $signals[] = 'Has Contract File';
              }
              if ($record->invoices->where('category', 'progress-billing')->isNotEmpty()) {
                  $signals[] = 'Has Progress Billing Invoice';
              }
            @endphp
            {{ $record->entry }}
            @if ($signals)
              <div class="text-muted">{{ implode(' · ', $signals) }}</div>
            @endif
          </td>
          <td>{{ $record->paymentTerm?->name }}</td>
          <td>{{ $record->email }}</td>
          <td>{{ $record->tin }}</td>
          <td>{{ $record->contact_num }}</td>
          <td>
            @if($record->activeAddress())
              <span class="badge badge-pill bg-blue text-capitalize">
                {{ $record->activeAddress()->type ?? '' }}
              </span>
              <br>
            @endif

            {!! $record->activeAddress()->entry ?? '' !!}
            <a class="text-decoration-none" href="{{ route(userSide().'.addresses.book' , [ 'model'=> class_basename($record) ,'id'=> encrypt($record->code), 'storeurl' => true]) }}">
              <i class="ti ti-address-book"></i>
            </a>
          </td>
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
              @can('update customers')
                <a class="me-1 update-record update-customerx text-decoration-none cursor-progress" data-id="{{ $record->id }}" data-bs-toggle="modal" data-bs-target="#modal-create"><i class="ti ti-edit"></i>
                </a>
              @endcan
              @cannot('update customers')
                <a class="me-1 update-record update-customerx disabled-tbl-action cursor-not-allowed"><i class="ti ti-edit"></i>
                </a>
              @endcannot
              @can('delete customers')
                @if($record->salesOrders->count() > 0 || $record->invoices->count() > 0 || $record->projects->count() > 0)
                  @if($record->is_active)
                    <span data-bs-toggle="tooltip" data-bs-placement="top" title="Deactivate this record.">
                      <a class="text-decoration-none text-hover cursor-pointer text-danger"
                          data-bs-toggle="modal"
                          data-bs-target="#entity-deactivate"
                          data-url="{{ route('portal.customers.deactivate', encrypt($record->id)) }}"
                          >
                          <i class="ti ti-plug-off"></i>
                      </a>
                    </span>
                  @else
                  <span data-bs-toggle="tooltip" data-bs-placement="top" title="Activate this record.">
                    <a class="text-decoration-none text-hover cursor-pointer text-success"
                        data-bs-toggle="modal"
                        data-bs-target="#entity-activate"
                        data-url="{{ route('portal.customers.activate', encrypt($record->id)) }}"
                        >
                        <i class="ti ti-plug"></i>
                    </a>
                  </span>
                  @endif
                @else
                  <a class="text-decoration-none text-hover cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('portal.customers.destroy', $record->id) }}"><i class="ti ti-trash"></i>
                  </a>
                @endif
              @endcan
              @cannot('delete customers')
                <a class="disabled-tbl-action cursor-not-allowed"><i class="ti ti-trash"></i>
                </a>
              @endcannot
            </span>
            <!-- End of Index Actions -->
            @else
              <!-- Start of Archive Actions -->
              <span class="text-nowrap">
                @can('permanent-delete customers')
                  <a class="me-1 delete-record text-hover text-decoration-none cursor-pointer"
                    data-url="{{ route('portal.customers.forceDelete', encrypt($record->id)) }}"
                    data-bs-toggle="modal" data-bs-target="#entity-delete"
                    data-bs-toggle="tooltip" data-bs-placement="top" title="Permanent Delete">
                    <i class="ti ti-trash"></i>
                  </a>
                @endcan
                @cannot('permanent-delete customers')
                  <a class="me-1 delete-record disabled-tbl-action"><i class="ti ti-trash"></i></a>
                @endcannot
                @can('restore customers')
                  <a class="me-1 restore-record text-decoration-none cursor-pointer"
                    data-url="{{ route('portal.customers.restore', encrypt($record->id)) }}"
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
          <td colspan="13" class="text-center">
            @include('_partials.empty-with-add')
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
    </div>
    <div class="px-3">
      {!! $customers->render() !!}
    </div>
</div>

