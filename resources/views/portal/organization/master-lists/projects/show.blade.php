@extends('_layouts.portal')

@section('title', $organization->name. ' Project Details')

@section('vendor-styles')
<link rel="stylesheet" href="{{asset('doi/css/styles/forms/repeater.css')}}">
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/badge.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/timeline.css') }}">
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/modals.css') }}">
<link href="{{asset('doi/css/styles/forms/form-elements.css')}}" rel="stylesheet"/>

<style type="text/css">
  .dtheader {
    background: #f4f7fa !important;
    color: var(--tblr-primary) !important;
  }
  tr.sub-tblheader > th {
    background: transparent !important;
  }
  i.label-icon {
    color: #cbcbca;
    font-size: 1.2em;
  }
  .label-secondary {
    color: #797878;
    font-weight: 500;
  }
  .contract-summary {
    /*border-top: 1px dashed #cbcbca;
    border-bottom: 1px dashed #cbcbca;*/
    border: 1px dashed #cbcbca;
    border-radius: 5px;
  }
  .contract-stat-marker {
    font-size: 0.65em;
  }
  .valign-top {
    vertical-align: top;
  }
  .mid-dot {
    color: #cbcbca;
    font-size: 0.6em;
  }
  #tbl-billing-payment thead {
    border-bottom-width: 3px !important;
  }
  #tbl-billing-payment .total-billed th {
    background: #f4f7fa !important;
  }
  #tbl-billing-payment .draft-section td {
    font-style: italic;
  }
  .col-billing,
  .col-payment {
    border-right: 2px solid #000;
}
.truncate{
  width: 250px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
.truncate.truncated {
    white-space: initial;
    height: auto;
}
.truncate.truncated .truncate-toggle{
  display: none;
}
.truncate-toggle{
  cursor: pointer;
}
.alert-container .alert{
    width: 448px;
    margin-bottom: 0px;
  }

  .table-scroll {
    position: relative;
    width:100%;
    z-index: 1;
    overflow: auto;
    max-height: 88vh;
  }
  .table-scroll table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    white-space: nowrap;
  }

  .table-scroll th:nth-child(1),
  .table-scroll td:nth-child(1) {
    position: -webkit-sticky;
    position: sticky;
    left: 0;
    z-index: 10;
    border-right: 0px solid #ccd6e6;
    color: #2487c8;
    font-weight: normal;
    background: white;
    box-shadow: rgba(17, 17, 26, 0.1) 1px 0px 5px;
    padding-right: 2em;
  }
  .td-term{
    max-width: 200px;
    word-wrap: break-word; 
    overflow-wrap: break-word;
    white-space: normal;
  }
</style>
@endsection

@section('header-actions')
<div class="col-auto ms-auto">
  <div class="alert-container d-flex justify-content-end p-0" id="alert-con">
    @include('_partials.error-alert')
    @include('_partials.warning-alert')
    @include('_partials.danger-alert')
    @include('_partials.info-alert')
  </div>
</div>
@endsection

@section('content')
<div class="container-fluid">
  <div class="card">
    <div class="row g-0">
      <div class="col-2 d-md-block border-end">
        @include('portal.organization._partials.masterlist-sidemenu')
      </div>
      <div class="col d-flex flex-column mb-5">
        <div class="card-body">
          <div class="btn-list d-flex justify-content-end pb-2">
            @if ($activities->count() > 0)
              <a href="" class="btn btn-outline-primary mb-1" data-bs-toggle="modal" data-bs-target="#mdl-activityLog"><i class="ti ti-list-details icon"></i> <span>Show Logs</span></a>
            @endif
          </div>
          <div class="row mb-3">
            <div class="col-lg-3 mb-4">
              <div id="proj-info" class="card">
                <div class="d-flex mb-1">
                  <div class="pt-3 ps-3">
                    <h2 class="mb-0">{{ strtoupper($project->name) }}</h2>
                    <div class="badge badge-link bg-muted-lt text-capitalize label-secondary">
                      #{{ $project->code }}
                    </div>
                  </div>
                  <div class="ms-auto text-end pt-1 pe-1">
                    <div class="dropdown">
                      <a href="#" class="btn btn-ghost-primary px-1" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="ti ti-dots-vertical fs-2"></i>
                      </a>
                      <div class="dropdown-menu dropdown-menu-end">
                        <a href="#" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modal-edit-project"><i class="ti ti-pencil icon me-2"></i>Edit</a>
                        <a href="#" class="dropdown-item text-danger">
                          <span class="text-danger"><i class="ti ti-trash icon me-2"></i>Delete Project</span></a>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="mb-4 ps-3">
                  <table>
                    <tbody class="valign-top">
                      <tr data-bs-toggle="tooltip" data-bs-placement="top" title="Project Status">
                        <td><i class="ti ti-activity icon text-muted me-3"></i></td>
                        <td>
                          @if($project->status)
                            <span class="badge bg-{{ projectBadge($project->status) }} text-capitalize fw-normal fs-6">{{ kebabToWords($project->status) }}</span>
                          @endif
                        </td>
                      </tr>
                      <tr data-bs-toggle="tooltip" data-bs-placement="top" title="Project Lead">
                        <td><i class="ti ti-user-cog icon text-muted me-3"></i></td>
                        <td>
                          {!! $project->lead?? '<span class="disabled-tbl-action"><i>Project Lead</i></span>' !!}
                        </td>
                      </tr>
                      <tr data-bs-toggle="tooltip" data-bs-placement="top" title="Project Location">
                        <td><i class="ti ti-map-pin icon text-muted me-3"></i></td>
                        <td>
                          {!! $project->location?? '<span class="disabled-tbl-action"><i>Project Location</i></span>' !!}
                        </td>
                      </tr>
                      <tr data-bs-toggle="tooltip" data-bs-placement="top" title="Project Category">
                        <td><i class="ti ti-tag icon text-muted me-3"></i></td>
                        <td>
                          {!! ucwords($project->category)?? '<span class="disabled-tbl-action"><i>Project Category</i></span>' !!}
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <div class="d-flex mb-3 ps-3">
                  <p class="disabled-tbl-action">
                    <i>
                    {!! $project->description?? 'Project Description...' !!}
                    </i>
                  </p>
                </div>
              </div>
            </div>
            <div class="col-lg-9 mb-4 border-1">
              <div id="contract-info" class="card">
                <div class="row">
                  <div class="col py-3 ps-3 pe-1">
                    <h3>Contract Info</h3>
                    <div class="mb-2">
                      <table>
                        <tr data-bs-toggle="tooltip" data-bs-placement="top" title="Customer">
                          <td><i class="ti ti-user-star icon text-muted me-3"></i></td>
                          <td>
                            @if($project->customer)
                              <span class="fs-3">{{ $project->customer?->entry }}</span>
                            @else
                              <p class="disabled-tbl-action"><i>Customer Name</i></p>
                            @endif
                          </td>
                        </tr>
                      </table>
                    </div>
                    <div class="mb-2">
                      <div id="proj-id" class="mb-1" data-bs-toggle="tooltip" data-bs-placement="top" title="Contract Date">
                        <i class="ti ti-calendar icon text-muted me-3"></i>{{ date('M d, Y', strtotime($project->contract_date ?? '')) }}
                        @if($project->amended_date)
                        <span class="text-muted fs-5">(Amended on {{ date('M d, Y', strtotime($project->amended_date ?? '')) }})</span>
                        @endif
                      </div>
                    </div>
                    <div class="mb-2">
                      <table>
                        <tr>
                          <td><i class="ti ti-calendar-event icon text-muted me-3"></i></td>
                          <td>
                            <div class="row">
                              <div class="col-auto me-1">
                                <div class="fs-5 mb-1">Start Date</div>
                                <div>
                                  {!! $project->start_date ?? '<div class="text-center"><span class="disabled-tbl-action"><i>-</i></span></div>' !!}
                                </div>
                              </div>
                              <div class="col-auto me-3">
                                <div class="fs-5 mb-1">Expected Completion Date</div>
                                <div>
                                  {!! $project->completion_date ?? '<div class="text-center"><span class="disabled-tbl-action"><i>-</i></span></div>' !!}
                                </div>
                              </div>
                            </div>
                          </td>
                        </tr>
                      </table>
                    </div>
                    <div class="mb-2">
                      <table>
                        <tr class="valign-top" data-bs-toggle="tooltip" data-bs-placement="top" title="Contract Signatories">
                          <td><i class="ti ti-writing-sign icon text-muted me-3"></i></td>
                          <td>
                            <table>
                              <tr class="valign-top">
                                <td><span class="label-secondary me-2">Client:</span></td>
                                <td>
                                  <i>{!! $project->sig_client?? '<span class="disabled-tbl-action">Contract Signatory</span>' !!}</i>
                                </td>
                              </tr>
                              <tr class="valign-top">
                                <td><span class="label-secondary me-2">Contractor:</span></td>
                                <td>
                                  <i>{!! $project->sig_contractors ?? '<span class="disabled-tbl-action">Contract Signatory</span>' !!}</i>
                                </td>
                              </tr>
                            </table>
                          </td>
                        </tr>
                      </table>
                    </div>
                    <div class="mb-2">
                      <div class="mb-1" data-bs-toggle="tooltip" data-bs-placement="top" title="Contract Tax Type">
                        <span class="badge badge-outline text-muted text-capitalize fs-6 me-3">Tax</span>
                        {{-- {!! $project->tax_type ?? '<span class="disabled-tbl-action"><i>Tax Type</i></span>' !!} --}}
                        @switch($project?->tax_type)
                          @case('vatz')
                            VAT-Zero Rated
                            @break
                          @case('vatx')
                            VAT-Exempt
                            @break
                          @case('vat')
                            VAT-Sales
                            @break
                          @case('non-vat')
                            Non-VAT
                            @break
                          @default
                          <span class="disabled-tbl-action"><i>Tax Type</i></span>
                        @endswitch
                      </div>
                    </div>
                  </div>
                  <div class="col-7 ps-1 pt-1 pe-1">
                    {{-- @php
                      $percentOfValue = ($project->invoices?->sum('ptd') / $project->amount ?? '0') * 100;
                      $progressClass = 'bg-muted';
                      if ($percentOfValue > 0 && $percentOfValue <= 30) {
                          $progressClass = 'bg-orange';
                      } elseif ($percentOfValue > 30 && $percentOfValue <= 60) {
                          $progressClass = 'bg-yellow';
                      } elseif ($percentOfValue > 60 && $percentOfValue < 100) {
                          $progressClass = 'bg-cyan';
                      } elseif ($percentOfValue >= 100) {
                          $progressClass = 'bg-green';
                      }
                    @endphp --}}
                    @php
                      $percentOfValue = 0;
                      $denominator = $project->amount ?? 1; // Set a default denominator if $project->amount is not set

                      if ($project->invoices->isNotEmpty() && $denominator != 0) {
                          $percentOfValue = ( $invoicesx->sum('total') / $denominator) * 100;
                      }

                      $progressClass = 'bg-muted';

                      if ($percentOfValue > 0 && $percentOfValue <= 30) {
                          $progressClass = 'bg-orange';
                      } elseif ($percentOfValue > 30 && $percentOfValue <= 60) {
                          $progressClass = 'bg-yellow';
                      } elseif ($percentOfValue > 60 && $percentOfValue < 100) {
                          $progressClass = 'bg-cyan';
                      } elseif ($percentOfValue >= 100) {
                          $progressClass = 'bg-green';
                      }
                    @endphp

                    <div class="row mb-3">
                      <div class="col pt-3">
                        <div class="fs-5 mb-1">Project Completion</div>
                        <div class="d-flex d-inline align-items-center">
                          <div class="progress progress-xs">
                            <div class="progress-bar {{ $progressClass }}" style="width:{{ format2Dec($percentOfValue) }}%"></div>
                          </div>
                          {{-- <div class="ms-2">30%</div> --}}
                          <div class="ms-2">{{ numReport($percentOfValue) }}%</div>
                        </div>
                      </div>
                      <div class="col-auto text-end pb-0 mb-0 pt-0 pe-2">
                        <div class="dropdown">
                          <a href="#" class="btn btn-ghost-primary px-1 mb-0" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="ti ti-dots-vertical fs-2"></i>
                          </a>
                          <div class="dropdown-menu dropdown-menu-end">
                            <a href="#" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modal-edit-contract"><i class="ti ti-pencil icon me-2"></i>Edit</a>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="contract-summary pt-2 mb-3">
                      <div class="d-flex px-3">
                        <span class=" mb-1">Total Contract Price <span class=
                          "text-muted fs-6"><i>(ex. VAT) </i></span>: </span>
                        <span class="fs-3 ms-auto text-end">{{ monefy($project->exvat ?? '0', getDocSymbol($project)) }}</span>

                        {{-- ====== If empty: Default to 0% =======--}}
                      </div>
                      <div class="d-flex px-3">
                        <span class="mb-1">Total Billed:</span>
                        <span class="fs-3 ms-auto text-end">
                          {{ monefy($invoicesx->sum('total'), getDocSymbol($project)) }}
                        </span>

                        {{-- ======
                        * Default is 0%
                        * Based from Invoiced Item, to derive the amount: total the invoiced amounts =======--}}
                      </div>
                      <div class="d-flex px-3">
                        <span class="mb-1">Total Paid:</span>
                        <span class="fs-3 ms-auto text-end">
                          {{ monefy($invoicesx->sum('ptd'), getDocSymbol($project)) }}
                        </span>

                        {{-- ======
                        * Default is 0%
                        * Total the paid amounts =======--}}
                      </div>

                      <div class="table-responsive mt-1">
                        <table class="table card-table table-vcenter text-nowrap border rounded">
                          <thead>
                            <tr>
                              <th class="dtheader"></th>
                              <th class="dtheader text-end py-1">Amount Ex. VAT</th>
                              <th class="dtheader text-end py-1">VAT</th>
                              <th class="dtheader text-end py-1">Total</th>
                            </tr>
                          </thead>
                          <tbody class="fs-5">
                            <tr>
                              <td class="py-1">Contract Price</td>
                              <td class="text-end py-1">{{ format2Dec($project->exvat) ?? '0' }}</td>
                              <td class="text-end py-1">{{ format2Dec($project->vat) ?? '0' }}</td>
                              <td class="text-end py-1">{{ format2Dec($project->amount) ?? '0' }}</td>
                            </tr>
                            <tr>
                              <td class="py-1">Billed</td>
                              <td class="text-end py-1">
                                {{ format2Dec($invoicesx->sum('subtotal_sales')) }}
                              </td>
                              <td class="text-end py-1">
                                {{ format2Dec($invoicesx->sum('vat')) }}
                              </td>
                              <td class="text-end py-1">
                                {{ format2Dec($invoicesx->sum('total')) }}
                              </td>
                            </tr>
                            <tr>
                              <td class="py-1">Paid</td>
                              <td class="text-end py-1">
                                {{ format2Dec(round($totalPaidEx,2)) }}
                              </td>
                              <td class="text-end py-1">
                                {{ format2Dec(round($totalPaidVat,2)) }}
                              </td>
                              <td class="text-end py-1">
                                {{ format2Dec($invoicesx->sum('ptd')) }}
                              </td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                  <div class="col-auto ps-0">
                  </div>
                </div>
              </div>
            </div>
            <div class="col-lg-4 mb-3">
              <div class="card overflow-auto" style="max-height: 285px; height: 285px;">
                <div class="card-header d-flex py-2">
                  <h3 class="card-title">Vendors</h3>
                  {{-- <button class="store-contract btn btn-sm-new-variation btn-outline-primary ms-auto" 
                    type="button" 
                    data-bs-toggle="modal" 
                    data-bs-target="#modal-edit-files"
                    >
                    <i class="ti ti-plus fs-3 me-1"></i> Add Vendor
                  </button> --}}
                </div>
                <div class="card mb-2">
                  <div class="table-responsive">
                    <table class="table card-table table-vcenter">
                      <thead>
                        <tr>
                          <th class="dtheader">Name</th>
                          <th class="dtheader text-center">Action</th>
                        </tr>
                        <tbody>
                          @forelse ($project->vendors as $vendor)
                            <tr>
                              <!-- Code -->
                              <td>
                                <a 
                                  href="{{ route('portal.vendors.show', encrypt($vendor->code)) }}" 
                                  target="_blank"
                                  data-bs-toggle="tooltip" data-bs-placement="top" title="{{ $vendor->code }}">
                                  {{ $vendor->entry }}
                                </a>
                              </td>
                              <td class="text-center">
                                <span class="text-nowrap">
                                  <a class="me-1 update-term text-decoration-none text-danger cursor-pointer" 
                                    {{-- data-id="" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#modal-remove-vendor"  --}}
                                    role="button"
                                    data-bs-placement="top" 
                                    title="Remove Vendor [Under Maintenance]"
                                    disabled>
                                    <i class="ti ti-x"></i>
                                  </a>
                                </span>
                              </td>
                            </tr>
                          @empty
                            <td colspan="3">
                              @include('portal.organization.master-lists.projects.empty-table')
                            </td>
                          @endforelse
                        </tbody>
                      </thead>
                    </table>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-lg-8 mb-3">
              <div class="card mb-3">
                <div class="card-header d-flex py-2">
                  <h3 class="card-title">Contract Files</h3>
                  <button class="store-contract btn btn-sm-new-variation btn-outline-primary ms-auto" type="button" data-bs-toggle="modal" data-bs-target="#modal-edit-files">
                    <i class="ti ti-plus fs-3 me-1"></i> Add File
                  </button>
                </div>
                <table class="table card-table table-vcenter">
                  <thead>
                    <tr>
                      <th class="dtheader">Contract No</th>
                      <th class="dtheader">Status</th>
                      <th class="dtheader text-center">File</th>
                      <th class="dtheader">Contract Date</th>
                      <th class="dtheader">Doc Type</th>
                      <th class="dtheader">Date Uploaded</th>
                      <th class="dtheader w-1"></th>
                    </tr>
                  </thead>
                  <tbody>
                    @forelse($project->files as $contract)
                    <tr>
                      <td>{{ $contract->code }}</td>
                      <td>
                        <span class="contract-stat-marker badge badge-pill bg-{{ $contract->is_active? 'primary':'secondary' }}">{{ $contract->is_active? 'Active': 'Inactive' }}</span>
                      </td>
                      <td>

                        <!-- Uploaded File Card -->
                        @if ($contract->filepath())
                          <a target="_blank" href="{{ route('portal.media-files.retrieve', $contract->ff_uuid) }}" class="card card-sm p-0">
                            <div class="card-body p-2">
                              <div class="row align-items-center">
                                <div class="col-auto">
                                  <span class="avatar avatar-sm bg-muted-lt"><i class="ti ti-file-description icon"></i></span>
                                </div>
                                <div class="col ps-1">
                                  <span>{{ $contract->remarks ?? '' }}</span>
                                  <div class="text-muted fs-5">
                                    {{ strtoupper(pathinfo($contract->filepath(), PATHINFO_EXTENSION)) }}
                                    <i class="ti ti-point-filled mid-dot"></i>
                                    {{ getFileSize($contract->filepath()) }}
                                  </div>
                                </div>
                              </div>
                            </div>
                          </a>
                        @endif

                        <!-- Document Link Card -->
                        @if ($contract->document_link)
                          <a target="_blank" href="{{ $contract->document_link }}" class="card card-sm p-0">
                            <div class="card-body p-2">
                              <div class="row align-items-center">
                                <div class="col-auto">
                                  <span class="avatar avatar-sm bg-muted-lt"><i class="ti ti-link icon"></i></span>
                                </div>
                                <div class="col ps-1">
                                  <span>Document Link</span>
                                  <div class="text-muted fs-5 text-truncate" title="{{ $contract->document_link }}">
                                    {{ parse_url($contract->document_link, PHP_URL_HOST) }}
                                  </div>
                                </div>
                              </div>
                            </div>
                          </a>
                        @endif
                      </td>
                      <td>{{ date('M d, Y', strtotime($contract->contract_date)) ?? '' }}</td>
                      <td>{{ ucfirst($contract->type) }}</td>
                      {{-- <td>v3</td> --}}
                      <td>{{ date('M d, Y', strtotime($contract->created_at)) ?? '' }}</td>
                      <td class="w-1 p-0">
                        <div class="dropdown">
                          <a href="#" class="btn btn-ghost-primary px-0" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="ti ti-dots-vertical fs-3"></i>
                          </a>
                          <div class="dropdown-menu dropdown-menu-end">
                            <a href="javascript:void(0);" class="dropdown-item update-contract" data-bs-toggle="modal" data-id="{{ $contract->id }}" data-bs-target="#modal-edit-files">
                              <i class="ti ti-pencil icon me-2"></i>Edit
                            </a>
                            <a href="javascript:void(0);" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('portal.contract-files.destroy', $contract->id) }}">
                              <span class="text-danger"><i class="ti ti-trash icon me-2"></i>Delete</span>
                            </a>
                          </div>
                        </div>
                      </td>
                    </tr>
                    @empty
                    <tr>
                      <td colspan="7">
                        @include('portal.organization.master-lists.projects.empty-table')
                      </td>
                    </tr>
                    @endforelse
                  </tbody>
                </table>
              </div>
            </div>

            <div class="col-lg-6 mb-3">
              <div class="card mb-3">
                <div class="card-header d-flex py-2">
                  <h3 class="card-title">Contract Payment Terms</h3>
                  <button class="btn btn-sm-new-variation btn-outline-primary ms-auto store-term" type="button" data-bs-toggle="modal" data-bs-target="#modal-edit-terms">
                    <i class="ti ti-plus fs-3 me-1"></i> Add Term
                  </button>
                </div>
                <div class="table-scroll">
                  <table class="table card-table table-responsive table-vcenter">
                    <thead>
                      <tr>
                        <th class="dtheader">Term</th>
                        <th class="dtheader text-end">Percentage</th>
                        {{-- <th class="dtheader">Currency</th> --}}
                        <th class="dtheader text-end">Amount</th>
                        <th class="dtheader text-center">Target Billing Date</th>
                        {{-- <th class="dtheader">Contract File</th> --}}
                        <th class="dtheader text-center">Actions</th>
                      </tr>
                    </thead>
                    <tbody class="entitybody">
                      @forelse ($project->terms as $term)
                        <tr>
                          <td class="td-term">{{ $term->term }}</td>
                          <td class="text-end">{{ $term->percentage }}%</td>
                          {{-- <td style="max-width: 50px;" class="text-end">
                            {{ $term->moneyable?->iso_code ?? 'PHP' }}
                          </td> --}}
                          <td style="max-width: 300px;" class="text-end">
                            {{ accting_format($term->amount) }}
                          </td>
                          <td class="text-center">{{ date('M Y', strtotime($term->target_date)) }}</td>
                          <td class="text-center">
                            <span class="text-nowrap">
                              <a class="me-1 update-term text-decoration-none cursor-pointer" data-id="{{ $term->id }}" data-bs-toggle="modal" data-bs-target="#modal-edit-terms" role="button">
                                <i class="ti ti-edit"></i>
                              </a>
                              @if($term->invoice)
                                <a class="text-hover disabled-tbl-action cursor-not-allowed"
                                data-bs-toggle="tooltip" data-bs-placement="top" 
                                title="Unable to Delete: This item has associated invoices, preventing its removal.">
                                  <i class="ti ti-trash"></i>
                                </a>
                              @else
                                <a class="text-hover text-decoration-none cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('portal.contract-terms.destroy', $term->id) }}"><i class="ti ti-trash"></i>
                                </a>
                              @endif
                            </span>
                          </td>
                        </tr>
                      @empty
                        <tr>
                          <td colspan="6">
                            @include('portal.organization.master-lists.projects.empty-table')
                          </td>
                        </tr>
                      @endforelse
                    </tbody>
                    @if($project->terms->count() > 0)
                    <tfoot>
                      <tr>
                        <th></th>
                        <th></th>
                        @php
                          $totalPercent = $project->terms()->sum('percentage');
                          $colorSum = $totalPercent == 0? 'muted' : ($totalPercent > 0 && $totalPercent < 100? 'yellow' : 'green');
                        @endphp
                        <th class="text-{{ $colorSum }} text-end">{{ decimy($project->terms()->sum('percentage')) }}%</th>
                        <th class="text-{{ $colorSum }} text-end">{{ monefy($project->terms()->sum('amount'), getDocSymbol($project)) }}</th>
                        <th colspan="2"></th>
                      </tr>
                    </tfoot>
                    @endif
                  </table>
                </div>
              </div>
            </div>
            <div class="col-lg-6 mb-3">
              <div class="card mb-3">
                <div class="card-header d-flex py-2">
                  <h3 class="card-title">Contract Item/Service</h3>
                  <button class="btn btn-sm-new-variation btn-outline-primary ms-auto store-service" type="button" data-bs-toggle="modal" data-bs-target="#modal-edit-service">
                    <i class="ti ti-plus fs-3 me-1"></i> Line
                  </button>
                </div>
                <table class="table card-table">
                  <thead>
                      <tr>
                        <th class="dtheader">Item</th>
                        <th class="dtheader">Description</th>
                        {{-- <th class="dtheader">Currency</th> --}}
                        <th class="dtheader text-end">Amt/Quantity</th>
                        <th class="dtheader text-center">Actions</th>
                      </tr>
                    </thead>
                    <tbody id="entitybody">
                      @forelse($project->serviceItems as $serviceItem)
                      <tr>
                        <td>{{ $serviceItem->name }}</td>
                        <td>
                          <div class="fw-bold">{{ $serviceItem->description }}</div>
                          <ul>
                            @foreach($serviceItem->breakdowns as $breakdown)
                            <li>{{ $breakdown->description }}</li>
                            @endforeach
                          </ul>
                        </td>
                        {{-- <td style="max-width: 50px;" class="text-end">
                          {{ $serviceItem->moneyable?->iso_code ?? 'PHP' }}
                        </td> --}}
                        <td style="max-width: 300px;" class="text-end">
                          <div class="text-end">
                            {{ accting_format($serviceItem->amount) }}
                          </div>
                          <ul>
                            @foreach($serviceItem->breakdowns as $breakdown)
                            <li>{{ $breakdown->qty }}</li>
                            @endforeach
                          </ul>
                        </td>
                        <td class="text-center">
                          <span class="text-nowrap">
                            <a class="me-1 update-service text-decoration-none cursor-pointer" data-id="{{ $serviceItem->id }}"data-bs-toggle="modal" data-bs-target="#modal-edit-service" role="button">
                              <i class="ti ti-edit"></i>
                            </a>
                            <a class="text-decoration-none text-hover cursor-pointer" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('portal.service-items.destroy', $serviceItem->id) }}"><i class="ti ti-trash"></i>
                            </a>
                          </span>
                        </td>
                      </tr>
                      @empty
                      <tr>
                        <td colspan="5">
                          @include('portal.organization.master-lists.projects.empty-table')
                        </td>
                      </tr>
                      @endforelse
                    </tbody>
                </table>
              </div>
            </div>

            <div class="col-lg-12 mb-3">
              <div class="card mb-3">
                <div class="card-header d-flex py-2">
                  <h3 class="card-title">Billing and Payment Info (Progress Billing)</h3>
                  <a class="btn btn-sm-new-variation btn-outline-primary text-decoration-none ms-auto" type="button" href="{{ route('portal.progress-billing-invoices.create', ['customer_id' => encrypt($project->customer_id), 'project_id' => encrypt($project->id)]) }}">
                    <i class="ti ti-plus fs-3 me-1"></i> Create Invoice
                  </a>
                </div>

                <div class="table-responsive">
                  <table id="tbl-billing-payment" class="table card-table text-nowrap table-bordered">
                    <thead>
                      <tr>
                        <th rowspan="2" class="dtheader w-1"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
                        <th rowspan="2" class="dtheader text-end align-middle" >Contract Term %</th>
                        <th rowspan="2" class="dtheader text-end align-middle">Amount</th>
                        <th colspan="3" class="dtheader text-center">Billing</th>
                        <th colspan="4" class="dtheader text-center">Payment</th>
                      </tr>
                      <tr class="sub-tblheader">
                        <th>INVID</th>
                        <th>Invoice Date</th>
                        <th>Invoice Due Date</th>
                        <th>Invoice Status</th>
                        <th class="text-end">Paid to Date</th>
                        <th class="text-end">Outstanding Balance</th>
                        <th class="text-center">Aging Days</th>
                      </tr>
                    </thead>
                    <tbody id="entitybody">
                      @php
                        $totalPercent = 0;
                        $totalAmount = 0;
                        $totalPtd = 0;
                        $totalOb = 0;
                      @endphp
                      @forelse ($termDrafts->where('status','!=','Draft') as $term)
                        @php
                          $totalPercent += $term['term']->percentage;
                          $totalAmount += $term['term']->amount;
                          $totalPtd += $term['invoice']?->ptd;
                          $totalOb += $term['invoice']?->balance;
                        @endphp
                        <tr>
                          <td></td>
                          <td class="text-end">
                            <div>
                              {{$term['term']->term}} : {{$term['term']->percentage}}%
                            </div>
                            {{-- <span class="text-primary truncate-toggle">read more</span> --}}
                          </td>
                          <td class="text-end">{{ format2Dec($term['term']->amount) }}</td>
                          <td><a href="{{ route(userside().'.progress-billing-invoices.show',encrypt($term['invoice']?->code)) }}" target="_blank">{{ $term['invoice']?->code }}</a></td>
                          <td class="text-center">{{ date('M d, Y', strtotime($term['invoice']?->inv_date)) }}</td>
                          <td class="text-center">{{ date('M d, Y', strtotime($term['invoice']?->due_date)) }}</td>
                          <td>
                            @switch($term['status'])
                              @case('Sent to client')
                                <span class="badge badge-outline text-success text-capitalize fw-normal fs-6">Sent to client</span>
                                @break
                              @case('Partially collected')
                                <span class="badge badge-outline text-primary text-capitalize fw-normal fs-6">Partially collected</span>
                                @break
                              @case('Fully collected')
                                <span class="badge badge-outline text-warning text-capitalize fw-normal fs-6">{{ $term['invoice']->tax_code_id? 'Tax Certificate Receivable': 'Fully collected'}}</span>
                                @break
                              @case('Tax certificate on-hand')
                                <span class="badge badge-outline text-warning text-capitalize fw-normal fs-6">Tax certificate on-hand</span>
                                @break
                              @default
                                <span class="badge badge-outline text-info text-capitalize fw-normal fs-6">Draft</span>
                            @endswitch
                            {{-- <span class="badge badge-outline text-success text-capitalize fw-normal fs-6">
                              {{ $term['status'] }}
                            </span> --}}
                          </td>
                          <td class="text-end">
                            {{ format2Dec($term['invoice']?->ptd) }}
                          </td>
                          <td class="text-end">{{ format2Dec($term['invoice']?->balance) }}</td>
                          <td class="text-center">
                            @if ($term['status'] == 'Fully collected' || $term['status'] == 'Tax certificate on-hand')
                              <span class="badge badge-link bg-green-lt text-capitalize fw-normal fs-6">Fully Paid</span>
                            @else
                              {{ daysPastDue($term['invoice']?->due_date, date('Y-m-d')) ?? 0 }}
                            @endif
                          </td>
                        </tr>
                      @empty
                        <tr>
                          <td colspan="10">
                            @include('portal.organization.master-lists.projects.empty-table')
                          </td>
                        </tr>
                      @endforelse

                      {{-- ====== If empty: =======
                      <tr>
                        <td colspan="10">
                          @include('portal.organization.master-lists.projects.empty-table')
                        </td>
                      </tr>
                       ====== If empty end ==== --}}
                    </tbody>
                    <tbody class="total-billed">
                      @php
                        $textClass = 'text-muted';
                        if ($totalPercent == 0) {
                            $textClass = 'text-muted';
                        } elseif ($totalPercent > 0.01 && $totalPercent <= 99.99) {
                            $textClass = 'text-yellow';
                        }
                        elseif ($totalPercent >= 100) {
                            $textClass = 'text-green';
                        }
                      @endphp
                      <tr>
                        <th></th>
                        <th class="{{ $textClass }} text-end">{{ $totalPercent }}%</th>
                        <th class="{{ $textClass }} text-end">{{ format2Dec($totalAmount) }}</th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th class="text-muted text-end">{{ format2Dec($totalPtd) }}</th>
                        <th class="text-muted text-end pe-2">{{ format2Dec($totalOb) }}</th>
                        <th></th>
                      </tr>
                    </tbody>

                    {{-- ====== !!! NOTES NOTES NOTES !!!
                        *
                        * For Billing and Info totals color coding (tbody with class="total-billed" above),
                        * Applied to Contract Term% and Amount columns:
                        *
                        * Default: 0.00% (text-muted)
                        *
                        * 0.01-99.99% or any value above 0.00 and below 100.00 (text-yellow)
                        *
                        * 100% (text-green)
                        *
                      ====== NOTES end ==== --}}
                    <tbody class="draft-section">
                      @foreach($termDrafts->where('status','Draft') as $term)
                      <tr>
                        <td></td>
                        <td class="text-end">
                            <div>
                              {{$term['term']->term}} : {{$term['term']->percentage}}%
                            </div>
                            {{-- <span class="text-primary truncate-toggle">read more</span> --}}
                        </td>
                        <td class="text-muted text-end">{{ format2dec($term['term']->amount) }} </td>
                        <td><a href="{{ route(userside().'.progress-billing-invoices.show',encrypt($term['invoice']?->code)) }}" target="_blank">{{ $term['invoice']?->code }}</a></td>
                        <td class="text-muted text-center">{{ date('M d, Y', strtotime($term['invoice']?->inv_date)) }}</td>
                        <td class="text-muted text-center">{{ date('M d, Y', strtotime($term['invoice']?->due_date)) }}</td>
                        <td><span class="badge badge-outline text-muted text-capitalize fw-normal fs-6">{{ $term['status'] }}</span></td>
                        <td class="text-end"><span class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6">Unbilled</span>
                        </td>
                        <td class="text-end">
                          <span class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6">Unbilled</span>
                        </td>
                        <td class="text-center">
                          <span class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6">Unbilled</span>
                        </td>
                      </tr>
                      @endforeach
                  </table>
                </div>
              </div>
            </div>
            @if($allInvoices->count() > 0)
            <div class="col-lg-12 mb-3">
              <div class="card mb-3">
                <div class="card-header d-flex py-2">
                  <h3 class="card-title">Billing and Payment Info (Sales and Service)</h3>
                  <div class="dropdown ms-auto">
                    <button id="create-dropdown" class="btn btn-sm-new-variation btn-outline-primary ms-auto dropdown-toggle" data-bs-boundary="viewport" data-bs-toggle="dropdown">
                      <i class="ti ti-plus me-1 icon"></i>Create Invoice
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                      <a class="dropdown-item" id="quick-create-dropdown" href="{{ route('portal.sales-invoices.create', ['customer_id' => $project->customer_id, 'project_id' => $project->id]) }}">
                        <i class="ti ti-comet me-2"></i>Sales Invoice
                      </a>
                      <a class="dropdown-item" id="full-create-dropdown" href="{{ route('portal.service-invoices.create', ['customer_id' => $project->customer_id, 'project_id' => $project->id]) }}">
                        <i class="ti ti-list-details me-2"></i>Service Invoice
                      </a>
                    </div>
                  </div>
                  {{-- <a class="btn btn-sm-new-variation btn-outline-primary ms-auto" type="button" href="{{ route('portal.progress-billing-invoices.create', ['customer_id' => $project->customer_id, 'project_id' => $project->id]) }}">
                    <i class="ti ti-plus fs-3 me-1"></i> Create Invoice
                  </a> --}}
                </div>
                <div id="tag_container">
                  @include('portal.organization.master-lists.projects.table-invoice-show')
                </div>
              </div>
            </div>
            @endif
            {{-- <div class="col-lg-12 mb-3">
              @include('_partials.displays.activity-log-detailed', ['activities' => $activities, 'entity' => 'Project'])
            </div> --}}
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('modals')
@include('_partials.modals.repeater-delete')
@include('_partials.modals.delete', ['entity' => 'Contract Term'])
{{-- <x-modal.form id="modal-remove-vendor" title="Remove Vendor" button="Remove Vendor">
  <div class="modal-body text-center py-4">
    <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-danger icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 9v2m0 4v.01" /><path d="M5 19h14a2 2 0 0 0 1.84 -2.75l-7.1 -12.25a2 2 0 0 0 -3.5 0l-7.1 12.25a2 2 0 0 0 1.75 2.75" /></svg>
    <h3>Are you sure?</h3>
    <div class="text-muted">Do you really want to remove this <b>Vendor</b>? All related data will also be deleted.</div>
  </div>
</x-modal.form> --}}
  <div class="modal modal-blur fade" id="modal-edit-project" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Project Info</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
          <form class="needs-validation" novalidate action="{{ route('portal.projects.update', $cipher) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PATCH')
            <input type="hidden" name="source" value="info">
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label">Name</label>
              <input type="text" class="form-control" name="name" placeholder="Project Name" value="{{ $project->name }}" required>
              @include('_partials.validation', [
                'invalid' => 'enter project name'
              ])
            </div>
            <div class="w-100 mb-3">
              <label class="form-label">Status</label>
               <select id="proj-stat" class="form-select w-100" name="status" required>
                <option value="" {{ !$project->status? 'selected':'' }}>Select</option>
                <option value="not-started" {{ $project->status == 'not-started'? 'selected':'' }}>Not Started</option>
                <option value="in-progress" {{ $project->status == 'in-progress'? 'selected':'' }}>In Progress</option>
                <option value="on-hold" {{ $project->status == 'on-hold'? 'selected':'' }}>On-Hold</option>
                <option value="completed" {{ $project->status == 'completed'? 'selected':'' }}>Completed</option>
                <option value="cancelled" {{ $project->status == 'cancelled'? 'selected':'' }}>Cancelled</option>
              </select>
              @include('_partials.validation', [
                'invalid' => 'select status'
              ])
            </div>
            <div class="mb-3">
              <label class="form-label">Lead</label>
              <input type="text" class="form-control" name="lead" placeholder="Project Lead" value="{{ $project->lead }}">
            </div>
            <div class="mb-3">
              <label class="form-label">Location</label>
              <input type="text" class="form-control" name="location" placeholder="Project Location" value="{{ $project->location }}">
            </div>
            <div class="mb-3">
              <label class="form-label">Description <span class="form-label-description">56/250</span></label>
              <textarea class="form-control" name="description" rows="2" placeholder="Project Description">{{ $project->description }}</textarea>
            </div>
            <div class="w-100 mb-3">
              <label class="form-label">Categories</label>
              <select id="proj-type-tag" class="tblr-input-round w-100" name="categories[]" multiple="multiple">
                <option value="industrial" {{ \Str::contains($project->category, 'industrial')? 'selected':'' }}>Industrial</option>
                <option value="commercial" {{ \Str::contains($project->category, 'commercial')? 'selected':'' }}>Commercial</option>
                <option value="residential" {{ \Str::contains($project->category, 'residential')? 'selected':'' }}>Residential</option>
              </select>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn ms-auto" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary">Save</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="modal modal-blur fade" id="modal-edit-contract" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Contract Info</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="{{ route('portal.projects.update', $cipher) }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PATCH')
        <input type="hidden" name="source" value="contract">
        <div class="modal-body row">
          <div class="col-12">
            <div class="row">
              <div class="col-6">
                <div class="mb-3">
                  <label class="form-label">Customer</label>
                  <div class="col-12 mb-3">
                    <select class="customer-select" name="customer_id">
                      @foreach($customers as $customer)
                      <option value="{{ $customer->id }}" {{ $project->customer_id == $customer->id? 'selected':'' }}>{{ $customer?->entry }}</option>
                      @endforeach
                    </select>
                  </div>
                </div>
              </div>
              <div class="col-6">
                <div class="mb-3 ps-1">
                  <label class="form-label">Tax Type</label>
                  <select class="form-select" name="tax_type">
                    <option value="non-vat"
                    {{ $project->tax_type == "non-vat" ? 'selected' : ''}}>
                      NON-VAT
                    </option>
                    <option value="vat"
                    {{ $project->tax_type == "vat" ? 'selected' : ''}}>
                      VAT-Sales
                    </option>
                    <option value="vatz"
                    {{ $project->tax_type == "vatz" ? 'selected' : ''}}>
                      VAT-Zero Rated
                    </option>
                    <option value="vatx"
                    {{ $project->tax_type == "vatx" ? 'selected' : ''}}>
                      VAT-Exempt
                    </option>
                  </select>
                </div>
              </div>
            </div>
          </div>
          <div class="col-12">
            <div class="row">
              <div class="col-6">
                <div class="mb-3">
                  <label class="form-label">Total Contract Price <span class=
                    "text-muted fs-5"><i>VAT-exclusive</i></span></label>
                  <input class="maskedInput form-control" data-hidden-input="projectAmt" value="{{ $project->exvat }}" />
                  <input type="hidden" id="projectAmt" name="exvat" />
                </div>
              </div>
              <div class="col-6">
                <div class="mb-3">
                  <label class="form-label">VAT Amount</label>
                  <input class="maskedInput form-control" data-hidden-input="vatAmt" value="{{ $project->vat }}" placeholder="0.00" min="0" />
                  <input type="hidden" id="vatAmt" name="vat" />
                </div>
              </div>
            </div>
          </div>
          <div class="col-12">
            <div class="row">
              <div class="col-6">
                <div class="mb-3">
                  <label class="form-label">Start Date</label>
                  <div class="input-icon">
                    <span class="input-icon-addon">
                      <i class="ti ti-calendar icon"></i>
                    </span>
                    <input class="form-control" type="date" name="start_date" placeholder="Select a date" id="datepicker-icon-prepend" value="{{ $project->start_date ?? date('Y-m-d') }}"/>
                  </div>
                </div>
              </div>
              <div class="col-6">
                <div class="mb-3">
                  <label class="form-label">Expected Completion Date</label>
                  <div class="input-icon">
                    <span class="input-icon-addon">
                      <i class="ti ti-calendar icon"></i>
                    </span>
                    <input class="form-control" type="date" name="completion_date" placeholder="Select a date" id="datepicker-icon-prepend" value="{{ $project->completion_date ?? date('Y-m-d') }}"/>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-12">
            <div class="row">
              <div class="col-6">
                <div class="mb-3">
                  <label class="form-label">Contract Date</label>
                  <div class="input-icon">
                    <span class="input-icon-addon">
                      <i class="ti ti-calendar icon"></i>
                    </span>
                    <input class="form-control" type="date" name="contract_date" placeholder="Select a date" id="datepicker-icon-prepend" value="{{ $project->contract_date ?? date('Y-m-d') }}"/>
                  </div>
                </div>
              </div>
              <div class="col-6">
                <div class="mb-3">
                  <label class="form-label">Amended Date</label>
                  <div class="input-icon">
                    <span class="input-icon-addon">
                      <i class="ti ti-calendar icon"></i>
                    </span>
                    <input class="form-control" type="date" name="amended_date" placeholder="Select a date" id="datepicker-icon-prepend" value="{{ $project->amended_date ?? '' }}"/>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-12 mt-3">
            <label class="form-label">Signatories</label>
            <div class="">
              <div class="mb-3">
                <label class="form-label">Client</label>
                <input type="text" class="form-control" name="sig_client" placeholder="Client Signatories" value="{{ $project->sig_client }}">
              </div>
              <div class="mb-3">
                <label class="form-label">Contractors</label>
                <select class="form-control" name="sig_contractors[]" id="sig-client-tag" placeholder="Contractor Signatories" multiple>
                  @if($project->sig_contractors)
                    @foreach(explode(',', $project->sig_contractors) as $contractor)
                    <option value="{{ $contractor }}" selected>{{ $contractor }}</option>
                    @endforeach
                  @endif
                </select>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn ms-auto" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Save</button>
        </div>
        </form>
      </div>
    </div>
  </div>

  <div class="modal modal-right fade" id="modal-edit-files" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="contract-modal-title">Add Contract File</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="contract-file-form" class="needs-validation" novalidate method="POST" enctype="multipart/form-data">
          @csrf
          @method('PATCH')
          <input type="hidden" name="project_cipher" value="{{ $cipher }}">
          <div class="modal-body">

            <div class="mb-3">
              <div class="d-flex py-1 align-items-center">
                <div class="flex-fill">
                  <div class="form-label required">Contract File</div>
                  <small class="d-none" id="current_contract">Current File: <b id="contract_file_exists"></b></small>
                  <input type="file" id="contract_file_field" name="contract_file" class="form-control" accept=".pdf, .doc, .docx" />
                  {{-- <span>Please upload image less than 5MB.</span> --}}
                  <span>Please upload file less than 5MB. Supported File Format: PDF, DOC, DOCX</span>
                </div>
              </div>

              <p class="text-muted text-center my-2">
                You can either <strong>upload a File</strong> or provide a <strong>Dropbox / Google Drive link</strong> to the document.
              </p>

              <div class="d-flex py-1 align-items-center">
                <div class="flex-fill">
                  <div class="form-label required">Document Link</div>
                  <small class="d-none" id="current_contract">Current File: <b id="contract_file_exists"></b></small>
                  <input 
                    type="text" 
                    id="document_link" 
                    name="document_link" 
                    class="form-control" 
                    placeholder="e.g https://drive.google.com/..." />
                  <span class="text-muted text-center">Make sure the document link is accessible.</span>
                </div>
              </div>

            </div>

            <div class="mb-3">
              <label class="form-label required">Contract Date</label>
              <div class="input-icon">
                <span class="input-icon-addon">
                  <i class="ti ti-calendar icon"></i>
                </span>
                <input type="date" class="form-control" id="contract_date_field" name="contract_date" placeholder="Select a date" id="datepicker-icon-prepend" value="{{ date('Y-m-d') }}" required/>
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label required">Document Type</label>
              <select class="form-select" id="doc_type_field" name="doc_type" required>
                <option value="agreement">Agreement</option>
                <option value="amendment">Amendment</option>
                <option value="addendum">Addendum</option>
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label required">Contract Status</label>
              <select class="form-select" id="is_active_field" name="is_active" required>
                <option value="1">Active</option>
                <option value="0">Inactive</option>
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label">Remarks</label>
              <textarea type="text" id="remarks_field" class="form-control" name="remarks" rows="2" placeholder="Remarks"></textarea>
            </div>
          </div>

          <div class="modal-footer">
            <button type="button" class="btn flex-grow-1" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary flex-grow-1" id="submit_contract_file">Save</button>
          </div>

        </form>
      </div>
    </div>
  </div>

  <div class="modal modal-right fade" id="modal-edit-terms" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="contract_term_title">Add Contract Payment Terms</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="#" class="needs-validation" novalidate id="contract-term-form" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PATCH')
          <div class="modal-body">
            <input type="hidden" name="project_cipher" value="{{ $cipher }}">
            <div class="mb-3">
            <b>Project Amount: </b> {{ monefy($project->amount, getDocSymbol($project)) }}
            </div>
            <div class="mb-3">
              <label class="form-label required">Term</label>
              <input type="text" class="form-control" maxlength="255" name="term" placeholder="Contract Term, eg: DP, PB1, PB2, FB" id="term_field" required>
            </div>
            <div class="mb-3">
              <label class="form-label required">Percentage</label>
              <input type="text" id="percentage_field" class="form-control" name="percentage" placeholder="Percentage" required>
            </div>
            <div class="mb-3">
              <label class="form-label required">Amount</label>
              <input class="maskedInput form-control" id="amount_field" data-hidden-input="amount_fieldx" max="100" min="0" placeholder="Amount" required />
              <input type="hidden" id="amount_fieldx" name="amount" />
            </div>
            <div class="mb-3">
              <label class="form-label">Target Billing Date</label>
              <input type="date" id="target_date_field" class="form-control" name="target_date" placeholder="Target Billing Date" value="{{ date('Y-m-d') }}">
            </div>
            <div class="mb-3">
              <label class="form-label">Remarks</label>
              <textarea type="text" id="term_remarks_field" class="form-control" name="remarks" rows="2" placeholder="Remarks"></textarea>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn flex-grow-1" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary flex-grow-1" id="contract_term_submit">Save</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  <div class="modal modal-right large fade" id="modal-edit-service" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="form-title">Add Service Item</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="" class="needs-validation" novalidate id="service-form" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PATCH')
          <input type="hidden" name="project_cipher" value="{{ $cipher }}">
          <div class="modal-body">
            <div class="mb-3">
              <div class="d-flex py-1 align-items-center">
                <div class="flex-fill">
                  <div class="form-label required">Name</div>
                  <input type="text" id="service-name" name="name" placeholder="Name" class="form-control" required/>
                </div>
              </div>
            </div>
            <div class="mb-3">
              <div class="d-flex py-1 align-items-center">
                <div class="flex-fill">
                  <div class="form-label required">Description</div>
                  <textarea id="service-desc" class="form-control" name="description" rows="1" placeholder="Description" required></textarea>
                </div>
              </div>
            </div>
            <div class="mb-3">
              <div class="row">
                <div class="col-7">
                  <div class="d-flex py-1 align-items-center">
                    <div class="flex-fill">
                      <div class="form-label">Unit</div>
                      <input type="text" id="service-unit" name="unit" placeholder="Unit" class="form-control"/>
                    </div>
                  </div>
                </div>
                <div class="col">
                  <div class="d-flex py-1 align-items-center">
                    <div class="flex-fill">
                      <div class="form-label">Duration</div>
                      <input type="text" id="service-duration" name="duration" placeholder="Duration" class="form-control" />
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="mb-3">
              <div class="d-flex py-1 align-items-center">
                <div class="flex-fill">
                  <div class="form-label required">Amount</div>
                  <input class="maskedInput form-control" id="service-amount" data-hidden-input="service-amountx" max="100" min="0" placeholder="Amount" required />
                  <input type="hidden" id="service-amountx" name="amount" />
                </div>
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label required">Kind</label>
              <select class="form-select" id="service-kind" name="kind" required>
                <option value="" disabled selected>Select</option>
                <option value="exvat">Ex VAT</option>
                <option value="incvat">Inc VAT</option>
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label required">VAT Type</label>
              <select class="form-select" id="service-vat-type" name="vat_type" required>
                <option value="" disabled selected>Select</option>
                <option value="VATable">VAT Sales</option>
                <option value="VAT Exempt">VAT Exempt</option>
                <option value="VAT Zero_Rated">VAT Zero Rated</option>
                <option value="Non-VAT">Non VAT</option>
              </select>
            </div>
            <div class="serviceitem-repeater">
              <button class="btn btn-sm-new-variation btn-outline-primary mb-1" type="button" data-repeater-create><i class="ti ti-plus"></i>Add Item</button>
              <div data-repeater-list="service_breakdown_group">
                <div class="row mb-1" data-repeater-item>
                  <div class="col-7 mb-2">
                    <textarea type="text" id="description_field" class="form-control" name="breakdown_description" rows="1" placeholder="Description" required></textarea>
                  </div>
                  <div class="col-4 mb-2">
                    <input type="text" class="regexInput form-control" name="qty" placeholder="Quantity" id="term_field">
                  </div>
                  <div class="col-1 mb-2 pr-item-delete">
                    {{-- <button class="btn btn-icon btn-ghost-danger pr-item-delete" data-bs-toggle="modal" data-bs-target="#modal-repeater-delete" type="button" data-repeater-delete>
                      <i class="ti ti-trash icon"></i>
                    </button> --}}
                    <button class="btn btn-icon btn-ghost-danger pr-item-delete" type="button" data-repeater-delete>
                      <i class="ti ti-trash icon"></i>
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn flex-grow-1" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" id="form-submit-btn" class="btn btn-primary flex-grow-1">Save</button>
          </div>
        </form>
      </div>
    </div>
  </div>

{{-- Activity Log Modal Start --}}
@if ($activities->count() > 0)
  <div class="modal modal-right fade" id="mdl-activityLog" tabindex="-1" role="dialog" aria-labelledby="activityLog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header d-flex align-items-center">
          <h5 class="modal-title" id="staticBackdropLabel">Project Logs</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          @foreach ($activities as $activity)
            @php
              $round_color = 'bg-primary';
              if ($activity->event == 'updated') {
                if ($activity->description == 'cleared') {
                  $round_color = 'bg-red';
                }
                else{
                  $round_color = 'bg-primary';
                }
              }
              else if ($activity->event == 'added' || $activity->event == 'created') {
                $round_color = 'bg-success';
              }
              else if ($activity->event == 'deleted' || $activity->event == 'deactivated') {
                $round_color = 'bg-red';
              }
            @endphp
            <div class="row g-0">
              @if($loop->first)
                <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-4">
                  <div class="w-100 d-flex sh-1"></div>
                  <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
                    <div class="{{ $round_color }} sw-1 sh-1 rounded-xl position-relative"></div>
                  </div>
                  <div class="w-100 d-flex h-100 justify-content-center position-relative">
                    <div class="line-w-1 bg-separator h-100 position-absolute"></div>
                  </div>
                </div>
              @elseif($loop->last)
                <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-4">
                  <div class="w-100 d-flex sh-1 position-relative justify-content-center">
                    <div class="line-w-1 bg-separator h-100 position-absolute"></div>
                  </div>
                  <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
                    <div class="{{ $round_color }} sw-1 sh-1 rounded-xl position-relative"></div>
                  </div>
                  <div class="w-100 d-flex h-100 justify-content-center position-relative"></div>
                </div>
              @else
                <div class="col-auto sw-1 d-flex flex-column justify-content-center align-items-center position-relative me-4">
                  <div class="w-100 d-flex sh-1 position-relative justify-content-center">
                    <div class="line-w-1 bg-separator h-100 position-absolute"></div>
                  </div>
                  <div class="rounded-xl shadow d-flex flex-shrink-0 justify-content-center align-items-center">
                    <div class="{{ $round_color }} sw-1 sh-1 rounded-xl position-relative"></div>
                  </div>
                  <div class="w-100 d-flex h-100 justify-content-center position-relative">
                    <div class="line-w-1 bg-separator h-100 position-absolute"></div>
                  </div>
                </div>
              @endif
              <div class="col mb-4">
                <div class="h-100">
                  <div class="d-flex flex-column">
                    <div class="text-primary">
                      @php
                        if ($activity->event == 'created') {
                          $event = "Added";
                        }
                        else if ($activity->event == 'removed') {
                          $event = "Removed";
                          if ($activity->description == 'deactivate') {
                            $event = 'Deactivated';
                          }
                        }
                        else{
                          $event = ucfirst($activity->event);
                        }
                      @endphp
                      {{ ucfirst($event) }} Project
                    </div>
                    <div class="text-alternate">
                      {{-- Aug 7, 2024 05:36 PM --}}
                      {{ date('M d, Y h:i A', strtotime($activity->created_at)) }}
                    </div>
                    <div class="text-muted-sub fs-5 pt-1">
                      {{-- 6 days ago --}}
                      {{ $activity->created_at->diffForHumans() }}
                    </div>
                    @php
                      $causer = $activity->causer && $activity->causer_type == 'App\\Models\\User'? $activity->causer?->full_name:'the system';
                    @endphp
                    
                    @if ($activity->event == 'created')
                      <div class="text-muted mt-1">
                        Project has been created by <b>{{ $causer }}</b>
                      </div>
                    @endif

                    @if($activity->event == 'updated')
                      <div class="text-muted mt-1">
                        {{-- Cyrix Joshua Corpuz updated the entry:  --}}
                        {{ $causer }} updated the entry:
                      </div>
                      <ul class="mt-2 ul-circle">
                        @foreach ($activity->properties['new'] as $key => $newValue)
                          @php
                            $oldValue = $activity->properties['old'][$key] ?? null;
                            $label = ucfirst(str_replace('_', ' ', $key));
                            // Label and Value formatting
                            if ($key == 'tax_type') {
                              if ($oldValue == 'non-vat' || $newValue == 'non-vat') {
                                $oldValue = $oldValue == 'non-vat' ? "Non-VAT" : $oldValue;
                                $newValue = $newValue == 'non-vat' ? "Non-VAT" : $newValue;
                              }
                              if ($oldValue == 'vat' || $newValue == 'vat') {
                                $oldValue = $oldValue == 'vat' ? "VAT-Sales" : $oldValue;
                                $newValue = $newValue == 'vat' ? "VAT-Sales" : $newValue;
                              }
                              if ($oldValue == 'vatz' || $newValue == 'vatz') {
                                $oldValue = $oldValue == 'vatz' ? "VAT-Zero Rated" : $oldValue;
                                $newValue = $newValue == 'vatz' ? "VAT-Zero Rated" : $newValue;
                              }
                              if ($oldValue == 'vatx' || $newValue == 'vatx') {
                                $oldValue = $oldValue == 'vatx' ? "VAT-Exempt" : $oldValue;
                                $newValue = $newValue == 'vatx' ? "VAT-Exempt" : $newValue;
                              }
                            }
                            if ($key == 'exvat') {
                              $label = "Total Contract Price";
                              $oldValue = format2Dec($oldValue);
                              $newValue = format2Dec($newValue);
                            }
                            if ($key == 'vat') {
                              $label = "VAT";
                              $oldValue = format2Dec($oldValue);
                              $newValue = format2Dec($newValue);
                            }
                            if ($key == 'amended_date') {
                              $oldValue = $oldValue !== null ? date('M d, Y', strtotime($oldValue)) : 'No Entry';
                              $newValue = $newValue !== null ? date('M d, Y', strtotime($newValue)) : 'No Entry';
                            }
                            if ($key == 'contract_date') {
                              $oldValue = $oldValue !== null ? date('M d, Y', strtotime($oldValue)) : 'No Entry';
                              $newValue = $newValue !== null ? date('M d, Y', strtotime($newValue)) : 'No Entry';
                            }
                            if ($key == 'start_date') {
                              $oldValue = $oldValue !== null ? date('M d, Y', strtotime($oldValue)) : 'No Entry';
                              $newValue = $newValue !== null ? date('M d, Y', strtotime($newValue)) : 'No Entry';
                            }
                            if ($key == 'completion_date') {
                              $oldValue = $oldValue !== null ? date('M d, Y', strtotime($oldValue)) : 'No Entry';
                              $newValue = $newValue !== null ? date('M d, Y', strtotime($newValue)) : 'No Entry';
                            }
                          @endphp
                          <li>
                            <span class="text-yellow"> {{ $label }} </span> 
                            from {{ $oldValue ?? 'No Entry' }} to <b>{{ $newValue ?? 'No Entry' }}</b>
                          </li>
                        @endforeach
                      </ul>
                    @endif

                    @if ($activity->event == 'deactivated' || $activity->event == 'activated')
                      Project has been {{ $activity->event }} by <b>{{ $causer }}</b>
                    @endif

                    @if ($activity->event == 'deleted')
                      <div class="text-muted mt-1">
                        {{-- Cyrix Joshua Corpuz removed the entry:  --}}
                        {{ $causer }} deleted
                        the entry:
                      </div>
                      <ul class="mt-2 ul-circle">
                        @foreach ($activity->properties['old'] as $key => $oldValue)
                          @php
                            $label = ucfirst(str_replace('_', ' ', $key));
                          @endphp
                          <li>
                            <span class="text-muted">{{ $label }}:</span>
                            {{ $oldValue }}
                          </li>
                        @endforeach
                      </ul>
                    @endif

                  </div>
                </div>
              </div>
            </div>
          @endforeach
        </div>
        <div class="modal-footer border-top pt-2">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close Activity Logs</button>
        </div>
      </div>
    </div>
  </div> 
@endif
{{-- Activity Log Modal End --}}
@endsection

@section('vendor-scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{asset('doi/js/vendors/jquery.repeater.min.js')}}"></script>
<script src="{{ asset ('doi/js/vendors/regex.js') }}"></script>
@endsection

@section('page-scripts')
@include('_partials.validation-js')
@include('_partials.modals.delete-js')
@include('_partials.tables.ajax-table-js')
@include('_partials.forms.search-js')
<script src="{{ asset('libs/litepicker/dist/litepicker.js') }}"></script>
<script src="{{ asset ('doi/js/scripts/forms/form-elements.js')}}"></script>
<script type="text/javascript">
  if ($(".serviceitem-repeater").length) {
    $(".serviceitem-repeater").repeater({
      isFirstItemUndeletable: false,
      show: function () {
        $(this).slideDown();
      },
      hide: function(deleteElement) {
        $(this).slideUp(deleteElement);
        // document.getElementById('repeater-delete').addEventListener('click', function(){
        //   deleteElement();
        // })
      }
    });
  }
</script>
<script>
  $('.customer-select').select2({
    dropdownParent: $('#modal-edit-contract'),
    width: '100%'
  });
  $('#proj-type-tag').select2({
    placeholder: 'Categories Tag',
    dropdownParent: $('#modal-edit-project'),
    width: '100%'
  });
  $('#sig-client-tag').select2({
    dropdownParent: $('#modal-edit-contract'),
    width: '100%',
    tags: true,
    placeholder: 'Contractors',
    language: {
      noResults: function (params) {
        return "Type in Contractors then press enter";
      }
    }
  });
  $('#service_item_field').select2({
    dropdownParent: $('#modal-edit-breakdowns'),
    width: '100%'
  });
</script>
<script>
  $(document).on('change', '#percentage_field', function () {
    let percentage = $('#percentage_field').val();
  });
</script>
@include('_partials.amount-masking-js')
<script>
  function checkInput(input) {
      input.value = input.value.replace(/[^0-9.]/g, '');
      if (parseFloat(input.value) > 100) {
          input.value = '1';
      }
  }
</script>
<script>
  $(document).on('click', '.store-contract', function () {
    var url = route('portal.contract-files.store');
    var modal = $('#contract-file-form');

    $('#contract-modal-title').text('New Contract File');

    modal.attr('action', url);
    modal.find('input[name=_method]').val('POST');
    modal.find('#form-submit-btn').text('Save');
    var currentContract = modal.find('#current_contract');
    if (!currentContract.hasClass('d-none')) {
        currentContract.addClass('d-none');
    }

    $('#contract-file-form')[0].reset();
    $(':input','#contract-file-form')
      .not(':button, :submit, :reset, :hidden')
      .val('')
      .prop('checked', false)
      .prop('selected', false);
  });
  $(document).on('click', '.update-contract', function () {
    var contract_id = $(this).data('id');
    var modal = $('#contract-file-form');
    var url = route('portal.contract-files.update', contract_id);

    $('#form-title').text('Update Contract File');
    modal.attr('action', url);
    modal.find('input[name=_method]').val('PATCH');

    $.get(route('portal.contract-files.edit', contract_id), function (data) {
      var currentContract = modal.find('#current_contract');
      if (currentContract.hasClass('d-none')) {
        currentContract.removeClass('d-none');
      }
      modal.find('#contract_file_exists').text(data.path);
      modal.find('#document_link').val(data.document_link);
      modal.find('#contract_file_field').val(data.cf.contract_file);
      modal.find('#contract_date_field').val(data.cf.contract_date);
      modal.find('#doc_type_field').val(data.cf.type).trigger('change');
      modal.find('#is_active_field').val(data.cf.is_active).trigger('change');
      modal.find('#remarks_field').html(data.cf.remarks);
      modal.find('#form-submit-btn').text('Save');
    });
  });
</script>
<script>
  $(document).on('click', '.store-term', function () {
    var url = route('portal.contract-terms.store');
    var modal = $('#contract-term-form');

    $('#contract_term_title').text('New Contract Term');

    modal.attr('action', url);
    modal.find('input[name=_method]').val('POST');
    modal.find('#contract_term_submit').text('Save');

    $('#contract-term-form')[0].reset();
    $(':input','#contract-term-form')
      .not(':button, :submit, :reset, :hidden')
      .val('')
      .prop('checked', false)
      .prop('selected', false);
  });
</script>
<script>
  $(document).on('click', '.update-term', function () {
    var term_id = $(this).data('id');
    var modal = $('#contract-term-form');
    var url = route('portal.contract-terms.update', term_id);

    $('#contract_term_title').text('Update Contract Term');
    modal.attr('action', url);
    modal.find('input[name=_method]').val('PATCH');

    $.get(route('portal.contract-terms.edit', term_id), function (data) {
      modal.find('#term_field').val(data.term);
      modal.find('#percentage_field').val(data.percentage);
      modal.find('#amount_field').val(data.amount).trigger('input');
      modal.find('#term_remarks_field').val(data.remarks);
      modal.find('#contract_term_submit').text('Save');
    });
  });
</script>
<script>
  $(document).on('click', '.store-service', function () {
    var url = route('portal.service-items.store');
    var modal = $('#service-form');
    modal.find('#form-submit-btn').text('Save')

    $('#form-title').text('Add Service Item');

    var repeaterList = modal.find('[data-repeater-list="service_breakdown_group"]');
    repeaterList.find('[data-repeater-item]').remove();
    var existingItems = repeaterList.find('[data-repeater-item]').length;

    // If no existing items, add an empty item
    if (existingItems === 0) {
      var emptyItem = `
        <div class="row mb-1" data-repeater-item>
          <div class="col-7 mb-2">
            <textarea type="text" class="form-control" name="service_breakdown_group[0][breakdown_description]" rows="1" placeholder="Description" required></textarea>
          </div>
          <div class="col-4 mb-2">
            <input type="text" class="form-control" name="service_breakdown_group[0][qty]" placeholder="Quantity">
          </div>
          <div class="col-1 mb-2">
            <button class="btn btn-icon btn-ghost-danger pr-item-delete" type="button" data-repeater-delete>
              <i class="ti ti-trash icon"></i>
            </button>
          </div>
        </div>
      `;
      repeaterList.append(emptyItem);
    }

    modal.attr('action', url);
    modal.find('input[name=_method]').val('POST');
    $('#service-form')[0].reset();
  });
</script>
<script>
  $(document).on('click', '.update-service', function () {
    var mod_id = $(this).data('id');
    var modal = $('#service-form');
    var url = route('portal.service-items.update', mod_id);

    $('#form-title').text('Edit Service Item');
    modal.attr('action', url);
    modal.find('input[name=_method]').val('PATCH');

    $.get(route('portal.service-items.edit', mod_id), function (data) {
      modal.find('#service-name').val(data.service_item.name);
      modal.find('#service-desc').val(data.service_item.description);
      modal.find('#service-unit').val(data.service_item.unit);
      modal.find('#service-duration').val(data.service_item.duration);
      modal.find('#service-amount').val(data.service_item.amount);
      modal.find('#service-amountx').val(data.service_item.amount);
      modal.find('#service-kind').val(data.service_item.kind);
      modal.find('#service-vat-type').val(data.service_item.vat_type);
      modal.find('#form-submit-btn').text('Update');

      var repeaterItems = data.service_breakdown;

      var repeaterList = modal.find('[data-repeater-list="service_breakdown_group"]');
      repeaterList.empty(); // Clear existing repeater items

      repeaterItems.forEach(function (item, index) {
      var qtyValue = item.qty == null ? '' : item.qty;
      
      var newItem = `
          <div class="row mb-1" data-repeater-item>
              <div class="col-7 mb-2">
                  <textarea type="text" class="form-control" name="service_breakdown_group[${index}][breakdown_description]" rows="1" placeholder="Description" required>${item.description}</textarea>
              </div>
              <div class="col-4 mb-2">
                  <input type="text" class="form-control" name="service_breakdown_group[${index}][qty]" placeholder="Quantity" value="${qtyValue}">
              </div>
              <div class="col-1 mb-2">
                  <button class="btn btn-icon btn-ghost-danger pr-item-delete" type="button" data-repeater-delete>
                      <i class="ti ti-trash icon"></i>
                  </button>
              </div>
          </div>
      `;
      repeaterList.append(newItem);
      });

      var existingItems = repeaterList.find('[data-repeater-item]').length;
      // If no existing items, add an empty item
      if (existingItems === 0) {
        repeaterList.empty()
      }
    });
  });
</script>
<script>
  $('.truncate-toggle').on('click', function () {
    var $truncate = $(this).siblings('.truncate');
    $truncate.toggleClass('truncated');
    $truncate.hasClass('truncated') ? $(this).text("show less") : $(this).text("read more");
	});

</script>
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const tooltipTriggerList = document.querySelectorAll('[data-bs-placement]')
    tooltipTriggerList.forEach(tooltipTriggerEl => {
      new bootstrap.Tooltip(tooltipTriggerEl)
    })
  })
</script>
@endsection
