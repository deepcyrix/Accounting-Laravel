@php
    $hasChildren = $node->children->isNotEmpty();
    $nodePayload = [
        'id' => (string) $node->id,
        'name' => $node->label_name,
        'code' => (string) $node->code,
        'description' => $node->description ?? '',
        'parentId' => $node->parent_id !== null ? (string) $node->parent_id : '',
        'isRoot' => $node->parent_id === null,
    ];
@endphp

<li>
    <div class="modify-row"
        draggable="true"
        data-id="{{ $node->id }}"
        x-bind:class="{
            'is-selected': selectedId === '{{ $node->id }}',
            'is-dragover': dragOverId === '{{ $node->id }}',
            'is-dragging': draggingIds.includes('{{ $node->id }}'),
            'is-new': flat['{{ $node->id }}']?._new === true,
            'is-dirty': flat['{{ $node->id }}']?._dirty === true,
            'is-archived': flat['{{ $node->id }}']?._archived === true
        }"
        x-on:click="selectRow('{{ $node->id }}')"
        x-on:dragstart="onDragStart($event, @js($nodePayload))"
        x-on:dragover.prevent="onDragOver($event, @js($nodePayload))"
        x-on:dragleave="onDragLeave($event, @js($nodePayload))"
        x-on:drop.prevent="onDrop($event, @js($nodePayload))"
        x-on:dragend="onDragEnd()">

        @if($hasChildren)
            <button type="button" class="modify-toggle"
                x-on:click.stop="toggleOpen('{{ $node->id }}')"
                x-bind:aria-expanded="isOpen('{{ $node->id }}').toString()"
                x-bind:title="isOpen('{{ $node->id }}') ? 'Collapse' : 'Expand'">
                <i class="ti ti-chevron-right" x-bind:class="{ 'is-open': isOpen('{{ $node->id }}') }"></i>
            </button>
        @else
            <span class="modify-toggle-spacer"></span>
        @endif

        <input type="checkbox" class="form-check-input"
            x-bind:checked="checkedIds.includes('{{ $node->id }}')"
            x-on:click.stop="void 0"
            x-on:change="toggleCheck('{{ $node->id }}')">

        <span class="modify-name" title="{{ $node->label_name }}">{{ \Illuminate\Support\Str::limit($node->label_name, 50) }}</span>
        <span class="modify-id">#{{ $node->code }}</span>

        {{-- "+" button: only when this node can accept children --}}
        <button type="button" class="btn btn-sm btn-link p-0 ms-auto"
            x-show="canEditNode('{{ $node->id }}')"
            x-on:click.stop="selectRow('{{ $node->id }}'); startCreate()"
            title="Add child under {{ $node->label_name }}">
            <i class="ti ti-plus"></i>
        </button>
    </div>

    @if($hasChildren)
        <ul class="modify-tree" x-show="isOpen('{{ $node->id }}')" x-cloak>
            @foreach($node->children as $child)
                @include('portal.organization.chart-account-configurations._modify-node', [
                    'node' => $child,
                    'isMasterList' => $isMasterList,
                ])
            @endforeach
        </ul>
    @endif
</li>
