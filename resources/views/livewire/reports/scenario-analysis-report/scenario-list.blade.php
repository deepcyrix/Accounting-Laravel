<div>

  <div class="row row-cards">
    @forelse ($scenarios as $scenario)
      <div class="col-sm-6 col-md-4 col-lg-3">
        <div class="card card-sm shadow-sm border-0">
          <div class="card-body">
            <h3 class="card-title mb-1 text-primary">{{ $scenario->name }}</h3>
            <div class="text-muted text-sm">
              {{ $scenario->description ?? 'No description available.' }}
            </div>
          </div>
          <div class="card-footer d-flex justify-content-between align-items-center">
            <a 
              {{-- href="{{ route('portal.scenario-analysis.edit', encrypt($scenario->id)) }}"  --}}
              href="javascript:void(0);"
              data-bs-toggle="modal" data-bs-target="#entity-add"
              data-id="{{ encrypt($scenario->id) }}"
              class="btn btn-sm btn-outline-primary update-record"
              >
              <i class="ti ti-edit"></i> Edit
            </a>
            <a data-bs-toggle="modal" data-bs-target="#entity-delete" class="btn btn-sm btn-outline-danger delete-record"
              href="javascript:void(0);"
              data-url="{{ route('portal.scenario-analysis.destroy', ['cipher' => encrypt($scenario->id)]) }}"
            >
              <i class="ti ti-trash"></i> Delete
            </a>
          </div>
        </div>
      </div>
    @empty
      <div class="col-12">
        <div class="alert alert-info text-center mb-0">
          No scenarios found.
        </div>
      </div>
    @endforelse
  </div>

</div>

@push('scripts')
  <script>
    $(document).on('click', '.update-record', function () {
      var mod_id = $(this).data('id');
      var offcanvas = $('#offcanvas-form');
      var url = route('portal.scenario-analysis.update', mod_id);

      offcanvas.attr('action', url);
      offcanvas.find('input[name=_method]').val('PATCH');
      $.get(route('portal.scenario-analysis.edit', mod_id), function (data) {
        offcanvas.find('#scenario_name').val(data.scenario.name);
        offcanvas.find('#scenario_description').val(data.scenario.description);
      });
    });
  </script>
@endpush
