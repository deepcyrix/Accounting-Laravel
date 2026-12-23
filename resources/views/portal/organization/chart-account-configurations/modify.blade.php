@extends('_layouts.portal')

@section('title', 'Modify Accounts')

@section('page-styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
<style>
    [x-cloak] { display: none !important; }
    .modify-tree { list-style: none; margin: 0; padding: 0; }
    .modify-tree .modify-tree { padding-left: 1.25rem; }
    .modify-row { align-items: center; border: 1px solid transparent; border-radius: .375rem; cursor: pointer; display: flex; gap: .5rem; padding: .35rem .5rem; }
    .modify-row:hover { background: var(--tblr-bg-surface-secondary, #f5f7fb); }
    .modify-row.is-selected { background: var(--tblr-primary-lt, #e8f0fe); border-color: var(--tblr-primary, #206bc4); }
    .modify-row.is-dragover { background: #eef4ff; border-color: var(--tblr-primary, #206bc4); border-style: dashed; }
    .modify-row.is-dragging { opacity: .45; }
    .modify-row.is-new { background: #e8f7ee; }
    .modify-row.is-dirty { background: #fff8e1; }
    .modify-row.is-archived { opacity: .4; text-decoration: line-through; }
    .modify-toggle { background: transparent; border: 0; color: var(--tblr-muted, #6c7a91); line-height: 1; padding: 0 .15rem; width: 1.15rem; }
    .modify-toggle i { transition: transform .12s ease; }
    .modify-toggle i.is-open { transform: rotate(90deg); }
    .modify-toggle-spacer { display: inline-block; width: 1.15rem; }
    .modify-row .form-check-input { flex: 0 0 auto; margin: 0; }
    .modify-name { font-weight: 600; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; min-width: 0; }
    .modify-id { color: var(--tblr-muted, #6c7a91); font-size: .8rem; }
    .modify-tree-wrap { max-height: 34rem; overflow-y: auto; }
    @media (max-width: 991.98px) { .modify-tree-wrap { max-height: 22rem; } }
</style>
@endsection

@section('header-actions')
<div class="col-auto ms-auto">
    <div class="alert-container p-0" id="alert-con">
        @include('_partials.error-alert')
        @include('_partials.warning-alert')
        @include('_partials.danger-alert')
        @include('_partials.info-alert')
    </div>
</div>
@endsection

@section('content')
@php
    $alpineConfig = [
        'isMasterList' => $isMasterList,
        'selectedId' => (string) ($selectedAccountId ?? ''),
        'saveUrl' => route($saveRoute),
        'indexUrl' => route($indexRoute),
        'oldName' => old('name', ''),
        'oldDescription' => old('description', ''),
        'oldParentId' => old('parent_id', ''),
        'canCreate' => $canCreate,
        'canUpdate' => $canUpdate,
        'canDelete' => $canDelete,
        'accountTypeOptions' => \App\Support\ChartAccountType::optionsByCategory(),
        'serverTree' => $accountTreeFlat->all(),
    ];
@endphp

<div class="container-fluid" x-data="modifyAccounts(@js($alpineConfig))">
    <div class="card">
        <div class="row g-0">
            <div class="col-2 d-md-block border-end">
                @if($isMasterList)
                    @include('portal.organization._partials.masterlist-sidemenu')
                @else
                    @include('portal.organization._partials.sidemenu')
                @endif
            </div>

            <div class="col d-flex flex-column">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <a href="{{ route($indexRoute) }}" class="text-decoration-none">
                                <i class="ti ti-arrow-left me-1"></i> Back to {{ $isMasterList ? 'chart of accounts' : 'account groups' }}
                            </a>
                            <h2 class="mt-2 mb-1">Modify Accounts</h2>
                            <p class="text-muted small mb-0">
                                Everything you change here is staged locally. Click <strong>Save Changes</strong> to apply it all at once.
                            </p>
                        </div>

                        <div class="d-flex gap-2">
                            @if($canCreate)
                                <button type="button" class="btn btn-outline-primary" x-on:click="startCreate()">
                                    <i class="ti ti-plus me-1"></i>
                                    {{ $isMasterList ? 'Add account' : 'New group' }}
                                </button>
                            @endif
                            <button type="button" class="btn btn-primary"
                                x-bind:disabled="saving || !hasChanges"
                                x-on:click="saveChanges()">
                                <i class="ti ti-device-floppy me-1"></i>
                                <span x-show="!saving">Save Changes</span>
                                <span x-show="saving" x-cloak>Saving…</span>
                                <span class="badge bg-white text-primary ms-1" x-show="hasChanges && !saving" x-text="pendingCount"></span>
                            </button>
                        </div>
                    </div>

                    <div class="alert alert-danger" style="white-space: pre-line;" x-show="notice" x-text="notice" x-cloak></div>

                    <div class="alert alert-info py-2 mb-3 d-flex align-items-center gap-3 flex-wrap"
                        x-show="hasChanges" x-cloak role="status" aria-live="polite">
                        <strong>Pending changes (not saved):</strong>
                        <span x-show="pendingSummary.added"><strong>Added:</strong> <span x-text="pendingSummary.added"></span></span>
                        <span x-show="pendingSummary.updated"><strong>Updated:</strong> <span x-text="pendingSummary.updated"></span></span>
                        <span x-show="pendingSummary.moved"><strong>Moved:</strong> <span x-text="pendingSummary.moved"></span></span>
                        <span x-show="pendingSummary.archived"><strong>Archived:</strong> <span x-text="pendingSummary.archived"></span></span>
                    </div>

                    <div class="row g-3 align-items-start">
                        <div class="col-lg-7">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h3 class="card-title mb-0">Account hierarchy</h3>
                                    <span class="badge bg-secondary-lt" x-text="checkedIds.length + ' selected'"></span>
                                </div>
                                <div class="card-body modify-tree-wrap">
                                    <template x-if="!tree.length">
                                        <div class="text-muted">There are no accounts yet.</div>
                                    </template>

                                    <ul class="modify-tree" x-show="tree.length">
                                        <template x-for="entry in visibleNodes()" :key="entry.node.id">
                                            <li>
                                                <div class="modify-row"
                                                    draggable="true"
                                                    x-bind:data-id="entry.node.id"
                                                    x-bind:style="'padding-left: calc(.5rem + ' + (entry.depth * 1.25) + 'rem)'"
                                                    x-bind:class="{
                                                        'is-selected': selectedId === entry.node.id,
                                                        'is-dragover': dragOverId === entry.node.id,
                                                        'is-dragging': draggingIds.includes(entry.node.id),
                                                        'is-new': entry.node._new,
                                                        'is-dirty': entry.node._dirty,
                                                        'is-archived': entry.node._archived
                                                    }"
                                                    x-on:click="selectRow(entry.node.id)"
                                                    x-on:dragstart="onDragStart($event, entry.node)"
                                                    x-on:dragover.prevent="onDragOver($event, entry.node)"
                                                    x-on:dragleave="onDragLeave($event, entry.node)"
                                                    x-on:drop.prevent="onDrop($event, entry.node)"
                                                    x-on:dragend="onDragEnd()">
                                                    <button type="button" class="modify-toggle"
                                                        x-show="entry.node.children.length"
                                                        x-on:click.stop="toggleOpen(entry.node.id)"
                                                        x-bind:aria-expanded="isOpen(entry.node.id).toString()"
                                                        x-bind:title="isOpen(entry.node.id) ? 'Collapse' : 'Expand'">
                                                        <i class="ti ti-chevron-right"
                                                            x-bind:class="{ 'is-open': isOpen(entry.node.id) }"></i>
                                                    </button>
                                                    <span class="modify-toggle-spacer"
                                                        x-show="!entry.node.children.length"></span>

                                                    <input type="checkbox" class="form-check-input"
                                                        x-bind:checked="checkedIds.includes(entry.node.id)"
                                                        x-on:click.stop="void 0"
                                                        x-on:change="toggleCheck(entry.node.id)">

                                                    <span class="modify-name" x-text="displayName(entry.node.name)" x-bind:title="entry.node.name"></span>
                                                    <span class="modify-id" x-show="entry.node.displayCode" x-text="entry.node.displayCode"></span>

                                                    @if($canCreate)
                                                        <button type="button" class="btn btn-sm btn-link p-0 ms-auto"
                                                            x-show="canAcceptChildren(entry.node.id)"
                                                            x-on:click.stop="selectRow(entry.node.id); startCreate()"
                                                            x-bind:title="'Add child under ' + entry.node.name">
                                                            <i class="ti ti-plus"></i>
                                                        </button>
                                                    @endif
                                                    <button type="button" class="btn btn-sm btn-link p-0 ms-auto"
                                                        x-show="entry.node._archived"
                                                        x-on:click.stop="undoArchive(entry.node.id)"
                                                        x-bind:title="'Undo archive of ' + entry.node.name"
                                                        x-bind:aria-label="'Undo archive of ' + entry.node.name">
                                                        <i class="ti ti-archive-off"></i>
                                                    </button>
                                                </div>
                                            </li>
                                        </template>
                                    </ul>
                                </div>
                                <div class="card-footer d-flex flex-wrap gap-2 align-items-center">
                                    <span class="text-muted small">Drag a row onto another to stage a move. Tick several rows to move a whole path.</span>
                                    @if($canUpdate)
                                        <button type="button" class="btn btn-outline-primary btn-sm ms-auto"
                                            x-bind:disabled="saving || !selected || !checkedIds.length"
                                            x-on:click="moveChecked()">
                                            <i class="ti ti-arrows-move me-1"></i> Move checked under selected
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-5">
                            <div class="card sticky-top" style="top: 1rem;">
                                <div class="card-header">
                                    <h3 class="card-title mb-0">
                                        <span x-show="mode === 'create'">New {{ $isMasterList ? 'account' : 'group' }}</span>
                                        <span x-show="mode !== 'create'" x-text="selected ? 'Edit account' : 'Select an account'"></span>
                                    </h3>
                                </div>
                                <div class="card-body">
                                    <template x-if="mode === 'view' || (mode === 'edit' && !selected)">
                                        <p class="text-muted small mb-0">Pick an account in the tree to edit it, or use “{{ $isMasterList ? 'Add account' : 'New group' }}”.</p>
                                    </template>

                                    <template x-if="mode !== 'create' && selected && !canEditNode(selected.id)">
                                        <div class="alert alert-warning small mb-0">
                                            <span x-show="selected.isRoot">Root groups cannot be renamed or archived.</span>
                                            <span x-show="!selected.isRoot">This account cannot be modified here.</span>
                                        </div>
                                    </template>

                                    <template x-if="mode === 'create'">
                                        <div>
                                            <div class="mb-3">
                                                <label class="form-label required">Parent</label>
                                                <input type="text" class="form-control" disabled x-bind:value="parentPath(createParentId)">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label required" for="modify-name">Name</label>
                                                <input type="text" id="modify-name" class="form-control" x-model="form.name" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="modify-description">Description <span class="text-muted">(optional)</span></label>
                                                <textarea id="modify-description" rows="2" class="form-control" x-model="form.description"></textarea>
                                            </div>
                                            <template x-if="accountTypeOptionsForParent(createParentId).length">
                                                <div class="mb-3">
                                                    <label class="form-label">Account Type</label>
                                                    <select class="form-select" x-model="form.accountType">
                                                        <option value="">Select account type</option>
                                                        <template x-for="type in accountTypeOptionsForParent(createParentId)" :key="type">
                                                            <option x-bind:value="type" x-text="type"></option>
                                                        </template>
                                                    </select>
                                                </div>
                                            </template>
                                            <div class="mb-3">
                                                <label class="form-label" for="modify-account-code">Account Code</label>
                                                <div class="input-group">
                                                    <span class="input-group-text" x-text="accountCodePrefix()"></span>
                                                    <input type="text" id="modify-account-code" class="form-control"
                                                        inputmode="numeric" pattern="[0-9]*"
                                                        x-model="form.accountCodeSuffix"
                                                        x-on:input="form.accountCodeSuffix = String(form.accountCodeSuffix || '').replace(/[^0-9]/g, '')"
                                                        placeholder="001">
                                                </div>
                                                <small class="text-muted">Prefix is fixed by the account category.</small>
                                            </div>
                                            <div class="d-flex gap-2">
                                                <button type="button" class="btn btn-outline-secondary" x-on:click="cancelCreate()">Cancel</button>
                                                <button type="button" class="btn btn-primary" x-on:click="stageCreate()" x-bind:disabled="!form.name.trim()">Add to pending changes</button>
                                            </div>
                                        </div>
                                    </template>

                                    <template x-if="mode === 'edit' && selected">
                                        <div>
                                            <div class="mb-3">
                                                <label class="form-label required">Name</label>
                                                <input type="text" class="form-control" x-model="form.name" x-bind:disabled="!canEditNode(selected.id)">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Description</label>
                                                <textarea rows="2" class="form-control" x-model="form.description" x-bind:disabled="!canEditNode(selected.id)"></textarea>
                                            </div>
                                            <template x-if="accountTypeOptionsForParent(selected.parentId).length">
                                                <div class="mb-3">
                                                    <label class="form-label">Account Type</label>
                                                    <select class="form-select" x-model="form.accountType" x-bind:disabled="!canEditNode(selected.id)">
                                                        <option value="">Select account type</option>
                                                        <template x-for="type in accountTypeOptionsForParent(selected.parentId)" :key="type">
                                                            <option x-bind:value="type" x-text="type"></option>
                                                        </template>
                                                    </select>
                                                </div>
                                            </template>
                                            <div class="mb-3">
                                                <label class="form-label">Account Code</label>
                                                <div class="input-group">
                                                    <span class="input-group-text" x-text="accountCodePrefix()"></span>
                                                    <input type="text" class="form-control"
                                                        inputmode="numeric" pattern="[0-9]*"
                                                        x-model="form.accountCodeSuffix"
                                                        x-on:input="form.accountCodeSuffix = String(form.accountCodeSuffix || '').replace(/[^0-9]/g, '')"
                                                        x-bind:disabled="!canEditNode(selected.id)"
                                                        placeholder="001">
                                                </div>
                                                <small class="text-muted">Prefix is fixed by the account category.</small>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Path</label>
                                                <div class="text-muted small" x-text="pathOf(selected.id)"></div>
                                            </div>
                                            <div class="d-flex gap-2 flex-wrap">
                                                <button type="button" class="btn btn-primary"
                                                    x-bind:disabled="!canEditNode(selected.id) || !form.name.trim()"
                                                    x-on:click="stageUpdate()">Stage changes</button>
                                                @if($canDelete)
                                                    <button type="button" class="btn btn-outline-danger"
                                                        x-bind:disabled="!canEditNode(selected.id)"
                                                        x-on:click="stageArchive()">Archive</button>
                                                @endif
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@section('page-scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('modifyAccounts', (config) => ({
            isMasterList: config.isMasterList,
            selectedId: String(config.selectedId || ''),
            selected: null,
            tree: [],
            flat: {},
            checkedIds: [],
            openIds: [],
            dragOverId: null,
            draggingIds: [],
            mode: 'view',
            createParentId: String(config.oldParentId || ''),
            form: { name: config.oldName || '', description: config.oldDescription || '', accountType: '', accountCodeSuffix: '' },
            pendingChanges: [],
            notice: '',
            saving: false,
            csrf: document.querySelector('meta[name="csrf-token"]')?.content || '',

            init() {
                this.hydrateFromServer(config.serverTree);
                this.openAllParents();

                if (this.selectedId && this.flat[this.selectedId]) {
                    this.selectRow(this.selectedId);
                }

                if (config.oldName) {
                    this.mode = 'create';
                }
            },

            /* ---------- tree helpers ---------- */
            hydrateFromServer(rows) {
                this.flat = {};
                rows.forEach((row) => {
                    this.flat[row.id] = {
                        ...row,
                        accountCode: row.accountCode || '',
                        accountType: row.accountType || '',
                        displayCode: row.displayCode || row.accountCode || '',
                        children: [],
                        _new: false,
                        _dirty: false,
                        _archived: false,
                    };
                });

                this.tree = [];
                rows.forEach((row) => {
                    const node = this.flat[row.id];
                    if (row.parentId && this.flat[row.parentId]) {
                        this.flat[row.parentId].children.push(node);
                    } else {
                        this.tree.push(node);
                    }
                });
            },

            openAllParents() {
                this.openIds = Object.values(this.flat).filter((n) => n.children.length).map((n) => n.id);
            },

            visibleNodes() {
                const rows = [];
                const visit = (nodes, depth) => {
                    nodes.forEach((node) => {
                        rows.push({ node, depth });
                        if (this.isOpen(node.id)) visit(node.children, depth + 1);
                    });
                };
                visit(this.tree, 0);
                return rows;
            },

            findNode(id) { return this.flat[String(id)] || null; },

            displayName(name, limit = 50) {
                const value = String(name ?? '');
                return value.length > limit ? value.slice(0, limit) + '...' : value;
            },

            pathOf(id) {
                const parts = [];
                let node = this.flat[String(id)];
                while (node) {
                    parts.unshift(this.displayName(node.name));
                    node = node.parentId ? this.flat[node.parentId] : null;
                }
                return parts.join(' › ');
            },

            parentPath(parentId) { return this.pathOf(parentId) || '(root)'; },

            rootNodeOf(id) {
                let node = this.flat[String(id)];
                while (node && node.parentId && this.flat[node.parentId]) {
                    node = this.flat[node.parentId];
                }
                return node || null;
            },

            accountTypeOptionsForParent(parentId) {
                const parent = this.findNode(parentId);
                if (!parent || !parent.isRoot) return [];

                const root = this.rootNodeOf(parentId);
                if (!root) return [];

                const rootName = String(root.name || '').trim().toLowerCase();
                const category = {
                    asset: 'asset',
                    assets: 'asset',
                    liability: 'liability',
                    liabilities: 'liability',
                    equity: 'equity',
                    equities: 'equity',
                    sales: 'revenue',
                    revenue: 'revenue',
                    expense: 'expense',
                    expenses: 'expense',
                }[rootName];

                return config.accountTypeOptions[category] || [];
            },

            rootPrefixForNode(id) {
                const root = this.rootNodeOf(id);
                if (!root) return '';
                const map = {
                    asset: '1000',
                    liability: '2000',
                    equity: '3000',
                    sales: '4000',
                    revenue: '4000',
                    expenses: '5000',
                };
                return map[String(root.name || '').trim().toLowerCase()] || '';
            },

            accountCodePrefix() {
                if (this.mode === 'create') return this.rootPrefixForNode(this.createParentId);
                if (this.selected) return this.rootPrefixForNode(this.selected.id);
                return '';
            },

            accountCodeSuffixFrom(fullCode, prefix) {
                const code = String(fullCode || '');
                if (!prefix) return code;
                return code.startsWith(prefix) ? code.slice(prefix.length) : code;
            },

            combinedAccountCode(prefix, suffix) {
                const cleanSuffix = String(suffix || '').trim();
                if (!prefix) return cleanSuffix;
                return cleanSuffix ? `${prefix}${cleanSuffix}` : '';
            },

            adjustSubtreeAccountCodePrefixes(node, oldPrefix, newPrefix) {
                if (!oldPrefix || !newPrefix || oldPrefix === newPrefix) return;
                const walk = (current) => {
                    const code = String(current.accountCode || '');
                    if (code.startsWith(oldPrefix)) {
                        current.accountCode = `${newPrefix}${code.slice(oldPrefix.length)}`;
                        current.displayCode = current.accountCode || '';
                    }
                    current.children.forEach(walk);
                };
                walk(node);
            },

            /** Can this node be renamed / archived / have children added to it? */
            canEditNode(id) {
                const node = this.flat[String(id)];
                if (!node) return false;
                if (node._archived) return false;
                // Root groups are structural: not renameable and not archivable in any mode.
                if (node.isRoot) return false;
                return true;
            },

            /** Can this node accept child accounts / be a move destination? */
            canAcceptChildren(id) {
                const node = this.flat[String(id)];
                if (!node) return false;
                if (node._archived) return false;
                // Organization mode: root groups cannot receive children.
                if (!this.isMasterList && node.isRoot) return false;
                return true;
            },

            /** Can this node be moved as a source? Roots never move. */
            canMoveNode(id) {
                const node = this.flat[String(id)];
                if (!node) return false;
                if (node._archived) return false;
                if (node.isRoot) return false;
                return true;
            },

            /* ---------- UI toggles ---------- */
            isOpen(id) { return this.openIds.includes(String(id)); },
            toggleOpen(id) {
                id = String(id);
                this.openIds = this.isOpen(id)
                    ? this.openIds.filter((x) => x !== id)
                    : [...this.openIds, id];
            },
            toggleCheck(id) {
                id = String(id);
                this.checkedIds = this.checkedIds.includes(id)
                    ? this.checkedIds.filter((x) => x !== id)
                    : [...this.checkedIds, id];
            },

            selectRow(id) {
                const node = this.findNode(id);
                if (!node) return;
                this.selected = node;
                this.selectedId = node.id;
                const prefix = this.rootPrefixForNode(node.id);
                this.form = {
                    name: node.name,
                    description: node.description,
                    accountType: node.accountType || '',
                    accountCodeSuffix: this.accountCodeSuffixFrom(node.accountCode, prefix),
                };
                this.mode = 'edit';
                this.notice = '';
            },

            /* ---------- pending-change registry ---------- */
            get hasChanges() { return this.pendingChanges.length > 0; },
            get pendingCount() { return this.pendingChanges.length; },
            get pendingSummary() {
                return this.pendingChanges.reduce((summary, change) => {
                    switch (change.type) {
                        case 'create': summary.added += 1; break;
                        case 'update': summary.updated += 1; break;
                        case 'move': summary.moved += change.payload.ids.length; break;
                        case 'archive': summary.archived += 1; break;
                    }
                    return summary;
                }, { added: 0, updated: 0, moved: 0, archived: 0 });
            },

            addChange(change) {
                const idx = this.pendingChanges.findIndex(
                    (c) => c.key === change.key
                );
                if (idx >= 0) this.pendingChanges.splice(idx, 1, change);
                else this.pendingChanges.push(change);
            },

            /* ---------- staging actions ---------- */
            startCreate() {
                if (!this.selected) { this.notice = 'Select a parent account first.'; return; }
                if (!this.canAcceptChildren(this.selected.id)) {
                    this.notice = 'This account cannot have children here.';
                    return;
                }
                this.mode = 'create';
                this.createParentId = this.selected.id;
                this.form = {
                    name: '',
                    description: '',
                    accountType: '',
                    accountCodeSuffix: '',
                };
                this.notice = '';
            },

            cancelCreate() {
                this.mode = this.selected ? 'edit' : 'view';
                this.notice = '';
                if (this.selected) {
                    const prefix = this.rootPrefixForNode(this.selected.id);
                    this.form = {
                        name: this.selected.name,
                        description: this.selected.description,
                        accountType: this.selected.accountType || '',
                        accountCodeSuffix: this.accountCodeSuffixFrom(this.selected.accountCode, prefix),
                    };
                }
            },

            stageCreate() {
                const name = this.form.name.trim();
                if (!name) return;
                if (
                    this.accountTypeOptionsForParent(this.createParentId).length
                    && !this.form.accountType
                ) {
                    this.notice = 'Choose an account type for this Level 2 account.';
                    return;
                }

                const prefix = this.rootPrefixForNode(this.createParentId);
                const accountCode = this.combinedAccountCode(prefix, this.form.accountCodeSuffix);
                const tempId = 'new_' + Date.now() + '_' + Math.random().toString(36).slice(2, 7);
                const newNode = {
                    id: tempId,
                    name,
                    description: this.form.description,
                    accountType: this.form.accountType,
                    code: '(new)',
                    accountCode: accountCode,
                    displayCode: accountCode || '(new)',
                    parentId: String(this.createParentId),
                    isRoot: false,
                    children: [],
                    _new: true,
                    _dirty: false,
                    _archived: false,
                };

                this.flat[tempId] = newNode;
                const parent = this.findNode(this.createParentId);
                if (parent) {
                    parent.children.push(newNode);
                    if (!this.openIds.includes(parent.id)) this.openIds.push(parent.id);
                } else {
                    this.tree.push(newNode);
                }

                this.addChange({
                    key: `${tempId}:create`,
                    type: 'create',
                    payload: {
                        id: tempId,
                        parentId: String(this.createParentId),
                        name,
                        description: this.form.description,
                        accountType: this.form.accountType,
                        accountCode,
                    },
                });

                this.mode = 'view';
                this.form = { name: '', description: '', accountType: '', accountCodeSuffix: '' };
                this.notice = '';
            },

            stageUpdate() {
                if (!this.selected) return;
                const node = this.findNode(this.selected.id);
                if (!node || !this.canEditNode(node.id)) return;
                if (
                    this.accountTypeOptionsForParent(node.parentId).length
                    && !this.form.accountType
                ) {
                    this.notice = 'Choose an account type for this Level 2 account.';
                    return;
                }

                const prefix = this.rootPrefixForNode(node.id);
                const accountCode = this.combinedAccountCode(prefix, this.form.accountCodeSuffix);

                node.name = this.form.name;
                node.description = this.form.description;
                node.accountType = this.form.accountType;
                node.accountCode = accountCode;
                node.displayCode = accountCode || '';
                node._dirty = true;

                this.addChange({
                    key: `${node.id}:update`,
                    type: 'update',
                    payload: {
                        id: node.id,
                        name: this.form.name,
                        description: this.form.description,
                        accountType: this.form.accountType,
                        accountCode,
                    },
                });
                this.notice = '';
            },

            stageArchive() {
                if (!this.selected) return;
                const node = this.findNode(this.selected.id);
                if (!node || !this.canEditNode(node.id)) return;

                node._archived = true;
                this.addChange({
                    key: `${node.id}:archive`,
                    type: 'archive',
                    payload: { id: node.id, name: node.name },
                });
                this.selected = null;
                this.selectedId = '';
                this.mode = 'view';
            },

            undoArchive(id) {
                const change = this.pendingChanges.find((pending) =>
                    pending.type === 'archive' && String(pending.payload.id) === String(id)
                );
                if (!change) return;

                const node = this.findNode(id);
                if (node) node._archived = false;
                this.pendingChanges = this.pendingChanges.filter((pending) => pending.key !== change.key);
            },

            stageMove(parentId, ids) {
                parentId = String(parentId);
                ids = [...new Set(ids.map(String))].filter((id) => id !== parentId);
                if (!ids.length) return;

                const parent = this.findNode(parentId);
                if (!parent || !this.canAcceptChildren(parentId)) {
                    this.notice = 'Destination cannot accept children here.';
                    return;
                }

                // Filter out descendants of other selected nodes (they travel with their ancestor).
                ids = ids.filter((id) => {
                    let cursor = this.findNode(id);
                    while (cursor?.parentId) {
                        if (ids.includes(cursor.parentId)) return false;
                        cursor = this.findNode(cursor.parentId);
                    }
                    return true;
                });

                // Validate: each source must be movable, and none may be the destination or its ancestor.
                const invalidMove = ids.some((id) => {
                    const node = this.findNode(id);
                    if (!node || !this.canMoveNode(id)) return true;
                    let cursor = parent;
                    while (cursor) {
                        if (cursor.id === id) return true;
                        cursor = cursor.parentId ? this.findNode(cursor.parentId) : null;
                    }
                    return false;
                });

                if (invalidMove) {
                    this.notice = 'An account cannot be moved under itself or its descendants, and root groups cannot be moved.';
                    return;
                }

                ids = ids.filter((id) => this.findNode(id).parentId !== parentId);
                if (!ids.length) return;

                // Drop any prior pending move changes that reference these ids to avoid duplicate-id validation errors.
                this.pendingChanges = this.pendingChanges.filter((change) => {
                    if (change.type !== 'move') return true;
                    return !change.payload.ids.some((moveId) => ids.includes(String(moveId)));
                });

                const newRootPrefix = this.rootPrefixForNode(parentId);

                ids.forEach((id) => {
                    const node = this.findNode(id);
                    if (!node || node._archived) return;

                    const oldRootPrefix = this.rootPrefixForNode(node.id);

                    if (node.parentId && this.flat[node.parentId]) {
                        this.flat[node.parentId].children = this.flat[node.parentId].children.filter((c) => c.id !== id);
                    } else {
                        this.tree = this.tree.filter((n) => n.id !== id);
                    }

                    node.parentId = parentId;
                    parent.children.push(node);
                    this.adjustSubtreeAccountCodePrefixes(node, oldRootPrefix, newRootPrefix);
                });

                if (!this.openIds.includes(parent.id)) this.openIds.push(parent.id);

                this.addChange({
                    key: `move_${Date.now()}_${Math.random().toString(36).slice(2, 7)}`,
                    type: 'move',
                    payload: { ids, parentId },
                });
                this.checkedIds = [];
                this.notice = '';
            },

            moveChecked() {
                if (!this.selected) { this.notice = 'Select the destination account first.'; return; }
                const ids = this.checkedIds.filter((id) => id !== this.selected.id && !this.flat[id]?._new);
                if (!ids.length) { this.notice = 'Tick at least one existing account to move.'; return; }
                if (!this.canAcceptChildren(this.selected.id)) { this.notice = 'Destination cannot accept children here.'; return; }
                this.stageMove(this.selected.id, ids);
            },

            /* ---------- drag & drop ---------- */
            onDragStart(event, node) {
                if (!this.canMoveNode(node.id)) { event.preventDefault(); return; }
                const id = String(node.id);
                this.draggingIds = this.checkedIds.includes(id) && this.checkedIds.length
                    ? [...this.checkedIds]
                    : [id];
                event.dataTransfer.effectAllowed = 'move';
                event.dataTransfer.setData('text/plain', id);
            },

            onDragOver(event, node) {
                if (!this.canAcceptChildren(node.id)) return;
                this.dragOverId = String(node.id);
            },

            onDragLeave(event, node) {
                if (this.dragOverId === String(node.id)) this.dragOverId = null;
            },

            onDragEnd() {
                this.dragOverId = null;
                this.draggingIds = [];
            },

            onDrop(event, node) {
                this.dragOverId = null;
                if (!this.canAcceptChildren(node.id)) return;

                const targetId = String(node.id);
                const ids = this.draggingIds.filter((id) => id !== targetId && !this.flat[id]?._new);

                if (!ids.length) return;

                const isDescendant = ids.some((id) => {
                    let cursor = node;
                    while (cursor) {
                        if (String(cursor.id) === String(id)) return true;
                        cursor = cursor.parentId ? this.flat[cursor.parentId] : null;
                    }
                    return false;
                });
                if (isDescendant) {
                    this.notice = 'An account cannot be moved under itself or its descendants.';
                    return;
                }

                this.stageMove(targetId, ids);
            },

            /* ---------- save ---------- */
            async saveChanges() {
                if (!this.pendingChanges.length) return;

                this.saving = true;
                this.notice = '';

                try {
                    const creates = this.pendingChanges
                        .filter((change) => change.type === 'create')
                        .map((change) => ({
                            id: change.payload.id,
                            parent_id: change.payload.parentId,
                            name: change.payload.name,
                            description: change.payload.description,
                            account_code: change.payload.accountCode || null,
                            account_type: change.payload.accountType || null,
                        }));
                    const updates = this.pendingChanges
                        .filter((change) => change.type === 'update')
                        .map((change) => ({
                            id: change.payload.id,
                            name: change.payload.name,
                            description: change.payload.description,
                            account_code: change.payload.accountCode || null,
                            account_type: change.payload.accountType || null,
                        }));
                    const moves = this.pendingChanges
                        .filter((change) => change.type === 'move')
                        .map((change) => ({
                            ids: change.payload.ids,
                            parent_id: change.payload.parentId,
                        }));
                    const archives = this.pendingChanges
                        .filter((change) => change.type === 'archive')
                        .map((change) => ({ id: change.payload.id }));

                    await this.postJson(config.saveUrl, { creates, updates, moves, archives });

                    const { added, updated } = this.pendingSummary;
                    let successMessage = 'Changes saved successfully.';
                    if (added && updated) {
                        successMessage = `Successfully created ${added} account${added === 1 ? '' : 's'} and updated ${updated} account${updated === 1 ? '' : 's'}.`;
                    } else if (added) {
                        successMessage = `Successfully created ${added} account${added === 1 ? '' : 's'}.`;
                    } else if (updated) {
                        successMessage = `Successfully updated ${updated} account${updated === 1 ? '' : 's'}.`;
                    }
                    sessionStorage.setItem('chartAccountSaveSuccess', successMessage);

                    window.location.href = config.indexUrl;
                } catch (err) {
                    this.notice = err.message || 'Save failed. Check the console for details.';
                    console.error(err);
                } finally {
                    this.saving = false;
                }
            },

            async postJson(url, body) {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': this.csrf,
                    },
                    body: JSON.stringify(body),
                });
                const data = await res.json().catch(() => ({}));
                if (!res.ok) {
                    const errs = data.errors
                        ? Object.values(data.errors).flat().join(' ')
                        : (data.message || `HTTP ${res.status}`);
                    throw new Error(errs);
                }
                return data;
            },
        }));
    });
</script>
@endsection
