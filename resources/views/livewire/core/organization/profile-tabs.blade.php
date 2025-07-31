<div>
  <div class="navbar-expand-md mb-3">
    <div class="collapse navbar-collapse show">
      <div class="navbar navbar-light">
        <div class="container-fluid">
          <ul class="navbar-nav">
            <li class="nav-item {{ $activeTab === 'users' ? 'active' : '' }}">
              <a class="nav-link"
                href="#"
                wire:click.prevent="$set('activeTab', 'users')">
                <span class="nav-link-title px-2">Users</span>
              </a>
            </li>
            <li class="nav-item {{ $activeTab === 'roles' ? 'active' : '' }}">
              <a class="nav-link"
                href="#"
                wire:click.prevent="$set('activeTab', 'roles')">
                <span class="nav-link-title px-2">Roles</span>
              </a>
            </li>
            {{-- Add more tabs if needed --}}
          </ul>
        </div>
      </div>
    </div>
  </div>

  {{-- Tab Contents --}}
  <div>
    @if ($activeTab === 'users')
      @livewire('core.organization.users-tab', ['organization' => $organization])
    @elseif ($activeTab === 'roles')
      @livewire('core.organization.roles-tab', ['organization' => $organization])
    @endif
  </div>
</div>
