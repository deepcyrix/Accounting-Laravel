<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter text-nowrap datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader">User</th>
          <th class="dtheader">Organization</th>
          <th class="dtheader">Platform</th>
          <th class="dtheader">Rating</th>
          <th class="dtheader">Reason</th>
        </tr>
      </thead>
      <tbody id="entitybody">
        @forelse ($feedbacks as $feedback)
        <tr>
          <td>
            <input class="form-check-input m-0 align-middle" type="checkbox" aria-label="Select row" value="{{ $feedback->id }}">
          </td>
          <td>
            {{ $feedback->user->full_name }}
          </td>
          <td>
            {{ $feedback->organization->name }}
          </td>
          <td>
            {{ $feedback->platform->name }}
          </td>
          <td>
            {{ $feedback->rating_name }}
          </td>
          <td>
            {{ $feedback->reason }}
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="9" class="text-center">
            <div class="empty">
              <div class="mb-3">
                <i class="ti ti-mood-sad icon" style="font-size: 3rem"></i>
              </div>
              <p class="empty-title">No results found</p>
              <p class="empty-subtitle text-muted">
                Try adjusting your search or filter to find what you're looking for.
              </p>
            </div>
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
    </div>
    <div class="px-3">
      {!! $feedbacks->render() !!}
    </div>
</div>

