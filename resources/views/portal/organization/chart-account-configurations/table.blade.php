<div class="card-body p-0">
  <div class="table-responsive">
    <table class="table card-table table-responsive table-hover table-vcenter text-nowrap">
      <thead class="table-light">
        <tr>
          <th class="dtheader">Account Group</th>
          <th class="dtheader">Code</th>

          @for($i = 1; $i <= $maxLevels; $i++)
            <th class="dtheader">Group Level {{ $i }}</th>
          @endfor

          <th class="dtheader">Description</th>
          <th class="dtheader text-center">Action</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($chart_accounts as $acc)
          <tr>
            <!-- Account Name -->
            <td>
              <div class="fw-semibold">{{ $acc->label_name }}</div>
            </td>
            <!-- Code -->
            <td>{{ $acc->code }}</td>
            <!-- Account Levels -->
            @for($i = 0; $i < $maxLevels; $i++)
              <td>
                {{ $acc->level_columns[$i] ?? '' }}
              </td>
            @endfor
            <!-- Description -->
            <td>{{ $acc->description }}</td>
            <!-- Action -->
            <td class="text-center">

              @if ($acc->parent_id != null)

                @if (!$acc->deleted_at)
                  @canany(['delete chart-of-accounts', 'update chart-of-accounts'])
                    <div class="dropdown ms-2">
                      <a href="#" class="text-muted" data-bs-toggle="dropdown">
                        <i class="ti ti-dots-vertical icon"></i>
                      </a>
                      <div class="dropdown-menu dropdown-menu-end">
                        @can('update chart-of-accounts')
                          <a href="#" 
                            class="dropdown-item update-record"
                            data-bs-toggle="modal"
                            data-bs-target="#modal-coa-form"
                            data-id="{{ encrypt($acc->id) }}"
                            data-url="{{ route('portal.organization.chart-accounts.update', encrypt($acc->id)) }}"
                            >
                            <i class="ti ti-pencil"></i> Edit
                          </a>
                        @endcan
                        @can('delete chart-of-accounts')
                          <a href="#"
                            class="dropdown-item text-danger delete-btn"
                            data-bs-toggle="modal"
                            data-bs-target="#entity-delete"
                            data-url="{{ route('portal.organization.chart-accounts.destroy', encrypt($acc->id)) }}"
                            >
                            <i class="ti ti-trash"></i> Delete
                          </a>
                        @endcan
                      </div>
                    </div>
                  @endcanany
                @else
                  <div class="dropdown ms-2">
                    <a href="#" class="text-muted" data-bs-toggle="dropdown">
                      <i class="ti ti-dots-vertical icon"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end">
                      <a 
                        class="dropdown-item text-decoration-none restore-record" 
                        data-bs-toggle="modal" 
                        data-bs-target="#entity-restore"
                        data-url="{{ route('portal.organization.chart-accounts.restore', encrypt($acc->id)) }}">
                        <i class="ti ti-repeat me-1"></i>Restore
                      </a>
                    </div>
                  </div>
                @endif
                
              @endif

            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6">
              @include('_partials.empty-state')
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div class="px-3">
    {!! $chart_accounts->appends(request()->input())->render() !!}
  </div>
</div>