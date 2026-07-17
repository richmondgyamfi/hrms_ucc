<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;

class Staff extends Model
{
    /** @use HasFactory<\Database\Factories\StaffFactory> */
    use HasFactory;

    protected $fillable = [
        'staff_no',
        'user_id',
        'fname',
        'lname',
        'email',
        'phone',
        'department',
        'department_id',
        'position',
        'employment_type',
        'hire_date',
        'status',
        'photo_path',
    ];

    protected function casts(): array
    {
        return [
            'hire_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The org tree node this staff member belongs to. Approval chains are derived from it.
     */
    public function departmentNode(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    /**
     * The org nodes this staff member heads (a person may head more than one).
     */
    public function headedDepartments(): HasMany
    {
        return $this->hasMany(Department::class, 'head_staff_id');
    }

    /**
     * All position assignments this staff member has held, most recent first.
     */
    public function positions(): HasMany
    {
        return $this->hasMany(StaffPosition::class)->orderByDesc('start_date');
    }

    public function leaveApplications(): HasMany
    {
        return $this->hasMany(LeaveApplication::class);
    }

    public function promotionApplications(): HasMany
    {
        return $this->hasMany(PromotionApplication::class);
    }

    public function partTimeClaims(): HasMany
    {
        return $this->hasMany(PartTimeClaim::class);
    }

    public function studyLeaveIntentions(): HasMany
    {
        return $this->hasMany(StudyLeaveIntention::class);
    }

    public function studyLeaveApplications(): HasMany
    {
        return $this->hasMany(StudyLeaveApplication::class);
    }

    public function contracts(): HasMany
    {
        return $this->hasMany(Contract::class);
    }

    public function currentContract(): HasOne
    {
        return $this->hasOne(Contract::class)->where('status', Contract::STATUS_ACTIVE)->latestOfMany();
    }

    public function contractRenewals(): HasMany
    {
        return $this->hasMany(ContractRenewal::class);
    }

    public function serviceRequests(): HasMany
    {
        return $this->hasMany(ServiceRequest::class);
    }

    public function appraisals(): HasMany
    {
        return $this->hasMany(Appraisal::class);
    }

    public function clearances(): HasMany
    {
        return $this->hasMany(Clearance::class);
    }

    public function wards(): HasMany
    {
        return $this->hasMany(Ward::class);
    }

    /**
     * Whether the staff member currently holds an academic position.
     */
    public function isAcademic(): bool
    {
        return $this->currentPosition?->jobPosition?->type === 'ACADEMIC';
    }

    /**
     * The staff member's currently held position (the open-ended assignment).
     */
    public function currentPosition(): HasOne
    {
        return $this->hasOne(StaffPosition::class)->whereNull('end_date')->latestOfMany();
    }

    public function getFullNameAttribute(): string
    {
        return "{$this->fname} {$this->lname}";
    }

    /**
     * The staff group code (JS, SS, SM) derived from the current job position, if any.
     */
    public function staffGroup(): ?string
    {
        return $this->currentPosition?->jobPosition?->staff_group;
    }

    /**
     * Senior Members (SM) have weekends counted as leave days; other groups do not.
     */
    public function isSeniorMember(): bool
    {
        return $this->staffGroup() === 'SM';
    }

    /**
     * Assign a job position, closing the current assignment (promotion is logged as a new row).
     */
    public function assignPosition(JobPosition $position, ?Carbon $startDate = null): StaffPosition
    {
        $startDate ??= Carbon::today();

        $current = $this->currentPosition()->first();

        if ($current) {
            if ($current->job_position_id === $position->id) {
                return $current;
            }

            $current->update(['end_date' => $startDate]);
        }

        return $this->positions()->create([
            'job_position_id' => $position->id,
            'start_date' => $startDate,
        ]);
    }
}
