@extends('_layouts.portal')

@section('title', $organization->name. ' MasterList Customers')

@section('page-styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
<style type="text/css">
  .dtheader {
    background: #fff !important; color: #1ea1f1 !important; /*206bc4*/
  }
</style>
@endsection

@section('header-actions')
@endsection

@section('content')
<div class="container-fluid">
  <div class="card">
    <div class="row g-0">
      <div class="col-3 d-md-block border-end">
        @include('portal.organization._partials.masterlist-sidemenu')
      </div>
      <div class="col d-flex flex-column mb-4">
        <div class="card-body">
          <div class="row mb-3">
            <div class="col-4">
              <div class="card">
                <div class="card-header p-3">
                  <h3 class="card-title">
                    Project <b>{{ $project->name }}</b>
                  </h3>
                  <div class="card-actions">
                    <a href="#">
                      Edit
                      <i class="ti ti-edit icon"></i>
                    </a>
                  </div>
                </div>
                <div class="card-body">
                  <dl class="row">
                    <dt class="col-5">Customer:</dt>
                    <dd class="col-7">
                      @if($project->customer)
                      <a href="{{ route('portal.customers.show', vaultin($project->customer?->code)) }}">
                        {{ $project->customer?->entry }}
                      </a>
                      @else
                      None
                      @endif
                    </dd>
                    <dt class="col-5">Code:</dt>
                    <dd class="col-7">{{ $project->code }}</dd>
                    <dt class="col-5">Amount:</dt>
                    <dd class="col-7">{{ monefy($project->amount) }}</dd>
                    <dt class="col-5">Contract File:</dt>
                    <dd class="col-7">
                      @if($project->hasFormFile())
                        <a href="{{ route('portal.media-files.retrieve', $project->ff_uuid) }}" target="_blank"><i class="ti ti-file-symlink me-1"></i>View uploaded Contract</a>
                      @else
                        @include('_partials.forms.contract-file-upload', [
                          'url' => route('portal.projects.upload', $cipher),
                          'entity' => 'Project Contract'
                        ])
                      @endif
                    </dd>
                  </dl>
                </div>
              </div>
            </div>
            <div class="col-4">
              <div class="card">
                <div class="card-header p-3">
                  <h3 class="card-title">
                    Payment Terms
                  </h3>
                  <div class="card-actions">
                    @if($project->terms->sum('percentage') >= 100)
                    @else
                    <a href="javascript:void(0);" class="store-record" data-bs-toggle="offcanvas" data-bs-target="#entity-add" role="button" aria-controls="offcanvasEnd">
                      Add
                      <i class="ti ti-plus icon"></i>
                    </a>
                    @endif
                  </div>
                </div>
                <div class="card-body p-0">
                  <div class="table-responsive">
                    <table class="table card-table table-vcenter text-nowrap datatable">
                      <thead>
                        <tr>
                          <th class="dtheader text-center">Label</th>
                          <th class="dtheader text-center">Percentage</th>
                          <th class="dtheader text-end">Amount</th>
                          <th class="dtheader text-center">Actions</th>
                        </tr>
                      </thead>
                      <tbody class="entitybody">
                        @forelse ($project->terms as $term)
                        <tr>
                          <td class="text-center">{{ $term->label }}</td>
                          <td class="text-center">{{ $term->percentage }}%</td>
                          <td class="text-end">{{ monefy($term->amount) }}</td>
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
                      @if($project->terms?->count() > 0)
                      <tfooter>
                        <tr>
                          <th class="text-center">Total:</th>
                          <th class="dtheader text-center">{{ $project->terms->sum('percentage') }}%</th>
                          <th class="dtheader text-end">{{ monefy($project->terms->sum('amount')) }}</th>
                          <th class="dtheader" colspan="2"></th>
                        </tr>
                      </tfooter>
                      @endif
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
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('modals')
@include('_partials.modals.delete', ['entity' => 'Contract Term'])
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
        <label class="form-label required">Label</label>
        <input type="text" class="form-control" name="label" placeholder="Enter label" id="validationLabel">
        @include('_partials.validation', [
            'invalid' => 'enter label'
          ])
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
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
@endsection

@section('page-scripts')
@include('_partials.validation-js')
@include('_partials.modals.delete-js')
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
      offcanvas.find('#validationLabel').val(data.label);
      offcanvas.find('#form-submit-btn').text('Save changes');
    });
  });
</script>
@endsection
