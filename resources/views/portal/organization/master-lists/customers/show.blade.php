@extends('_layouts.portal')

@section('title', $organization->name. ' MasterList Customers')

@section('page-styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
@endsection

@section('header-actions')
@endsection

@section('content')
<div class="container-xl">
  <div class="card">
    <div class="row g-0">
      <div class="col-3 d-md-block border-end">
        @include('portal.organization._partials.masterlist-sidemenu')
      </div>
      <div class="col d-flex flex-column mb-4">
        <div class="card-body">
          <h2 class="mt-1 mb-4">{{ $customer->entry }}'s Profile</h2>
          <div class="row mb-3">
            <div class="col-4">
              <div class="mb-2">
                <span class="me-1">TIN:</span>
                @if ($customer?->tin)
                  {{ $customer?->tin}}
                @else
                <span id="span-tin" class="badge badge-outline text-pink text-capitalize fw-normal fs-6">
                  No TIN found
                </span>
                @endif
              </div>
              <div class="mb-2">
                <span class="me-1">Address:</span>
                @if ($customer->activeAddress())
                  {!! $customer->activeAddress()->entry ?? 'No active Address Found'!!}
                @else
                  <span id="span-address" class="badge badge-outline text-pink text-capitalize fw-normal fs-6">
                    No active Address Found
                  </span>
                @endif
              </div>
              <div class="mb-1">
                <span class="me-1">Email:</span>
                @if ($customer->email)
                  {{ $customer->email }}
                @else
                  <span id="span-email" class="badge badge-outline text-pink text-capitalize fw-normal fs-6">No Email Address Found</span>
                @endif
              </div>
              <div class="mb-1">
                <span class="me-1">Contact:</span>
                @if ($customer->email)
                  {{ $customer->contact_num }}
                @else
                  <span id="span-contact" class="badge badge-outline text-yellow text-capitalize fw-normal fs-6">No Contact Number Found</span>
                @endif
              </div>
            </div>
            <div class="col-auto ms-auto">
            </div>
          </div>
          <div id="tag_container">
            <h3>Project's Invoices</h3>
            <div class="card">
              <div class="table-responsive">
                <table class="table card-table table-vcenter text-nowrap datatable">
                  <thead>
                    <tr>
                      <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
                      <th class="dtheader">Code</th>
                      <th class="dtheader">Status</th>
                      <th class="dtheader">Project</th>
                      <th class="dtheader">Customer</th>
                      <th class="dtheader">Stage</th>
                      <th class="dtheader">Total Paid</th>
                      <th class="dtheader">Total Gross</th>
                      <th class="dtheader text-center">Created At</th>
                    </tr>
                  </thead>
                  <tbody id="entitybody">
                    @forelse ($invoices as $key => $invoice)
                    @php
                      $totalx = 0;
                    @endphp
                      <tr class="group group-start">
                        <td colspan="14" style="background-color: rgb(217, 231, 243); left: 0px; position: sticky;">
                          <div class="d-flex fw-bolder">
                            @php
                              $project = optional($invoice->first())->project;
                            @endphp
                            <div class="text-blue">
                              {{ $project->name }}
                            </div>
                            <div class="ms-auto">
                              <div>
                                Gross amount:
                                {{ $project->amount }}
                              </div>
                              <div>
                                Unbilled:
                                @php
                                  $total = $project->amount - $invoice->sum('total');
                                @endphp
                                {{ $total }}
                              </div>
                              <div>
                                AR Per Invoice:
                                @php
                                  $totalx += $invoice->sum('total') - $invoice->sum('ptd');
                                @endphp
                                {{ $totalx }}
                              </div>
                              <div>
                                Total Collected:
                                {{ $invoice->sum('ptd') }}
                              </div>
                            </div>
                          </div>
                        </td>
                      </tr>
                    @foreach($invoice as $record)
                      <tr>
                        <td><input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $record->id }}">
                        </td>
                        <td>
                          <a href="{{ route('portal.progress-billing-invoices.show',vaultin($record->code)) }}">
                            {{ $record->code }}
                          </a>
                        </td>
                        <td class="text-start">
                          @switch($record->currentStatus()->name)
                            @case('Draft')
                              <span class="mt-2 badge badge-outline text-secondary text-capitalize fw-normal fs-6 mb-2">Draft</span>
                              @break
                            @case('Sent to client')
                              <span class="mt-2 badge badge-outline text-success text-capitalize fw-normal fs-6 mb-2">Sent to client</span>
                              @break
                            @case('Partially collected')
                              <span class="mt-2 badge badge-outline text-primary text-capitalize fw-normal fs-6 mb-2">Partially collected</span>
                              @break
                            @case('Fully collected')
                              <span class="mt-2 badge badge-outline text-warning text-capitalize fw-normal fs-6 mb-2">Fully collected</span>
                              @break
                            @case('Tax certificate on-hand')
                              <span class="mt-2 badge badge-outline text-warning text-capitalize fw-normal fs-6 mb-2">Tax certificate on-hand</span>
                              @break
                            @default
                              <span class="mt-2 badge badge-outline text-info text-capitalize fw-normal fs-6 mb-2">Draft</span>
                          @endswitch
                        </td>
                        <td>{{ optional($record->project)->name }}</td>
                        <td>{{ optional($record->customer)->entry }}</td>
                        <td>{{ optional($record->downpayments->sortByDesc('id')->first())->description }}
                          <p class="text-muted form-text text-green">
                            {{ optional($record->downpayments)->sortByDesc('id')->first()->amt_percentage ?? 0 }}%
                          </p>
                        </td>
                        <td>{{ $record->ptd }}</td>
                        <td>{{ $record->total }}</td>
                        <td class="text-center">{{ $record->created_at->diffForHumans() }}</td>
                      </tr>
                    @endforeach
                    @empty
                    <tr>
                      <td colspan="6" class="text-center">
                        <div class="empty">
                          <div class="mb-3">
                            <i class="ti ti-mood-sad icon" style="font-size: 3rem"></i>
                          </div>
                          <p class="empty-title">No results found</p>
                          <p class="empty-subtitle text-muted">
                            Try adjusting your search or filter to find what you're looking for.
                          </p>
                        </div>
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
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection


@section('modals')
@endsection

@section('vendor-scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection

@section('page-scripts')

<script>

</script>
@endsection
