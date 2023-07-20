<div class="d-none d-lg-block col-lg-3">
  <ul class="nav nav-pills nav-vertical">
    <li class="nav-item">
      <a href="{{ route('policies.data-privacy') }}"
        class="nav-link {{ activeMenu('policies.data-privacy') }}">
        Data Policy Policy
      </a>
    </li>
    <li class="nav-item">
      <a href="{{ route('policies.terms-conditions') }}"
        class="nav-link {{ activeMenu('policies.terms-conditions') }}">
        Terms and Conditions
      </a>
    </li>
    <li class="nav-item">
      <a href="{{ route('policies.cookie-policy') }}" class="nav-link {{ activeMenu('policies.cookie-policy') }}">
        Cookie Policy
      </a>
    </li>
    <li class="nav-item">
      <a href="{{ route('policies.data-retention-policy') }}" class="nav-link {{ activeMenu('policies.data-retention-policy') }}">
        Data Retention Policy
      </a>
    </li>
    <li class="nav-item">
      <a href="{{ route('policies.security-policy') }}" class="nav-link {{ activeMenu('policies.security-policy') }}">
        Security Policy
      </a>
    </li>
  </ul>
</div>
