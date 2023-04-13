@extends('_layouts.deep')

@section('title', 'Check Voucher Details')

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
          <div class="card-body p-3" id="form-printable">
            <div class="row">
              <div class="col-8 my-auto">
                <div class="form-group my-auto">
                  <div class="row mb-2">
                    <label class="form-label col-3 my-auto text-uppercase">Payee: </label>
                    <div class="col">
                      <strong>{{ strtoupper($cv->payee->entry) }}</strong>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-4">
                <div class="text-center">
                  <img id="client_logo" src="{{ getPrimeFile($org->logo) }}" height="30px">
                </div>
                <h2 class="text-center text-uppercase">Check Voucher</h2>
                <div class="form-group row">
                  <label class="form-label col-3">No.:</label>
                  <div class="col">
                    <strong>CHV{{ $cv->code }}</strong>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="form-label col col-3">Date: </label>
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
              <tbody>
                @foreach($cv->checkItems as $checkItem)
                  <tr>
                    <td class="p-2">{{ $checkItem->name }}</td>
                    <td class="p-2 text-end"><span style="float:right;">{{ monefy($checkItem->amt) }}</span></td>
                  </tr>
                @endforeach
              </tbody>
              <tfoot>
                <tr>
                  <td class="text-end fw-bold p-2">TOTAL:</th>
                  <td class="p-2 text-end fw-bold"><span style="float:right;">{{ monefy($cv->total_amt) }}</span></td>
                </tr>
              </tfoot>
            </table>
            {{-- <div class="form-label mb-2">Distrubution of  Amount:</div> --}}

            <table class="table table-borderless">
              <tr>
                <td class="block p-2">
                  
                        {{-- <table class="table table-bordered table-hover">
                          <thead>
                            <tr>
                              <th class="col">Account Title</th>
                              <th class="col">Debit</th>
                              <th class="col">Credit</th>
                            </tr>
                          </thead>
                          <tbody>
                            @foreach($cv->checkDistributions as $cd)
                            <tr>
                              <td>{{ $cd->acct_title }}</td>
                              <td class="text-end">{{ $cd->debit > 0? monefy($cd->debit):'' }}</td>
                              <td class="text-end">{{ $cd->credit > 0? monefy($cd->credit):'' }}</td>
                            </tr>
                            @endforeach
                          </tbody>
                          <tfoot>
                            <tr>
                              <td class="text-end">Total</td>
                              <td class="text-end">{{ monefy($cv->total_debit) ?? '' }}</td>
                              <td class="text-end">{{ monefy($cv->total_credit) ?? '' }}</td>
                            </tr>
                          </tfoot>
                        </table> --}}
                     
                </td>
                <td class="block p-2">
                        <div class="form-group row">
                          <label class="form-label col-3">PESOS:</label>
                          <div class="col">
                            <strong>{{ strtoupper(wordify($cv->total_amt)) }}</strong>
                          </div>
                        </div>
                        <div class="form-group row">
                          <label class="form-label col-3">Bank:</label>
                          <div class="col" >
                            <strong>{{ $cv->bank->name }}</strong>
                          </div>
                        </div>

                        <div class="form-group row">
                          <label class="form-label col-3">Check No.:</label>
                          <div class="col">
                            <strong>{{ $cv->check_num }}</strong>
                          </div>
                        </div>
        
                        <div class="mb-3">
                          <label class="form-label">Received Payment By:</label>
                          <strong>{{ strtoupper($cv->receiver) }}</strong>
                        </div>
                </td>
              </tr>
            </table>

            {{-- <div class="row">
              <div class="col-lg-6 col-sm-12">
                @if($cv->checkDistributions()->count() > 0)
                <table class="table table-bordered table-hover">
                  <thead>
                    <tr>
                      <th class="col-md-8">Account Title:</th>
                      <th class="col">Debit</th>
                      <th class="col">Credit</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($cv->checkDistributions as $cd)
                    <tr>
                      <td>{{ $cd->acct_title }}</td>
                      <td class="text-end">{{ $cd->debit > 0? monefy($cd->debit):'' }}</td>
                      <td class="text-end">{{ $cd->credit > 0? monefy($cd->credit):'' }}</td>
                    </tr>
                    @endforeach
                  </tbody>
                  <tfoot>
                    <tr>
                      <td class="text-end">Total</td>
                      <td class="text-end">{{ monefy($cv->total_debit) ?? '' }}</td>
                      <td class="text-end">{{ monefy($cv->total_credit) ?? '' }}</td>
                    </tr>
                  </tfoot>
                </table>
                @endif
              </div>
              <div class="col-lg-6 col-sm-12 ps-3">
                <div class="form-group row">
                  <label class="form-label col-3">PESOS</label>
                  <div class="col-lg-9 col-sm-12">
                    <strong>{{ strtoupper(wordify($cv->total_amt)) }}</strong>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="form-label col-3">Bank</label>
                  <div class="col-lg-9 col-sm-12" >
                    <strong>{{ $cv->bank->name }}</strong>
                  </div>

                  <label class="form-label col-3">Check No.</label>
                  <div class="col-lg-9 col-sm-12">
                    <strong>{{ $cv->check_num }}</strong>
                  </div>
                </div>

                <div class="mb-3">
                  <label class="form-label">Received Payment By:</label>
                  <strong>{{ strtoupper($cv->receiver) }}</strong>
                </div>
              </div>
            </div> --}}

            <table class="table table-borderless">
              <tr>
                <td class="block p-2">
                  <table>
                    <tr>
                      <td>
                        <label class="form-label">Prepared By:</label>
                        <strong>{{ $cv->creator->full_name }}</strong>
                      </td>
                    </tr>
                  </table>
                </td>
                <td class="block p-2">
                  <table>
                    <tr>
                      <td>
                        <label class="form-label">Certified Correct By: </label>
                        @if($cv->reviewed_date)
                        <strong>{{ $cv->reviewer->full_name }}</strong>
                        @endif
                      </td>
                    </tr>
                  </table>
                </td>
                <td class="block p-2">
                  <table>

                    <tr>
                      <td>
                        <label class="form-label">Approved By: </label>
                        @if($cv->approved_date)
                        <strong>{{ $cv->approved_by }}</strong>
                        @endif
                      </td>
                    </tr>
                  </table>
                </td>
              </tr>
            </table>
          </div>
        </div>
      </div>
      
      <div class="col-lg-3">

        @if($cv->paymentRequest)
          @include('_particles.related-prf', [
            'side' => 'deep',
            'pr' => $cv->paymentRequest
          ])
        @endif

        @if($cv->status == 'submitted')
          @include('_particles.upload-file', [
            'entity' => 'Check Voucher',
            'url' => route('deep.check-vouchers.upload', $cipher)
          ])
        @endif

        @if($cv->status == 'uploaded')
          @if($cv->creator_id == auser()->id)
            @include('_particles.approve-entry', ['url' => route('deep.check-vouchers.approve', $cipher)])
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
            @include('_partials.activity-log', ['activities' => $activities, 'entity' => 'Check Voucher'])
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
      title: '{{ 'Check Voucher'.$org->code .' '.$org->name }}',
    });
  }
</script>
@endsection