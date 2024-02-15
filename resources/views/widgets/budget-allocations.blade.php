{{-- <div id="ca-widgets" class="d-flex justify-content-center row px-5 mb-3">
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
            <span class="avatar avatar-sm bg-lime-lt"><i class="ti ti-activity icon"></i></span>
          </div>
          <div class="col">
            <div class="subheader">Active</div>
            <div class="fw-bold fs-2">{{ $activeCount }}</div>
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
            <span class="avatar avatar-sm bg-teal-lt"><i class="ti ti-checkbox icon"></i></span>
          </div>
          <div class="col">
            <div class="subheader">Processed</div>
            <div class="fw-bold fs-2">{{ $processedCount }}</div>
          </div>
        </div>
      </div>
    </a>
  </div>
</div> --}}
{{-- <div id="ca-widgets" class="d-flex justify-content-center row px-5 mb-3">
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
            <span class="avatar avatar-sm bg-muted-lt"><i class="ti ti-edit icon"></i></span>
          </div>
          <div class="col">
            <div class="subheader">Draft</div>
            <div class="fw-bold fs-2">{{ $activeCount }}</div>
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
            <span class="avatar avatar-sm bg-yellow-lt"><i class="ti ti-rotate-clockwise-2 icon"></i></span>
          </div>
          <div class="col">
            <div class="subheader">Ongoing</div>
            <div class="fw-bold fs-2">{{ $activeCount }}</div>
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
            <span class="avatar avatar-sm bg-teal-lt"><i class="ti ti-checkbox icon"></i></span>
          </div>
          <div class="col">
            <div class="subheader">Completed</div>
            <div class="fw-bold fs-2">{{ $processedCount }}</div>
          </div>
        </div>
      </div>
    </a>
  </div>
</div> --}}
<div>
  <div id="si-widgets" class="row mb-0">
    @foreach ($layouts as $layout)
      @include('widgets.abstract_widget', ['item' => $layout])
    @endforeach
  </div>
</div>

@section('page-scripts')
<script>
  $(document).ready(function(){
    var numberWidgets = $('#si-widgets [id^="card-widget"]').length;
    console.log(numberWidgets);
    if(numberWidgets == 4){
      $('#si-widgets').css({
      "margin-right": "15em", 
      "margin-left": "15em"})
    }
  })
</script>
@endsection