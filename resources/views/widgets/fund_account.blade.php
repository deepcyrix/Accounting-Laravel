{{-- 
<div class="row" id="ba-widgets">
  @foreach ($layouts as $layout)
    @include('widgets.abstract_widget', ['item' => $layout])
  @endforeach
  <div class="legend-popup"></div>
</div>

@push('scripts')
<script>
  function setMargin(target, width) {
    $(target).css({
      "margin-right": width,
      "margin-left": width
    })
  }

  $(document).ready(function(){
    $(window).resize(function () {
      if($(window).width() <= 992) {
        setMargin('#ba-widgets', '0em');
      } else {
        setMargin('#ba-widgets', '15em');
      }
    })

    if($(window).width() <= 992) {
      setMargin('#ba-widgets', '0em');
    } else {
      setMargin('#ba-widgets', '15em');
    }
  })
</script>
@endpush --}}


{{-- new widgets --}}
@push('styles')
<style>
  .fs-7 { font-size:0.7em }
  .form-help-xs { 
    background-color: #f1f3f5;
    padding: 0px 4px;
    border-radius: 10px;
    font-weight: 600;
    font-size: 0.8em;
    color: #636a77;
  }
  .form-help-xs:hover {
    background-color: var(--tblr-primary);
    color: #fff;
  }
</style>
@endpush

<div class="row" id="ba-widgets">
  <div class="col-12 col-md-4 col-lg mb-3" id="card-widget">
    <a href="{{ $item['url'] ?? $url ?? '#' }}" class="card-link card card-sm border-0 p-0">
      <div class="card-body p-2">
        <div class="row align-items-center">
          <div class="col-auto">
            <span class="avatar avatar-xs fs-3 bg-blue-lt"><i class="ti ti-file-text"></i></span>
          </div>
          <div class="col ps-1">
            <div class="subheader">Total Entries</div>
            <div class="fw-bold fs-3">₱ 623,292,145</div>
            <div class="text-muted fs-5">16 entries</div>
          </div>
        </div>
      </div>
    </a>
  </div>
  <div class="col-12 col-md-4 col-lg mb-3" id="card-widget">
    <a href="{{ $item['url'] ?? $url ?? '#' }}" class="card-link card card-sm border-0 p-0">
      <div class="card-body p-2">
        <div class="row align-items-center">
          <div class="col-auto">
            <span class="avatar avatar-xs fs-3 bg-cyan-lt"><i class="ti ti-coins"></i></span>
          </div>
          <div class="col ps-1">
            <div class="subheader">Petty Cash Fund</div>
            <div class="fw-bold fs-3">₱ 623,292,145</div>
            <div class="text-muted fs-5">16 entries</div>
          </div>
        </div>
      </div>
    </a>
  </div>
  <div class="col-12 col-md-4 col-lg mb-3" id="card-widget">
    <a href="{{ $item['url'] ?? $url ?? '#' }}" class="card-link card card-sm border-0 p-0">
      <div class="card-body p-2">
        <div class="row align-items-center">
          <div class="col-auto">
            <span class="avatar avatar-xs fs-3 bg-azure-lt"><i class="ti ti-cash"></i></span>
          </div>
          <div class="col ps-1">
            <div class="subheader">Revolving Fund</div>
            <div class="fw-bold fs-3">₱ 623,292,145</div>
            <div class="text-muted fs-5">16 entries</div>
          </div>
        </div>
      </div>
    </a>
  </div>  
  <div class="col-12 col-md-4 col-lg-4 mb-3" id="card-widget">
    <div class="row">
      <div class="col-6 pe-0">   
        <div class="mb-1">    
          <a href="{{ $item['url'] ?? $url ?? '#' }}" class="card-link card card-sm border-0 p-0">
            <div class="card-body p-1">
              <div class="row align-items-center">
                <div class="col-auto ms-1">
                  <span class="avatar avatar-xs fs-5 bg-red-lt"><i class="ti ti-trending-down"></i></span>
                </div>
                <div class="col ps-0">
                  <div class="subheader fs-7">Needs Replenishment</div>
                  <div class="text-muted fs-6 fw-500 text-red">16 entries</div>
                </div>
                <div class="col-auto ms-auto me-1">
                  <span class="form-help-xs" data-bs-toggle="popover" data-bs-placement="top"
                  data-bs-content="Current Balance is <u><i>equal to or below</i></u> the <b>Replenishment Threshold</b>, signaling the fund is critically low and requires immediate replenishment."
                  data-bs-html="true" data-bs-trigger="hover focus">?</span>
                </div>
              </div>
            </div>
          </a>
        </div>
        <div>    
          <a href="{{ $item['url'] ?? $url ?? '#' }}" class="card-link card card-sm border-0 p-0">
            <div class="card-body p-1">
              <div class="row align-items-center">
                <div class="col-auto ms-1">
                  <span class="avatar avatar-xs fs-5 bg-yellow-lt"><i class="ti ti-alert-triangle"></i></span>
                </div>
                <div class="col ps-0">
                  <div class="subheader fs-7">Approaching Threshold</div>
                  <div class="text-muted fs-6 fw-500 text-yellow">16 entries</div>
                </div>
                <div class="col-auto ms-auto me-1">
                  <span class="form-help-xs" data-bs-toggle="popover" data-bs-placement="top"
                  data-bs-content="Current Balance is <u><i>above</i></u> the <b>Replenishment Threshold</b> but <u><i>below 50%</i></u> of the <b>Maximum Limit</b>, indicating that the fund is running low and should be monitored closely."
                  data-bs-html="true" data-bs-trigger="hover focus">?</span>
                </div>
              </div>
            </div>
          </a>
        </div>
      </div>
      <div class="col-6">
        <div class="mb-1">    
          <a href="{{ $item['url'] ?? $url ?? '#' }}" class="card-link card card-sm border-0 p-0">
            <div class="card-body p-1">
              <div class="row align-items-center">
                <div class="col-auto ms-1">
                  <span class="avatar avatar-xs fs-5 bg-green-lt"><i class="ti ti-checks"></i></span>
                </div>
                <div class="col ps-0">
                  <div class="subheader fs-7">Good Levels</div>
                  <div class="text-muted fs-6 fw-500 text-green">16 entries</div>
                </div>
                <div class="col-auto ms-auto me-1">
                  <span class="form-help-xs" data-bs-toggle="popover" data-bs-placement="top"
                  data-bs-content="Current Balance is <u><i>between 50% and 100%</i></u> of the <b>Maximum Limit</b>, indicating sufficient funds available."
                  data-bs-html="true" data-bs-trigger="hover focus">?</span>
                </div>
              </div>
            </div>
          </a>
        </div>
        <div>    
          <a href="{{ $item['url'] ?? $url ?? '#' }}" class="card-link card card-sm border-0 p-0">
            <div class="card-body p-1">
              <div class="row align-items-center">
                <div class="col-auto ms-1">
                  <span class="avatar avatar-xs fs-5 bg-orange-lt"><i class="ti ti-trending-up"></i></span>
                </div>
                <div class="col ps-0">
                  <div class="subheader fs-7">Exceeded Limit</div>
                  <div class="text-muted fs-6 fw-500 text-orange">16 entries</div>
                </div>
                <div class="col-auto ms-auto me-1">
                  <span class="form-help-xs" data-bs-toggle="popover" data-bs-placement="top"
                  data-bs-content="Current Balance has <u><i>surpassed</i></u> the <b>Maximum Limit</b>, suggesting overfunding or potential need for reallocation."
                  data-bs-html="true" data-bs-trigger="hover focus">?</span>
                </div>
              </div>
            </div>
          </a>
        </div>
      </div>
    </div>
  </div>
  <div class="legend-popup"></div>
</div>


