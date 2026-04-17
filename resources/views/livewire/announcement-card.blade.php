<div>
  @if ($announcements->isNotEmpty())
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">
          <i class="ti ti-speakerphone me-2"></i>
          Announcements
        </h3>
      </div>
      <div class="card-body">
        <div style="max-height: 350px; overflow-y: auto;" class="announcements-scrollable">
          <div class="announcements-wrapper" x-data="announcementComponent()" x-init="init()">
            @if($showRestore)
                <button
                    class="ann-restore-btn {{ $showRestoreButton ? '' : 'hidden' }}"
                    id="annRestoreBtn"
                    @click="restoreAll()"
                    wire:click="restoreAllAnnouncements"
                >
                    <i class="ti ti-bullhorn" style="font-size:15px"></i>
                    Show Dismissed Announcements
                    <i class="ti ti-arrow-right" style="font-size:13px"></i>
                </button>
            @endif

            <div class="announcements-list" id="announcementsList">
                @forelse($visibleAnnouncements as $announcement)
                    @php
                        $type = $announcement->type;
                        $icon = $typeIcons[$type] ?? 'info-circle';
                        $label = $typeLabels[$type] ?? ucfirst(str_replace('_', ' ', $type));
                        $data = $formattedData[$announcement->id] ?? [];
                    @endphp

                    <div
                        class="announcement-card type-{{ $type }} {{ $data['is_ongoing'] ? 'ongoing' : '' }}"
                        id="ann-{{ $announcement->id }}"
                        data-ann-id="{{ $announcement->id }}"
                        data-ongoing="{{ $data['is_ongoing'] ? 'true' : 'false' }}"
                        @if($data['countdown_to']) data-countdown-to="{{ $data['countdown_to'] }}" @endif
                        x-show="!isDismissed({{ $announcement->id }})"
                        x-transition.duration.200ms
                    >
                        @if($showDismiss)
                            <button
                                type="button"
                                class="ann-dismiss-btn"
                                @click="dismiss({{ $announcement->id }})"
                                aria-label="Dismiss"
                            >
                                <i class="ti ti-x"></i>
                            </button>
                        @endif

                        <div class="ann-badge">
                            <span class="ann-type-badge type-{{ $type }}">
                                <i class="ti ti-{{ $icon }}"></i> {{ strtoupper($label) }}
                            </span>
                            @if($data['is_ongoing'])
                                <span class="ann-status-badge ongoing-badge">
                                    <i class="ti ti-refresh"></i> IN PROGRESS
                                </span>
                            @endif
                        </div>

                        <div class="ann-title">{{ $announcement->title }}</div>

                        @if($announcement->description)
                            <div class="ann-description">{{ $announcement->description }}</div>
                        @endif

                        <div class="ann-details">
                            @if($data['date_str'])
                                <div class="ann-detail-item">
                                    <i class="ti ti-calendar-event"></i>
                                    <span>{{ $data['date_str'] }}</span>
                                </div>
                            @endif

                            @if($data['time_str'])
                                <div class="ann-detail-item">
                                    <i class="ti ti-clock"></i>
                                    <span>{{ $data['time_str'] }}</span>
                                </div>
                            @endif

                            <div class="ann-detail-item">
                                <i class="ti ti-clock-play"></i>
                                <span>Posted <strong>{{ $data['posted_str'] }}</strong></span>
                            </div>

                            @if($data['countdown_to'] && !$data['is_ongoing'])
                                <div class="ann-detail-item countdown-item">
                                    <i class="ti ti-timer"></i>
                                    <span>Starts in</span>
                                    <span
                                        class="ann-countdown type-{{ $type }}"
                                        x-data="countdown({{ $data['countdown_to'] }}, {{ $announcement->id }})"
                                        x-init="initCountdown()"
                                        x-text="display"
                                    >{{ $data['countdown_text'] }}</span>
                                </div>
                            @endif

                            @if($data['is_ongoing'])
                                <div class="ann-detail-item ongoing-item">
                                    <i class="ti ti-refresh"></i>
                                    <span class="ongoing-text">This announcement is currently active</span>
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    {{-- <div class="announcement-empty">
                        <i class="ti ti-message-off"></i>
                        <p>No announcements available at this time.</p>
                    </div> --}}
                @endforelse
            </div>
            
          </div>
        </div>
      </div>
      <style>
        .announcements-wrapper {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .ann-restore-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(59, 130, 246, 0.1);
            border: 1px solid rgba(59, 130, 246, 0.3);
            border-radius: 40px;
            padding: 8px 20px;
            font-size: 0.75rem;
            font-weight: 500;
            color: #3b82f6;
            cursor: pointer;
            transition: all 0.2s ease;
            margin-bottom: 1rem;
        }

        .ann-restore-btn:hover {
            background: rgba(59, 130, 246, 0.2);
            border-color: #3b82f6;
        }

        .ann-restore-btn.hidden {
            display: none;
        }

        .announcements-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .announcement-empty {
            text-align: center;
            padding: 3rem;
            color: #6c757d;
        }

        .announcement-empty i {
            font-size: 3rem;
            margin-bottom: 1rem;
            display: block;
        }

        .announcement-card {
            position: relative;
            background: #fff;
            border-radius: 16px;
            padding: 1.25rem;
            border-left: 4px solid;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            transition: all 0.2s ease;
        }

        .announcement-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .announcement-card.type-maintenance { border-left-color: #f76707; }
        .announcement-card.type-new_feature { border-left-color: #2fb344; }
        .announcement-card.type-general { border-left-color: #206bc4; }
        .announcement-card.type-alert { border-left-color: #d63939; }
        .announcement-card.type-update { border-left-color: #4263eb; }

        .announcement-card.ongoing {
            background: linear-gradient(135deg, #fff 0%, rgba(59, 130, 246, 0.02) 100%);
            border-left-width: 5px;
        }

        .ann-dismiss-btn {
            position: absolute;
            top: 0.75rem;
            right: 0.75rem;
            background: transparent;
            border: none;
            padding: 0.25rem;
            cursor: pointer;
            color: #6c757d;
            border-radius: 50%;
            width: 28px;
            height: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }

        .ann-dismiss-btn:hover {
            background: rgba(0, 0, 0, 0.05);
            color: #d63939;
        }

        .ann-badge {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 0.75rem;
            flex-wrap: wrap;
        }

        .ann-type-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            padding: 4px 12px;
            border-radius: 20px;
        }

        .ann-type-badge.type-maintenance { background: #fff4e6; color: #f76707; }
        .ann-type-badge.type-new_feature { background: #ebfbee; color: #2fb344; }
        .ann-type-badge.type-general { background: #e8f0fe; color: #206bc4; }
        .ann-type-badge.type-alert { background: #fff0f0; color: #d63939; }
        .ann-type-badge.type-update { background: #edf2ff; color: #4263eb; }

        .ann-status-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-size: 0.65rem;
            font-weight: 600;
            padding: 3px 10px;
            border-radius: 20px;
            background: #fff3e0;
            color: #f76707;
        }

        .ann-status-badge.ongoing-badge {
            background: rgba(59, 130, 246, 0.1);
            color: #3b82f6;
        }

        .ann-title {
            font-size: 1.125rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: #1a2c3e;
            line-height: 1.4;
        }

        .ann-description {
            font-size: 0.875rem;
            color: #5a6e8a;
            margin-bottom: 1rem;
            line-height: 1.5;
        }

        .ann-details {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
            font-size: 0.75rem;
            color: #6c757d;
        }

        .ann-detail-item {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
        }

        .ann-detail-item i {
            font-size: 0.875rem;
            opacity: 0.7;
        }

        .ann-countdown {
            font-size: 0.75rem;
            font-weight: 600;
            padding: 2px 10px;
            border-radius: 20px;
            margin-left: 4px;
        }

        .ann-countdown.type-maintenance { background: #fff4e6; color: #f76707; }
        .ann-countdown.type-new_feature { background: #ebfbee; color: #2fb344; }
        .ann-countdown.type-general { background: #e8f0fe; color: #206bc4; }
        .ann-countdown.type-alert { background: #fff0f0; color: #d63939; }
        .ann-countdown.type-update { background: #edf2ff; color: #4263eb; }

        .ongoing-text {
            font-weight: 500;
            color: #3b82f6;
        }

        .ongoing-item i {
            color: #3b82f6;
        }

        /* Dark mode support */
        [data-bs-theme="dark"] .announcement-card {
            background: #1a2332;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
        }

        [data-bs-theme="dark"] .ann-title {
            color: #e2e8f0;
        }

        [data-bs-theme="dark"] .ann-description {
            color: #94a3b8;
        }

        [data-bs-theme="dark"] .ann-details {
            color: #6c7a91;
        }

        [data-bs-theme="dark"] .ann-dismiss-btn:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .announcement-card {
                padding: 1rem;
            }

            .ann-title {
                font-size: 1rem;
                padding-right: 1.5rem;
            }

            .ann-details {
                gap: 0.75rem;
                row-gap: 0.5rem;
            }

            .ann-detail-item {
                font-size: 0.7rem;
            }
        }
      </style>
    </div>
  @endif
</div>


<script>
function announcementComponent() {
    return {
        dismissedIds: @json($dismissedIds),

        init() {
            this.setupEventListeners();
        },

        isDismissed(annId) {
            return this.dismissedIds.includes(annId);
        },

        dismiss(annId) {
            if (!this.isDismissed(annId)) {
                @this.dismissAnnouncement(annId);
                this.dismissedIds.push(annId);
            }
        },

        restoreAll() {
            @this.restoreAllAnnouncements();
            this.dismissedIds = [];
        },

        setupEventListeners() {
            window.addEventListener('announcements-restored', () => {
                window.location.reload();
            });
            
            window.addEventListener('announcements-updated', () => {
                this.dismissedIds = @json($dismissedIds);
            });
        }
    }
}

function countdown(targetTimestamp, announcementId) {
    return {
        display: '',
        interval: null,

        initCountdown() {
            this.update();
            this.interval = setInterval(() => this.update(), 1000);
        },

        update() {
            const now = Math.floor(Date.now() / 1000);
            const diff = targetTimestamp - now;

            if (diff <= 0) {
                clearInterval(this.interval);
                this.display = 'Started';
                @this.refreshAnnouncements();
                return;
            }

            const days = Math.floor(diff / 86400);
            const hours = Math.floor((diff % 86400) / 3600);
            const minutes = Math.floor((diff % 3600) / 60);
            const seconds = Math.floor(diff % 60);

            if (days > 0) {
                this.display = `${days}d ${String(hours).padStart(2, '0')}h ${String(minutes).padStart(2, '0')}m`;
            } else if (hours > 0) {
                this.display = `${String(hours).padStart(2, '0')}h ${String(minutes).padStart(2, '0')}m ${String(seconds).padStart(2, '0')}s`;
            } else {
                this.display = `${String(minutes).padStart(2, '0')}m ${String(seconds).padStart(2, '0')}s`;
            }
        }
    }
}
</script>