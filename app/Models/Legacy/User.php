<?php

namespace App\Models\Legacy;

use App\Auth\LegacyHasher;
use Illuminate\Auth\Authenticatable as AuthenticatableTrait;
use Illuminate\Auth\Passwords\CanResetPassword as CanResetPasswordTrait;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A legacy login account, and the app's authenticatable. `username` (which equals the staff
 * number) is the login handle; `role` holds the primary privilege code and `roles` the full set.
 *
 * The stored password may be bcrypt, unsalted MD5 or plaintext — LegacyHasher verifies all three.
 * The `user` table has no remember_token column, so remember-me is disabled.
 */
class User extends LegacyModel implements AuthenticatableContract, CanResetPasswordContract
{
    use AuthenticatableTrait, CanResetPasswordTrait;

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
     * The privilege codes held, parsed from the comma/space separated `roles` column plus the
     * primary `role`.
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

    // Legacy privilege codes (user_roles table).
    public const ROLE_HR_ENQUIRIES = '01';

    public const ROLE_HR_DATA_CLERK = '02';

    public const ROLE_UNIT_STAFF = '03';

    public const ROLE_UNIT_HEAD = '04';

    public const ROLE_HR_REGISTRAR = '05';

    public const ROLE_HR_DIRECTOR = '06';

    public const ROLE_HR_ADMIN = '07';

    public const ROLE_SUPER_ADMIN = '08';

    /**
     * The codes that grant HR back-office access, super admin included.
     *
     * @var array<int, string>
     */
    public const HR_ROLES = [
        self::ROLE_HR_ENQUIRIES,
        self::ROLE_HR_DATA_CLERK,
        self::ROLE_HR_REGISTRAR,
        self::ROLE_HR_DIRECTOR,
        self::ROLE_HR_ADMIN,
        self::ROLE_SUPER_ADMIN,
    ];

    public function hasRoleCode(string $code): bool
    {
        return in_array($code, $this->roleCodes(), true);
    }

    /**
     * @param  array<int, string>  $codes
     */
    public function hasAnyRoleCode(array $codes): bool
    {
        return array_intersect($codes, $this->roleCodes()) !== [];
    }

    public function isSuperAdmin(): bool
    {
        return $this->hasRoleCode(self::ROLE_SUPER_ADMIN);
    }

    /**
     * HR back-office access (any HR tier, or super admin).
     */
    public function isHrStaff(): bool
    {
        return $this->hasAnyRoleCode(self::HR_ROLES);
    }

    public function isUnitHead(): bool
    {
        return $this->hasRoleCode(self::ROLE_UNIT_HEAD);
    }

    /**
     * Whether the current password is stored safely (bcrypt). A false here drives the forced
     * change-password flow that upgrades plaintext/MD5 accounts.
     */
    public function hasSecurePassword(): bool
    {
        return app(LegacyHasher::class)->isBcrypt($this->password);
    }

    // ---- Authenticatable: no remember_token column on the legacy table ----

    public function getRememberToken(): ?string
    {
        return null;
    }

    public function setRememberToken($value): void
    {
        // no-op: the legacy `user` table has no remember_token column
    }

    public function getRememberTokenName(): ?string
    {
        return null;
    }

    // ---- CanResetPassword: the account has no email of its own; use the staff record's ----

    public function getEmailForPasswordReset(): ?string
    {
        return $this->staff?->email ?? $this->staff?->ucc_mail;
    }
}
