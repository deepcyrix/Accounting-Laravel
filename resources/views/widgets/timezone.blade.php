
  
  <div class="card-body overflow-auto pt-0" style="max-height: 25rem">
    <div id="timezone-collapse" class="accordion-collapse collapse position-sticky" data-bs-parent="#accordion-timezone">
    <form action="{{ auth()->user()->type == 'deepend' ? route('deep.timezones.addTimezone') : route('portal.timezones.addTimezone') }}" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="d-flex justify-content-between mb-3">
      <select class="basic" name="timezone">
        @foreach ($timezones as $timezone)
          <option value="{{$timezone->id}}">{{$timezone->city}}</option>
        @endforeach
      </select>
      <button type="submit" class="btn btn-primary">Add</button>
      </div>
    </form>
    </div>
    @if (auth()->user()->timezones->count() > 0)
      
    
    @foreach (auth()->user()->timezones as $timezone)
      <div class="list-group">
          <div class="card border mb-2" >
            <div class="list-group-item border-0">
              <div class="row align-items-center time-item-card">
                <div class="col-auto">
                  <span class="badge bg-blue align-middle"></span>
                </div>
                <div class="col text-truncate">
                  <a href="#" class="text-body text-truncate d-block fw-bold fs-3">{{$timezone->city}}</a>
                  <small class="d-block text-muted text-truncate mt-n1">
                    {{$timezone->country}}
                  </small>
                </div>
                <div class="col-auto">
                  <h3 class="d-block text-end mb-1">{{$timezone->client_time}}</h3>
                  <small class="d-block text-muted">
                    {{-- Today, 1hr ahead --}}
                    {{$timezone->timezone}}
                  </small>
                </div>
                <div class="col-auto d-none" id="delete">
                  <a href="#" class="text-decoration-none" id="remove-time"
                  data-timezone={{$timezone->id}}>
                    <i class="ti ti-trash text-danger icon"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>
      </div>
    @endforeach
    @else
    <div class="empty">
      <div class="empty-img"><img src="{{ asset('static/illustrations/undraw_quitting_time_dm8t.svg') }}" height="128"  alt="">
      </div>
      <p class="empty-title">No Timezone Yet</p>
      <p class="empty-subtitle text-muted">
        Click <i class="ti ti-plus icon"></i> above to add a timezone.
      </p>
    </div>
    @endif
  </div>


{{-- <x-modal.form id="add-timezone" title="Add New Timezone" button="Create Timezone">
  <form action="{{ route('deep.clients.timezone') }}" method="POST" enctype="multipart/form-data">
    @csrf
  {{-- {!! $timezone_select !!}
  <select>
    @foreach ($countries as $country)
      <option>
        {{$country}}
      </option>
    @endforeach
  </select> --}}
    {{-- <div class="row">
      <select class="form-select basic" name="client" id="timezone_select">
        @foreach ($clients as $client)
          <option value="{{$client->id}}">{{$client->trade_name}}</option>
        @endforeach
      </select>
    </div>
  </form>
</x-modal.form> --}}

<script>
    $(document).ready(function() {
      $(".basic").select2({
        dropdownAutoWidth: true,
        width: '100%'
      });
    });
</script>

<script>
  $(document).ready(function() {
    $(".time-item-card").hover(function(){     
      $(this).find('#delete').removeClass('d-none');    
    }, function(){
      $(this).find('#delete').addClass('d-none');  
    });
    
  }); 
</script>