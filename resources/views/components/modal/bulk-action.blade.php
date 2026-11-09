<div class="modal modal-blur fade" id="{{$id}}" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered modal-dialog-scrollable" role="document">
    {{$slot}}
      <div class="modal-content">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="modal-status bg-{{$color}}"></div>
        <div class="modal-body text-center py-4">
            <!-- Download SVG icon from http://tabler-icons.io/i/circle-check -->
            <i class="{{$icon}} icon text-{{$color}} icon-lg" style="font-size: 50px"></i>
            <h3 class="mt-3">Are you sure?</h3>
            {{-- <input type="hidden" name="tax_code_id" value="{{ }}"> --}}
            <input type="hidden" name="bulkids" id="{{$bulkids}}">
            <div class="text-muted">
              {{-- Do you really want to delete the selected entries? This can never be undone. --}}
              {{$message}}
            </div>
        </div>
        <div class="modal-footer">
            <div class="w-100">
            <div class="row">
                <div class="col">
                <a href="#" class="btn w-100" data-bs-dismiss="modal">
                    Cancel
                </a></div>
                <div class="col">
                <button type="submit" class="btn btn-{{$color}} w-100">
                    <span>{{$button}}</span><span class="idLength mx-1"></span> items
                </button>
                </div>
            </div>
            </div>
        </div>
      </div>
    </form>
  </div>
</div>

@section('page-scripts')
@parent
<script>
  $('#{{$id}}').on('show.bs.modal', function(e) {
        var link = $(e.relatedTarget),
            modal = $(this);
        // Prefer the JE pages' unified selection (cards + flat grid +
        // lazy-loaded flat rows tracked in `window.__jeFlatSelected`) when
        // available; otherwise fall back to scanning every checked
        // checkbox on the page (same approach as batch-delete-js).
        var searchIDs = [];
        if (typeof window.getJeCardSelectedIds === 'function') {
            searchIDs = window.getJeCardSelectedIds();
        } else {
            searchIDs = $('input:checkbox.form-check-input:checked').filter(function() {
              var val = $(this).val();
              return val !== undefined && val !== 'on' && Number.isInteger(Number(val));
            }).map(function(){
              return $(this).val();
            }).get();
            if (searchIDs.length === 0) {
              searchIDs = $("#entitybody input:checkbox:checked").map(function(){
                return $(this).val();
              }).get();
            }
        }
        modal.find('.idLength').html(searchIDs.length);
        modal.find('input[name="bulkids"]').val(searchIDs.join(','));
    });
</script>
@endsection