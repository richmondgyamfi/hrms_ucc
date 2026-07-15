<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class ServiceRequest extends Model
{
    /** @use HasFactory<\Database\Factories\ServiceRequestFactory> */
    use HasFactory;

    public const STATUS_OPEN = 'open';

    public const STATUS_IN_PROGRESS = 'in_progress';

    public const STATUS_RESOLVED = 'resolved';

    public const STATUS_CLOSED = 'closed';

    public const STATUS_REJECTED = 'rejected';

    public const STATUS_CANCELLED = 'cancelled';

    /** @var array<int, string> */
    public const PRIORITIES = ['low', 'medium', 'high', 'urgent'];

    /** @var array<int, string> Statuses that still need attention. */
    public const ACTIVE_STATUSES = [self::STATUS_OPEN, self::STATUS_IN_PROGRESS, self::STATUS_RESOLVED];

    protected $fillable = [
        'ticket_no',
        'staff_id',
        'service_category_id',
        'scope',
        'department',
        'title',
        'description',
        'priority',
        'status',
        'assigned_to',
        'resolved_at',
        'closed_at',
    ];

    protected function casts(): array
    {
        return [
            'resolved_at' => 'datetime',
            'closed_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (ServiceRequest $request): void {
            $request->ticket_no ??= self::generateTicketNo();
        });
    }

    public static function generateTicketNo(): string
    {
        do {
            $candidate = 'SR-'.now()->format('Y').'-'.strtoupper(Str::random(6));
        } while (self::where('ticket_no', $candidate)->exists());

        return $candidate;
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'service_category_id');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(ServiceRequestComment::class)->oldest();
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->whereIn('status', self::ACTIVE_STATUSES);
    }

    public function isActive(): bool
    {
        return in_array($this->status, self::ACTIVE_STATUSES, true);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_OPEN => 'Open',
            self::STATUS_IN_PROGRESS => 'In Progress',
            self::STATUS_RESOLVED => 'Resolved',
            self::STATUS_CLOSED => 'Closed',
            self::STATUS_REJECTED => 'Rejected',
            self::STATUS_CANCELLED => 'Cancelled',
            default => ucfirst($this->status),
        };
    }

    public function addComment(User $user, string $body): ServiceRequestComment
    {
        return $this->comments()->create(['user_id' => $user->id, 'body' => $body]);
    }

    private function logEvent(User $actor, string $body, string $newStatus): void
    {
        $this->comments()->create(['user_id' => $actor->id, 'body' => $body, 'status_change' => $newStatus]);
    }

    public function start(User $actor): void
    {
        $this->update(['status' => self::STATUS_IN_PROGRESS, 'assigned_to' => $this->assigned_to ?? $actor->id]);
        $this->logEvent($actor, 'Work started.', self::STATUS_IN_PROGRESS);
    }

    public function resolve(User $actor, ?string $note = null): void
    {
        $this->update(['status' => self::STATUS_RESOLVED, 'resolved_at' => now()]);
        $this->logEvent($actor, $note ? 'Resolved: '.$note : 'Marked resolved.', self::STATUS_RESOLVED);
    }

    public function reject(User $actor, string $reason): void
    {
        $this->update(['status' => self::STATUS_REJECTED]);
        $this->logEvent($actor, 'Rejected: '.$reason, self::STATUS_REJECTED);
    }

    public function close(User $actor): void
    {
        $this->update(['status' => self::STATUS_CLOSED, 'closed_at' => now()]);
        $this->logEvent($actor, 'Closed.', self::STATUS_CLOSED);
    }

    public function cancel(User $actor): void
    {
        $this->update(['status' => self::STATUS_CANCELLED]);
        $this->logEvent($actor, 'Cancelled by requester.', self::STATUS_CANCELLED);
    }

    public function reassign(User $actor, ?int $assigneeId, ?int $categoryId): void
    {
        $changes = [];

        if ($categoryId !== null && $categoryId !== $this->service_category_id) {
            $this->service_category_id = $categoryId;
            $changes[] = 'category';
        }

        $this->assigned_to = $assigneeId;
        $changes[] = $assigneeId ? 'assignee' : 'unassigned';

        $this->save();
        $this->logEvent($actor, 'Reassigned ('.implode(', ', $changes).').', $this->status);
    }
}
