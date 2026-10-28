@props([
  'modal_id' => 'entity-export',
  'url' => null,
  'file_type' => 'xlsx',
  'message' => 'Do you really want to export the selected entries?',
  'bulkids' => 'bulkids',
  'note_message' => null,
  'has_selected_entries' => false,
  'options' => [],
])
<div class="modal modal-blur fade" id="{{ isset($modal_id) ? $modal_id : 'entity-export' }}" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-md" role="document">
    <form id="batch-import-form" action="{{ $url }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="recon_status" value="{{ request()->get('recon_status', '') }}">
      <div class="modal-content">
        <div>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          <div class="modal-status bg-primary"></div>
          <div class="modal-body text-center py-4">
            <!-- Download SVG icon from http://tabler-icons.io/i/alert-triangle -->
            <svg xmlns="http://www.w3.org/2000/svg" class="icon mb-2 text-primary icon-lg" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
              <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
              <path d="M14 3v4a1 1 0 0 0 1 1h4"></path>
              <path d="M5 13v-8a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2h-5.5m-9.5 -2h7m-3 -3l3 3l-3 3"></path>
            </svg>
            <h3>Export a {{ $file_type }} format file.</h3>
            <div class="modal-body">
              <label class="form-label required">File Name</label>
              <div class="input-group custom-file-button">
                <input type="text" name="file_name" id="file_name" class="form-control" required>
              </div>
              @if(!empty($options) && is_array($options))
                <hr />
                <div class="mb-3 text-start">
                  <label class="form-label">Export Options</label>
                  @foreach($options as $optKey => $opt)
                    @php
                      $label = is_array($opt) ? ($opt['label'] ?? $optKey) : $opt;
                      $default = is_array($opt) ? ($opt['default'] ?? false) : false;
                      $isSwitch = is_array($opt) && ($opt['switch'] ?? false);
                    @endphp
                    {{-- The hidden input guarantees an unchecked box still posts 0,
                         so the server can tell "off" from "absent" (absent means on). --}}
                    <div class="form-check {{ $isSwitch ? 'form-switch' : '' }}">
                      <input type="hidden" name="options[{{ $optKey }}]" value="0">
                      <input class="form-check-input exclude-from-export-selection" type="checkbox" name="options[{{ $optKey }}]" id="export_opt_{{ $modal_id }}_{{ $optKey }}" value="1" {{ $default ? 'checked' : '' }} @if ($isSwitch) data-export-switch @endif>
                      <label class="form-check-label" for="export_opt_{{ $modal_id }}_{{ $optKey }}">{{ $label }}</label>
                    </div>
                  @endforeach
                </div>
              @endif
              @error('file_name') <small><span class="text-danger">{{ $message }}</span> </small>@enderror
              @if ($has_selected_entries)
                <input type="hidden" name="bulkids" id="{{$bulkids}}">
                <input type="hidden" name="model_type" id="model_type">
              @endif
              @if ($note_message)
                <i class="text-muted">
                  <small>
                    <i class="ti ti-info-circle"></i>
                    {{ $note_message }}
                  </small>
                </i>
              @endif

            </div>
          </div>
          <div class="modal-footer">
            <div class="w-100">
              <div class="row">
                <div class="col"><a href="#" class="btn w-100" data-bs-dismiss="modal">
                    Cancel
                  </a></div>
                <div class="col">
                  <button type="submit" class="btn btn-primary w-100">
                    Export<span class="idLength mx-1"></span> items
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>

@push('scripts')
  @if (!empty($options) && is_array($options))
  <script>
    // The stamp switch owns the "stamp on/off" decision. Turning it off only
    // hides the field checkboxes; their checked state is untouched, so the
    // selections survive an on -> off -> on round trip.
    $(document).ready(function () {
      var $switch = $('#{{ $modal_id }} [data-export-switch]').first();
      if (!$switch.length) return;

      var $panel = $switch.closest('.mb-3');
      var $fields = $panel.find('.form-check').not($switch.closest('.form-check'));

      $fields.toggle($switch.is(':checked'));
      $switch.on('change', function () {
        $fields.toggle($(this).is(':checked'));
      });
    });
  </script>
  @endif
  @if ($has_selected_entries)
  <script>
    $('#{{$modal_id}}').on('show.bs.modal', function(e) {
      var link = $(e.relatedTarget), modal = $(this);

      // Gather all checked row checkboxes on the page (scoped per-table via data-model)
      var ids = [];
      var models = {};
      $('input:checkbox.form-check-input:checked').each(function() {
        var $inp = $(this);

        if ($inp.hasClass('exclude-from-export-selection')) {
          return;
        }

        var val = $inp.val();
        if (val === undefined || val === 'on' || !Number.isInteger(Number(val))) return; // skip if no value
        ids.push(val);
        var model = $inp.closest('table').data('model') || $inp.data('model') || 'period';
        models[model] = (models[model] || 0) + 1;
      });

      // Fallback to legacy #entitybody selector if none found
      if (ids.length === 0) {
        ids = $("#entitybody input:checkbox:checked").map(function(){ return $(this).val(); }).get();
        // assume period for compatibility
        modal.find('#model_type').val('period');
      } else {
        var modelKeys = Object.keys(models);
        // If all selected checkboxes belong to a single model, set that model; otherwise mark as mixed
        var modelType = (modelKeys.length === 1) ? modelKeys[0] : 'mixed';
        modal.find('#model_type').val(modelType);
      }

      modal.find('.idLength').html(ids.length);
      modal.find('#{{$bulkids}}').val(ids);
    });
  </script>
  @endif
@endpush
