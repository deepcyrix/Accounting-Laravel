{{-- <div id="ba-widgets" class="d-flex justify-content-center row mb-3">
  <div class="col-sm-6 col-lg-2">
    <a href="#" class="card card-sm border-0 p-0">
      <div class="card-body p-2">
        <div class="row align-items-center">
          <div class="col-auto ps-3">
            <span class="avatar avatar-sm bg-blue-lt"><i class="ti ti-file-text icon"></i></span>
          </div>
          <div class="col">
            <div class="subheader">Total Entries</div>
            <div class="fw-bold fs-2">{{ $total }}</div>
          </div>
        </div>
      </div>
    </a>
  </div>
  <div class="col-sm-6 col-lg-2">
    <a href="#" class="card card-sm border-0 p-0">
      <div class="card-body p-2">
        <div class="row align-items-center">
          <div class="col-auto ps-3">
            <span class="avatar avatar-sm bg-lime-lt"><i class="ti ti-square-check icon"></i></span>
          </div>
          <div class="col">
            <div class="subheader">Active</div>
            <div class="fw-bold fs-2">{{ $active }}</div>
          </div>
        </div>
      </div>
    </a>
  </div>
  <div class="col-sm-6 col-lg-2">
    <a href="#" class="card card-sm border-0 p-0">
      <div class="card-body p-2">
        <div class="row align-items-center">
          <div class="col-auto ps-3">
            <span class="avatar avatar-sm bg-muted-lt"><i class="ti ti-zzz icon"></i></span>
          </div>
          <div class="col">
            <div class="subheader">Inactive</div>
            <div class="fw-bold fs-2">{{ $inactive }}</div>
          </div>
        </div>
      </div>
    </a>
  </div>
  <div class="col-sm-6 col-lg-2">
    <a href="#" class="card card-sm border-0 p-0">
      <div class="card-body p-2">
        <div class="row align-items-center">
          <div class="col-auto ps-3">
            <span class="avatar avatar-sm bg-pink-lt"><i class="ti ti-circle-off icon"></i></span>
          </div>
          <div class="col">
            <div class="subheader">Closed</div>
            <div class="fw-bold fs-2">{{ $closed }}</div>
          </div>
        </div>
      </div>
    </a>
  </div> --}}
  {{-- <div class="col-sm-6 col-lg-auto">
    <a href="#" class="card card-sm border-0 p-0">
      <div class="card-body p-2">
        <div class="row align-items-center">
          <div class="col-auto ps-3">
            <span class="avatar avatar-sm fs-3"><i class="ti ti-currency me-1"></i></span>
          </div>
          <div class="col">
            <div class="subheader pe-2">Balance Primary Currency</div>
            <div class="fw-bold fs-2">{{ auser()->organization->getPrimaryCurrency() }} {{ $primary ?? "999999" }}</div>
          </div>
        </div>
      </div>
    </a>
  </div>
  <div class="col-sm-6 col-lg-auto">
    <a href="#" class="card card-sm border-0 p-0">
      <div class="card-body p-2">
        <div class="row align-items-center">
          <div class="col-auto ps-3">
            <span class="avatar avatar-sm fs-3"><i class="ti ti-currency me-1"></i></span>
          </div>
          <div class="col">
            <div class="subheader pe-2">Balance Secondary Currency</div>
            <div class="fw-bold fs-2">{{ auser()->organization->getSecondaryCurrency() }} {{ $secondary ?? "999999" }}</div>
          </div>
        </div>
      </div>
    </a>
  </div> --}}
{{-- </div> --}}

<div class="row" id="ca-widgets">
  @foreach ($layouts as $layout)
    @include('widgets.abstract_widget', ['item' => $layout])
  @endforeach
</div>

@section('page-scripts')
<script>
  $(document).ready(function(){
    var numberWidgets = $('#ca-widgets [id^="card-widget"]').length;
    console.log(numberWidgets);
    if(numberWidgets <= 4){
      $('#ca-widgets').css({
      "margin-right": "15em", 
      "margin-left": "15em"})
    }
  })
</script>
@endsection