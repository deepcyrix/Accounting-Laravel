@props(['nodes'])

<ul class="list-group list-group-flush ps-0">
    @foreach ($nodes as $node)
        <li class="list-group-item border-0 ps-{{ $loop->depth * 3 }}">
            <div class="d-flex align-items-center">
                @if (!empty($node['children']))
                    <button class="btn btn-sm btn-outline-secondary me-2 toggle-node" type="button">
                        <i class="ti ti-chevron-down"></i>
                    </button>
                @else
                    <i class="ti ti-dot me-3 opacity-50"></i>
                @endif

                <span class="fw-medium">{{ $node['name'] }}</span>
            </div>

            @if (!empty($node['children']))
                <div class="mt-2 ms-4 children collapse show">
                    <x-nested-tree :nodes="$node['children']" />
                </div>
            @endif
        </li>
    @endforeach
</ul>

@once
    @push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            document.querySelectorAll('.toggle-node').forEach(btn => {
                btn.addEventListener('click', e => {
                    const children = btn.closest('li').querySelector('.children');
                    const icon = btn.querySelector('i');
                    if (children) {
                        children.classList.toggle('show');
                        icon.classList.toggle('ti-chevron-down');
                        icon.classList.toggle('ti-chevron-right');
                    }
                });
            });
        });
    </script>
    @endpush
@endonce
