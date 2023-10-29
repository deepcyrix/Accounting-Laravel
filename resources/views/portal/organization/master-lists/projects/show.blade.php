@extends('_layouts.portal')

@section('title', $organization->name. ' Project Details')

@section('page-styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/modals.css') }}">

  <link href="{{asset('doi/css/styles/forms/form-elements.css')}}" rel="stylesheet"/>
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-first-style.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-second-style.css')}}">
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
</style>
@endsection

@section('header-actions')
{{-- <div class="col-auto ms-auto">
  <div class="btn-list">
    <a class="ms-1 store-record btn btn-primary" href="javascript:void(0);"
      data-bs-toggle="offcanvas" data-bs-target="#entity-add"
      role="button" aria-controls="offcanvasEnd">
        <i class="ti ti-plus icon"></i> Add Contract Term
    </a>
  </div>
</div>
--}}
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
          <div class="row mb-3">
            <div class="col-lg-3 mb-4">
              <div id="proj-info" class="card">
                <div class="d-flex mb-1">
                  <div class="pt-3 ps-3">
                    <h2 class="mb-0">{{ strtoupper($project->name) }}</h2>
                    <div class="badge badge-link bg-muted-lt text-capitalize label-secondary">
                      #PRJ{{ $project->code }}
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
                      <tr>
                        <td></td>
                        <td></td>
                      </tr>
                      <tr data-bs-toggle="tooltip" data-bs-placement="top" title="Project Lead">
                        <td><i class="ti ti-user-cog icon text-muted me-3"></i></td>
                        <td>
                          {!! $project->lead?? '<span class="text-muted"><i>Project Lead</i></span>' !!}
                        </td>
                      </tr>
                      <tr data-bs-toggle="tooltip" data-bs-placement="top" title="Project Location">
                        <td><i class="ti ti-map-pin icon text-muted me-3"></i></td>
                        <td>
                          {!! $project->location?? '<span class="text-muted"><i>Project Location</i></span>' !!}
                        </td>
                      </tr>
                      <tr data-bs-toggle="tooltip" data-bs-placement="top" title="Project Category">
                        <td><i class="ti ti-tag icon text-muted me-3"></i></td>
                        <td>
                          {!! ucwords($project->category)?? '<span class="text-muted"><i>Project Category</i></span>' !!}
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <div class="d-flex mb-3 ps-3">
                  <p class="text-muted">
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
                  <div class="col-7 py-3 ps-3 pe-1">
                    <h3>Contract Info</h3>
                    <div class="mb-2">
                      <table>
                        <tr data-bs-toggle="tooltip" data-bs-placement="top" title="Customer">
                          <td><i class="ti ti-user-star icon text-muted me-3"></i></td>
                          <td>
                            @if($project->customer)
                              <span class="fs-3">{{ $project->customer->entry }}</span>
                            @else
                              <p class="text-muted"><i>Customer Name</i></p>
                            @endif
                          </td>
                        </tr>
                      </table>
                    </div>
                    <div class="mb-2">
                      <div id="proj-id" class="mb-1" data-bs-toggle="tooltip" data-bs-placement="top" title="Contract Date">
                        <i class="ti ti-calendar icon text-muted me-3"></i>{{ $project->contract_date ?? 'Contract Date' }}
                        <span class="text-muted fs-5">(Amended on {{ $project->amended_date ?? 'Amended Date' }})</span>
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
                                  {!! $project->start_date ?? '<div class="text-center"><span class="text-muted"><i>-</i></span></div>' !!}
                                </div>
                              </div>
                              <div class="col-auto me-3">
                                <div class="fs-5 mb-1">Expected Completion Date</div>
                                <div>
                                  {!! $project->completion_date ?? '<div class="text-center"><span class="text-muted"><i>-</i></span></div>' !!}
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
                                  <i>{!! $project->sig_client?? '<span class="text-muted">Contract Signatory</span>' !!}</i>
                                </td>
                              </tr>
                              <tr class="valign-top">
                                <td><span class="label-secondary me-2">Contractor:</span></td>
                                <td>
                                  <i>{!! $project->sig_contractors ?? '<span class="text-muted">Contract Signatory</span>' !!}</i>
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
                        {!! $project->tax_type ?? '<span class="text-muted"><i>Tax Type</i></span>' !!}
                      </div>
                    </div>
                  </div>
                  <div class="col ps-1 pt-3 pe-1">
                    <div class="row mb-4">
                      <div class="fs-5 mb-1">Payment Completion</div>
                      <div class="d-flex d-inline align-items-center">
                        <div class="progress progress-xs">
                          <div class="progress-bar bg-orange" style="width:30%"></div>
                        </div>
                        <div class="ms-2">30%</div>
                      </div>

                      {{-- ====== !!! NOTES NOTES NOTES !!!
                            *
                            * Payment Completion Percentage Color Coding:
                            *
                            * Default: 0% (bg-muted)
                            <div class="d-flex d-inline align-items-center">
                              <div class="progress progress-xs">
                                <div class="progress-bar bg-muted" style="width:0%"></div>
                              </div>
                              <div class="ms-2">0%</div>
                            </div>
                            *
                            *
                            * 1-30% (bg-orange)
                            <div class="d-flex d-inline align-items-center">
                              <div class="progress progress-xs">
                                <div class="progress-bar bg-orange" style="width:30%"></div>
                              </div>
                              <div class="ms-2">30%</div>
                            </div>
                            *
                            *
                            * 31-60% (bg-yellow)
                            <div class="d-flex d-inline align-items-center">
                              <div class="progress progress-xs">
                                <div class="progress-bar bg-yellow" style="width:60%"></div>
                              </div>
                              <div class="ms-2">60%</div>
                            </div>
                            *
                            *
                            * 61-99% (bg-cyan)
                            <div class="d-flex d-inline align-items-center">
                              <div class="progress progress-xs">
                                <div class="progress-bar bg-cyan" style="width:99%"></div>
                              </div>
                              <div class="ms-2">99%</div>
                            </div>
                            *
                            *
                            * 100% (bg-green)
                            <div class="d-flex d-inline align-items-center">
                              <div class="progress progress-xs">
                                <div class="progress-bar bg-green" style="width:100%"></div>
                              </div>
                              <div class="ms-2">100%</div>
                            </div>

                          ====== NOTES end ==== --}}
                    </div>

                    <div class="contract-summary p-3">
                      <div class="d-flex">
                        <span class=" mb-1">Total Contract Price:</span>
                        <span class="fs-3 ms-auto text-end">{{ monefy($project->amount ?? '0') }}</span>

                        {{-- ====== If empty: Default to 0% =======--}}
                      </div>
                      <div class="d-flex">
                        <span class="mb-1">Total Billed:</span>
                        <span class="fs-3 ms-auto text-end">{{ monefy('45634800') }}</span>

                        {{-- ======
                        * Default is 0%
                        * Based from Invoiced Item, to derive the amount: total the invoiced amounts =======--}}
                      </div>
                      <div class="d-flex">
                        <span class="mb-1">Total Paid:</span>
                        <span class="fs-3 ms-auto text-end">{{ monefy('40817400') }}</span>

                        {{-- ======
                        * Default is 0%
                        * Total the paid amounts =======--}}
                      </div>
                    </div>
                  </div>
                  <div class="col-auto ps-0">
                    <div class="ms-auto text-end pb-0 mb-0 pt-1 pe-1">
                      <div class="dropdown">
                        <a href="#" class="btn btn-ghost-primary px-1 mb-0" data-bs-toggle="dropdown" aria-expanded="false">
                          <i class="ti ti-dots-vertical fs-2"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">                        <a href="#" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modal-edit-contract"><i class="ti ti-pencil icon me-2"></i>Edit</a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-lg-12 mb-3">
              <div class="card mb-3">
                <div class="card-header d-flex py-2">
                  <h3 class="card-title">Contract Files</h3>
                  <button class="btn btn-sm-new-variation btn-outline-primary ms-auto" type="button" data-bs-toggle="modal" data-bs-target="#modal-edit-files">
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
                    @forelse($project->files() as $contract)
                    <tr>
                      <td>CTR20230000011</td>
                      <td>
                        <span class="contract-stat-marker badge badge-pill bg-primary">Active</span>
                      </td>
                      <td>
                        <a href="#" class="card card-sm p-0">
                          <div class="card-body p-2">
                            <div class="row align-items-center">
                              <div class="col-auto">
                                <span class="avatar avatar-sm bg-muted-lt"><i class="ti ti-file-description icon"></i></span>
                              </div>
                              <div class="col ps-1">
                                <span>Contract2</span>
                                <div class="text-muted fs-5">
                                  PDF
                                  <i class="ti ti-point-filled mid-dot"></i>
                                  267 MB
                                </div>
                              </div>
                            </div>
                          </div>
                        </a>
                      </td>
                      <td>Sep 22, 2023</td>
                      <td>Addendum</td>
                      {{-- <td>v3</td> --}}
                      <td>Sep 30, 2023</td>
                      <td class="w-1 p-0">
                        <div class="dropdown">
                          <a href="#" class="btn btn-ghost-primary px-0" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="ti ti-dots-vertical fs-3"></i>
                          </a>
                          <div class="dropdown-menu dropdown-menu-end">
                            <a href="#" class="dropdown-item">
                              <i class="ti ti-pencil icon me-2"></i>Edit
                            </a>
                            <a href="#" class="dropdown-item">
                              <span class="text-danger"><i class="ti ti-trash icon me-2"></i>Delete</span>
                            </a>
                          </div>
                        </div>
                        <!--span class="text-nowrap">
                          <a class="me-1 update-record" data-id="{{-- {{ $term->id }} --}}"  href="javascript:void(0);" data-bs-toggle="offcanvas" data-bs-target="#entity-add" role="button" aria-controls="offcanvasEnd">
                            <i class="ti ti-edit"></i>
                          </a>
                          <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{-- {{ route('portal.contract-terms.destroy', $term->id) }} --}}"><i class="ti ti-trash text-danger"></i>
                          </a>
                        </span-->
                      </td>
                    </tr>
                    <tr>
                      <td>CTR20230000012</td>
                      <td>
                        <span class="contract-stat-marker badge badge-pill bg-primary">Active</span>
                      </td>
                      <td>
                        <a href="#" class="card card-sm p-0">
                          <div class="card-body p-2">
                            <div class="row align-items-center">
                              <div class="col-auto">
                                <span class="avatar avatar-sm bg-muted-lt"><i class="ti ti-file-description icon"></i></span>
                              </div>
                              <div class="col ps-1">
                                <span>Contract2</span>
                                <div class="text-muted fs-5">
                                  DOCX
                                  <i class="ti ti-point-filled mid-dot"></i>
                                  267 MB
                                </div>
                              </div>
                            </div>
                          </div>
                        </a>
                      </td>
                      <td>Aug 24, 2023</td>
                      <td>Amendment</td>
                      {{-- <td>v2</td> --}}
                      <td>Aug 31, 2023</td>
                      <td class="w-1 p-0">
                        <div class="dropdown">
                          <a href="#" class="btn btn-ghost-primary px-0" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="ti ti-dots-vertical fs-3"></i>
                          </a>
                          <div class="dropdown-menu dropdown-menu-end">
                            <a href="#" class="dropdown-item"><i class="ti ti-pencil icon me-2"></i>Edit</a>
                            <a href="#" class="dropdown-item">
                              <span class="text-danger"><i class="ti ti-trash icon me-2"></i>Delete</span>
                            </a>
                          </div>
                        </div>
                      </td>
                    </tr>
                    <tr>
                      <td>CTR20230000012</td>
                      <td>
                        <span class="contract-stat-marker badge badge-pill badge-outline text-muted">Inactive</span>
                      </td>
                      <td>
                        <a href="#" class="card card-sm p-0">
                          <div class="card-body p-2">
                            <div class="row align-items-center">
                              <div class="col-auto">
                                <span class="avatar avatar-sm bg-muted-lt"><i class="ti ti-file-description icon"></i></span>
                              </div>
                              <div class="col ps-1">
                                <span>Contract1</span>
                                <div class="text-muted fs-5">
                                  DOCX
                                  <i class="ti ti-point-filled mid-dot"></i>
                                  267 MB
                                </div>
                              </div>
                            </div>
                          </div>
                        </a>
                      </td>
                      <td>Jun 29, 2023</td>
                      <td>Agreement</td>
                      {{-- <td>v1</td> --}}
                      <td>Aug 04, 2023</td>
                      <td class="w-1 p-0">
                        <div class="dropdown">
                          <a href="#" class="btn btn-ghost-primary px-0" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="ti ti-dots-vertical fs-3"></i>
                          </a>
                          <div class="dropdown-menu dropdown-menu-end">
                            <a href="#" class="dropdown-item"><i class="ti ti-pencil icon me-2"></i>Edit</a>
                            <a href="#" class="dropdown-item">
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

            <div class="col-lg-7 mb-3">
              <div class="card mb-3">
                <div class="card-header d-flex py-2">
                  <h3 class="card-title">Contract Payment Terms</h3>
                  <button class="btn btn-sm-new-variation btn-outline-primary ms-auto" type="button" data-bs-toggle="modal" data-bs-target="#modal-edit-terms">
                    <i class="ti ti-plus fs-3 me-1"></i> Add Term
                  </button>
                </div>
                <table class="table card-table table-vcenter">
                  <thead>
                    <tr>
                      <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
                      <th class="dtheader">Term</th>
                      <th class="dtheader text-end">Percentage</th>
                      <th class="dtheader text-end">Amount</th>
                      <th class="dtheader text-center">Target Billing Date</th>
                      {{-- <th class="dtheader">Contract File</th> --}}
                      <th class="dtheader text-center">Actions</th>
                    </tr>
                  </thead>
                  <tbody class="entitybody">
                    <tr>
                      <td></td>
                      <td>DP</td>
                      <td class="text-end">5.59%</td>
                      <td class="text-end">{{ monefy('40000000') }}</td>
                      <td class="text-center">Dec 2020</td>
                      <td class="text-center">
                        <span class="text-nowrap">
                          <a class="me-1 update-record" data-id="{{-- {{ $term->id }} --}}"  href="javascript:void(0);" data-bs-toggle="offcanvas" data-bs-target="#entity-add" role="button" aria-controls="offcanvasEnd">
                            <i class="ti ti-edit"></i>
                          </a>
                          <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{-- {{ route('portal.contract-terms.destroy', $term->id) }} --}}"><i class="ti ti-trash text-danger"></i>
                          </a>
                        </span>
                      </td>
                    </tr>
                    <tr>
                      <td></td>
                      <td>PB1</td>
                      <td class="text-end">3.94%</td>
                      <td class="text-end">{{ monefy('2817400') }}</td>
                      <td class="text-center">Mar 2021</td>
                      <td class="text-center">
                        <span class="text-nowrap">
                          <a class="me-1 update-record" data-id="{{-- {{ $term->id }} --}}"  href="javascript:void(0);" data-bs-toggle="offcanvas" data-bs-target="#entity-add" role="button" aria-controls="offcanvasEnd">
                            <i class="ti ti-edit"></i>
                          </a>
                          <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{-- {{ route('portal.contract-terms.destroy', $term->id) }} --}}"><i class="ti ti-trash text-danger"></i>
                          </a>
                        </span>
                      </td>
                    </tr>
                    <tr>
                      <td></td>
                      <td>PB2</td>
                      <td class="text-end">3.94%</td>
                      <td class="text-end">{{ monefy('2817400') }}</td>
                      <td class="text-center">Jun 2021</td>
                      <td class="text-center">
                        <span class="text-nowrap">
                          <a class="me-1 update-record" data-id="{{-- {{ $term->id }} --}}"  href="javascript:void(0);" data-bs-toggle="offcanvas" data-bs-target="#entity-add" role="button" aria-controls="offcanvasEnd">
                            <i class="ti ti-edit"></i>
                          </a>
                          <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{-- {{ route('portal.contract-terms.destroy', $term->id) }} --}}"><i class="ti ti-trash text-danger"></i>
                          </a>
                        </span>
                      </td>
                    </tr>
                    <tr>
                      <td></td>
                      <td>PB3</td>
                      <td class="text-end">1.34%</td>
                      <td class="text-end">{{ monefy('955248') }}</td>
                      <td class="text-center">Sep 2021</td>
                      <td class="text-center">
                        <span class="text-nowrap">
                          <a class="me-1 update-record" data-id="{{-- {{ $term->id }} --}}"  href="javascript:void(0);" data-bs-toggle="offcanvas" data-bs-target="#entity-add" role="button" aria-controls="offcanvasEnd">
                            <i class="ti ti-edit"></i>
                          </a>
                          <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{-- {{ route('portal.contract-terms.destroy', $term->id) }} --}}"><i class="ti ti-trash text-danger"></i>
                          </a>
                        </span>
                      </td>
                    </tr>
                    <tr>
                      <td></td>
                      <td>PB4</td>
                      <td class="text-end">1.29%</td>
                      <td class="text-end">{{ monefy('922880') }}</td>
                      <td class="text-center">Mar 2023</td>
                      <td class="text-center">
                        <span class="text-nowrap">
                          <a class="me-1 update-record" data-id="{{-- {{ $term->id }} --}}"  href="javascript:void(0);" data-bs-toggle="offcanvas" data-bs-target="#entity-add" role="button" aria-controls="offcanvasEnd">
                            <i class="ti ti-edit"></i>
                          </a>
                          <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{-- {{ route('portal.contract-terms.destroy', $term->id) }} --}}"><i class="ti ti-trash text-danger"></i>
                          </a>
                        </span>
                      </td>
                    </tr>
                    <tr>
                      <td></td>
                      <td>PB5</td>
                      <td class="text-end">83.90%</td>
                      <td class="text-end">{{ monefy('60010272') }}</td>
                      <td class="text-center">Nov 2023</td>
                      <td class="text-center">
                        <span class="text-nowrap">
                          <a class="me-1 update-record" data-id="{{-- {{ $term->id }} --}}"  href="javascript:void(0);" data-bs-toggle="offcanvas" data-bs-target="#entity-add" role="button" aria-controls="offcanvasEnd">
                            <i class="ti ti-edit"></i>
                          </a>
                          <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{-- {{ route('portal.contract-terms.destroy', $term->id) }} --}}"><i class="ti ti-trash text-danger"></i>
                          </a>
                        </span>
                      </td>
                    </tr>

                    {{-- ====== If empty: =======
                    <tr>
                      <td colspan="6">
                        @include('portal.organization.master-lists.projects.empty-table')
                      </td>
                    </tr>
                     ====== If empty end ==== --}}
                  </tbody>
                  <tfoot>
                    <tr>
                      <th></th>
                      <th></th>
                      <th class="text-green text-end">100.00%</th>
                      <th class="text-green text-end">{{ monefy('71523200') }}</th>
                      <th colspan="2"></th>
                    </tr>
                  </tfoot>
                  {{-- ====== !!! NOTES NOTES NOTES !!!
                        *
                        * For Contract Payment Term totals color coding (tfoot above):
                        * Applied to Percentage and Amount columns:
                        *
                        * Default: 0.00% (text-muted)
                        *
                        * 0.1-99.99% or any value above 0.00 and below 100.00 (text-yellow)
                        *
                        * 100% (text-green)
                        *
                      ====== NOTES end ==== --}}
                </table>
              </div>
            </div>
            <div class="col-lg-5 mb-3">
              <div class="card mb-3">
                <div class="card-header d-flex py-2">
                  <h3 class="card-title">Contract Item/Service</h3>
                  <button class="btn btn-sm-new-variation btn-outline-primary ms-auto" type="button">
                    <i class="ti ti-plus fs-3 me-1"></i> Add Line
                  </button>
                </div>
                <table class="table card-table">
                  <thead>
                      <tr>
                        <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
                        <th class="dtheader">Item</th>
                        <th class="dtheader">Description</th>
                        <th class="dtheader text-end">Quantity</th>
                        <th class="dtheader text-center">Actions</th>
                      </tr>
                    </thead>
                    <tbody id="entitybody">
                      <tr>
                        <td></td>
                        <td>Solar Panel System</td>
                        <td>
                          <div class="fw-bold">1,108.80kWp Solar System Grid-tied</div>
                          <div>Jinko Solar 550Wp</div>
                          <div>Growatt 100MAX</div>
                          <div>Growatt 80MAX</div>
                          <div>Mounting System Clenergy</div>
                          <div>Online Monitoring</div>
                          <div>DC & AC Components</div>
                          <div>Design, Engineering, Installation</div>
                        </td>
                        <td class="text-end">
                          <div>1</div>
                          <div>2016</div>
                          <div>6</div>
                          <div>4</div>
                          <div>LOT</div>
                          <div>LOT</div>
                          <div>LOT</div>
                          <div>LOT</div>
                        </td>
                        <td class="text-center">
                          <span class="text-nowrap">
                            <a class="me-1 update-record" data-id="{{-- {{ $term->id }} --}}"  href="javascript:void(0);" data-bs-toggle="offcanvas" data-bs-target="#entity-add" role="button" aria-controls="offcanvasEnd">
                              <i class="ti ti-edit"></i>
                            </a>
                            <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{-- {{ route('portal.contract-terms.destroy', $term->id) }} --}}"><i class="ti ti-trash text-danger"></i>
                            </a>
                          </span>
                        </td>
                      </tr>
                    {{-- ====== If empty: =======
                    <tr>
                      <td colspan="5">
                        @include('portal.organization.master-lists.projects.empty-table')
                      </td>
                    </tr>
                     ====== If empty end ==== --}}
                    </tbody>
                </table>
              </div>
            </div>

            <div class="col-lg-12 mb-3">
              <div class="card mb-3">
                <div class="card-header d-flex py-2">
                  <h3 class="card-title">Billing and Payment Info</h3>
                  <button class="btn btn-sm-new-variation btn-outline-primary ms-auto" type="button">
                    <i class="ti ti-plus fs-3 me-1"></i> Create Invoice
                  </button>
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
                      <tr>
                        <td></td>
                        <td class="text-end">DP: 5.59%</td>
                        <td class="text-end">₱40,000,000.00</td>
                        <td><a href="" target="_blank">231012000002</a></td>
                        <td class="text-center">Nov 2020</td>
                        <td class="text-center">Dec 2020</td>
                        <td><span class="badge badge-outline text-success text-capitalize fw-normal fs-6">Fully Paid</span></td>
                        <td class="text-end">₱40,000,000.00</td>
                        <td class="text-end">₱0.00</td>
                        <td class="text-center"><span class="badge badge-link bg-green-lt text-capitalize fw-normal fs-6">Fully Paid</span></td>
                      </tr>
                      <tr>
                        <td></td>
                        <td class="text-end">PB1: 3.94%</td>
                        <td class="text-end">₱2,817,400.00</td>
                        <td><a href="" target="_blank">231012000003</a></td>
                        <td class="text-center">Feb 2021</td>
                        <td class="text-center">Mar 2021</td>
                        <td><span class="badge badge-outline text-cyan text-capitalize fw-normal fs-6">Sent to Client</span></td>
                        <td class="text-end">₱817,400.00 </td>
                        <td class="text-end">₱2,000,000.00 </td>
                        <td class="text-center">33</td>
                      </tr>
                      <tr>
                        <td></td>
                        <td class="text-end">PB2: 3.94%</td>
                        <td class="text-end">₱2,817,400.00</td>
                        <td><a href="" target="_blank">231012000004</a></td>
                        <td class="text-center">May 2021</td>
                        <td class="text-center">Jun 2021</td>
                        <td><span class="badge badge-outline text-cyan text-capitalize fw-normal fs-6">Sent to Client</span></td>
                        <td class="text-end">₱0.00</td>
                        <td class="text-end">₱2,817,400.00 </td>
                        <td class="text-center">9</td>
                      </tr>

                      {{-- ====== If empty: =======
                      <tr>
                        <td colspan="10">
                          @include('portal.organization.master-lists.projects.empty-table')
                        </td>
                      </tr>
                       ====== If empty end ==== --}}
                    </tbody>
                    <tbody class="total-billed">
                      <tr>
                        <th></th>
                        <th class="text-yellow text-end">13.47%</th>
                        <th class="text-yellow text-end">{{ monefy('45634800') }}</th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th class="text-muted text-end">{{ monefy('40817400') }}</th>
                        <th class="text-muted text-end pe-2">₱4,817,400.00</th>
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
                      <tr>
                        <td></td>
                        <td class="text-muted text-end">PB3: 1.34% </td>
                        <td class="text-muted text-end">₱955,248.00 </td>
                        <td><a href="" target="_blank">231012000005</a></td>
                        <td class="text-muted text-center">Aug 2021</td>
                        <td class="text-muted text-center">Sep 2021</td>
                        <td><span class="badge badge-outline text-muted text-capitalize fw-normal fs-6">Draft</span></td>
                        <td class="text-end"><span class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6">Unbilled</span>
                        </td>
                        <td class="text-end">
                          <span class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6">Unbilled</span>
                        </td>
                        <td class="text-center">
                          <span class="badge badge-link bg-pink-lt text-capitalize fw-normal fs-6">Unbilled</span>
                        </td>
                      </tr>
                  </table>
                </div>
              </div>
            </div>
            <!--div class="col-4">
              <h3 class="mt-1 mb-4">Project {{ $project->name }}</h3>
              <div class="mb-2">
                <span class="me-1"><b>Project Amount:</b></span>
                {{ monefy($project->amount) }}
              </div>
              @if($project->hasFormFile())
                <span class="me-1"><b>Contract File:</b></span>
                <a href="{{ route('portal.media-files.retrieve', $project->ff_uuid) }}" target="_blank"><i class="ti ti-file-symlink me-1"></i>View uploaded Contract</a>
              @else
                @include('_partials.forms.contract-file-upload', [
                  'url' => route('portal.projects.upload', $cipher),
                  'entity' => 'Project Contract'
                ])
              @endif
            </div>
            <div class="col-auto ms-auto">
              <div>
                <h3>Payment Terms</h3>
                <div class="card-body mb-3">
                  <div class="table-responsive">
                    <table class="table card-table table-vcenter text-nowrap datatable">
                      <thead>
                        <tr>
                          <th class="dtheader text-center">Percentage</th>
                          <th class="dtheader text-end">Amount</th>
                          {{-- <th class="dtheader">Created At</th> --}}
                          <th class="dtheader text-center">Actions</th>
                        </tr>
                      </thead>
                      <tbody class="entitybody">
                        @forelse ($project->terms as $term)
                        <tr>
                          <td class="text-center">{{ $term->percentage }}%</td>
                          <td class="text-end">{{ monefy($term->amount) }}</td>
                          {{-- <td>{{ date('Y-m-d h:i A', strtotime($term->created_at)) }}</td> --}}
                          <td class="text-center">
                            <span class="text-nowrap">
                              <a class="me-1 update-record" data-id="{{ $term->id }}"  href="javascript:void(0);" data-bs-toggle="offcanvas" data-bs-target="#entity-add" role="button" aria-controls="offcanvasEnd">
                                <i class="ti ti-edit"></i>
                              </a>
                              <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#entity-delete" data-url="{{ route('portal.contract-terms.destroy', $term->id) }}"><i class="ti ti-trash text-danger"></i>
                              </a>
                            </span>
                          </td>
                        </tr>
                        @empty
                        <tr>
                          <td colspan="10" class="text-center">
                            @include('_partials.empty-table')
                          </td>
                        </tr>
                        @endforelse
                      </tbody>
                      <tfooter>
                        <tr>
                          <th class="dtheader text-center">{{ $project->terms->sum('percentage') }}%</th>
                          <th class="dtheader text-end">{{ monefy($project->terms->sum('amount')) }}</th>
                          <th class="dtheader" colspan="2"></th>
                        </tr>
                      </tfooter>
                    </table>
                  </div>
                </div>
              </div>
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
                        <td>{{ optional($record->project)->entry }}</td>
                        <td>{{ optional($record->downpayments->sortByDesc('id')->first())->description }}
                          <p class="text-muted form-text text-green">
                            {{ optional($record->invoiceItems)->sortByDesc('id')->first()->qty ?? 0 }}%
                          </p>
                        </td>
                        <td>{{ $record->ptd }}</td>
                        <td>{{ $record->total }}</td>
                        <td class="text-center">{{ $record->created_at->diffForHumans() }}</td>
                      </tr>
                    @endforeach
                    @empty
                    <tr>
                      <td colspan="10" class="text-center">
                        @include('_partials.empty-table')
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
          </div-->
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('modals')
@include('_partials.modals.delete', ['entity' => 'Contract Term'])


  <div class="modal modal-blur fade" id="modal-edit-project" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Project Info</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
          <form action="{{ route('portal.projects.update', $cipher) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PATCH')
            <input type="hidden" name="source" value="info">
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label">Name</label>
              <input type="text" class="form-control" name="name" placeholder="Project Name" value="{{ $project->name }}">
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
            <button type="button" class="btn me-auto" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary">Save changes</button>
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
                      <option value="{{ $customer->id }}" {{ $project->customer_id == $customer->id? 'selected':'' }}>{{ $customer->entry }}</option>
                      @endforeach
                    </select>
                  </div>
                </div>
              </div>
              <div class="col-6">
                <div class="mb-3">
                  <label class="form-label">Total Contract Price</label>
                  <input type="number" class="form-control" name="amount" step="0.1" min="0" placeholder="0.00" value="{{ $project->amount }}">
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
                    <input class="form-control" name="start_date" placeholder="Select a date" id="datepicker-icon-prepend" value="{{ $project->start_date ?? date('Y-m-d') }}"/>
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
                    <input class="form-control" name="completion_date" placeholder="Select a date" id="datepicker-icon-prepend" value="{{ $project->completion_date ?? date('Y-m-d') }}"/>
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
                    <input class="form-control" name="contract_date" placeholder="Select a date" id="datepicker-icon-prepend" value="{{ $project->contract_date ?? date('Y-m-d') }}"/>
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
                    <input class="form-control" name="amended_date" placeholder="Select a date" id="datepicker-icon-prepend" value="{{ $project->amended_date ?? date('Y-m-d') }}"/>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-6 mt-3">
            <label class="form-label">Signatories</label>
            <div class="ps-3">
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
          <div class="col-6 mt-3">
            <div class="mb-3 ps-1">
              <label class="form-label">Tax Type</label>
              <select class="form-select" name="tax_type">
                <option value="non-vat">NON-VAT</option>
                <option value="vat">VAT-Sales</option>
                <option value="vatz">VAT-Zero Rated</option>
                <option value="vatx">VAT-Exempt</option>
              </select>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn me-auto" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary">Save changes</button>
        </div>
        </form>
      </div>
    </div>
  </div>

  <div class="modal modal-right fade" id="modal-edit-files" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Add Contract File</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <div class="d-flex py-1 align-items-center">
              <div class="flex-fill">
                <div class="form-label required">Contract File</div>
                <input type="file" class="form-control" />
                <span>Please upload image less than 5MB.</span>
              </div>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label required">Contract Date</label>
            <div class="input-icon">
              <span class="input-icon-addon">
                <i class="ti ti-calendar icon"></i>
              </span>
              <input class="form-control" placeholder="Select a date" id="datepicker-icon-prepend" value="2020-06-20"/>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label required">Document Type</label>
            <select class="form-select">
              <option value="1">Agreement</option>
              <option value="2">Amendment</option>
              <option value="2">Addendum</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label required">Contract Status</label>
            <select class="form-select">
              <option value="1">Active</option>
              <option value="2">Inactive</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary">Save changes</button>
        </div>
      </div>
    </div>
  </div>

  <div class="modal modal-right fade" id="modal-edit-terms" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Add Contract Payment Terms</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label required">Term</label>
            <input type="text" class="form-control" name="proj-name" placeholder="Contract Term, eg: DP, PB1, PB2, FB">
          </div>
          <div class="mb-3">
            <label class="form-label required">Percentage</label>
            <input type="text" class="form-control" name="proj-name" placeholder="Percentage">
          </div>
          <div class="mb-3">
            <label class="form-label">Amount</label>
            <input type="text" class="form-control" name="proj-name" placeholder="Amount">
          </div>
          <div class="mb-3">
            <label class="form-label">Target Billing Date</label>
            <input type="text" class="form-control" name="proj-name" placeholder="Target Billing Date">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary">Save changes</button>
        </div>
      </div>
    </div>
  </div>

@endsection

@section('offcanvas')
  <div class="offcanvas offcanvas-end" tabindex="-1" id="entity-add" aria-labelledby="offcanvasEndLabel">
    <div class="offcanvas-header">
        <h2 class="offcanvas-title" id="offcanvasEndLabel"><i class="ti ti-battery-automotive me-1"></i><span id="form-title">Add Contract Term</span></h2>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <form action="#" class="needs-validation" novalidate id="offcanvas-form" method="POST" enctype="multipart/form-data">
      <div class="offcanvas-body">
        @csrf
        @method('PATCH')
        <input type="hidden" name="project_cipher" value="{{ $cipher }}">
        <div class="mb-3">
        <b>Project Amount: </b> {{ monefy($project->amount) }}
        </div>
        <div class="mb-3">
          <label class="form-label required">Percentage(%)</label>
          <input type="number" class="form-control" name="percentage" placeholder="Enter percentage" id="validationPercentage" max="100" step="0.01" required>
          {{-- oninput="checkInput(this)" --}}
          @include('_partials.validation', [
              'invalid' => 'enter correct percentage value'
            ])
        </div>
        <div class="mb-3">
          <label class="form-label required">Amount</label>
          <input type="text" class="form-control" name="amount" placeholder="Enter amount" id="validationAmount" readonly>
        </div>
        <div class="mb-3">
          <label class="form-label">Description</label>
          <textarea type="text" class="form-control" name="description" rows="2" placeholder="Write description" id="validationDesc"></textarea>
          @include('_partials.validation', [
            'invalid' => 'write description'
          ])
        </div>
        <div class="mb-3">
          <label class="form-label">Demandables</label>
          <textarea type="text" class="form-control" name="demands" rows="2" placeholder="Write demandables" id="validationDemands"></textarea>
          @include('_partials.validation', [
            'invalid' => 'write demandables'
          ])
        </div>
      </div>
      <div class="offcanvas-footer">
        <button id="form-submit-btn" class="btn btn-primary float-end" type="submit">
          SAVE
        </button>
      </div>
    </form>
  </div>
@endsection

@section('vendor-scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script>
@endsection

@section('page-scripts')
@include('_partials.validation-js')
@include('_partials.modals.delete-js')
<script src="{{ asset('libs/litepicker/dist/litepicker.js') }}"></script>
<script src="{{ asset ('doi/js/scripts/forms/form-elements.js')}}"></script>
<script>
  $('.customer-select').select2({
    dropdownParent: $('#modal-edit-contract'),
    width: '100%'
  });
  $('#proj-type-tag').select2({
    dropdownParent: $('#modal-edit-project'),
    width: '100%'
  });
  $('#sig-client-tag').select2({
    dropdownParent: $('#modal-edit-contract'),
    width: '100%',
    tags: true,
    language: {
      noResults: function (params) {
        return "Write contractors";
      }
    }
  });
</script>
<script>
  $(document).on('change', '#validationPercentage', function () {
    let percentage = $('#validationPercentage').val();
  });
</script>
<script>
  function checkInput(input) {
      input.value = input.value.replace(/[^0-9.]/g, '');
      if (parseFloat(input.value) > 100) {
          input.value = '1';
      }
  }
</script>
<script>
  $(document).on('click', '.store-record', function () {
    var url = route('portal.contract-terms.store');
    var offcanvas = $('#offcanvas-form');

    $('#form-title').text('New Contract Term');

    offcanvas.attr('action', url);
    offcanvas.find('input[name=_method]').val('POST');
    offcanvas.find('#form-submit-btn').text('SAVE');

    $('#offcanvas-form')[0].reset();
    $(':input','#offcanvas-form')
      .not(':button, :submit, :reset, :hidden')
      .val('')
      .prop('checked', false)
      .prop('selected', false);
  });
</script>
<script>
  $(document).on('click', '.update-record', function () {
    console.log('edit-record');
    var term_id = $(this).data('id');
    console.log(term_id);
    var offcanvas = $('#offcanvas-form');
    console.log(term_id);
    var url = route('portal.contract-terms.update', term_id);

    $('#form-title').text('Update Contract Term');
    offcanvas.attr('action', url);
    offcanvas.find('input[name=method]').val('PATCH');

    $.get(route('portal.contract-terms.edit', term_id), function (data) {
      offcanvas.find('#validationAmount').val(data.amount);
      offcanvas.find('#validationDesc').val(data.description);
      offcanvas.find('#validationPercentage').val(data.percentage);
      offcanvas.find('#validationDemands').val(data.demands);
      offcanvas.find('#form-submit-btn').text('Save changes');
    });
  });
</script>
@endsection
