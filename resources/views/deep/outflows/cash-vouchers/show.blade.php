@extends('_layouts.deep')

@section('title', 'Cash Voucher Details')

@section('vendor-styles')
@endsection

@section('page-styles')
<link rel="stylesheet" href="{{ asset ('doi/css/styles/pages/timeline.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-first-style.css')}}">
<link rel="stylesheet" type="text/css" href="{{ asset('doi/css/styles/forms/select2/select2-second-style.css')}}">
<link rel="stylesheet" href="{{asset('doi/css/styles/forms/repeater.css')}}">
<link rel="stylesheet" href="{{ asset ('doi/css/styles/interface/components/buttons.css') }}">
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
          <div class="card-body scroll  p-3" id="form-printable">
            <div class="row ">
              <div class="col-lg-4 col-md-4 col-sm-12 col-4 ">
                <div class="form-group row">
                  <label class="form-label col-4">R.C No.:</label>
                  <div class="col">
                    {{-- <input type="text" class="form-control form-control-sm"> --}}
                  </div>
                </div>
                <div class="form-group row">
                  <label class="form-label col-4">Date: </label>
                  <div class="col">
                    {{-- <input class="form-control form-control-sm" id="datepicker-1" value=""/> --}}
                  </div>
                </div>
                <div class="form-group  row">
                  <label class="form-label col-4">Place:</label>
                  <div class="col">
                    {{-- <input type="text" class="form-control form-control-sm"> --}}
                  </div>
                </div>
                <div class="form-group row">
                  <label class="form-label col-4">Paid to:</label>
                  <div class="col">
                    <strong>{{ strtoupper($cv->payee->entry) }}</strong>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="form-label col-4">Address:</label>
                  <div class="col">
                    <strong>{{ $cv->address }}</strong>
                  </div>
                </div>
              </div>
              <div class="col-lg-4 col-md-4 col-sm-12 col-4 text-center my-auto">
                <img id="client_logo" src="{{ getPrimeFile($org->logo) }}" width="238px" height="48px">
                <h1>Cash Voucher</h1>
              </div>
              <div class="col-lg-4 col-md-4 col-sm-12 col-4">
                <div class="form-group row">
                  <label class="form-label col-3 ms-2">No.</label>
                  <div class="col">
                    <b>CAV{{ $cv->code }}</b>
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
                  <th class="col-md-8" style="background: #fff; color: #206bc4;">Particulars:</th>
                  <th class="col-md-4" style="background: #fff; color: #206bc4;">Amount:</th>
                </tr>
              </thead>
              <tbody>
                @foreach($cv->cashItems as $cashItem)
                <tr>
                  <td class="p-2">{{ $cashItem->name }}</td>
                  <td class="p-2"><span style="float:right;">{{ monefy($cashItem->amt) }}</span></td>
                </tr>
                @endforeach
              </tbody>
              <tfoot>
                <tr>
                  <td class="text-end fw-bold p-2">TOTAL:</th>
                  <td class="p-2"><span style="float:right;"><strong>{{ monefy($cv->total_amt) }}</strong></span></td>
                </tr>
              </tfoot>
            </table>

            <div class="row">
              <div class="col-5">
                {{-- <div class="mb-3">
                  <input type="text" class="form-control form-control-sm">
                  <label class="form-label text-center">Approver</label>
                </div> --}}
              </div>
              <div class="col-7">
                <p> 
                    RECEIVED from 
                    <strong>{{ strtoupper($org->name) }}</strong>
                    the amount of 
                    <strong>{{ strtoupper(wordify($cv->total_amt)) }} ONLY</strong>
                    (<strong>{{ monefy($cv->total_amt) }}</strong>) 
                    in full payment of amount describe above.
                    <br>
                    By: <strong>{{ $cv->receiver }}</strong>
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
      
      <div class="col-lg-3">
        <!-- status CTA switcher -->
        {{-- @switch($cv->status)
          @case($cv->status)
            @include('deep.outflows._particles.cv-'.$cv->status, ['cv' => $cv])
            @break
        @endswitch --}}

        @if($cv->status == 'submitted')
          @include('_particles.upload-file', [
            'entity' => 'Cash Voucher',
            'url' => route('deep.cash-vouchers.upload', $cipher)
          ])
        @endif

        @if($cv->payment_request_id)
          @include('_particles.related-prf', [
            'side' => 'deep',
            'pr' => $cv->paymentRequest
          ])
        @else
          @if($cv->status == 'uploaded')
            @include('_particles.create-prf', [
              'side' => 'deep',
              'ca' => $cv
            ])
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
                      <a href="{{ route('deep.media-files.retrieve', $file->uuid) }}"
                        target="_blank"><i class="ti ti-external-link icon me-1"></i>View {{$file->name}}</a>
                        <br>
                    @endif  
                  @endforeach
                </span>
              </div>
            </div>
          </div>
        @endif

        @if($cv->status == 'uploaded')
          @if($cv->creator_id == auser()->id)
            @include('_particles.approve-entry', ['url' => route('deep.cash-vouchers.approve', $cipher)])
          @endif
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
        <!--Start of Activity Log -->
        <h3>Document Activity</h3>
        <div class="card">
          <div class="card-body">
            @include('_partials.activity-log', ['activities' => $activities, 'entity' => 'Cash Voucher'])
          </div>
        </div>
        <!--End of Activity Log -->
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
<script type="text/javascript">
  $('#btn-ca-print').click(function() {
    docprint();
  });
  function docprint(){
    $("#form-printable").print({
      addGlobalStyles : true,
      stylesheet : null,
      rejectWindow : true,
      noPrintSelector : ".no-print",
      iframe : true,
      append : null,
      prepend : null,
      title: '{{ 'Cash Voucher'.$org->code .' '.$org->name }}',
    });
  }
</script>
@endsection