<div class="card">
  <div class="table-responsive">
    <table class="table card-table table-vcenter datatable">
      <thead>
        <tr>
          <th class="w-1 dtheader"><input class="form-check-input m-0 align-middle checkAll" type="checkbox" aria-label="Select all records"></th>
          <th class="dtheader">User</th>
          <th class="dtheader">Roles</th>
          <th class="dtheader">Position</th>
          <th class="dtheader">Organization</th>
          <th class="dtheader">Rating</th>
          <th class="dtheader">Reason</th>
          <th class="dtheader">Created At</th>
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
            @foreach($feedback->user->getRoleNames() as $role)
              <span class="badge bg-primary text-capitalize fw-normal fs-6 mb-2">
                {{ $role }}
              </span>
            @endforeach
          </td>
          <td>
            {{ $feedback->user->bio }}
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
          <td>
            {{ date('M j, Y H:m A', strtotime($feedback->created_at)) }}
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="7" class="text-center">
            @include('_partials.empty-state')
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

