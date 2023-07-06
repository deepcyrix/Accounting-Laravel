@extends('_layouts.portal')

@section('title', 'Petty Cash Voucher Details')

@section('vendor-styles')
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/timeline.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-first-style.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-second-style.css')}}">
<link rel="stylesheet" href="{{asset('doi/css/styles/forms/repeater.css')}}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/doc-headers.css') }}">
<style>
  table td {
    padding: 0 !important;
    margin: 0 !important;
  }
  table td textarea {
    height: 100%;
    width: 100%;
    border: none;
  }
  table td input {
    height: 100%;
    width: 100%;
    border: none;
  }
  .table-hover>tbody>tr:hover>*{
    --tblr-table-accent-bg: none;
  }
  @media only screen and (max-device-width: 600px),
	        only screen and (max-width: 600px) {
  .block{
					display: block !important;
					margin-bottom: 20px;
				}
      }
  
</style>
@endsection

@section('content')

  <div class="container-fluid px-4">
    <div class="row">
      <div class="col-lg-9 mb-3">
        <!-- statuses -->
        <div class="row m-0 p-0">
          <div class="col-12 text-center">
            @include('_partials.activity-steps', ['steps' => $steps, 'model' => $cv])
          </div>
        </div>
        <!-- /statuses -->
        <div class="card card-lg">
          <div class="card-body p-3" id="form-printable">
            <div class="row d-flex justify-content-between">
              @include('_particles.org-info', ['organization' => $org])
              <div class="col-lg-6 col-md-4 col order-2 my-auto">
                <div class="form-group row">
                  <label class="form-label col-3 ms-2">To:</label>
                  <div class="col">
                    <strong>{{ strtoupper($cv->payee->entry) }}</strong>
                  </div>
                </div>
              </div>
              <div class="col-lg-4 col-md-4 col order-last my-auto">
                <h1 class="text-center">PETTY CASH VOUCHER</h1>
                <div class="form-group row">
                  <label class="form-label col-3 ms-2">No.</label>
                  <div class="col">
                    <b>PCV{{ $cv->code }}</b>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="form-label col-3 ms-2">Date: </label>
                  <div class="col">
                    <strong>{{ date('M d, Y', strtotime($cv->date)) }}</strong>
                  </div>
                </div>
              </div>
            </div>
            <table class="table table-bordered table-hover">
              <thead>
                <tr>
                  <th class="col-md-8">Particulars:</th>
                  <th class="col-md-4">Amount:</th>
                </tr>
              </thead>
                @foreach($cv->pettyCashItems as $cashItem)
                <tr>
                  <td class="p-2">{{ $cashItem->name }}</td>
                  <td class="p-2"><span style="float:right;">{{ monefy($cashItem->amt) }}</span></td>
                </tr>
                @endforeach
                <tr>
                  <td class="text-end fw-bold p-2">TOTAL:</th>
                  <td class="p-2"><span style="float:right;"><strong>{{ monefy($cv->total_amt) }}</strong></span></td>
                </tr>
            </table>

            <table class="table table-borderless">
              <tr>
                <td class="block p-2">
                  <table>
                    <tr>
                      <td>
                  <label class="form-label">Approved For Payment:</label>
                  @if($cv->approved_date)
                    <strong>{{ $cv->approved_by }}</strong>
                  @endif
                      </td>
                    </tr>
                  </table>
                </td>
                <td class="block p-2">
                  <table>
                    <tr>
                      <td>
                        <label class="form-label">Paid By: </label>
                        <strong>{{ $cv->payor }}</strong>
                      </td>
                    </tr>
                  </table>
                </td>
                <td class="block p-2">
                  <table>

                    <tr>
                      <td>
                        <label class="form-label">Received Payment: </label>
                        <strong class="text-right">{{ monefy($cv->total_amt) }}</strong>
                      </td>
                    </tr>
                  </table>
                </td>
                {{-- <td class="p-2">
                  <label class="form-label">Paid By: </label>
                  <strong>{{ $cv->payor }}</strong>
                </td>
                <td class="p-2">
                  <label class="form-label">Received Payment: </label>
                  <strong class="text-right">{{ monefy($cv->total_amt) }}</strong>
                </td> --}}
              </tr>
            </table>

            {{-- <div class="row">
              <div class="col-md-4 col-sm-12">
                <div class="mb-3">
                  <label class="form-label">Approved For Payment:</label>
                  @if($cv->approved_date)
                    <strong>{{ $cv->approver->full_name }}</strong>
                  @endif
                </div>
              </div>
              <div class="col-md-4 col-sm-12">
                <div class="mb-3">
                  <label class="form-label">Paid By: </label>
                  <strong>{{ $cv->payor }}</strong>
                </div>
              </div>
              <div class="col-md-4 col-sm-12">
                <div class="mb-3">
                  <label class="form-label">Received Payment: </label>
                  <strong class="text-right">{{ monefy($cv->total_amt) }}</strong>
                </div>
              </div>
            </div> --}}
          </div>
        </div>
      </div>
      
      <div class="col-lg-3">
        @if($cv->status == 'draft')
          @include('_particles.outflows-cta.pr-draft',[
            'ca' => $cv,
            'edit_url' => route('portal.petty-cash-vouchers.edit',$cipher),
            'submit_url'=> route('portal.petty-cash-vouchers.submit',$cipher)
          ])
        @endif

        @if($cv->paymentRequest)
          @include('_particles.related-prf', [
            'side' => 'portal',
            'pr' => $cv->paymentRequest
          ])
        @else
          @if($cv->status == 'uploaded' || $cv->status == 'approved')
            @include('_particles.create-prf', [
              'side' => 'portal',
              'ca' => $cv
            ])
          @endif
        @endif

        @if($cv->status == 'submitted')
          @include('_particles.upload-file', [
            'entity' => 'Petty Cash Voucher',
            'url' => route('portal.petty-cash-vouchers.upload', $cipher)
          ])
        @endif

        @if($cv->status == 'uploaded' && $cv->paymentRequest)
          @if($cv->creator_id == auser()->id)
            @include('_particles.approve-entry', ['url' => route('portal.petty-cash-vouchers.approve', $cipher)])
          @endif
        @endif

        @if($cv->hasFormFile())
          <div class="card border-0 mb-3">
            <div class="card-body row m-1">
              <div class="d-grid gap-2">
                <span class="text-center">
                    <a href="{{ route('core.media-files.retrieve', $cv->uuid) }}" target="_blank"><i class="ti ti-external-link icon me-1"></i>View uploaded Form File</a>
                    <hr>
                    <div class="form-label">Supporting Files</div>
                    @foreach($cv->attachments as $file)
                      @if($file->type == 'sf')
                        <a href="{{ route('porta;.media-files.retrieve', $file->uuid) }}"
                          target="_blank"><i class="ti ti-external-link icon me-1"></i>View {{$file->name}}</a>
                          <br>
                      @endif  
                    @endforeach  
                  </span>
              </div>
            </div>
          </div>
        @endif

        <div class="card border-0 mb-3">
          <div class="card-body row m-1">
            <div class="col-12">
              <div class="d-grid gap-2">
                <div class="mt-1">
                  <div class="form-label">Multiple Upload</div>
                </div>
                <a href="{{ route('core.media-files.index', 
                ['folder'=>'Outflows','model'=> class_basename($cv),
                'id' => vaultin($cv->code)]) }}" 
                class="btn btn-primary">Upload</a>
              </div>
            </div>
          </div>
        </div>

        @if($cv->status != 'draft')
          @include('_particles.print-doc')
        @endif

        <h3>Document Activity</h3>
        <div class="card">
          <div class="card-body">
            @include('_partials.activity-log', ['activities' => $activities, 'entity' => 'Petty Cash Voucher'])
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('vendor-scripts')
<script src="{{asset('doi/js/vendors/select2.full.min.js')}}"></script>
<script src="{{ asset('doi/js/vendors/jQuery.print.min.js') }}"></script>
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{asset('doi/js/vendors/jquery.repeater.min.js')}}"></script>
@endsection

@section('page-scripts')
<script type="text/javascript">
  $(".prselect").select2({
    dropdownAutoWidth: true,
    width: '100%'
  });
  // Select2 Client with Logo
  $(".approverselect").select2({
    templateResult: formatResult,
    templateSelection: formatSelect,
    dropdownAutoWidth: true,
    width: '100%'
  });
  function formatSelect (avatar) {
    if (!avatar.id) {
      return avatar.text;
    }

    var clientlogo = avatar.element.dataset.logo;
    var $avatar = $(`<span class="d-flex align-items-center"><img src="` +clientlogo +`" class="avatar avatar-xs me-2" /> `+avatar.text+` </span>`);
    return $avatar;
  };
  function formatResult (avatar) {
    if (!avatar.id) {
      return avatar.text;
    }
    var clientlogo = avatar.element.dataset.logo;
    var $avatar = $(`<span class="d-flex align-items-center"><img src="` +clientlogo +`" class="avatar avatar-xs me-2" /> `+avatar.text+` </span>`);
    return $avatar;
  };
</script>
@include('_particles.print-doc-js', ['entity' => 'Petty Cash Voucher'])
@endsection