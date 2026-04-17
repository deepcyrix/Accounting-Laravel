<?php
namespace App\Livewire;

use App\Models\Announcement;
use App\Models\AnnouncementDismissal;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Livewire\Component;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Auth;

class AnnouncementCard extends Component
{
    public bool $showDismiss = true;
    public bool $showRestore = true;
    public int $maxHeight = 350;

    public Collection $announcements;
    public array $typeLabels = [];
    public array $typeIcons = [
        'maintenance' => 'tool',
        'new_feature' => 'rocket',
        'general' => 'info-circle',
        'alert' => 'alert-triangle',
        'update' => 'refresh',
    ];

    public array $dismissedIds = [];
    public bool $showRestoreButton = false;

    // Platform ID for Maxima
    private const MAXIMA_PLATFORM_ID = 5;

    public function mount(bool $showDismiss = true, bool $showRestore = true, int $maxHeight = 350): void
    {
        $this->showDismiss = $showDismiss;
        $this->showRestore = $showRestore;
        $this->maxHeight = $maxHeight;
        $this->typeLabels = Announcement::TYPES;

        $this->loadDismissedIds();
        $this->loadAnnouncements();
    }

    #[On('refresh-announcements')]
    public function refreshAnnouncements(): void
    {
        $this->loadAnnouncements();
        $this->dispatch('announcements-updated');
    }

    private function loadAnnouncements(): void
    {
        $user = auth()->user();
        $organization = $user?->organization;

        if (!$user) {
            $this->announcements = collect();
            return;
        }

        $userOrgIds = $user->organizations?->pluck('id') ?? collect();

        $this->announcements = Announcement::with(['organizations', 'platforms', 'dismissedByUsers'])
            ->where('is_active', true)
            ->where(function($query) use($organization) {
                $query->whereDoesntHave('organizations')
                    ->orWhereHas('organizations', function($q) use ($organization) {
                        $q->where('organizations.id', $organization->id);
                    });
            })
            ->where(function($query) {
                $query->whereNull('date_announced')
                    ->orWhereDate('date_announced', '<=', now());
            })
            ->orderByRaw("CASE
                WHEN date_start IS NOT NULL AND date_start <= CURDATE() AND end_time >= NOW() THEN 0
                WHEN date_start IS NOT NULL AND date_start > CURDATE() THEN 1
                ELSE 2
            END")
            ->orderBy('date_start', 'asc')
            ->orderBy('date_announced', 'desc')
            ->get();

        $this->loadDismissedIds();
        $this->showRestoreButton = $this->showRestore && $this->announcements->contains(fn($ann) => in_array($ann->id, $this->dismissedIds));
    }

    private function loadDismissedIds(): void
    {
        $user = Auth::user();

        if (!$user) {
            $this->dismissedIds = [];
            return;
        }

        $this->dismissedIds = AnnouncementDismissal::where('user_id', $user->id)
            ->pluck('announcement_id')
            ->toArray();
    }

    public function dismissAnnouncement(int $announcementId): void
    {
        $user = Auth::user();

        if (!$user) {
            return;
        }

        if (!in_array($announcementId, $this->dismissedIds)) {
            AnnouncementDismissal::firstOrCreate([
                'user_id' => $user->id,
                'announcement_id' => $announcementId
            ]);

            $this->dismissedIds[] = $announcementId;
        }

        $this->dispatch('announcement-dismissed', id: $announcementId);
        $this->showRestoreButton = $this->showRestore &&
            $this->announcements->some(fn($ann) => in_array($ann->id, $this->dismissedIds));
    }

    public function restoreAllAnnouncements(): void
    {
        $user = Auth::user();

        if ($user) {
            AnnouncementDismissal::where('user_id', $user->id)->delete();
            $this->dismissedIds = [];
        }

        $this->showRestoreButton = false;
        $this->dispatch('announcements-restored');
        $this->dispatch('refresh-announcements');
    }

    public function getVisibleAnnouncementsProperty(): Collection
    {
        return $this->announcements->filter(
            fn($ann) => !in_array($ann->id, $this->dismissedIds)
        );
    }

    public function getFormattedDateTimeAttribute(): array
    {
        $tz = config('app.timezone');
        $result = [];

        foreach ($this->visibleAnnouncements as $ann) {
            $startLocal = $ann->start_time ? $ann->start_time->setTimezone($tz) : null;
            $endLocal = $ann->end_time ? $ann->end_time->setTimezone($tz) : null;

            $result[$ann->id] = [
                'date_str' => $ann->date_start
                    ? $ann->date_start->translatedFormat('F j, Y')
                    : ($ann->date_announced ? $ann->date_announced->translatedFormat('F j, Y') : null),
                'time_str' => $startLocal
                    ? $startLocal->format('g:i A') . ($endLocal ? ' – ' . $endLocal->format('g:i A') : '')
                    : null,
                'posted_str' => $ann->date_announced
                    ? Carbon::parse($ann->date_announced->format('Y-m-d'), $tz)->diffForHumans()
                    : $ann->created_at->setTimezone($tz)->diffForHumans(),
                'is_ongoing' => $ann->date_start && $ann->end_time
                    ? now($tz)->between($ann->date_start->setTimezone($tz)->startOfDay(), $ann->end_time)
                    : false,
                'countdown_to' => $this->calculateCountdownTimestamp($ann, $tz),
                'countdown_text' => $this->calculateCountdownText($ann, $tz),
            ];
        }

        return $result;
    }

    private function calculateCountdownTimestamp($announcement, string $tz): ?int
    {
        if (!$announcement->date_start) {
            return null;
        }

        $startLocal = $announcement->start_time
            ? Carbon::parse($announcement->date_start->format('Y-m-d') . ' ' . $announcement->start_time->setTimezone($tz)->format('H:i:s'), $tz)
            : Carbon::parse($announcement->date_start->format('Y-m-d'), $tz)->startOfDay();

        return $startLocal->isFuture() ? $startLocal->timestamp : null;
    }

    private function calculateCountdownText($announcement, string $tz): ?string
    {
        $timestamp = $this->calculateCountdownTimestamp($announcement, $tz);

        if (!$timestamp) {
            return null;
        }

        $diff = now($tz)->diff(Carbon::createFromTimestamp($timestamp, $tz));
        $parts = [];

        if ($diff->d) $parts[] = $diff->d . 'd';
        if ($diff->h) $parts[] = $diff->h . 'h';
        if ($diff->i) $parts[] = $diff->i . 'm';

        return implode(' ', $parts) ?: '< 1m';
    }

    public function render()
    {
        return view('livewire.announcement-card', [
            'visibleAnnouncements' => $this->visible_announcements,
            'formattedData' => $this->getFormattedDateTimeAttribute(),
        ]);
    }
}