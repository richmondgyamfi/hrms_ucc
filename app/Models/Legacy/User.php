<?php

namespace App\Models\Legacy;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A legacy login account. `staff_no` links to the staff member; `role` holds the primary role
 * code and `roles` the full set of privilege codes (see UserRole). Not the Authenticatable — the
 * auth wiring is a later stage; this is the data model over the `user` table.
 */
class User extends LegacyModel
{
    protected $table = 'user';

    protected $hidden = ['password', 'hq_password'];

    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'staff_no', 'staff_no');
    }

    public function isActive(): bool
    {
        return $this->active === '1';
    }

    /**
     * The privilege codes held, parsed from the comma/space separated `roles` column.
     *
     * @return array<int, string>
     */
    public function roleCodes(): array
    {
        return collect(preg_split('/[,\s]+/', (string) $this->roles, -1, PREG_SPLIT_NO_EMPTY))
            ->push($this->role)
            ->filter()
            ->unique()
            ->values()
            ->all();
    }
}
