<div class="card mb-3">
  <div class="table-responsive">
    @if($headers && $results)
      <table class="table table-vcenter text-nowrap">
          <thead>
              <tr>
                @forelse($headers as $header)
                  <th class="dtheader ps-3">{!! $header, ucwords(str_replace('_', ' ', $header)) !!}<x-sorter/></th>
                @empty
                  No results
                @endforelse
                <th class="dtheader w-1 pe-3">Actions</th>
              </tr>
          </thead>
          <tbody>
              @forelse($results as $result)
                  <tr>
                      @foreach($headers as $header)
                          <td>{{ $result->$header }}</td>
                      @endforeach
                      <td class="text-center pe-3">
                          <!-- Add your action buttons here if needed -->
                      </td>
                  </tr>
              @empty
                <tr>
                  <td colspan="{{ count($headers) + 1 }}" class="text-center">
                      @include('_partials.empty-state')
                  </td>
                </tr>
              @endforelse
          </tbody>
      </table>
    @endif
  </div>
</div>
